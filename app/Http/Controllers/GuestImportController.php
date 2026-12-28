<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Support\GuestImportFile;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class GuestImportController extends Controller
{
    private const CATEGORIES = ['keluarga', 'teman', 'rekan_kerja', 'vip', 'lainnya'];

    public function create(Invitation $invitation)
    {
        return view('workspace.guests.import', compact('invitation') + ['categories' => self::CATEGORIES]);
    }

    public function example(Invitation $invitation, string $format)
    {
        return GuestImportFile::example($format);
    }

    public function preview(Request $request, Invitation $invitation)
    {
        $input = $request->validate([
            'invitation_id' => 'prohibited',
            'default_category' => ['required', Rule::in(self::CATEGORIES)],
            'paste' => 'nullable|required_without:file|prohibits:file|string|max:500000',
            'file' => 'nullable|file|max:1024|extensions:csv,xlsx|mimes:csv,txt,xlsx',
        ]);

        $paste = $input['paste'] ?? '';
        // The form prefixes a sentinel to protect leading empty cells from TrimStrings.
        if ($request->boolean('prefixed') && str_starts_with($paste, '|')) {
            $paste = substr($paste, 1);
        }
        $source = isset($input['file']) ? 'file' : 'paste';
        $lines = $source === 'file' ? GuestImportFile::rows($input['file']) : preg_split('/\r\n|\r|\n/', $paste);
        $rows = [];
        foreach ($lines as $line) {
            $cells = is_array($line) ? $line : explode("\t", $line);
            if (trim(implode('', $cells)) === '') {
                continue;
            }
            if (count($cells) > 4 || count($rows) >= 500) {
                throw ValidationException::withMessages([$source => 'Gunakan maksimal 500 baris dan 4 kolom.']);
            }
            [$name, $phone, $category, $address] = array_pad($cells, 4, '');
            $rows[] = $this->normalize($name, $phone, trim($category) === '' ? $input['default_category'] : $category, $address);
        }
        if (! $rows) {
            throw ValidationException::withMessages([$source => 'Masukkan setidaknya satu baris tamu.']);
        }

        $batch = (string) Str::uuid();
        Cache::put($this->key($invitation, $batch), count($rows), now()->addMinutes(60));

        return $this->review($invitation, $rows, $batch);
    }

    private function key(Invitation $invitation, string $batch): string
    {
        return 'guest-import:'.auth()->id().':'.$invitation->id.':'.$batch;
    }

    public function recheck(Request $request, Invitation $invitation)
    {
        $input = $request->validate([
            'invitation_id' => 'prohibited', 'batch' => 'required|uuid', 'rows' => 'required|string|max:4000000|json',
        ]);
        $batch = $input['batch'];
        $rows = json_decode($input['rows'], true, 4);
        if (! is_array($rows) || ! array_is_list($rows) || count($rows) !== Cache::get($this->key($invitation, $batch))) {
            return redirect()->route('workspace.guests.import', $invitation)->withErrors(['rows' => 'Daftar sudah diproses atau kedaluwarsa. Periksa daftar tamu sebelum mengimpor lagi.']);
        }
        foreach ($rows as $i => $row) {
            foreach (['name', 'phone', 'category', 'address', 'action'] as $field) {
                abort_unless(is_string($row[$field] ?? null), 422);
            }
            abort_unless(in_array($row['action'], ['save', 'skip', 'confirm'], true), 422);
            $rows[$i] = $this->normalize($row['name'], $row['phone'], $row['category'], $row['address']) + ['action' => $row['action']];
        }

        if (! $request->routeIs('workspace.guests.import.store')) {
            return $this->review($invitation, $rows, $batch);
        }

        $key = $this->key($invitation, $batch);
        return Cache::lock($key.':lock', 120)->block(5, function () use ($key, $invitation, $rows, $batch) {
            if (! Cache::has($key)) {
                return redirect()->route('workspace.guests.index', $invitation);
            }
            try {
                $result = DB::transaction(function () use ($invitation, $rows, $batch) {
                    $order = Invitation::accessibleTo(auth()->user())->lockForUpdate()->find($invitation->id);
                    abort_unless($order, 403);

                    return $this->review($order, $rows, $batch, true);
                });
            } catch (QueryException $error) {
                logger()->warning('Impor tamu gagal', ['invitation' => $invitation->id, 'code' => $error->getCode()]);
                return $this->review($invitation, $rows, $batch)->with('saveFailed', true);
            }
            if ($result instanceof \Illuminate\Http\RedirectResponse) {
                Cache::forget($key);
            }

            return $result;
        });
    }

    private function review(Invitation $invitation, array $rows, string $batch, bool $save = false)
    {
        $names = $phones = [];
        $existing = $invitation->guests()->get(['name', 'phone']);
        $remaining = max(0, $invitation->max_guests - $existing->count());
        foreach ($existing as $guest) {
            $names[mb_strtolower(str($guest->name)->squish()->toString())] = true;
            if ($guest->phone) {
                $phones[$this->phoneKey($guest->phone)] = true;
            }
        }

        $counts = ['valid' => 0, 'duplicate' => 0, 'invalid' => 0];
        foreach ($rows as $i => $row) {
            $errors = [];
            if ($row['name'] === '' || mb_strlen($row['name']) > 255) {
                $errors[] = 'Isi nama hingga 255 karakter.';
            }
            if ($row['phone'] !== '' && ! preg_match('/^[0-9]{8,15}$/D', $row['phone'])) {
                $errors[] = 'Gunakan 8 sampai 15 digit WhatsApp atau kosongkan.';
            }
            if (! in_array($row['category'], self::CATEGORIES, true)) {
                $errors[] = 'Pilih kategori yang tersedia.';
            }
            if (mb_strlen($row['address']) > 500) {
                $errors[] = 'Batasi alamat hingga 500 karakter.';
            }
            $name = mb_strtolower($row['name']);
            $phone = $this->phoneKey($row['phone']);
            $duplicate = isset($names[$name]) || ($phone !== '' && isset($phones[$phone]));
            $state = $errors ? 'invalid' : ($duplicate ? 'duplicate' : 'valid');
            $counts[$state]++;
            $rows[$i] += compact('errors', 'state') + ['action' => $state === 'valid' ? 'save' : 'skip'];
            if (! $errors && $rows[$i]['action'] !== 'skip') {
                $names[$name] = true;
                $phones[$phone] = true;
            }
        }

        $chosen = array_filter($rows, fn ($row) => $row['action'] !== 'skip');
        $selected = count($chosen);
        $blocked = array_filter($chosen, fn ($row) => $row['errors'] || ($row['state'] === 'duplicate' && $row['action'] !== 'confirm'));
        if ($save && ! $blocked && $selected > 0 && $selected <= $remaining) {
            foreach ($chosen as $row) {
                $invitation->guests()->create([
                    'name' => $row['name'], 'phone' => $row['phone'] === '' ? null : $row['phone'],
                    'category' => $row['category'], 'address' => $row['address'] === '' ? null : $row['address'],
                ]);
            }

            return redirect()->route('workspace.guests.import', $invitation)
                ->with('import_result', ['id' => $invitation->id, 'saved' => $selected, 'skipped' => count($rows) - $selected]);
        }

        return view('workspace.guests.import-preview', compact('invitation', 'rows', 'counts', 'remaining', 'batch', 'selected') + [
            'blocked' => (bool) $blocked,
            'categories' => self::CATEGORIES,
        ]);
    }

    private function phoneKey(string $phone): string
    {
        return preg_replace('/^0/', '62', preg_replace('/\D/', '', $phone));
    }

    private function normalize(string $name, string $phone, string $category, string $address): array
    {
        $name = str($name)->squish()->toString();
        $address = str($address)->squish()->toString();
        $category = str($category)->squish()->lower()->replace(' ', '_')->toString();
        $phone = trim($phone);
        if (preg_match('/^\+?[0-9\s().-]+$/D', $phone) && preg_match('/[0-9]/', $phone)) {
            $phone = preg_replace('/\D/', '', $phone);
        }

        return compact('name', 'phone', 'category', 'address');
    }
}

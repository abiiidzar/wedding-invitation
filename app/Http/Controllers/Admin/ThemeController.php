<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use App\View\InvitationTemplateResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ThemeController extends Controller
{
    private function pricedThemes(InvitationTemplateResolver $templates, bool $lock = false)
    {
        return Theme::orderBy('order')->orderBy('name')->when($lock, fn ($query) => $query->lockForUpdate())
            ->get()->filter(fn (Theme $theme) => $templates->resolve($theme->slug, allowLegacy: false));
    }

    public function prices(InvitationTemplateResolver $templates)
    {
        return view('admin.prices', ['themes' => $this->pricedThemes($templates)]);
    }

    public function updatePrices(Request $request, InvitationTemplateResolver $templates)
    {
        DB::transaction(function () use ($request, $templates) {
            $themes = $this->pricedThemes($templates, lock: true);
            $services = array_keys(config('catalog.services'));
            $rules = ['prices' => ['required', 'array:'.$themes->pluck('id')->implode(',')]];
            foreach ($themes as $theme) {
                $rules["prices.$theme->id"] = ['required', 'array:'.implode(',', $services)];
                foreach ($services as $key) {
                    $rules["prices.$theme->id.$key"] = ['present', 'nullable', 'regex:/^[1-9][0-9]{0,11}$/D'];
                }
            }
            $data = $request->validate($rules, [
                'prices.*.*.regex' => 'Masukkan 1 hingga 12 digit tanpa titik, koma, atau nol di depan.',
                'required' => 'Daftar template berubah. Muat ulang halaman sebelum menyimpan.',
                'array' => 'Daftar harga tidak sesuai. Muat ulang halaman sebelum menyimpan.',
                'present' => 'Isi harga atau kosongkan untuk memakai harga bawaan.',
            ]);

            foreach ($themes as $theme) {
                $prices = array_filter($data['prices'][$theme->id]);
                $settings = $theme->settings ?? [];
                if (($settings['catalog_prices'] ?? []) === $prices) {
                    continue;
                }
                $settings['catalog_prices'] = $prices;
                $theme->update(['settings' => $settings]);
            }
        });

        return redirect()->route('admin.prices.index')->with('success', 'Harga template berhasil disimpan.');
    }

    public function index()
    {
        $themes = Theme::latest()->paginate(10);
        return view('admin.themes.index', compact('themes'));
    }

    public function create()
    {
        return view('admin.themes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'primary_color' => 'required|string|max:7',
            'secondary_color' => 'required|string|max:7',
            'font_family' => 'required|string|max:100',
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['is_premium'] = $request->boolean('is_premium');
        $validated['is_active'] = $request->boolean('is_active');

        Theme::create($validated);

        return redirect()->route('admin.themes.index')
            ->with('success', 'Tema berhasil dibuat.');
    }

    public function show(Theme $theme)
    {
        return view('admin.themes.show', compact('theme'));
    }

    public function edit(Theme $theme)
    {
        return view('admin.themes.edit', compact('theme'));
    }

    public function update(Request $request, Theme $theme)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'primary_color' => 'required|string|max:7',
            'secondary_color' => 'required|string|max:7',
            'font_family' => 'required|string|max:100',
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['is_premium'] = $request->boolean('is_premium');
        $validated['is_active'] = $request->boolean('is_active');

        $theme->update($validated);

        return redirect()->route('admin.themes.index')
            ->with('success', 'Tema berhasil diperbarui.');
    }

    public function destroy(Theme $theme)
    {
        abort_if($theme->invitations()->exists(), 409, 'Tema masih digunakan oleh undangan.');
        $theme->delete();
        return redirect()->route('admin.themes.index')
            ->with('success', 'Tema berhasil dihapus.');
    }
}

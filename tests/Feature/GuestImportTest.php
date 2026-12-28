<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class GuestImportTest extends TestCase
{
    use RefreshDatabase;

    private Invitation $order;
    private string $url;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $owner = User::factory()->create(['role' => 'customer']);
        $this->actingAs($owner);
        $this->order = $owner->invitations()->create([
            'title' => 'Impor sintetis', 'service_type' => 'full_service', 'max_guests' => 500,
            'theme_id' => Theme::create(['name' => 'Tema', 'slug' => 'tema'])->id,
        ]);
        $this->url = route('workspace.guests.import', $this->order);
    }

    private function preview(string $paste)
    {
        return $this->post($this->url, ['paste' => $paste, 'default_category' => 'teman'])->assertOk();
    }

    public function test_review_flags_only_current_invitation_and_batch_duplicates_and_quota(): void
    {
        $this->order->update(['max_guests' => 2]);
        $this->order->guests()->create(['name' => 'Ayu', 'phone' => '0812-34567890', 'category' => 'vip']);
        $other = $this->order->replicate(['slug']);
        $other->title = 'Undangan lain';
        $other->save();
        $other->guests()->create(['name' => 'Dwi', 'category' => 'vip']);
        $response = $this->preview("Dwi\nDWI\nayu\nBudi\t+6281234567890\nRani\tabc\n\t0812345678\nTio\t\tsalah\nFani")
            ->assertSee('Valid: 2')->assertSee('Kemungkinan ganda: 3')->assertSee('Bermasalah: 3')
            ->assertSee('Sisa kuota: 1')->assertSee('melebihi kuota')->assertSee('Konfirmasi tamu berbeda')
            ->assertSee(route('workspace.guests.index', $this->order))->assertSee('Batal');
        $this->assertSame(['save', 'skip', 'skip', 'skip', 'skip', 'skip', 'skip', 'save'], array_column($response->viewData('rows'), 'action'));
        $this->assertDatabaseCount('guests', 2);
    }

    private function payload($response): array
    {
        $rows = array_map(fn ($row) => array_diff_key($row, ['errors' => true, 'state' => true]), $response->viewData('rows'));

        return ['batch' => $response->viewData('batch'), 'rows' => json_encode($rows)];
    }

    public function test_recheck_keeps_corrections_and_decisions_without_writing(): void
    {
        $preview = $this->post($this->url, ['default_category' => 'vip', 'prefixed' => 1, 'paste' => "|\t0812345678\nAyu\nAYU\nBudi"])
            ->assertOk()->assertSee('Isi nama')->assertSee('Periksa ulang');
        $data = $this->payload($preview);
        $rows = json_decode($data['rows'], true);
        $rows[0]['name'] = 'Dwi';
        $rows[0]['action'] = 'save';
        $rows[2]['action'] = 'confirm';
        $rows[3]['action'] = 'skip';
        $data['rows'] = json_encode($rows);
        $review = $this->post($this->url.'/review', $data)->assertOk()->assertSee('Dipilih: 3')->assertSee('Bermasalah: 0');
        $this->assertSame($data, $this->payload($review));
        $this->assertDatabaseCount('guests', 0);
    }

    public function test_store_rolls_back_all_rows_and_keeps_batch_for_retry(): void
    {
        $data = $this->payload($this->preview("Ayu\nRini"));
        $db = $this->order->getConnection();
        $this->assertSame('sqlite', $db->getDriverName());
        $this->assertSame(':memory:', $db->getDatabaseName());
        $db->statement("CREATE TEMP TRIGGER fail_import BEFORE INSERT ON guests WHEN NEW.name = 'Rini' BEGIN SELECT RAISE(ABORT, 'synthetic error'); END");
        try {
            $failed = $this->post($this->url.'/store', $data)->assertOk()->assertSee('Penyimpanan gagal');
            $this->assertSame($data, $this->payload($failed));
            $this->assertDatabaseCount('guests', 0);
        } finally {
            $db->statement('DROP TRIGGER fail_import');
        }
        $this->post($this->url.'/store', $data)->assertRedirect($this->url);
        $this->assertDatabaseCount('guests', 2);
    }

    public function test_store_confirmed_only_once_and_preserve_old_links(): void
    {
        $old = $this->order->guests()->create(['name' => 'Dwi', 'category' => 'vip']);
        $link = $old->link;
        $data = $this->payload($this->preview("Dwi\nDwi\nBudi\nRani\tabc"));
        $rows = json_decode($data['rows'], true);
        $rows[0]['action'] = 'confirm';
        $rows[0]['token'] = $old->token;
        $data['rows'] = json_encode($rows);
        $this->post($this->url.'/store', $data)->assertRedirect($this->url);
        $this->get($this->url)->assertOk()->assertSee('2 tamu tersimpan, 2 dilewati')->assertSee('Bagikan Undangan')
            ->assertSee(route('workspace.guests.share', ['invitation' => $this->order]));
        $this->post($this->url.'/store', $data)->assertSessionHasErrors('rows');
        $this->assertDatabaseCount('guests', 3);
        $this->assertSame(3, $this->order->guests()->distinct()->count('token'));
        $this->assertSame($link, $old->fresh()->link);
    }

    public function test_store_rechecks_access_inputs_duplicates_and_capacity_atomically(): void
    {
        $data = $this->payload($this->preview("Ayu\nRani"));
        $url = $this->url.'/store';
        $this->order->update(['max_guests' => 1]);
        $this->post($url, $data)->assertOk()->assertSee('melebihi kuota');
        $this->assertDatabaseCount('guests', 0);
        $this->order->update(['max_guests' => 5]);
        $this->post($url, ['rows' => str_replace('Rani', '', $data['rows'])] + $data)->assertOk()->assertSee('Isi nama');
        $this->post($url, ['rows' => '[]'] + $data)->assertSessionHasErrors('rows');
        $this->post($url, ['invitation_id' => 99] + $data)->assertSessionHasErrors('invitation_id');
        $this->assertDatabaseCount('guests', 0);
        $this->order->guests()->create(['name' => 'Rani', 'category' => 'vip']);
        $this->post($url, $data)->assertOk()->assertSee('Belum disimpan');
        $this->actingAs(User::factory()->create(['role' => 'customer']))->post($url, $data)->assertForbidden();
        $this->assertDatabaseCount('guests', 1);
    }

    public function test_store_hundreds_via_one_json_field(): void
    {
        $response = $this->preview(implode("\n", array_map(fn ($i) => 'Tamu '.$i, range(1, 500))))
            ->assertSee('Valid: 500')->assertSee('JSON.stringify(rows)')->assertDontSee('name="rows[', false);
        $this->post($this->url.'/store', $this->payload($response))->assertRedirect($this->url);
        $this->assertSame(500, $this->order->guests()->distinct()->count('token'));
        $this->assertDatabaseHas('guests', ['name' => 'Tamu 500', 'phone' => null]);
    }

    public static function formats(): array
    {
        return [['csv'], ['xlsx']];
    }

    #[DataProvider('formats')]
    public function test_file_example_round_trip_uses_the_same_review_and_confirmation(string $format): void
    {
        $this->get($this->url)->assertOk()->assertSee('Unduh contoh '.strtoupper($format));
        $name = 'contoh-tamu.'.$format;
        $bytes = $this->get($this->url.'/example/'.$format)->assertOk()->assertDownload($name)->streamedContent();
        $response = $this->post($this->url, [
            'default_category' => 'vip', 'file' => UploadedFile::fake()->createWithContent($name, $bytes),
        ])->assertOk()->assertViewIs('workspace.guests.import-preview')->assertSee('Valid: 2');
        $this->assertDatabaseCount('guests', 0);
        $this->post($this->url.'/store', $this->payload($response))->assertRedirect($this->url);
        $this->assertDatabaseHas('guests', ['name' => 'Ibu Ratna, S.Pd.', 'phone' => '081234567890', 'category' => 'keluarga', 'address' => 'Kota Bandung']);
        $this->assertDatabaseHas('guests', ['name' => 'Bapak André', 'phone' => null, 'category' => 'vip', 'address' => null]);
    }

    public function test_file_invalid_or_ambiguous_input_is_not_saved(): void
    {
        $input = ['default_category' => 'vip'];
        $this->post($this->url, $input + ['file' => UploadedFile::fake()->createWithContent('rusak.xlsx', 'rusak')])->assertSessionHasErrors('file');
        $this->post($this->url, $input + ['paste' => 'Dwi', 'file' => UploadedFile::fake()->createWithContent('dua.csv', 'Ayu')])->assertSessionHasErrors('paste');
        $this->post($this->url, $input + ['file' => UploadedFile::fake()->createWithContent('tamu.csv', "Nama;WhatsApp;Kategori;Alamat\nDwi;;VIP;Solo\nDwi;;;\n")])
            ->assertOk()->assertSee('Kemungkinan ganda: 1')->assertSee('Solo');
        $this->assertDatabaseCount('guests', 0);
    }

    public function test_paste_names_and_sheet_cells_without_writing(): void
    {
        $this->get($this->url)->assertOk()->assertSee('Periksa daftar');
        $rows = $this->preview("  Ibu   Ayu, S.H. \r\n \r\nDwi\t0812-3456 7890\tRekan Kerja\t  Kota  Baru\nSari\t+62 (812) 3456789")
            ->assertSee('Ibu Ayu, S.H.')->viewData('rows');
        $this->assertCount(3, $rows);
        $this->assertSame('teman', $rows[0]['category']);
        $this->assertSame('081234567890', $rows[1]['phone']);
        $this->assertSame('rekan_kerja', $rows[1]['category']);
        $this->assertSame('Kota Baru', $rows[1]['address']);
        $this->assertSame('628123456789', $rows[2]['phone']);
        $this->assertDatabaseCount('guests', 0);
    }
}

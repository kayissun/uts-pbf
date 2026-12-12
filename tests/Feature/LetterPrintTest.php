<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\LetterTemplate;
use App\Models\Setting;
use Tests\TestCase;

class LetterPrintTest extends TestCase
{
    public function test_admin_and_resident_print_views_render_the_formal_letter(): void
    {
        $letter = Letter::make([
            'title' => 'Surat Keterangan Domisili',
            'letter_number' => '470/001/2026',
            'reference' => 'SR-20261210-ABC123',
            'resident_snapshot' => [
                'name' => 'Budi Santoso',
                'nik' => '3200000000000001',
                'birth_place' => 'Kebumen',
                'birth_date' => '2000-01-01',
                'gender' => 'L',
                'occupation' => 'Wiraswasta',
                'address' => 'Jl. Desa Mrentul',
                'rt' => '01',
                'rw' => '02',
            ],
            'village_snapshot' => [
                'village_name' => 'Desa Mrentul',
                'village_address' => 'Jl. Desa Mrentul No. 1',
                'village_logo' => 'settings/logo-lama.png',
                'subdistrict_name' => 'Bonorowo',
                'regency_name' => 'Kebumen',
                'province_name' => 'Jawa Tengah',
            ],
            'official_snapshot' => [
                'official_name' => 'Kayis Bintang Saputra',
                'official_position' => 'Kepala Desa',
                'official_nipd' => '198001012000001',
            ],
            'payload' => [
                'keperluan' => 'Pembuatan KTP',
                'keterangan' => 'Untuk keperluan administrasi.',
            ],
        ]);
        $setting = Setting::make([
            'village_name' => 'Desa Baru',
            'village_address' => 'Jl. Desa Baru No. 2',
            'village_logo' => 'settings/logo-desa.png',
            'village_phone' => '081234567890',
            'village_email' => 'desa-baru@example.test',
            'village_website' => 'https://desa-baru.example.test',
            'subdistrict_name' => 'Bonorowo',
            'regency_name' => 'Kebumen',
        ]);

        foreach (['admin.letters.print', 'resident.letter-print'] as $view) {
            $html = view($view, compact('letter', 'setting'))->render();

            $this->assertStringContainsString('PEMERINTAH KABUPATEN KEBUMEN', $html);
            $this->assertStringContainsString('KECAMATAN BONOROWO', $html);
            $this->assertStringContainsString('DESA BARU', $html);
            $this->assertStringContainsString('Jl. Desa Baru No. 2', $html);
            $this->assertStringContainsString('081234567890', $html);
            $this->assertStringContainsString('https://desa-baru.example.test', $html);
            $this->assertStringContainsString('desa-baru@example.test', $html);
            $this->assertStringContainsString('Surat Keterangan Domisili', $html);
            $this->assertStringContainsString('3200000000000001', $html);
            $this->assertStringContainsString('untuk keperluan <strong>Pembuatan KTP</strong>.', $html);
            $this->assertStringNotContainsString('purpose-box', $html);
            $this->assertStringNotContainsString('border-left', $html);
            $this->assertStringContainsString('Kayis Bintang Saputra', $html);
            $this->assertStringContainsString('settings/logo-desa.png', $html);
            $this->assertStringNotContainsString('settings/logo-lama.png', $html);
            $this->assertStringContainsString('@media print', $html);
        }
    }

    public function test_logo_strictly_uses_setting_logo_and_does_not_fallback_to_snapshot(): void
    {
        $letter = Letter::make([
            'title' => 'Surat Keterangan Domisili',
            'reference' => 'SR-20261210-NOLOGO',
            'resident_snapshot' => ['name' => 'Budi Santoso'],
            'village_snapshot' => [
                'village_name' => 'Desa Mrentul',
                'village_logo' => 'settings/logo-lama.png',
            ],
            'official_snapshot' => ['official_name' => 'Kepala Desa'],
            'payload' => ['keperluan' => 'Pembuatan KTP'],
        ]);
        $setting = Setting::make([
            'village_name' => 'Desa Baru',
            'village_logo' => '',
            'subdistrict_name' => 'Kecamatan Contoh',
            'regency_name' => 'Kabupaten Contoh',
        ]);

        $html = view('admin.letters.print', compact('letter', 'setting'))->render();

        $this->assertStringNotContainsString('settings/logo-lama.png', $html);
        $this->assertStringContainsString('letter-logo-placeholder', $html);
        $this->assertStringContainsString('PEMERINTAH KABUPATEN CONTOH', $html);
        $this->assertStringContainsString('KECAMATAN CONTOH', $html);
    }

    public function test_surat_pengantar_template_renders_with_inline_bold_keperluan(): void
    {
        $template = LetterTemplate::make([
            'name' => 'Surat Pengantar',
            'slug' => 'surat-pengantar',
        ]);
        $letter = Letter::make([
            'title' => 'Surat Pengantar',
            'letter_number' => '470/002/2026',
            'reference' => 'SR-20261212-PENGANTAR',
            'resident_snapshot' => [
                'name' => 'Siti Aminah',
                'nik' => '3200000000000002',
                'birth_place' => 'Kebumen',
                'birth_date' => '1998-05-10',
                'gender' => 'P',
                'occupation' => 'Karyawan Swasta',
                'address' => 'Jl. Melati No. 5',
                'rt' => '02',
                'rw' => '03',
            ],
            'village_snapshot' => [],
            'official_snapshot' => [
                'official_name' => 'Kayis Bintang Saputra',
                'official_position' => 'Kepala Desa',
            ],
            'payload' => [
                'keperluan' => 'untuk melamar pekerjaan',
                'keterangan' => null,
            ],
        ]);
        $letter->setRelation('letterTemplate', $template);

        $setting = Setting::make([
            'village_name' => 'Desa Sukamakmur',
            'village_address' => 'Jl. Desa Sukamakmur No. 1',
            'village_logo' => 'settings/logo-admin.png',
            'subdistrict_name' => 'Kecamatan Contoh',
            'regency_name' => 'Kabupaten Contoh',
        ]);

        foreach (['admin.letters.print', 'resident.letter-print'] as $view) {
            $html = view($view, compact('letter', 'setting'))->render();

            $this->assertStringContainsString('Surat Pengantar', $html);
            $this->assertStringContainsString('memberikan pengantar kepada:', $html);
            $this->assertStringContainsString('Surat pengantar ini diberikan kepada yang bersangkutan untuk keperluan <strong>untuk melamar pekerjaan</strong>.', $html);
            $this->assertStringContainsString('Demikian surat pengantar ini dibuat dengan sebenarnya', $html);
            $this->assertStringContainsString('settings/logo-admin.png', $html);
            $this->assertStringNotContainsString('purpose-box', $html);
            $this->assertStringNotContainsString('border-left', $html);
        }
    }
}

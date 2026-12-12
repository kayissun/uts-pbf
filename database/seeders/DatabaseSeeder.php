<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Setting;
use App\Models\Resident;
use App\Models\LetterTemplate;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $permissions = collect([
            'kelola pengguna', 'kelola penduduk', 'kelola surat',
            'kelola pengaturan', 'kelola role', 'kelola permission',
        ]);
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $admin = Role::firstOrCreate(['name' => 'Administrator', 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::where('guard_name', 'web')->get());

        $adminUser = User::updateOrCreate(
            ['email' => 'admin@desa.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
            ]
        );
        $adminUser->syncRoles([$admin]);

        Setting::firstOrCreate([
            'village_name' => 'Desa Sukamakmur',
            'village_address' => 'Jl. Desa Sukamakmur No. 1',
            'village_phone' => '(021) 123456',
            'village_email' => 'desa@example.com',
            'village_website' => 'https://desa.test',
            'village_logo' => '',
            'subdistrict_name' => 'Kecamatan Contoh',
            'regency_name' => 'Kabupaten Contoh',
            'province_name' => 'Provinsi Contoh',
            'official_name' => 'Nama Kepala Desa',
            'official_position' => 'Kepala Desa',
            'official_phone' => '(021) 654321',
            'official_email' => 'kepala.desa@example.com',
            'official_nipd' => '198001012000001',
        ]);

        Resident::updateOrCreate(
            ['nik' => '3200000000000001'],
            [
                'name' => 'Penduduk Contoh',
                'password' => Hash::make('password'),
                'gender' => 'L',
                'birth_place' => 'Contoh',
                'birth_date' => '1995-01-01',
                'religion' => 'Islam',
                'occupation' => 'Pelajar',
                'education' => 'SMA',
                'marital_status' => 'Belum Kawin',
                'address' => 'Jl. Penduduk No. 1',
                'rt' => '001',
                'rw' => '002',
                'phone' => '081234567890',
            ]
        );

        LetterTemplate::updateOrCreate(
            ['slug' => 'surat-keterangan-domisili'],
            [
                'name' => 'Surat Keterangan Domisili',
                'description' => 'Surat untuk keperluan keterangan tempat tinggal.',
                'status' => 'active',
                'content_template' => 'Surat Keterangan Domisili untuk {name}',
                'meta' => [],
            ]
        );

        LetterTemplate::updateOrCreate(
            ['slug' => 'surat-pengantar'],
            [
                'name' => 'Surat Pengantar',
                'description' => 'Surat pengantar resmi desa untuk keperluan administrasi penduduk.',
                'status' => 'active',
                'content_template' => 'Surat Pengantar untuk {name}',
                'meta' => [],
            ]
        );
    }
}

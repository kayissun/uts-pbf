<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettingControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_updating_settings_preserves_logo_when_logo_is_empty(): void
    {
        $permission = Permission::create(['name' => 'kelola pengaturan', 'guard_name' => 'web']);
        $role = Role::create(['name' => 'Administrator', 'guard_name' => 'web']);
        $role->givePermissionTo($permission);
        $user = User::factory()->create();
        $user->assignRole($role);

        Setting::create([
            'village_name' => 'Desa Lama',
            'village_address' => 'Alamat Lama',
            'village_phone' => '081234567890',
            'village_email' => 'desa@example.test',
            'village_website' => 'https://desa.example.test',
            'village_logo' => 'logo-desa.png',
            'subdistrict_name' => 'Kecamatan Lama',
            'regency_name' => 'Kabupaten Lama',
            'province_name' => 'Provinsi Lama',
            'official_name' => 'Pejabat Lama',
            'official_position' => 'Kepala Desa',
            'official_phone' => '081234567891',
            'official_email' => 'pejabat@example.test',
            'official_nipd' => '123456',
        ]);

        $this->actingAs($user)
            ->get(route('settings.edit'))
            ->assertOk()
            ->assertSee('type="file"', false)
            ->assertSee('name="village_logo"', false)
            ->assertSee('enctype="multipart/form-data"', false);

        $this->actingAs($user)
            ->from(route('settings.edit'))
            ->put(route('settings.update'), [
                'village_name' => 'Desa Baru',
                'village_address' => 'Alamat Baru',
                'village_phone' => '081234567890',
                'village_email' => 'desa@example.test',
                'village_website' => 'https://desa.example.test',
                'village_logo' => '',
                'subdistrict_name' => 'Kecamatan Baru',
                'regency_name' => 'Kabupaten Baru',
                'province_name' => 'Provinsi Baru',
                'official_name' => 'Pejabat Baru',
                'official_position' => 'Kepala Desa',
                'official_phone' => '081234567891',
                'official_email' => 'pejabat@example.test',
                'official_nipd' => '123456',
            ])
            ->assertRedirect(route('settings.edit'));

        $this->assertDatabaseHas('settings', [
            'village_name' => 'Desa Baru',
            'village_logo' => 'logo-desa.png',
        ]);
    }

    public function test_updating_settings_uploads_village_logo(): void
    {
        Storage::fake('public');

        $permission = Permission::create(['name' => 'kelola pengaturan', 'guard_name' => 'web']);
        $role = Role::create(['name' => 'Administrator', 'guard_name' => 'web']);
        $role->givePermissionTo($permission);
        $user = User::factory()->create();
        $user->assignRole($role);

        Setting::create([
            'village_name' => 'Desa Lama',
            'village_address' => 'Alamat Lama',
            'village_phone' => '081234567890',
            'village_email' => 'desa@example.test',
            'village_website' => 'https://desa.example.test',
            'village_logo' => '',
            'subdistrict_name' => 'Kecamatan Lama',
            'regency_name' => 'Kabupaten Lama',
            'province_name' => 'Provinsi Lama',
            'official_name' => 'Pejabat Lama',
            'official_position' => 'Kepala Desa',
            'official_phone' => '081234567891',
            'official_email' => 'pejabat@example.test',
            'official_nipd' => '123456',
        ]);

        $this->actingAs($user)
            ->put(route('settings.update'), [
                'village_name' => 'Desa Baru',
                'village_address' => 'Alamat Baru',
                'village_phone' => '081234567890',
                'village_email' => 'desa@example.test',
                'village_website' => '',
                'village_logo' => UploadedFile::fake()->image('logo-desa.png', 100, 100),
                'subdistrict_name' => 'Kecamatan Baru',
                'regency_name' => 'Kabupaten Baru',
                'province_name' => 'Provinsi Baru',
                'official_name' => 'Pejabat Baru',
                'official_position' => 'Kepala Desa',
                'official_phone' => '081234567891',
                'official_email' => 'pejabat@example.test',
                'official_nipd' => '123456',
            ])
            ->assertRedirect();

        $logo = Setting::firstOrFail()->village_logo;
        $this->assertStringStartsWith('settings/', $logo);
        $this->assertDatabaseHas('settings', [
            'village_name' => 'Desa Baru',
            'village_website' => '',
            'village_logo' => $logo,
        ]);
        Storage::disk('public')->assertExists($logo);
    }
}

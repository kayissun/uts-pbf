<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpatiePermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_permission_middleware_allows_a_user_with_the_permission(): void
    {
        $permission = Permission::create(['name' => 'kelola pengguna', 'guard_name' => 'web']);
        $role = Role::create(['name' => 'Operator', 'guard_name' => 'web']);
        $role->givePermissionTo($permission);
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user)
            ->get(route('users.index'))
            ->assertOk();
    }

    public function test_permission_middleware_rejects_a_user_without_the_permission(): void
    {
        $role = Role::create(['name' => 'Pembaca', 'guard_name' => 'web']);
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_administrator_can_create_a_role_and_sync_permissions(): void
    {
        $adminRole = Role::create(['name' => 'Administrator', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);
        $permission = Permission::create(['name' => 'kelola surat', 'guard_name' => 'web']);

        $this->actingAs($admin)
            ->post(route('roles.store'), [
                'name' => 'Petugas Surat',
                'permissions' => [(string) $permission->id],
            ])
            ->assertRedirect(route('roles.index'));

        $this->assertDatabaseHas('roles', ['name' => 'Petugas Surat', 'guard_name' => 'web']);
        $this->assertDatabaseHas('role_has_permissions', [
            'role_id' => Role::where('name', 'Petugas Surat')->value('id'),
            'permission_id' => $permission->id,
        ]);
    }

    public function test_user_crud_can_assign_spatie_roles(): void
    {
        $adminRole = Role::create(['name' => 'Administrator', 'guard_name' => 'web']);
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);
        $permission = Permission::create(['name' => 'kelola pengguna', 'guard_name' => 'web']);
        $adminRole->givePermissionTo($permission);
        $targetRole = Role::create(['name' => 'Operator', 'guard_name' => 'web']);

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name' => 'Petugas Desa',
                'email' => 'petugas@example.test',
                'password' => 'password',
                'roles' => [$targetRole->id],
            ])
            ->assertRedirect(route('users.index'));

        $this->assertSame(
            ['Operator'],
            User::where('email', 'petugas@example.test')->firstOrFail()->getRoleNames()->all()
        );
    }

    public function test_sidebar_only_shows_menus_allowed_by_permissions(): void
    {
        $role = Role::create(['name' => 'Sekretaris', 'guard_name' => 'web']);
        foreach (['kelola penduduk', 'kelola surat', 'kelola pengaturan'] as $permissionName) {
            $permission = Permission::create(['name' => $permissionName, 'guard_name' => 'web']);
            $role->givePermissionTo($permission);
        }
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('>Penduduk</div>', false)
            ->assertSee('>Master Surat</div>', false)
            ->assertSee('>Surat Masuk</div>', false)
            ->assertSee('>Surat Selesai</div>', false)
            ->assertSee('>Pengaturan</div>', false)
            ->assertDontSee('>Permissions</div>', false)
            ->assertDontSee('>Roles</div>', false)
            ->assertDontSee('>Users</div>', false);
    }
}

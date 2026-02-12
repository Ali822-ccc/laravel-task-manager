<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    
    $permissions = ['view tasks', 'create tasks', 'edit tasks', 'delete tasks'];
    foreach ($permissions as $p) {
        \Spatie\Permission\Models\Permission::create(['name' => $p]);
    }

    
    $adminRole = \Spatie\Permission\Models\Role::create(['name' => 'Admin']);
    $adminRole->givePermissionTo(\Spatie\Permission\Models\Permission::all());

    $editorRole = \Spatie\Permission\Models\Role::create(['name' => 'Editor']);
    // $editorRole->givePermissionTo(['view tasks', 'create tasks', 'edit tasks']);
    $editorRole->syncPermissions(['view tasks', 'edit tasks']);

    $viewerRole = \Spatie\Permission\Models\Role::create(['name' => 'Viewer']);
    $viewerRole->givePermissionTo(['view tasks']);


    $admin = \App\Models\User::create([
        'name' => 'Hamza Admin',
        'email' => 'admin@test.com',
        'password' => bcrypt('password123'),
    ]);
    $admin->assignRole($adminRole);

    $editor = \App\Models\User::create([
        'name' => 'Hamza Editor',
        'email' => 'editor@test.com',
        'password' => bcrypt('password123'),
    ]);
    $editor->assignRole($editorRole);

    $viewer = \App\Models\User::create([
        'name' => 'Hamza Viewer',
        'email' => 'viewer@test.com',
        'password' => bcrypt('password123'),
    ]);
    $viewer->assignRole($viewerRole);
}
}

<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Addition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ============ PERMISSIONS ============
        $permissions = [
            'product.view',
            'product.create',
            'product.edit',
            'product.delete',
            'drink.view',
            'drink.create',
            'drink.edit',
            'drink.delete',
            'addition.view',
            'addition.create',
            'addition.edit',
            'addition.delete',
            'order.view',
            'order.create',
            'order.edit',
            'order.delete',
            'expense.view',
            'expense.create',
            'expense.edit',
            'expense.delete',
            'user.view',
            'user.create',
            'user.edit',
            'user.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // ============ ROLES ============
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $manager = Role::create(['name' => 'manager']);
        $manager->givePermissionTo([
            'product.view',
            'drink.view',
            'addition.view',
            'order.view',
            'order.create',
            'order.edit',
            'expense.view',
            'expense.create',
        ]);

        $barista = Role::create(['name' => 'barista']);
        $barista->givePermissionTo([
            'drink.view',
            'addition.view',
            'order.view',
            'order.create',
            'order.edit',
        ]);

        Role::create(['name' => 'customer']);

        // ============ USERS ============
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'phone' => '+998901234567',
            'password' => Hash::make('admin123'),
        ]);
        $admin->assignRole('admin');

        $barista = User::create([
            'name' => 'Barista',
            'username' => 'barista',
            'phone' => '+998901234568',
            'password' => Hash::make('barista123'),
        ]);
        $barista->assignRole('barista');

        // ============ ADDITIONS ============
        $additions = [
            ['name' => 'Muz', 'price' => 2000],
            ['name' => 'Sirop', 'price' => 5000],
            ['name' => 'Asal', 'price' => 4000],
            ['name' => 'Limon', 'price' => 3000],
        ];

        foreach ($additions as $addition) {
            Addition::create($addition);
        }
    }
}
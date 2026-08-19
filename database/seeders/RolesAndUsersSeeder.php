<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'products.view', 'products.manage',
            'categories.manage',
            'suppliers.view', 'suppliers.manage',
            'customers.view', 'customers.manage',
            'purchases.view', 'purchases.manage',
            'sales.view', 'sales.manage',
            'payments.view', 'payments.manage',
            'stock.view', 'stock.manage',
            'expenses.view', 'expenses.manage',
            'reports.view',
            'users.manage',
            'settings.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::findOrCreate($permission);
        }

        $admin = Role::findOrCreate('Administrateur');
        $admin->syncPermissions($permissions);

        $vendeur = Role::findOrCreate('Vendeur');
        $vendeur->syncPermissions([
            'sales.view', 'sales.manage',
            'customers.view', 'customers.manage',
            'payments.view', 'payments.manage',
            'stock.view',
            'products.view',
        ]);

        $gestionnaire = Role::findOrCreate('Gestionnaire');
        $gestionnaire->syncPermissions([
            'products.view', 'products.manage',
            'categories.manage',
            'purchases.view', 'purchases.manage',
            'suppliers.view', 'suppliers.manage',
            'stock.view', 'stock.manage',
            'payments.view', 'payments.manage',
        ]);

        $adminUser = User::query()->updateOrCreate(
            ['email' => 'admin@agristock.test'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        $adminUser->syncRoles([$admin]);
    }
}

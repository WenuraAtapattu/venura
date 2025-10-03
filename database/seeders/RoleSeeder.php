<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks for MySQL
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Clear the roles table
        DB::table('roles')->truncate(); // safely truncate
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Insert default roles
        $roles = [
            [
                'name' => 'Super Admin',
                'slug' => 'super-admin',
                'description' => 'Super Administrator with full access',
                'is_default' => false,
                'permissions' => json_encode(['all' => true]),
            ],
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Administrator with most access',
                'is_default' => false,
                'permissions' => json_encode([
                    'manage_users' => true,
                    'manage_products' => true,
                    'manage_orders' => true,
                    'manage_categories' => true,
                    'manage_brands' => true,
                    'view_reports' => true,
                ]),
            ],
            [
                'name' => 'Customer',
                'slug' => 'customer',
                'description' => 'Default role for customers',
                'is_default' => true,
                'permissions' => json_encode([
                    'view_products' => true,
                    'place_orders' => true,
                    'view_own_orders' => true,
                    'write_reviews' => true,
                ]),
            ],
            [
                'name' => 'Vendor',
                'slug' => 'vendor',
                'description' => 'Vendor who can sell products',
                'is_default' => false,
                'permissions' => json_encode([
                    'manage_own_products' => true,
                    'manage_own_orders' => true,
                    'view_sales_reports' => true,
                ]),
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}

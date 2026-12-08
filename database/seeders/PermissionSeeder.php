<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            [
                'name' => 'view_users',
                'title' => 'View Users',
                'descrption' => 'Allow admin to view customer information.',
            ],
            [
                'name' => 'create_users',
                'title' => 'Create Users',
                'descrption' => 'Allow admin to create customer accounts.',
            ],
            [
                'name' => 'update_users',
                'title' => 'Update Users',
                'descrption' => 'Allow admin to update customer information.',
            ],
            [
                'name' => 'delete_users',
                'title' => 'Delete Users',
                'descrption' => 'Allow admin to delete customer accounts.',
            ],
            [
                'name' => 'view_orders',
                'title' => 'View Orders',
                'descrption' => 'Allow admin to view customer orders.',
            ],
            [
                'name' => 'manage_orders',
                'title' => 'Manage Orders',
                'descrption' => 'Allow admin to manage customer orders.',
            ],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['name' => $permission['name']],
                $permission
            );
        }
    }
}
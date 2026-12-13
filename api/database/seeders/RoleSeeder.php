<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userPermission = Permission::whereIn('slug', [
            'edit-profile'
        ])->get();
        $user = new Role();
        $user->name = 'User';
        $user->slug = 'user';
        $user->save();
        $user->permissions()->attach($userPermission);
        $customerPermission = Permission::whereIn('slug', [
            'edit-profile',
            'manage-owner-product'
        ])->get();
        $customer = new Role();
        $customer->name = 'Customer';
        $customer->slug = 'customer';
        $customer->save();
        $customer->permissions()->attach($customerPermission);
        $authorPermission = Permission::whereIn('slug', [
            'edit-profile',
            'manege-owner-pages'
        ])->get();
        $author = new Role();
        $author->name = 'Author';
        $author->slug = 'author';
        $author->save();
        $author->permissions()->attach($authorPermission);
        $managerPermission = Permission::whereIn('slug', [
            'manege-pages'
        ])->get();
        $manager = new Role();
        $manager->name = 'Manager';
        $manager->slug = 'manager';
        $manager->save();
        $manager->permissions()->attach($managerPermission);
        $adminPermission = Permission::whereIn('slug', [
            'manege-pages',
            'manage-RBAC'
        ])->get();
        $admin = new Role();
        $admin->name = 'Admin';
        $admin->slug = 'admin';
        $admin->save();
        $admin->permissions()->attach($adminPermission);
    }
}

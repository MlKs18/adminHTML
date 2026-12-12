<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App/Models/Permissions;

class PermisissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $editProfile = new Permission();
        $editProfile->name = 'Edit profile';
        $editProfile->slug = 'edit-profile';
        $editProfile->save();
        $manageOwnerProduct = new Permission();
        $manageOwnerProduct->name = 'Manage owner product';
        $manageOwnerProduct->slug = 'manage-owner-product';
        $manageOwnerProduct->save();
        $manageOwnerPages = new Permission();
        $manageOwnerPages->name = 'Manege owner pages';
        $manageOwnerPages->slug = 'manege-owner-pages';
        $manageOwnerPages->save();
        $managePages = new Permission();
        $managePages->name = 'Manege pages';
        $managePages->slug = 'manege-pages';
        $managePages->save();
        $manageRBAC = new Permission();
        $manageRBAC->name = 'Manage RBAC';
        $manageRBAC->slug = 'manage-RBAC';
        $manageRBAC->save();
    }
}

<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
        ]);
        User::factory()->create([
            'name' => 'admin',
            'role_id' => 5,
            'email' => 'admin@i.ts',
            'password' =>  Hash::make("111"),
        ]);

         User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' =>  Hash::make("111"),
        ]);
        $this->call([

            CategorySeeder::class,
            //ProductSeeder::class,
            PageSeeder::class,
        ]);
    }
}

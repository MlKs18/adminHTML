<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;


class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = Category::create();
        $category->translation()->create([
        'locale'      => 'ru',
        'title'       => 'Автомобили',
        'description' => "отечественного и иностранного производства",
        ]);
        $category->translation()->create([
        'locale'      => 'en',
        'title'       => 'Auto',
        'description' => "of domestic and foreign manufacture",
        ]);
        Category::factory(1)->create();

    }
}

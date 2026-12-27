<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Http\Services\CategoryService;



class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [[
            'title' => 'Обувь',
            'description' => 'Всё для комфортной ходьбы и активного образа жизни — от беговых кроссовок до зимних ботинок.',
            'image' => 'images/categories/test/images.jpeg'
        ],
        [
            'title' => 'Кеды',
            'description' => 'Всё для комфортной ходьбы и активного образа жизни — от беговых кроссовок до зимних ботинок.',
            'image' => 'images/categories/test/images1.jpeg'
        ],
        [
            'title' => 'ботинки',
            'description' => 'Всё для комфортной ходьбы и активного образа жизни — от беговых кроссовок до зимних ботинок.',
            'image' => 'images/categories/test/images2.jpeg'
        ],
        [
            'title' => 'Кроссовки',
            'description' => 'Всё для комфортной ходьбы и активного образа жизни — от беговых кроссовок до зимних ботинок.',
            'image' => 'images/categories/test/images3.jpeg'
        ],
        [
            'title' => 'Одежда',
            'description' => 'Всё для комфортной ходьбы и активного образа жизни — от беговых кроссовок до зимних ботинок.',
            'image' => 'images/categories/test/images4.jpeg'
        ],
        [
            'title' => 'Сумка',
            'description' => 'Всё для комфортной ходьбы и активного образа жизни — от беговых кроссовок до зимних ботинок.',
            'image' => 'images/categories/test/images5.jpeg'
        ],
        [
            'title' => 'Сумка',
            'description' => 'Всё для комфортной ходьбы и активного образа жизни — от беговых кроссовок до зимних ботинок.',
            'image' => 'images/categories/test/images6.jpeg'
        ]
        ];

        foreach ($data as $value) {
            CategoryService::create($value);
        }
    }
}

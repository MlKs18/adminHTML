<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [[
            "title"=>"home",
            "appeal"=>"Новая коллекция 2025",
            "appeal_eng"=>"New 2025 collection",
            "header"=>"Товары для тех, кто ценит качество",
            "header_eng"=>"Products for those who value quality",
            "description"=>"Тысячи проверенных товаров, быстрая доставка по всей стране и честные отзывы покупателей. Найди своё уже сегодня. ",
            "description_eng"=>"Thousands of verified products, fast nationwide delivery, and honest customer reviews. Find what you’re looking for today.",
        ],
        [
            "title"=>"categories",
            "appeal"=>"",
            "appeal_eng"=>"",
            "header"=>"Все категории",
            "header_eng"=>"All categories",
            "description"=>"Более 1 000 товаров в 8 категориях. Выберите нужную и переходите к каталогу — с удобными фильтрами и сортировкой. ",
            "description_eng"=>"More than 1,000 products in 8 categories. Choose the one you need and go to the catalog — with convenient filters and sorting.",
        ]


        ];
        foreach ($pages as $page) {
            $item=Page::create(['title'       => $page['title'], 'is_requaere'=>true]);
            $item->translation()->create([
                'locale'      => 'ru',
                'title'       => $page['header'],
                'description' => $page['description'],
                'appeal' => $page['appeal'],
            ]);
                $item->translation()->create([
                'locale'      => 'en',
                'description' => $page['description_eng'],
                'title'       => $page['header_eng'],
                'appeal' => $page['appeal_eng'],
            ]);

        }
    }
}

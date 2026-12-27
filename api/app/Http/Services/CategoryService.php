<?php


namespace App\Http\Services;

use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Models\Category;

class CategoryService {
    public static function create ($obj) {
        $category = Category::create();
        foreach (LaravelLocalization::getSupportedLocales() as $key => $value) {
            if($key==app()->getLocale()){
                $category->translation()->create([
                    'title'       => $obj['title'],
                    'description' => $obj['description'],
                    'locale' => app()->getLocale()
                ]);
            } else {
                $category->translation()->create([
                    'title'       => '',
                    'description' => '',
                    'locale' => $key,
                ]);
            }
        }


        $category->image()->create([
            'path' => $obj['image'],

        ]);
        return $category;
    }
}



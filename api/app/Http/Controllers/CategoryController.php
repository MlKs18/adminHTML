<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

use App\Http\Resources\CategoryResource;

use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Services\CategoryService;

class CategoryController extends Controller
{
    public function index()
    {
        $categories=Category::get();
        return CategoryResource::collection($categories);
    }

    public function show(string $id)
    {
        $category=Category::find($id);
        return new CategoryResource($category);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'min:2'],
            'description' => ['required', 'string'],
            'image'       => ['required', File::image()],
        ]);

        $image = $request->file('image');
        $ext   = strtolower($image->getClientOriginalExtension());

        // Генерируем безопасное имя файла с помощью UUID
        $fileName = Str::uuid() . '.' . $ext;
        $path     = 'images/categories/' . $fileName;

        // 1. Создаем менеджер с нужным драйвером (в v4 используется статический метод usingDriver)
        $manager = ImageManager::usingDriver(Driver::class);

        // 2. Декодируем файл. Вместо read() используем decode() или decodePath()
        $img = $manager->decodePath($image->getRealPath())
            // 3. Масштабируем, сохраняя пропорции (scale() работает и в v4)
            ->scale(width: 120, height: 120);

        // 4. Кодируем в нужный формат. Универсальный способ — encodeByExtension()
        $encoded = $img->encodeUsingFileExtension($ext, quality: 90);

        // 5. Сохраняем в хранилище. Метод save() у объекта EncodedImage запишет файл
        Storage::disk('local')->put($path, $encoded->toString(), 'public');

        $category = Category::create();
        foreach (LaravelLocalization::getSupportedLocales() as $key => $value) {
            if($key==app()->getLocale()){
                $category->translation()->create([
                    'title'       => $data['title'],
                    'description' => $data['description'],
                    'locale' => app()->getLocale()
                ]);
            } else {
                $category->translation()->create([
                    'title'       => '',
                    'description' => '',
                    'locale' => $key
                ]);
            }
        }

        $category->translation()->create([
            'title'       => $data['title'],
            'description' => $data['description'],
            'locale' => ''
        ]);

        $category->image()->create([
            'path' => $path,
        ]);

        return new CategoryResource($category);
    }
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
                'title' => [ 'string', 'min:2'],
                'description' => [ 'required','string'],


            ]);
        $category=Category::find($id);
        $category->update([
            'title' => $data['title'],
            'description' => $data['description']
        ]);
        return new CategoryResource($category);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $category=Category::find($id);
         $category->delete();
         return response()->json(["msg"=>"Запись удалена успешно"]);


    }

}

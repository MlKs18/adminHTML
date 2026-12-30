<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

use App\Http\Resources\CategoryResource;

use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Services\CategoryService;
use App\Http\Services\MediaService;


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
        $data['image']=MediaService::uploud($image, Category::STORAGE_DIR);


        $category = CategoryService::create($data);

        return new CategoryResource($category);
    }

    public function changeImg(Request $request, string $id)
    {

//        return $request->all();
        $data = $request->validate([
            'image'       => ['required', File::image()],
        ]);
        $category = Category::find($id);
        Storage::disk('public')->delete($category->image->path);
        $image = $request->file('image');
        $data['image']=MediaService::uploud($image, Category::STORAGE_DIR);
        $category->image()->update(['path'=>$data['image']]);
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
        Storage::disk('public')->delete($category->image()->path);
         $category->delete();
         return response()->json(["msg"=>"Запись удалена успешно"]);


    }

}

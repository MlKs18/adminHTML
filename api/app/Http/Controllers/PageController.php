<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use App\Http\Resources\PageResource;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pages=Page::get();
         return PageResource::collection($pages);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $title)
    {
        $page = Page::where(['title'=>$title])->first();
        return new PageResource($page);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $data = $request->validate([
                'title' => [ 'string', 'min:2'],
                'description' => [ 'required','string'],
                'appeal' => [ 'string', 'min:2'],
                'header' => [ 'string', 'min:2'],
            ]);



        $page=Page::find($id);
        if (!$page) {
            return response()->json([
                'errors' => "user not found",
            ], 404);
        }

        $page->update([
            'title' => $data['title'],

        ]);

        $page->translation()->update([
            'title' => $data['header'],
            'appeal' => $data['appeal'],
            'description' => $data['description']
        ]);
            $pages=Page::get();
            return PageResource::collection($pages);
            }





    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

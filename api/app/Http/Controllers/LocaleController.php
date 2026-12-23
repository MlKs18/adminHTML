<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
class LocaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        dd ( app()->getLocale());
        return response()->json(LaravelLocalization::getSupportedLocales());

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return app()->getLocale();
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Session()->put('locale', $lang);
        app()->setLocale($lang);
    }
}

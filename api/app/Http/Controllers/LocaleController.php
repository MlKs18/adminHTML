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
        return response()->json(LaravelLocalization::getSupportedLocales());

    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return app()->getLocale();
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $data = $request->validate([
                'locale' => [ 'string', 'required', 'min:2'],

            ]);
        $lang = $data['locale'];

        Session()->put('locale', $lang);
        app()->setLocale($lang);
        return app()->getLocale();
    }
}

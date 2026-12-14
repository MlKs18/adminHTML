<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Services\Employee;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TestController extends Controller
{
    public function index () {
        $user= User::find(1);
        $user2= User::find(2);
        Auth::login($user2);

        if ( !Gate::allows('manage-RBAC')) {
            dd(403);
        }
        dd(123);

        dd($user->role->permissions, $user2->role->permissions);
        return 321;

    }

    public function learn () {

        return view('learn');

    }


}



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

       try {
            //echo 1;
            dd(5/0);
        } catch (Exception $e) {
            echo "Ошибка: Мы ее исправляем";
        } finally {
            echo "\nОперация завершена.";
        }

        dd("endcode");

        //1. Отоброзить массив с уникальными элементами
        //2. Отссортировать массив с уникальными элементами по возрастанию и по убыванию

        $data = [
            5,7,8,160,15,3,1,7,15,4,3,
        ];
        $datauniek = [];

        dd(123);

        dd($user->role->permissions, $user2->role->permissions);
        return 321;

    }

    public function learn () {

        return view('learn');

    }


}



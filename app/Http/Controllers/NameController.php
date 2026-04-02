<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NameController extends Controller
{
    public function nn()
    {
        $name = 'Моггер';
        $age = '48';
        $salary = '88005553535';


        return view(
            'post.nn',[
                
                'name' => $name,
                'age' => $age,
                'salary' => $salary
            ]
        );

    }
}

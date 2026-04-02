<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CityController
{
    public function city()
    {

    $city = "hfh";
    $location = "упуып";

       return view('post.city', compact('city', 'location'));


    }
}

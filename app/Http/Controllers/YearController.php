<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class YearController
{
    public function ar()
    {
        $year = '2007';
        $month = '07';
        $day = '22';

     return view('post.ar', compact('year', 'month', 'day' ));

    }


 
    
}

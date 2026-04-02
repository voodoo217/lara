<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CoolController
{
    public function col()
    {
            $col = [1,2,3,4,5,6,7,8,9];


        return view('post.cool', compact('col'));
    }
    
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TextController
{
    public function tt()
{
    $str = '<b>Тернарный<b>';
    return view('post.text', compact("str"));
}
	
    
}

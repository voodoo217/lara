<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArtisanController extends Controller
{
    
public function zadan()
{

    return view('post.hohUser', ['zadan' => [1, 2]]);
}
	


}

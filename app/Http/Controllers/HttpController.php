<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HttpController extends Controller

{  
public function http()
{
 return view('post.http', ["http" => "https://", "text" => "onacademy.ru/"  ]);

} 
public function text()
{
 return view('post.http', ["text" => "omacademy.ru/" ]);

} 
}
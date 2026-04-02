<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DateController extends Controller
{
public function dat()
{
 return view('post.data404', ['dat']);
}     

}

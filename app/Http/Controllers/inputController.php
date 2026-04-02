<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class inputController extends Controller
{
public function input1()
{
    $in1 = 'Иван';
        $in2 = 30;
        $in3 = 50000;
        return view('post.input', [
        'input1' => $in1,
        'input2' => $in2,
        'input3' => $in3
    ]);
    

}
}
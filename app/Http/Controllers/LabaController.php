<?php

 namespace App\Http\Controllers;          

 class LabaController extends Controller
    {      
    public function play()      
{
 $name = 'Иван';
        $age = 30;
        $salary = 50000;

        return view('post.namelaba5', [
        'name' => $name,
        'age' => $age,
        'salary' => $salary
    ]);
}

 public function css()
  {
  return view('post.namelaba5', ["class" => "red" ]);
 
  }

}
       

?>
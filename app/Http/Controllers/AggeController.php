<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AggeController
{
    public function stop()
    {
     
        $agge = '18';
    return view('post.agge', compact('agge'));

    }
}

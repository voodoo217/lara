<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function all()
    {
        return ('web');
    }
      public function show()
		    {
                return view('post.hohUser', ['hoh' => 'web', 'hoh2' => 'php']);
            }
			
}

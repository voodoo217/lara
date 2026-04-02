<?php

 namespace App\Http\Controllers;

 class PostController extends Controller
        {
             public function test()
		    {
                return view('post.show', ['name' => 'Hello', 'surename' => 'World']);
            }

			
		}
?>








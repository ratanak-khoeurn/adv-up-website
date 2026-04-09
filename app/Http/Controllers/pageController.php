<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class pageController extends Controller
{
    public function home(){
        // return "Home page";
        return view('home');
    }
    public function contact(){  
        return view('contact');

    }

}

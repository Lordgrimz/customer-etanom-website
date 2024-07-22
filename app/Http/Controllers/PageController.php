<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    //
    public function Hello (){
        $first_name = 'Kent';
        $last_name = "Bayols";
        $word_greet = "Hi Hello World";
    return view('pages.landing', compact('first_name', 'last_name', 'word_greet'));
    }

    public function about (){
        $title = 'About';
        $paragraph = "Test-paragraph";
    return view('pages.about', compact('title', 'paragraph'));
    }

    public function home (){
        $title = 'This is home';
        $paragraph = "Test-home";
    return view('pages.home', compact('title', 'paragraph'));
    }

    public function contact (){
        $title = 'This is contact';
        $paragraph = "Test-contact";
    return view('pages.contact', compact('title', 'paragraph'));
    }

    public function dashboard (){
        $title = 'This is dashboard';
        $paragraph = "Test-dashboard";
    return view('pages.dashboard', compact('title', 'paragraph'));
    }
    
}

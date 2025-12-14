<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function home()
    {
        // Mengirimkan view ke home.blade.php
        return view('home');
    }

    public function about()
    {
        // Mengirimkan view ke about.blade.php
        return view('about');
    }

    public function contact()
    {
        // Mengirimkan view ke contact.blade.php
        return view('contact');
    }
}
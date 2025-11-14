<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function home()
    {
        return view('home', [
            'title' => 'Home'
        ]);
    }
    public function aboutUs()
    {
        return view('about_us', [
            'title' => 'Tentang Kami'
        ]);
    }
     public function pelaporan()
    {
        return view('pelaporan', [
            'title' => 'pelaporan'
        ]);
    }
}

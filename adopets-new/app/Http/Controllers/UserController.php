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

    public function listAnimal()
{
    $kucing = [
        ['nama' => 'Smokey', 'umur' => '2 Tahun', 'jk' => 'Betina', 'ras' => 'Anggora', 'gambar' => '/img/cat1.jpg'],
        ['nama' => 'Snowy', 'umur' => '1 Tahun', 'jk' => 'Jantan', 'ras' => 'Persia', 'gambar' => '/img/cat1.jpg'],
        ['nama' => 'Luna', 'umur' => '3 Tahun', 'jk' => 'Betina', 'ras' => 'British Shorthair', 'gambar' => '/img/cat1.jpg'],
    ];

    $anjing = [
        ['nama' => 'Buddy', 'umur' => '1 Tahun', 'jk' => 'Jantan', 'ras' => 'Husky', 'gambar' => '/img/dog1.jpg'],
        ['nama' => 'Rocky', 'umur' => '2 Tahun', 'jk' => 'Jantan', 'ras' => 'Golden Retriever', 'gambar' => '/img/dog1.jpg'],
        ['nama' => 'Bella', 'umur' => '1 Tahun', 'jk' => 'Betina', 'ras' => 'Bulldog', 'gambar' => '/img/dog1.jpg'],
    ];

    return view('list_animal', compact('kucing', 'anjing'));
    
     public function pelaporan()
    {
        return view('pelaporan', [
            'title' => 'pelaporan'
        ]);
    }
}








}


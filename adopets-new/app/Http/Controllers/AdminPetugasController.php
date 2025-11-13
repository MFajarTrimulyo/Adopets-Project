<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminPetugasController extends Controller
{
    public function dashboard(){
        return view('admin_page.dashboard');
    }

    public function user_data(){
        return view('admin_page.user_data.index');
    }

}

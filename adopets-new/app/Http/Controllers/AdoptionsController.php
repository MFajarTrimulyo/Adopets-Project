<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdoptionsController extends Controller
{
    public function adoption_data(){
        return view('admin_page.adoption_data.index');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnimalsController extends Controller
{
    public function animal_data(){
        return view('admin_page.animal_data.index');
    }
}

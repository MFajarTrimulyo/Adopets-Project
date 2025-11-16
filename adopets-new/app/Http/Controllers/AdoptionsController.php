<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use Illuminate\Http\Request;

class AdoptionsController extends Controller
{
    public function adoption_data(){

        $adoptions = Adoption::with('users', 'animals', 'statuses')->get();
        return view('admin_page.adoption_data.index', compact('adoptions'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\AnimalType;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function aboutUs()
    {
        $animal_types = AnimalType::all();
        return view('about_us', compact('animal_types'));
    }

    public function listAnimal()
    {
        $animals = Animal::with('animal_types')
                    ->where('fk_status', 1) 
                    ->get();

        $groupedAnimals = $animals->groupBy(function ($item) {
            return $item->animal_types->name_type;
        });

        $allRaces = $animals->pluck('race')->unique();

        return view('user_page.list_animals.index', compact('groupedAnimals', 'allRaces'));
    }
}











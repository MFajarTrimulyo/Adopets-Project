<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\Animal;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class StatistikController extends Controller
{
    public function index()
    {
        // 1. User Statistics
        $users_count = User::where('fk_role', 3)->count(); 
        $petugas_count = User::where('fk_role', 2)->count();

        // 2. Animal Statistics
        $animals_total = Animal::count();
        $animals_adopted = Animal::where('fk_status', 3)->count(); 
        $animals_available = Animal::where('fk_status', 1)->count(); 

        // 3. Adoption Process
        $adoptions_pending = Adoption::where('fk_status', 4)->count();
        $adoptions_approved = Adoption::where('fk_status', 5)->count();
        $adoptions_rejected = Adoption::where('fk_status', 6)->count();

        // 4. Reports
        $reports_total = Report::count();
        $reports_resolved = Report::where('fk_status', 10)->count();

        return view('admin_page.statistics.index', compact(
            'users_count', 'petugas_count',
            'animals_total', 'animals_adopted', 'animals_available',
            'adoptions_pending', 'adoptions_approved', 'adoptions_rejected',
            'reports_total', 'reports_resolved'
        ));
    }
}

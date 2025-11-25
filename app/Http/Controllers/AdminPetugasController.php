<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\Animal;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class AdminPetugasController extends Controller
{
    public function dashboard(){
        // 1. COUNTS (Stats Cards)
        $userCount = User::where('fk_role', 3)->count(); 
        $petCount = Animal::count();
        $adoptionCount = Adoption::whereHas('statuses', function($q){
            $q->where('name_status', 'Completed'); // Assuming 'Completed' is the finished state
        })->count();
        $reportCount = Report::count();

        // 2. RECENT DATA (For Tables - Limit to 5 items)
        $adoptions = Adoption::with(['users', 'animals', 'statuses'])
                    ->latest()
                    ->take(5)
                    ->get();

        $reports = Report::with(['users', 'statuses'])
                ->latest()
                ->take(5)
                ->get();

        return view('admin_page.dashboard', compact(
            'userCount', 
            'petCount', 
            'adoptionCount', 
            'reportCount', 
            'adoptions', 
            'reports'
        ));
    }

    public function user_data(){
        $users = User::with('roles')->get();
        return view('admin_page.user_data.index', compact('users'));
    }

    public function change_role(Request $request, $id){
        $role_id = $request->input('role_id');

        $user = User::findOrFail($id);
        
        $user->fk_role = $role_id; 
        $user->save();

        return redirect()->back()->with('success', 'Role Pengguna berhasil diubah.');
    }

}

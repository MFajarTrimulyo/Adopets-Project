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
        $userCount = User::all()->count();
        $petCount = Animal::all()->count();
        $adoptionCount = Adoption::all()->count();
        $reportCount = Report::all()->count();

        $adoptions = Adoption::with('users', 'animals', 'statuses')->get()->take(5);
        $reports = Report::with('animal_types', 'users', 'statuses')->get()->take(5);

        return view('admin_page.dashboard', compact('adoptions', 'reports', 'userCount', 'petCount', 'adoptionCount', 'reportCount'));
    }

    public function user_data(){
        $users = User::with('roles')->get();
        return view('admin_page.user_data.index', compact('users'));
    }

    public function change_role(Request $request, $id){
        $roles_id = $request->input('roles_id');

        $user = User::findOrFail($id);
        
        $user->fk_role = $roles_id; 
        $user->save();

        return redirect()->back()->with('success', 'Role Pengguna berhasil diubah.');
    }

}

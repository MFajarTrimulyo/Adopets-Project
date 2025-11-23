<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\Animal;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdoptionsController extends Controller
{
    public function adoption_data(){

        $adoptions = Adoption::with('users', 'animals', 'statuses')->get();
        return view('admin_page.adoption_data.index', compact('adoptions'));
    }

    public function change_status(Request $request, $id){
        $status_id = $request->input('status_id');
        
        $adoption = Adoption::findOrFail($id);
        
        $adoption->update(['fk_status' => $status_id]);

        return redirect()->route('admin.adoption-data.index')->with('success', 'Status Adopsi berhasil diupdate');
    }

    // Form Adoption User
    public function showForm($id)
    {
        $animal = Animal::with('animal_types')->findOrFail($id);
        $user = Auth::user();

        return view('user_page.list_animals.form-adoption', compact('animal', 'user'));
    }

    public function store(Request $request)
    {
        // dd($request->all()); 

        $request->validate([
            'fk_animal'     => 'required|exists:animals,id_animal',
            'telp_number'   => 'required|numeric',
            'address'       => 'required|string|max:255',
            'adoption_date' => 'required|date',
            'description'   => 'required|string',
            'terms'         => 'accepted',
        ]);

        // 2. UPDATE USER DATA
        $user = Auth::user();
        $user->update([
            'telp_number' => $request->telp_number,
            'address'     => $request->address,
        ]);

        // 3. CREATE ADOPTION RECORD
        Adoption::create([
            'fk_user_id'    => $user->id_user,
            'fk_animal'     => $request->fk_animal,
            'adoption_date' => $request->adoption_date,
            'description'   => $request->description,
            'fk_status' => Status::where('name_status', 'Pending')
                ->where('name_table', 'adoptions')
                ->value('id_status'),
        ]);

        // 4. REDIRECT
        return redirect()->route('home')->with('success', 'Permohonan adopsi berhasil dikirim! Kami akan menghubungi Anda segera.');
    }
}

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

    public function change_status(Request $request, $id){
        $status_id = $request->input('status_id');
        
        $adoption = Adoption::findOrFail($id);
        
        $adoption->update(['fk_status' => $status_id]);

        return redirect()->route('admin.adoption-data.index')->with('success', 'Status Adopsi berhasil diupdate');
    }
}

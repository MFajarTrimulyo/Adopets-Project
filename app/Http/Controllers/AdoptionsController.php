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

    public function destroy($id)
    {
        $adoption = Adoption::findOrFail($id);

        $animal = Animal::find($adoption->fk_animal);
        if ($animal && $adoption->fk_status != 5) { // If not approved/completed
             $animal->update(['fk_status' => 1]); // Set back to Available
        }

        $adoption->delete();

        return redirect()->back()->with('success', 'Data pengajuan berhasil dihapus.');
    }




    // Form Adoption User
    public function showForm($id)
    {
        $animal = Animal::with('animal_types')->findOrFail($id);
        $user = Auth::user();

        if ($animal->fk_status != 1) { // Available
            return redirect()->route('home')->with('error', 'Maaf, hewan ini sedang dalam proses adopsi atau sudah diadopsi.');
        }

        return view('user_page.list_animals.form-adoption', compact('animal', 'user'));
    }

    public function store(Request $request)
    {
        // dd($request->all()); 

        $animal = Animal::findOrFail($request->fk_animal);
        
        if ($animal->fk_status != 1) {
            return redirect()->route('home')->with('error', 'Maaf, hewan ini baru saja diambil orang lain.');
        }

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
            'fk_status' => 4,
        ]);

        $animal->update([
            'fk_status' => 2 // ID 2 = Pending Adoption
        ]);

        // 4. REDIRECT
        return redirect()->route('home')->with('success', 'Permohonan adopsi berhasil dikirim! Kami akan menghubungi Anda segera.');
    }
}

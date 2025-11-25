<?php

namespace App\Http\Controllers;

use App\Models\AnimalType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnimalTypesController extends Controller
{
    public function index(){
        $animal_types = AnimalType::all();
        return view('admin_page.animal_type_data.index', compact('animal_types'));
    }

    public function create(){
        return view('admin_page.animal_type_data.create');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name_type' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('animal_types', 'public');
        }

        AnimalType::create($validated);

        return redirect()->route('admin.animal-type-data.index')->with('success', 'Data Jenis Hewan berhasil ditambahkan');
    }

    public function edit($id){
        $animal_type = AnimalType::findOrFail($id);
        
        return view('admin_page.animal_type_data.edit', compact('animal_type'));
    }

    public function update(Request $request, $id){
        $animal_type = AnimalType::findOrFail($id);

        $validated = $request->validate([
            'name_type' => 'required|string|max:255',
            'foto'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            // 1. Delete old image if exists
            if ($animal_type->foto && Storage::disk('public')->exists($animal_type->foto)) {
                Storage::disk('public')->delete($animal_type->foto);
            }
            
            // 2. Store new image
            $validated['foto'] = $request->file('foto')->store('animal_types', 'public');
        }

        $animal_type->update($validated);

        return redirect()->route('admin.animal-type-data.index')->with('success', 'Data Jenis Hewan berhasil diupdate');
    }

    public function destroy($id){
        $animal_type = AnimalType::findOrFail($id);

        if ($animal_type->foto && Storage::disk('public')->exists($animal_type->foto)) {
            Storage::disk('public')->delete($animal_type->foto);
        }
        
        $animal_type->delete();
        return redirect()->back()->with('success', 'Data Jenis Hewan berhasil dihapus');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AnimalType;
use Illuminate\Http\Request;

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
        ]);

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
        ]);

        $animal_type->update($validated);

        return redirect()->route('admin.animal-type-data.index')->with('success', 'Data Jenis Hewan berhasil diupdate');
    }

    public function destroy($id){
        $animal_type = AnimalType::findOrFail($id);

        $animal_type->delete($id);
        return redirect()->back()->with('success', 'Data Jenis Hewan berhasil dihapus');
    }
}

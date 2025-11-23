<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\AnimalType;
use App\Models\Report;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnimalsController extends Controller
{
    public function index(){
        $animals = Animal::with('animal_types', 'statuses')->latest()->paginate(10);
        return view('admin_page.animal_data.index', compact('animals'));
    }

    public function create(){
        $types = AnimalType::all(); 
        $statuses = Status::all()->where('name_table', 'pets');  
        return view('admin_page.animal_data.create', compact('types', 'statuses'));
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'fk_animal_type' => 'required',
            'race' => 'required|string',
            'age' => 'required|string',
            'gender' => 'required|in:jantan,betina',
            'description' => 'required',
            'fk_status' => 'required' ?? 1,
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('animal_photos', 'public');
            $validated['foto'] = $path;
        }

        Animal::create($validated);

        if ($request->report_id) {
            $report = Report::find($request->report_id);
            if ($report) {
                $report->update(['fk_status' => 10]); // Mark Report as Resolved
            }
        }

        return redirect()->route('admin.animal-data.index')->with('success', 'Data Hewan berhasil ditambahkan');
    }

    public function edit($id){
        $animal = Animal::findOrFail($id);
        $types = AnimalType::all();
        $statuses = Status::all()->where('name_table', 'pets');
        
        return view('admin_page.animal_data.edit', compact('animal', 'types', 'statuses'));
    }

    public function update(Request $request, $id){
        $animal = Animal::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Nullable on update
            'fk_animal_type' => 'required',
            'race' => 'required|string',
            'age' => 'required|string',
            'gender' => 'required|in:jantan,betina',
            'description' => 'required|max:1000',
        ]);

        if ($request->hasFile('foto')) {
            // Delete old image if exists
            if($animal->foto && Storage::disk('public')->exists($animal->foto)){
                Storage::disk('public')->delete($animal->foto);
            }
            $path = $request->file('foto')->store('animal_photos', 'public');
            $validated['foto'] = $path;
        }

        $animal->update($validated);

        return redirect()->route('admin.animal-data.index')->with('success', 'Data Hewan berhasil diupdate');
    }

    public function destroy($id){
        $animal = Animal::findOrFail($id);
        
        if($animal->foto && Storage::disk('public')->exists($animal->foto)){
            Storage::disk('public')->delete($animal->foto);
        }
        
        $animal->delete();
        return redirect()->back()->with('success', 'Data Hewan berhasil dihapus');
    }

    public function change_status(Request $request, $id){
        $status_id = $request->input('status_id');
        
        $animal = Animal::findOrFail($id);
        
        $animal->update(['fk_status' => $status_id]);

        return redirect()->route('admin.animal-data.index')->with('success', 'Status Hewan berhasil diupdate');
    }

    public function createFromReport($reportId)
    {
        $report = Report::with(['users', 'animal_types'])->findOrFail($reportId);
        $types = AnimalType::all(); 
        $statuses = Status::all()->where('name_table', 'pets');  
        
        if ($report->fk_status == 8) {
            $report->update(['fk_status' => 9]);
        }
        
        return view('admin_page.animal_data.create', compact('report', 'types', 'statuses'));
    }
}

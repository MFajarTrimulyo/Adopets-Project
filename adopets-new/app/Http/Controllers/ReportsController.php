<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function report_data(){
        $reports = Report::with('animal_types', 'users', 'statuses')->latest()->paginate(10);
        return view('admin_page.report_data.index', compact('reports'));
    }

    public function change_status(Request $request, $id){
        $status_id = $request->input('status_id');
        
        $report = Report::findOrFail($id);
        
        $report->update(['fk_status' => $status_id]);

        return redirect()->route('admin.report-data.index')->with('success', 'Status Laporan berhasil diupdate');
    }
}

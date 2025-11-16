<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function report_data(){
        $reports = Report::with('animal_types', 'users', 'statuses')->get();
        return view('admin_page.report_data.index', compact('reports'));
    }
    
}

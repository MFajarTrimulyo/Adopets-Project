<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function report_data(){
        return view('admin_page.report_data.index');
    }
}

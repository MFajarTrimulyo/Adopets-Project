<?php

namespace App\Http\Controllers;

use App\Models\AnimalType;
use App\Models\Report;
use App\Models\User;
use App\Notifications\StatusChangeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

class ReportsController extends Controller
{
    public function report_data()
    {
        // 1. Fetch Active Reports (Waiting/In Progress: IDs 8, 9)
        $activeReports = Report::with(['users', 'animal_types', 'statuses'])
            ->whereIn('fk_status', [8, 9])
            ->orderBy('reported_at', 'desc')
            ->get();

        // 2. Fetch History Reports (Resolved: ID 10)
        $historyReports = Report::with(['users', 'animal_types', 'statuses'])
            ->where('fk_status', 10)
            ->orderBy('reported_at', 'desc')
            ->get();

        return view('admin_page.report_data.index', compact('activeReports', 'historyReports'));
    }

    public function change_status(Request $request, $id)
    {
        $status_id = $request->input('status_id');

        $report = Report::findOrFail($id);
        $report->update(['fk_status' => $status_id]);

        // Prepare Notification Data
        $statusName = '';
        $icon = 'fa-bell';

        // Check ID from StatusSeeder (8=Waiting, 9=Progress, 10=Resolved)
        if ($status_id == 9) {
            $statusName = 'Sedang Diproses';
            $icon = 'fa-person-running';
        } elseif ($status_id == 10) {
            $statusName = 'Selesai (Resolved)';
            $icon = 'fa-check-circle';
        } else {
            $statusName = 'Menunggu (Waiting)';
        }

        // Notify the Reporter (User)
        $user = User::find($report->fk_user_id);
        if ($user) {
            $user->notify(new StatusChangeNotification([
                'title'   => 'Update Laporan Hewan',
                'message' => 'Laporan Anda di ' . $report->location . ' kini berstatus: ' . $statusName,
                'link'    => route('laporanku'), // User's report history
                'icon'    => $icon
            ]));
        }

        return redirect()->route('admin.report-data.index')->with('success', 'Status Laporan berhasil diupdate');
    }



    // Laporan User
    public function create()
    {
        $animalTypes = AnimalType::all();
        return view('user_page.pelaporan.index', compact('animalTypes'));
    }

    public function myReports()
    {
        $user = Auth::user();

        $reports = $user->reports()
            ->with(['animal_types', 'statuses'])
            ->orderBy('reported_at', 'desc')
            ->get();

        return view('user_page.laporanku.index', compact('reports'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'fk_animal_type' => 'required',
            'information' => 'required',
            'latitude' => 'required', // Hidden input
            'longitude' => 'required', // Hidden input
        ]);

        // Handle File Upload
        $path = $request->file('photo')->store('reports', 'public');

        $locationString = $request->latitude . ',' . $request->longitude;

        // Create Report
        Report::create([
            'fk_user_id' => Auth::id(),
            'photo' => basename($path),
            'fk_animal_type' => $request->fk_animal_type,
            'information' => $request->information,
            'location' => $locationString,
            'reported_at' => now(),
            'fk_status' => 8, // ID 8 = Waiting
        ]);

        // NOTIFY ADMINS / PETUGAS
        $admins = User::whereIn('fk_role', [1, 2])->get();
        Notification::send($admins, new StatusChangeNotification([
            'title'   => 'Laporan Hewan Liar Baru',
            'message' => 'Laporan baru masuk dari ' . Auth::user()->name,
            'link'    => route('admin.report-data.index'),
            'icon'    => 'fa-triangle-exclamation'
        ]));

        return redirect()->route('home')->with('success', 'Laporan berhasil dikirim! Terima kasih atas kepedulian Anda.');
    }

    public function destroy($id)
    {
        $report = Report::findOrFail($id);

        if ($report->photo && Storage::disk('public')->exists('reports/' . $report->photo)) {
            Storage::disk('public')->delete('reports/' . $report->photo);
        };

        $report->delete();

        if (auth()->user()->fk_role == 1 || auth()->user()->fk_role == 2) {
            return redirect()->route('admin.report-data.index')->with('success', 'Laporan berhasil dihapus.');
        }
        
        return redirect()->route('laporanku')->with('success', 'Laporan berhasil dihapus.');
    }
}

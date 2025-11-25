<?php

namespace App\Http\Controllers;

use App\Models\Adoption;
use App\Models\Animal;
use App\Models\Status;
use App\Models\User;
use App\Notifications\StatusChangeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class AdoptionsController extends Controller
{
    public function adoption_data()
    {
        // 1. ACTIVE ADOPTION
        $activeAdoptions = Adoption::with(['users', 'animals', 'statuses'])
                            ->whereIn('fk_status', [4, 5])
                            ->orderBy('created_at', 'desc')
                            ->get();

        // 2. HISTORY ADOPTION
        $historyAdoptions = Adoption::with(['users', 'animals', 'statuses'])
                            ->whereIn('fk_status', [6, 7])
                            ->orderBy('updated_at', 'desc') // Ordered by latest change
                            ->get();

        return view('admin_page.adoption_data.index', compact('activeAdoptions', 'historyAdoptions'));
    }

    public function change_status(Request $request, $id)
    {
        $adoption = Adoption::findOrFail($id);
        
        // 1. Update Adoption Status
        $adoption->update(['fk_status' => $request->status_id]);

        // 2. Update Animal Status based on Adoption Status
        $animal = Animal::findOrFail($adoption->fk_animal);

        $statusMessage = '';
        $icon = 'fa-info-circle';

        if ($request->status_id == 6) { // Rejected -> Animal Available
            $animal->update(['fk_status' => 1]);
            $statusMessage = 'Permohonan adopsi Anda ditolak.';
            $icon = 'fa-circle-xmark';
        } elseif ($request->status_id == 5) { // Approved -> Animal Adopted
            $animal->update(['fk_status' => 3]);
            $statusMessage = 'Selamat! Permohonan adopsi Anda disetujui.';
            $icon = 'fa-circle-check';
        } elseif ($request->status_id == 4) { // Pending -> Animal Pending
            $animal->update(['fk_status' => 2]);
            $statusMessage = 'Status adopsi kembali ke Pending.';
        } elseif ($request->status_id == 7) { // Completed -> Animal Adopted
             $animal->update(['fk_status' => 3]);
             $statusMessage = 'Proses adopsi telah selesai.';
             $icon = 'fa-flag-checkered';
        }

        // 3. Send Notification to the User
        $user = User::find($adoption->fk_user_id);
        if ($user) {
            $user->notify(new StatusChangeNotification([
                'title'   => 'Update Status Adopsi',
                'message' => $statusMessage . ' Hewan: ' . $animal->name,
                'link'    => route('adopsiku'), // User's adoption history page
                'icon'    => $icon
            ]));
        }

        return redirect()->back()->with('success', 'Status berhasil diperbarui & notifikasi dikirim.');
    }

    public function destroy($id)
    {
        $adoption = Adoption::findOrFail($id);
        
        if ($adoption->fk_status == 4 || $adoption->fk_status == 5) {
            $animal = Animal::find($adoption->fk_animal);
            if($animal) $animal->update(['fk_status' => 1]); 
        }

        $adoption->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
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
        $animal = Animal::findOrFail($request->fk_animal);
        
        if ($animal->fk_status != 1) {
            return redirect()->route('home')->with('error', 'Maaf, hewan ini baru saja diambil orang lain.');
        }

        // VALIDATE INPUT
        $request->validate([
            'fk_animal'     => 'required|exists:animals,id_animal',
            'telp_number'   => 'required|numeric',
            'address'       => 'required|string|max:255',
            'adoption_date' => 'required|date',
            'description'   => 'required|string',
            'terms'         => 'accepted',
        ]);

        // UPDATE USER DATA
        $user = Auth::user();
        $user->update([
            'telp_number' => $request->telp_number,
            'address'     => $request->address,
        ]);

        // CREATE ADOPTION RECORD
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

        // NOTIFY ADMINS / PETUGAS
        // Assuming Role ID 1 = Admin, 2 = Petugas
        $admins = User::whereIn('fk_role', [1, 2])->get();
        Notification::send($admins, new StatusChangeNotification([
            'title'   => 'Permohonan Adopsi Baru',
            'message' => 'User ' . $user->name . ' ingin mengadopsi ' . $animal->name,
            'link'    => route('admin.adoption-data.index'),
            'icon'    => 'fa-paw'
        ]));

        return redirect()->route('home')->with('success', 'Permohonan adopsi berhasil dikirim! Kami akan menghubungi Anda segera.');
    }

    public function myAdoptions()
    {
        $user = Auth::user();
        
        $adoptions = $user->adoptions()
                        ->with(['animals', 'statuses'])
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('user_page.adopsiku.index', compact('adoptions'));
    }
}

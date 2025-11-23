<button onclick="openDetailModal(this)"
    data-json="{{ json_encode([
        'id' => $adoption->id_adoption,
        'user_name' => $adoption->users->name,
        'user_email' => $adoption->users->email,
        'user_phone' => $adoption->users->telp_number,
        'user_address' => $adoption->users->address,
        'animal_name' => $adoption->animals->name,
        'animal_img' => $adoption->animals->foto,
        'reason' => $adoption->description,
        'pickup_date' => \Carbon\Carbon::parse($adoption->adoption_date)->translatedFormat('l, d F Y - H:i') . ' WIB',
        'submitted_at' => \Carbon\Carbon::parse($adoption->created_at)->translatedFormat('d M Y, H:i'),
        'action_url' => route('admin.adoption-data.change-status', $adoption->id_adoption),
        'delete_url' => route('admin.adoption-data.destroy', $adoption->id_adoption)
    ]) }}"
    class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-100 text-gray-600 hover:bg-blue-50 hover:text-blue-600 transition-colors"
    title="Lihat Detail">
    <i class="fa-regular fa-eye text-sm"></i>
</button>
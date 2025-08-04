<?php
namespace App\Http\Controllers\Penyedia;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proyek;
use App\Models\ProyekProgress;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProyekProgressController extends Controller
{
public function index($id)
{
    $proyek = Proyek::where('id', $id)
        ->where('penyedia_id', Auth::id())
        ->firstOrFail();

    return view('penyedia.proyek.update-progress-penyedia', compact('proyek'));
}

public function store(Request $request, $id)
{
    $request->validate([
        'photo_progress' => 'nullable|image|max:5120', // 5MB
        'persentase_progress' => 'required|integer|min:0|max:100',
        'rencana_selanjutnya' => 'nullable|string',
        'catatan' => 'nullable|string',
        'update_tgl' => 'nullable|date'
    ]);

    $proyek = Proyek::where('id', $id)
        ->where('penyedia_id', Auth::id())
        ->firstOrFail();

    $photoPath = null;
    if ($request->hasFile('photo_progress')) {
        $photoPath = $request->file('photo_progress')->store('progress', 'public');
    }

    ProyekProgress::create([
        'proyek_id' => $proyek->id,
        'photo_progress' => $photoPath,
        'update_tgl' => $request->update_tgl ?? now(),
        'persentase_progress' => $request->persentase_progress,
        'rencana_selanjutnya' => $request->rencana_selanjutnya,
        'catatan' => $request->catatan,
    ]);

    return redirect()
        ->route('penyedia.proyek.show', $proyek->id)
        ->with('success', 'Progress proyek berhasil ditambahkan!');
}


}

<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\Tugas;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $totalDivisi = Divisi::count();
        $totalTugas = Tugas::count();
        $tugasSelesai = Tugas::where('status', 'selesai')->count();

        return view('admin.dashboard', compact('totalDivisi', 'totalTugas', 'tugasSelesai'));
    }

    // DIVISI
    public function divisiIndex(Request $request)
    {
        if ($request->search) {
            $divisis = Divisi::where('nama_divisi', 'like', '%' . $request->search . '%')->get();
        } else {
            $divisis = Divisi::all();
        }

        return view('admin.divisi.index', compact('divisis'));
    }

    public function divisiStore(Request $request)
    {
        $validated = $request->validate([
            'nama_divisi' => 'required|max:100',
            'keterangan' => 'nullable|max:255',
        ]);

        Divisi::create($validated);

        return redirect()->route('admin.divisi.index')->with('success', 'Divisi berhasil ditambah.');
    }

   public function divisiUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_divisi' => 'required|max:100',
            'keterangan' => 'nullable|max:255',
        ]);

        Divisi::findOrFail($id)->update($validated);

        return redirect()->route('admin.divisi.index')->with('success', 'Divisi berhasil diupdate.');
    }

    public function divisiDestroy($id)
    {
        Divisi::findOrFail($id)->delete();

        return redirect()->route('admin.divisi.index')->with('success', 'Divisi berhasil dihapus.');
    }

    // TUGAS
    public function tugasIndex(Request $request)
    {
        if ($request->search) {
            $tugass = Tugas::with('divisi')
                ->where('judul_tugas', 'Like', '%' . $request->search . '%')
                ->get();
        } else {
            $tugass = Tugas::with('divisi')->get();
        }

        $divisis = Divisi::all();
        return view('admin.tugas.index', compact('tugass', 'divisis'));
    }

    public function tugasStore(Request $request)
    {
        $validated = $request->validate([
            'divisi_id' => 'required|exists:divisi,id',
            'judul_tugas' => 'required|max:150',
            'deskripsi' => 'nullable',
            'status' => 'required|in:belum dikerjakan,proses,selesai',
            'tenggat' => 'nullable|date',
            'lampiran' => 'nullable|max:255',
        ]);

        Tugas::create($validated);

        return redirect()->route('admin.tugas.index')->with('success', 'Tugas berhasil ditambah.');
    }

    public function tugasUpdate(Request $request, $id)
    {
        $validated  = $request->validate([
            'divisi_id' => 'required|exists:divisi,id',
            'judul_tugas' => 'required|max:150',
            'deskripsi' => 'nullable',
            'status' => 'required|in:belum dikerjakan,proses,selesai',
            'tenggat' => 'nullable|date',
            'lampiran' => 'nullable|max:255',
        ]);

        Tugas::findOrFail($id)->update($validated);

        return redirect()->route('admin.tugas.index')->with('success', 'Tugas berhasil diupdate');
    }

    public function tugasDestroy($id)
    {
        Tugas::findOrFail($id)->delete();

        return redirect()->route('admin.tugas.index')->with('success', 'Tugas berhasil dihapus.');
    }
}



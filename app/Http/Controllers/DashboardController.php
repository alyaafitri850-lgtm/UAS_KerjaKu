<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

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

    public function tugasIndex()
    {
        return view('admin.tugas.index');
    }
}



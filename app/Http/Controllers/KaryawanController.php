<?php

namespace App\Http\Controllers;

use App\Models\Karyawan;
use App\Models\Jabatan;
use App\Models\Divisi;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    // READ + SEARCH + JOIN
    public function index(Request $request)
    {
        $query = Karyawan::with('jabatan', 'divisi');

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhereHas('divisi', function ($q) use ($request) {
                      $q->where('nama_divisi', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $karyawan = $query->get();

        return view('karyawan.index', compact('karyawan'));
    }

    // FORM TAMBAH
    public function create()
    {
        $jabatan = Jabatan::all();
        $divisi = Divisi::all();

        return view('karyawan.tambah', compact('jabatan', 'divisi'));
    }

    // SIMPAN
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'jabatan_id' => 'required|exists:jabatans,id',
            'divisi_id' => 'required|exists:divisis,id',
        ]);

        Karyawan::create($request->only(['nama', 'email', 'jabatan_id', 'divisi_id']));

        return redirect()->route('karyawan');
    }

    // EDIT
    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $jabatan = Jabatan::all();
        $divisi = Divisi::all();

        return view('karyawan.edit', compact('karyawan', 'jabatan', 'divisi'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'jabatan_id' => 'required|exists:jabatans,id',
            'divisi_id' => 'required|exists:divisis,id',
        ]);

        $karyawan->update($request->only(['nama', 'email', 'jabatan_id', 'divisi_id']));

        return redirect()->route('karyawan');
    }

    // DELETE
    public function destroy($id)
    {
        Karyawan::destroy($id);
        return redirect()->route('karyawan');
    }
}
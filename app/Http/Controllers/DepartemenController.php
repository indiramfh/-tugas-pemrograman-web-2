<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemens = Departemen::all();
        return view('departemen.index', compact('departemens'));
    }

    public function create()
    {
        return view('departemen.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_departemen' => 'required|unique:departemens',
            'nama_departemen' => 'required',
            'lokasi' => 'required',
            'kepala_departemen' => 'required',
        ]);

        Departemen::create($validated);

        return redirect('/departemen')->with('success', 'Data Departemen berhasil ditambahkan!');
    }

    // Tambahan untuk Fitur Show
    public function show(Departemen $departemen)
    {
        return view('departemen.show', compact('departemen'));
    }

    public function edit(Departemen $departemen)
    {
        return view('departemen.edit', compact('departemen'));
    }

    public function update(Request $request, Departemen $departemen)
    {
        $validated = $request->validate([
            'kode_departemen' => 'required|unique:departemens,kode_departemen,' . $departemen->id,
            'nama_departemen' => 'required',
            'lokasi' => 'required',
            'kepala_departemen' => 'required',
        ]);

        $departemen->update($validated);

        return redirect('/departemen')->with('success', 'Data Departemen berhasil diubah!');
    }

    public function destroy(Departemen $departemen)
    {
        $departemen->delete();

        return redirect('/departemen')->with('success', 'Data Departemen berhasil dihapus!');
    }
}
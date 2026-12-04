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
}
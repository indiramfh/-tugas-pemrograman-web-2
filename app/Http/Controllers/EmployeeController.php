<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Departemen;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('departemen')->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $departemens = Departemen::all();
        return view('employees.create', compact('departemens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'departemen_id' => 'required',
            'nip' => 'required|unique:karyawans',
            'nama' => 'required',
            'jabatan' => 'required',
            'departemen' => 'required',
            'status' => 'required',
            'email' => 'required|email',
            'telepon' => 'required',
        ]);

        Employee::create($validated);

        return redirect('/employees')->with('success', 'Data Karyawan berhasil ditambahkan!');
    }

    public function show(Employee $employee)
    {
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departemens = Departemen::all();
        return view('employees.edit', compact('employee', 'departemens'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'departemen_id' => 'required',
            'nip' => 'required|unique:karyawans,nip,' . $employee->id,
            'nama' => 'required',
            'jabatan' => 'required',
            'departemen' => 'required',
            'status' => 'required',
            'email' => 'required|email',
            'telepon' => 'required',
        ]);

        $employee->update($validated);

        return redirect('/employees')->with('success', 'Data Karyawan berhasil diubah!');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect('/employees')->with('success', 'Data Karyawan berhasil dihapus!');
    }
}
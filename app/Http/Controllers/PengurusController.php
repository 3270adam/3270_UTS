<?php

namespace App\Http\Controllers;

use App\Models\Pengurus;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class PengurusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengurus = Pengurus::with('jabatan')
            ->latest()
            ->get();

        return view('pengurus.index', compact('pengurus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jabatans = Jabatan::orderBy('name')->get();

        return view('pengurus.create', compact('jabatans'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'jabatan_id' => 'required|exists:jabatans,id',
            'name' => 'required|max:100',
            'description' => 'required|max:255',
            'salary' => 'required|numeric|min:0',
        ]);

        Pengurus::create([
            'jabatan_id' => $request->jabatan_id,
            'name' => $request->name,
            'description' => $request->description,
            'salary' => $request->salary,
            'created_by' => 'Admin',
            'updated_by' => 'Admin',
        ]);

        return redirect()
            ->route('admin.pengurus.index')
            ->with('success', 'Data pengurus berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pengurus $penguru)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengurus $penguru)
    {
        $jabatans = Jabatan::orderBy('name')->get();

        return view('pengurus.edit', [
            'pengurus' => $penguru,
            'jabatans' => $jabatans,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengurus $penguru)
    {
        $request->validate([
            'jabatan_id' => 'required|exists:jabatans,id',
            'name' => 'required|max:100',
            'description' => 'required|max:255',
            'salary' => 'required|numeric|min:0',
        ]);

        $penguru->update([
            'jabatan_id' => $request->jabatan_id,
            'name' => $request->name,
            'description' => $request->description,
            'salary' => $request->salary,
            'updated_by' => 'Admin',
        ]);

        return redirect()
            ->route('admin.pengurus.index')
            ->with('success', 'Data pengurus berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengurus $penguru)
    {
        $penguru->delete();

        return redirect()
            ->route('admin.pengurus.index')
            ->with('success', 'Data pengurus berhasil dihapus.');
    }
}
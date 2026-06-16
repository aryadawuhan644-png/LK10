<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function create()
    {
        return view('form-mahasiswa');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|max:100',
            'email' => 'required|email|unique:mahasiswas,email',
            'nim' => 'required|numeric|unique:mahasiswas,nim'
        ]);

        // Sanitize input: trim and strip tags
        foreach ($validated as $k => $v) {
            if (is_string($v)) {
                $validated[$k] = trim(strip_tags($v));
            }
        }

        // Save to database
        Mahasiswa::create($validated);

        return back()->with('success', 'Data berhasil disimpan');
    }
}
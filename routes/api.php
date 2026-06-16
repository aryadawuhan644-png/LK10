<?php
use Illuminate\Support\Facades\Route;
use App\Models\Mahasiswa;

Route::get('/mahasiswa', function () {
    // Retrieve from database if exists, otherwise return default example
    $mahasiswa = Mahasiswa::all();
    
    if ($mahasiswa->isEmpty()) {
        return response()->json([
            'message' => 'Belum ada data mahasiswa',
            'data' => []
        ]);
    }
    
    return response()->json([
        'message' => 'Data mahasiswa',
        'data' => $mahasiswa
    ]);
});

Route::post('/mahasiswa', function (Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'nama' => 'required|max:100',
        'email' => 'required|email|unique:mahasiswas,email',
        'nim' => 'required|numeric|unique:mahasiswas,nim'
    ]);

    // Sanitize
    foreach ($validated as $k => $v) {
        if (is_string($v)) {
            $validated[$k] = trim(strip_tags($v));
        }
    }

    $mahasiswa = Mahasiswa::create($validated);
    
    return response()->json([
        'message' => 'Data berhasil disimpan',
        'data' => $mahasiswa
    ], 201);
});

Route::get('/status', function () {
    return response()->json([
        'status' => 'ok',
        'app' => config('app.name'),
        'env' => app()->environment(),
    ]);
});
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index() {
        $mahasiswas = Mahasiswa::all(); 
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    /**
     * Show the form for creating a new resource.
     */
  public function create()
{
    // HARUS mengembalikan view 'mahasiswa.create'
    return view('mahasiswa.create'); 
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Data
        // Pastikan NIM, Nama, dan Fakultas diisi, dan NIM harus unik.
        $request->validate([
            'nim' => 'required|string|max:20|unique:mahasiswas,nim',
            'nama' => 'required|string|max:255',
            'fakultas' => 'required|string|max:100',
        ]);
        
        // 2. Penyimpanan Data ke Database
        // Menggunakan Mass Assignment. Pastikan $fillable di Model Mahasiswa sudah disetel.
        Mahasiswa::create($request->only('nim', 'nama', 'fakultas'));
        
        // 3. Redirect ke halaman index dengan pesan sukses
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa)
    {
        // Mengirim objek $mahasiswa yang ditemukan ke view 'mahasiswa.edit'
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        // 1. Validasi Input
        $request->validate([
            // Memastikan NIM unik, kecuali NIM milik Mahasiswa yang sedang diedit ($mahasiswa->id)
            'nim' => 'required|string|max:20|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required|string|max:255',
            'fakultas' => 'required|string|max:100',
        ]);

        // 2. Update Data
        $mahasiswa->update($request->only('nim', 'nama', 'fakultas'));

        // 3. Redirect ke halaman index
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        // Menghapus objek Mahasiswa
        $mahasiswa->delete();

        // Redirect kembali ke halaman index
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}

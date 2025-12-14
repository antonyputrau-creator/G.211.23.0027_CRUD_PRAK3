@extends('layouts.master')

@section('title', 'Edit Mahasiswa')

@section('content')
    <h2>Edit Data Mahasiswa: {{ $mahasiswa->nama }}</h2>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary mb-3">Kembali ke Daftar</a>
    
    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
        @csrf 
        @method('PUT') 
        
        <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            {{-- Menggunakan operator ?? untuk menampilkan old() jika ada error --}}
            <input type="text" class="form-control @error('nim') is-invalid @enderror" id="nim" name="nim" value="{{ old('nim') ?? $mahasiswa->nim }}" required>
            @error('nim')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') ?? $mahasiswa->nama }}" required>
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="fakultas" class="form-label">Fakultas</label>
            <input type="text" class="form-control @error('fakultas') is-invalid @enderror" id="fakultas" name="fakultas" value="{{ old('fakultas') ?? $mahasiswa->fakultas }}" required>
            @error('fakultas')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <button type="submit" class="btn btn-primary">Update Data</button>
    </form>
@endsection
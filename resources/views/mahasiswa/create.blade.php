@extends('layouts.master')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <h2>Tambah Mahasiswa Baru</h2>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary mb-3">Kembali ke Daftar</a>
    
    <form action="{{ route('mahasiswa.store') }}" method="POST">
        @csrf 
        
        <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="text" class="form-control @error('nim') is-invalid @enderror" id="nim" name="nim" value="{{ old('nim') }}" required>
            @error('nim')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
            @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="mb-3">
            <label for="fakultas" class="form-label">Fakultas</label>
            <input type="text" class="form-control @error('fakultas') is-invalid @enderror" id="fakultas" name="fakultas" value="{{ old('fakultas') }}" required>
            @error('fakultas')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        
        <button type="submit" class="btn btn-success">Simpan Data</button>
    </form>
@endsection
@extends('layouts.master')

@section('title', 'Data Mahasiswa')

@section('content')
    <div class="row">
        <div class="col-12">
            <h2>Daftar Mahasiswa</h2>
            
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <a href="{{ url('mahasiswa/create') }}" class="btn btn-primary mb-3">Tambah Mahasiswa Baru</a>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Fakultas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mahasiswas as $index => $mhs)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $mhs->nim }}</td>
                                <td>{{ $mhs->nama }}</td>
                                <td>{{ $mhs->fakultas }}</td>
                                <td>
                                    <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    
                                    {{-- Form Hapus --}}
                                    <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data {{ $mhs->nama }}?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        @if ($mahasiswas->isEmpty())
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada data mahasiswa yang tersimpan.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
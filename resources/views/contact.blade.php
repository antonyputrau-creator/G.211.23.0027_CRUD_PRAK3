@extends('layouts.master')

@section('title', 'Hubungi Kami')

@section('content')
    <h2>Hubungi Kami</h2>
    <p>Kami senang mendengar dari Anda! Silakan kirimkan pertanyaan atau saran Anda melalui formulir di bawah ini.</p>

    <div class="row">
        <div class="col-md-6">
            <form action="#" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" required>
                </div>
                <div class="mb-3">
                    <label for="pesan" class="form-label">Pesan</label>
                    <textarea class="form-control" id="pesan" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Kirim Pesan</button>
            </form>
        </div>
        <div class="col-md-6 text-center">
            {{-- Tambahkan Gambar Kontak Relevan --}}
            <img src="https://picsum.photos/600/400?random=4" class="img-fluid rounded shadow-sm mt-4 mt-md-0" alt="Kontak Kami">
        </div>
    </div>
@endsection
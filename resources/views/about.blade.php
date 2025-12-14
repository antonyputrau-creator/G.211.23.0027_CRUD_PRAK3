@extends('layouts.master')

@section('title', 'Tentang Kami')

@section('content')
    <h2>Tentang Kami</h2>
    <p class="fs-5">Kami adalah tim pengembang yang bersemangat dalam mempelajari Framework Laravel. Proyek ini adalah bagian dari modul praktikum untuk menguasai Template Engine Blade.</p>
    
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="https://picsum.photos/400/300?random=1" class="card-img-top" alt="Tim 1">
                <div class="card-body">
                    <h5 class="card-title">Visi</h5>
                    <p class="card-text">Menjadi pengembang web profesional yang menguasai teknologi terkini.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="https://picsum.photos/400/300?random=2" class="card-img-top" alt="Tim 2">
                <div class="card-body">
                    <h5 class="card-title">Misi</h5>
                    <p class="card-text">Menerapkan praktik terbaik dalam pengembangan aplikasi berbasis Laravel.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <img src="https://picsum.photos/400/300?random=3" class="card-img-top" alt="Tim 3">
                <div class="card-body">
                    <h5 class="card-title">Nilai Inti</h5>
                    <p class="card-text">Inovasi, Kolaborasi, dan Kualitas Kode yang tinggi.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
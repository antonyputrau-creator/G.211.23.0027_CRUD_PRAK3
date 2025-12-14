@extends('layouts.master')

@section('title', 'Beranda Utama')

@section('content')
    <div class="jumbotron text-center bg-light p-5 rounded mb-4">
        <h1 class="display-4">Selamat Datang di Website Kami</h1>
        <p class="lead">Mengimplementasikan Blade Template Engine di Laravel.</p>
        <hr class="my-4">
        <a class="btn btn-primary btn-lg" href="{{ url('/mahasiswa') }}" role="button">
            Kelola Data Mahasiswa (CRUD)
        </a>
    </div>

    <div class="row">
        <div class="col-lg-6 mb-4">
            <h3>Konsep Blade</h3>
            <p>
                Blade adalah template engine yang mempermudah pengembangan frontend dengan konsep pewarisan (inheritance)
                dan direktif yang sederhana.
            </p>
            <p>Kami menggunakan:</p>

            <ul>
                <li><code>@@extends('layouts.master')</code>: Untuk menggunakan layout utama.</li>
                <li><code>@@section('content')</code>: Untuk mengisi konten ke dalam layout utama.</li>
            </ul>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="text-center">
                <img src="https://picsum.photos/id/1/500/300"
                     class="img-fluid rounded shadow"
                     alt="Ilustrasi Laravel">
            </div>
        </div>
    </div>
@endsection

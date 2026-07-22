@extends('layouts.app')

@section('title', 'Home - TextPost')

@section('content')

<!-- KOTAK DALAM: Area teks -->
<div class="text-center mx-auto mt-4" style="max-width: 800px;">
    <h1 class="fw-bold mb-3">Selamat Datang! <i class="fa-solid fa-heart text-danger"></i></h1>
    
    <p class="fs-5 text-muted">Selamat datang di TextPost!<br>Jangan lupa untuk menulis catatanmu di sini!</p>
    
    <a href="{{ route('posts.index') }}" class="btn btn-primary mt-4 px-4 py-2 fw-bold rounded-pill">
        <i class="fa-solid fa-list me-2"></i> Lihat Daftar Post
    </a>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="text-center mt-20">
    <h1 class="text-4xl font-bold mb-8">Selamat Datang di Sistem Presensi</h1>

    <a href="/attendances"
       class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg text-lg font-semibold hover:bg-blue-700 transition">
        Lihat Presensi
    </a>
</div>
@endsection

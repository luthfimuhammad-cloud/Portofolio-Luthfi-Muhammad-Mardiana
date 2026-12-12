@extends('layout.main')
@section('title', 'Home - Portofolio Luthfi')
@section('content')
    <div class="hero-banner">
        <img src="{{ asset('test.jpeg') }}" alt="Foto Luthfi Muhammad Mardiana" class="profile-img">
        <h2 style="border-bottom: none; text-align: center;">Selamat Datang di Portofolio Saya</h2>
        <p>
            Halo! Saya Luthfi Muhammad Mardiana, mahasiswa Teknik Informatika yang sedang belajar membuat portofolio
            pemrograman web melalui coding.
        </p>
    </div>
    <h2>Data Diri</h2>
    <p>
        <strong>Nama:</strong> Luthfi Muhammad Mardiana <br>
        <strong>Jurusan:</strong> Teknik Informatika <br>
        <strong>Kampus:</strong> Universitas Paramadina
    </p>
    <p style="background-color: #e2e8f0; padding: 12px; border-left: 5px solid rgb(48, 0, 190); border-radius: 4px; margin-top: 15px;">
        Silahkan jelajahi menu <strong>Tentang Saya</strong> untuk melihat kemampuan dan riwayat pendidikan, atau gunakan menu <strong>Kontak</strong> untuk mengirimkan pesan,
        caranya Pencet yang di atas, Home, Tentang saya, Hobi, dan Kontak.
    </p>
@endsection

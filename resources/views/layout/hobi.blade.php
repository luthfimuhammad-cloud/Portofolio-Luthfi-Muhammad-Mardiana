@extends('layout.main')
@section('title', 'Hobi - Portofolio Luthfi')
@section('content')
    <h2>Hoby Saya:</h2>
    <div class="hobi-layout">
        <div class="hobi-teks">
            <p>Ada beberapa hoby yang saya sukai:</p>
            <ul class="skill-list">
                <li>Hoby Pertama: Modifikasi Motor</li>
                <li>Hoby Kedua: Bermain Game Online</li>
                <li>Hoby Ketiga: Badminton</li>
            </ul>
        </div>
        <div class="hobi-fotos">
            <img src="{{ asset('fotomotor.jpeg') }}" alt="Ninja Fi Old" class="hobi-foto">
            <img src="{{ asset('WhatsApp Image 2026-11-03 at 08.22.40.jpeg') }}" alt="Game Roblox CDID" class="hobi-foto">
        </div>
    </div>
@endsection

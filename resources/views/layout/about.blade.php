@extends('layout.main')
@section('title', 'Tentang Saya - Portofolio Luthfi')
@section('content')
    <h2>Tentang Saya</h2>
    <p><strong>Nama:</strong> {{ $biodata->nama }}</p>
    <p><strong>NIM:</strong> {{ $biodata->nim }}</p>
    <p><strong>Jurusan:</strong> {{ $biodata->jurusan }}</p>
    <p><strong>Tentang Saya:</strong> {{ $biodata->tentang_saya }}</p>

    <h2>Kemampuan</h2>
    <ul class="skill-list">
        <li>HTML (Web Sederhana)</li>
        <li>CSS (Styling)</li>
        <li>Database</li>
    </ul>
    <h2>Riwayat Pendidikan</h2>
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Tingkat</th>
                <th style="width: 45%;">Institusi</th>
                <th style="width: 35%;">Tahun</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1.</td>
                <td>SMPIT</td>
                <td>SMPIT Al-Fikri</td>
                <td>2019-2022</td>
            </tr>
            <tr>
                <td>2.</td>
                <td>SMA</td>
                <td>SMA 1 Cikarang Selatan</td>
                <td>2022-2025</td>
            </tr>
            <tr>
                <td>3.</td>
                <td>Mahasiswa</td>
                <td>Universitas Paramadina</td>
                <td>2025-Sekarang</td>
            </tr>
        </tbody>
    </table>
@endsection

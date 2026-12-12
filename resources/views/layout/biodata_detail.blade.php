@extends('layout.main')
@section('title', 'Detail Biodata - ' . $biodata->nama)
@section('content')
    <h2>Detail Biodata</h2>

    <table>
        <tr>
            <th style="width: 180px;">Nama Lengkap</th>
            <td>{{ $biodata->nama }}</td>
        </tr>
        <tr>
            <th>NIM</th>
            <td>{{ $biodata->nim }}</td>
        </tr>
        <tr>
            <th>Jurusan</th>
            <td>{{ $biodata->jurusan }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>{{ $biodata->category?->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tentang Saya</th>
            <td>{{ $biodata->tentang_saya }}</td>
        </tr>
    </table>

    <div style="margin-top: 15px;">
        <a href="{{ route('biodata_function') }}">&larr; Kembali ke Daftar Biodata</a>
    </div>
@endsection

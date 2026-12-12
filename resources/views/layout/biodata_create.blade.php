@extends('layout.main')
@section('title', 'Tambah Biodata')
@section('content')
    <h2>Tambah Biodata Baru</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('biodata.store') }}">
        @csrf
        <div style="margin-bottom: 10px;">
            <label>Nama Lengkap:</label><br>
            <input type="text" name="nama" value="{{ old('nama') }}" required style="width: 100%; padding: 6px;">
        </div>

        <div style="margin-bottom: 10px;">
            <label>NIM:</label><br>
            <input type="text" name="nim" value="{{ old('nim') }}" required style="width: 100%; padding: 6px;">
        </div>

        <div style="margin-bottom: 10px;">
            <label>Jurusan:</label><br>
            <input type="text" name="jurusan" value="{{ old('jurusan') }}" required style="width: 100%; padding: 6px;">
        </div>

        <div style="margin-bottom: 10px;">
            <label>Status:</label><br>
            <select name="category_id" style="width: 100%; padding: 6px;">
                <option value="">-- Pilih Status --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label>Tentang Saya:</label><br>
            <textarea name="tentang_saya" rows="4" required style="width: 100%; padding: 6px;">{{ old('tentang_saya') }}</textarea>
        </div>

        <button type="submit">Simpan Data</button>
        <a href="{{ route('biodata_function') }}" style="margin-left: 10px;">Batal</a>
    </form>
@endsection

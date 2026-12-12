@extends('layout.main')
@section('title', 'Biodata - Portofolio Luthfi')
@section('content')
    <h2>Daftar Biodata</h2>

    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 15px; border-radius: 5px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="margin-bottom: 15px; display: flex; gap: 10px; align-items: center;">
        <a href="{{ route('biodata.create') }}" style="display: inline-block; padding: 8px 14px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px;">
            + Tambah Biodata
        </a>

        @if($biodata->isNotEmpty())
            <form method="POST" action="{{ route('biodata.destroyAll') }}" onsubmit="return confirm('Yakin ingin menghapus SEMUA data biodata?');" style="margin: 0;">
                @csrf
                @method('DELETE')
                <button type="submit" style="padding: 8px 14px; background-color: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer;">
                    Hapus Semua
                </button>
            </form>
        @endif
    </div>

    <form method="GET" action="{{ route('biodata_function') }}" style="margin-bottom: 15px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama...">
        <select name="category">
            <option value="">Semua Status</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Cari</button>
    </form>

    @if($biodata->isEmpty())
        <p>Belum ada data biodata tersedia.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIM</th>
                    <th>Jurusan</th>
                    <th>Status</th>
                    <th>Tentang Saya</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($biodata as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}.</td>
                    <td>
                        <a href="{{ route('biodata.show', $item) }}">{{ $item->nama }}</a>
                    </td>
                    <td>{{ $item->nim }}</td>
                    <td>{{ $item->jurusan }}</td>
                    <td>{{ $item->category?->name ?? '-' }}</td>
                    <td>{{ $item->tentang_saya }}</td>
                    <td>
                        <a href="{{ route('biodata.edit', $item) }}">Edit</a>
                        |
                        <form method="POST" action="{{ route('biodata.destroy', $item) }}" onsubmit="return confirm('Yakin ingin menghapus data {{ $item->nama }}?');" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background: none; border: none; color: #dc3545; cursor: pointer; padding: 0; text-decoration: underline;">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection

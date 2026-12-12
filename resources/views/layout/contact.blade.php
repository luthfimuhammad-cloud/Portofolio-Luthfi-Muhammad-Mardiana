@extends('layout.main')
@section('title', 'Kontak - Portofolio Luthfi')
@section('content')
    <h2>Informasi Kontak</h2>
    <p>
        <strong>Email:</strong>
        <a href="mailto:luthfi.luthfimm@gmail.com">luthfi.luthfimm@gmail.com</a>
        <br>
        <strong>WhatsApp:</strong> 0851-5834-8343
    </p>
    <h2>Form Kontak</h2>
    <form action="#" method="post">
        @csrf
        <div class="form-group">
            <label for="nama">Nama:</label>
            <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
        </div>
        <div class="form-group">
            <label for="pesan">Pesan:</label>
            <textarea id="pesan" name="pesan" placeholder="Tuliskan pesan Anda di sini..." required></textarea>
        </div>
        <button type="submit">Kirim</button>
    </form>
@endsection

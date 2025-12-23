@extends('layout')

@section('content')
<h2>Tambah Data Alkohol</h2>

<form method="POST" action="/alkohol">
@csrf
<input name="nama_alkohol" class="form-control mb-2" placeholder="Nama Alkohol">
<input name="jenis" class="form-control mb-2" placeholder="Jenis (Beer, Wine, dll)">
<input name="kadar" class="form-control mb-2" placeholder="Kadar Alkohol (%)">
<input name="stok" class="form-control mb-2" placeholder="Stok">
<button class="btn btn-success">Simpan</button>
</form>
@endsection

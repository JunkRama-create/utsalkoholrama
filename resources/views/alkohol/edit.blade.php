@extends('layout')

@section('content')
<h2>Edit Data Alkohol</h2>

<form method="POST" action="/alkohol/{{ $item['id'] }}">
@csrf
<input name="nama_alkohol" class="form-control mb-2" value="{{ $item['nama_alkohol'] }}">
<input name="jenis" class="form-control mb-2" value="{{ $item['jenis'] }}">
<input name="kadar" class="form-control mb-2" value="{{ $item['kadar'] }}">
<input name="stok" class="form-control mb-2" value="{{ $item['stok'] }}">
<button class="btn btn-success">Update</button>
</form>
@endsection

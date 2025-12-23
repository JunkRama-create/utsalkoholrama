@extends('layout')

@section('title', 'Data Alkohol')

@section('content')
<h3 class="mb-3">📋 Data Jenis Alkohol</h3>

<a href="/alkohol/create" class="btn btn-primary mb-3">
    + Tambah Data
</a>

<table class="table table-bordered table-striped text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama Alkohol</th>
            <th>Jenis</th>
            <th>Kadar (%)</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $d['nama_alkohol'] }}</td>
            <td>{{ $d['jenis'] }}</td>
            <td>{{ $d['kadar'] }}</td>
            <td>{{ $d['stok'] }}</td>
            <td>
                <a href="/alkohol/{{ $d['id'] }}/edit" class="btn btn-warning btn-sm">Edit</a>
                <a href="/alkohol/{{ $d['id'] }}/delete"
                   onclick="return confirm('Yakin hapus data?')"
                   class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection

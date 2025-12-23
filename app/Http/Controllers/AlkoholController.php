<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlkoholController extends Controller
{
    private $file = 'alkohol.json';

    // TAMPIL DATA
    public function index()
    {
        $data = json_decode(Storage::get($this->file), true) ?? [];
        return view('alkohol.index', compact('data'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('alkohol.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $data = json_decode(Storage::get($this->file), true) ?? [];

        $data[] = [
            'id' => time(),
            'nama_alkohol' => $request->nama_alkohol,
            'jenis' => $request->jenis,
            'kadar' => $request->kadar,
            'stok' => $request->stok,
        ];

        Storage::put($this->file, json_encode($data, JSON_PRETTY_PRINT));
        return redirect('/alkohol');
    }

    // FORM EDIT
    public function edit($id)
    {
        $data = json_decode(Storage::get($this->file), true) ?? [];
        $item = collect($data)->firstWhere('id', $id);

        return view('alkohol.edit', compact('item'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $data = json_decode(Storage::get($this->file), true) ?? [];

        foreach ($data as &$item) {
            if ($item['id'] == $id) {
                $item['nama_alkohol'] = $request->nama_alkohol;
                $item['jenis'] = $request->jenis;
                $item['kadar'] = $request->kadar;
                $item['stok'] = $request->stok;
            }
        }

        Storage::put($this->file, json_encode($data, JSON_PRETTY_PRINT));
        return redirect('/alkohol');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $data = json_decode(Storage::get($this->file), true) ?? [];
        $data = array_filter($data, fn($item) => $item['id'] != $id);

        Storage::put($this->file, json_encode(array_values($data), JSON_PRETTY_PRINT));
        return redirect('/alkohol');
    }
}

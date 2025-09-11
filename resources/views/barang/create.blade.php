@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4"> Tambah Barang</h1>

    <form action="{{ route('barang.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block mb-1 font-medium">Kode Barang</label>
            <input type="text" name="kode_barang" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block mb-1 font-medium">Nama Barang</label>
            <input type="text" name="nama_barang" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block mb-1 font-medium">Stok</label>
            <input type="number" name="stok" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block mb-1 font-medium">Harga Jual</label>
            <input type="number" step="0.01" name="harga_jual" class="w-full border rounded px-3 py-2" required>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
    </form>
@endsection
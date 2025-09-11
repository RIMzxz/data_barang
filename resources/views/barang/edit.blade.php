@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4"> Edit Barang</h1>

    <form action="{{ route('barang.update', $barang->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-1 font-medium">Kode Barang</label>
            <input type="text" name="kode_barang" value="{{ $barang->kode_barang }}" class="w-full border rounded px-3 py-2"
                required>
        </div>
        <div>
            <label class="block mb-1 font-medium">Nama Barang</label>
            <input type="text" name="nama_barang" value="{{ $barang->nama_barang }}" class="w-full border rounded px-3 py-2"
                required>
        </div>
        <div>
            <label class="block mb-1 font-medium">Stok</label>
            <input type="number" name="stok" value="{{ $barang->stok }}" class="w-full border rounded px-3 py-2" required>
        </div>
        <div>
            <label class="block mb-1 font-medium">Harga Jual</label>
            <input type="number" step="0.01" name="harga_jual" value="{{ $barang->harga_jual }}"
                class="w-full border rounded px-3 py-2" required>
        </div>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Update</button>
    </form>
@endsection
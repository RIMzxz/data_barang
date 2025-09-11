<!DOCTYPE html>
<html>

<head>
    <title>Data Barang</title>
</head>

<body>
    <h1>Daftar Barang</h1>
    <a href="{{ route('barang.create') }}">Tambah Barang</a>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        @foreach ($barangs as $barang)
            <tr>
                <td>{{ $barang->id }}</td>
                <td>{{ $barang->kode_barang }}</td>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->stok }}</td>
                <td>{{ $barang->harga_jual }}</td>
                <td>
                    <a href="{{ route('barang.edit', $barang->id) }}">Edit</a> |
                    <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus barang ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</body>

</html>
<h2 style="text-align:center;">Tambah Buku</h2>

<form action="/buku" method="POST" style="margin-bottom:30px; text-align:center;">
    @csrf

    <input type="text" name="judul" placeholder="Judul" style="margin:5px; padding:8px; width:200px;">
    <input type="text" name="penulis" placeholder="Penulis" style="margin:5px; padding:8px; width:200px;">
    <input type="number" name="harga" placeholder="Harga" style="margin:5px; padding:8px; width:200px;">
    
    <button type="submit" style="padding:8px 15px;">Simpan</button>
</form>

<h2 style="text-align:center;">Data Buku</h2>

<table border="1" cellpadding="10" style="width:100%; border-collapse:collapse; text-align:center;">
    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Penulis</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $i => $b)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $b->judul }}</td>
        <td>{{ $b->penulis }}</td>
        <td>{{ $b->harga }}</td>
        <td>
            <a href="/buku/{{ $b->id }}/edit">
                <button>Edit</button>
            </a>

            <form action="/buku/{{ $b->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button>Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>
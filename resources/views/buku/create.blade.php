<h2>Tambah Buku</h2>

<form action="/buku" method="POST">
    @csrf
    <input type="text" name="judul" placeholder="Judul"><br>
    <input type="text" name="penulis" placeholder="Penulis"><br>
    <input type="number" name="harga" placeholder="Harga"><br>
    <button type="submit">Simpan</button>
</form>
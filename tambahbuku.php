<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
</head>
<body>

<h2>Tambah Buku Baru</h2>

<form action="prosesbuku.php" method="POST">

    <label>Kode Buku</label><br>
    <input type="text" name="kode_buku"><br><br>

    <label>Judul Buku</label><br>
    <input type="text" name="judul"><br><br>

    <label>Pengarang</label><br>
    <input type="text" name="pengarang"><br><br>

    <label>Tahun Terbit</label><br>
    <input type="text" name="tahun_terbit"><br><br>

    <label>Jumlah Stok</label><br>
    <input type="text" name="jumlah_stok"><br><br>

    <button type="submit" name="simpan">Simpan Buku</button>

    <a href="buku.php">Batal</a>

</form>

</body>
</html>
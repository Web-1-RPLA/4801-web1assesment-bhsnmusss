<!DOCTYPE html>
<html>
<head>
    <title>Tambah Peminjaman</title>
</head>
<body>

<h2>Tambah Peminjaman</h2>

<form action="prosespeminjaman.php" method="POST">

    <label>Anggota</label><br>
    <input type="text" name="kode_buku><br><br>

    <label>Pengarang</label><br>
    <input type="text" name="pengarang"><br><br>

    <label>Buku</label><br>
    <input type="text" name="tahun_terbit"><br><br>

    <label>Tanggal Pinjam</label><br>
    <input type="text" name="jumlah_stok"><br><br>

    <button type="submit" name="simpan">Simpan Peminjaman</button>

    <a href="peminjaman.php">Batal</a>

</form>

</body>
</html>
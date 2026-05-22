<!DOCTYPE html>
<html>
<head>
    <title>Tambah Anggota</title>
</head>
<body>

<h2>Tambah Anggota Baru</h2>

<form action="prosesanggota.php" method="POST">

    <label>Nama Lengkap</label><br>
    <input type="text" name="nama"><br><br>

    <label>NIM / NIP</label><br>
    <input type="text" name="nim_nip"><br><br>

    <label>Jurusan / Prodi</label><br>
    <input type="text" name="jurusan_prodi"><br><br>

    <label>No Telepon</label><br>
    <input type="text" name="no_telepon"><br><br>

    <button type="submit" name="simpan">Simpan Data</button>

    <a href="anggota.php">Batal</a>

</form>

</body>
</html>
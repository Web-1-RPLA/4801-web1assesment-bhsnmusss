<?php
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM anggota WHERE id='$id'");

$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>
</head>
<body>

<h2>Edit Anggota</h2>

<form action="proseseditanggota.php" method="POST">

    <input type="hidden" name="id"
           value="<?php echo $data['id']; ?>">

    <label>Nama</label><br>
    <input type="text" name="nama"
           value="<?php echo $data['nama']; ?>">
    <br><br>

    <label>NIM/NIP</label><br>
    <input type="text" name="nim"
           value="<?php echo $data['nim_nip']; ?>">
    <br><br>

    <label>Jurusan/Prodi</label><br>
    <input type="text" name="jurusan"
           value="<?php echo $data['jurusan_prodi']; ?>">
    <br><br>

    <label>No Telepon</label><br>
    <input type="text" name="no_telp"
           value="<?php echo $data['no_telepon']; ?>">
    <br><br>

    <button type="submit" name="update">
        Update
    </button>

    <a href="anggota.php">Batal</a>

</form>

</body>
</html>
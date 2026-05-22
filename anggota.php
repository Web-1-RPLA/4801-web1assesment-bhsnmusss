<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM anggota");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Anggota</title>
</head>
<body>

<a href="index.php">Home</a>

<h2>Data Anggota</h2>

<a href="tambahanggota.php">Tambah Anggota</a>

<br><br>

<?php
if(mysqli_num_rows($query) > 0){
?>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIM/NIP</th>
        <th>Jurusan/Prodi</th>
        <th>No Telepon</th>
        <th>Aksi</th>
    </tr>

    <?php while($data = mysqli_fetch_array($query)){ ?>
    <tr>
        <td><?php echo $data['id']; ?></td>
        <td><?php echo $data['nama']; ?></td>
        <td><?php echo $data['nim_nip']; ?></td>
        <td><?php echo $data['jurusan_prodi']; ?></td>
        <td><?php echo $data['no_telepon']; ?></td>
        <td>
        <a href="editanggota.php?id=<?php echo $data['id']; ?>">
        Edit
        </a>

        <a href="hapusanggota.php?id=<?php echo $data['id']; ?>"
        onclick="return confirm('Yakin ingin menghapus?')">
        Hapus
        </a>
        </td>
    </tr>
    <?php } ?>

</table>

<?php
}else{
    echo "Belum ada data anggota.";
}
?>

</body>
</html>




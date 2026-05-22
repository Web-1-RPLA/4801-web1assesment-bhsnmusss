<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM peminjaman");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Peminjaman</title>
</head>
<body>

<a href="index.php">Home</a>

<h2>Data Peminjaman</h2>

<a href="tambahpeminjaman.php">Tambah Peminjaman</a>

<br><br>

<?php
if(mysqli_num_rows($query) > 0){
?>

<table border="1" cellpadding="10">
    <tr>
        <th>id</th>
        <th>nama</th>
        <th>nim_nip</th>
        <th>jurusan_prodi</th>
        <th>no_telepon</th>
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
    echo "Belum ada data peminjaman.";
}
?>

</body>
</html>


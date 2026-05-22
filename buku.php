<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Buku</title>
</head>
<body>

<a href="index.php">Home</a>

<h2>Data Buku</h2>

<a href="tambahbuku.php">Tambah Buku</a>

<br><br>

<?php if(mysqli_num_rows($query) > 0){ ?>

<table border="1" cellpadding="10">

<tr>
    <th>id</th>
    <th>kode_buku</th>
    <th>judul</th>
    <th>pengarang</th>
    <th>tahun_terbit</th>
    <th>jumlah_stok</th>
</tr>

<?php while($data = mysqli_fetch_array($query)){ ?>

<tr>
    <td><?php echo $data['id']; ?></td>
    <td><?php echo $data['kode_buku']; ?></td>
    <td><?php echo $data['judul']; ?></td>
    <td><?php echo $data['pengarang']; ?></td>
    <td><?php echo $data['tahun_terbit']; ?></td>
    <td><?php echo $data['jumlah_stok']; ?></td>

    
</tr>

<?php } ?>

</table>

<?php } else { ?>

Belum ada data buku.

<?php } ?>

</body>
</html>
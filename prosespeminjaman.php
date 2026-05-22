<?php
include 'koneksi.php';

if(isset($_POST['update'])){

    $id = $_POST['id'];
    $id_anggota = $_POST['id_anggota'];
    $id_buku = $_POST['id_buku'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    $status = $_POST['status'];

    $update = mysqli_query($conn,
        "UPDATE peminjaman
        SET
        id_anggota='$id_anggota',
        nim='$id_anggota',
        jurusan='$id_buku',
        no_telp='$tanggal_kembali'
        WHERE id='$id'"
    );

    if($update){
        header("Location: peminjaman.php");
    }else{
        echo "Data gagal diupdate";
    }
}
?>
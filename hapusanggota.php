<?php
include 'koneksi.php';

$id = $_GET['id'];

$hapus = mysqli_query($conn,
    "DELETE FROM anggota WHERE id='$id'"
);

if($hapus){
    header("Location: anggota.php");
    
}else{
    echo "Data gagal dihapus";
}
?>
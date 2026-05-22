<?php
include 'koneksi.php';

if(isset($_POST['update'])){

    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $nim = $_POST['nim_nip'];
    $jurusan = $_POST['jurusan_prodi'];
    $no_telp = $_POST['no_telepon'];

    $update = mysqli_query($conn,
        "UPDATE anggota
        SET
        nama='$nama',
        nim='$nim_nip',
        jurusan='$jurusan_prodi',
        no_telp='$no_telepon'
        WHERE id='$id'"
    );

    if($update){
        header("Location: anggota.php");
    }else{
        echo "Data gagal diupdate";
    }
}
?>
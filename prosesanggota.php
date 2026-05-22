<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $nim_nip = $_POST['nim_nip'];
    $jurusan_prodi = $_POST['jurusan_prodi'];
    $no_telepon = $_POST['no_telepon'];

    $insert = mysqli_query($conn,
        "INSERT INTO anggota(nama, nim_nip, jurusan_prodi, no_telepon)
        VALUES('$nama','$nim_nip','$jurusan_prodi','$no_telepon')"
    );

    if($insert){
        header("Location: anggota.php");
    }else{
        echo "Gagal menambahkan data";
    }
}
?>
<?php
include 'koneksi.php';

if(isset($_POST['simpan'])){

    $kode_buku = $_POST['kode_buku'];
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $jumlah_stok = $_POST['jumlah_stok'];

    $insert = mysqli_query($conn,
        "INSERT INTO buku(kode_buku, judul, pengarang, tahun_terbit, jumlah_stok)
        VALUES('$kode_buku','$judul','$pengarang','$tahun_terbit','$jumlah_stok')"
    );

    if($insert){
        header("Location: buku.php");
    }else{
        echo "Gagal menambahkan data";
    }
}
?>
<?php
    include '../koneksi.php';

    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $hp = $_POST['hp'];
    $alamat = $_POST['alamat'];

    $update = mysqli_query($koneksi,"update pelanggan set pelanggan_nama='$nama', pelanggan_hp='$hp',pelanggan_alamat='$alamat' where pelanggan_id='$id'");

    if (!$update) {
        die("Query gagal : " . mysqli_error($koneksi));
    }

    echo "<script type='text/javascript'>alert('data berhasil diubah'); window.location.href='pelanggan.php';</script>";
?>

<?php
    include '../koneksi.php';

    $id = $_POST['id'];
    $berat = $_POST['berat'];
    $tgl = $_POST['tgl_selesai'];

    $h = mysqli_query($koneksi, "SELECT harga_perkilo FROM harga");
    $harga_per_kilo = mysqli_fetch_assoc($h);
    
    $harga = $berat * $harga_per_kilo['harga_perkilo'];
    $update = mysqli_query($koneksi, "UPDATE transaksi set transaksi_harga='$harga', transaksi_berat='$berat', transaksi_tgl_selesai='$tgl' WHERE transaksi_id='$id'");

    if (!$update){
        die("Query gagal : " . mysqli_error($koneksi));
    }

    echo "<script type='text/javascript'>alert('data berhasil diubah'); window.location.href='transaksi.php';</script>";
?>
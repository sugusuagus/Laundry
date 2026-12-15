<?php
    include '../koneksi.php';

    $id = $_POST['id'];
    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $hak_akses = $_POST['hak_akses'];

    $update = mysqli_query($koneksi,"update admin set username='$username', password='$password', hak_akses='$hak_akses' where id='$id'");

    if (!$update) {
        die("Query gagal : " . mysqli_error($koneksi));
    }

    echo "<script type='text/javascript'>alert('data berhasil diubah'); window.location.href='sub_users.php';</script>";
?>

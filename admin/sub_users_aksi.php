<?php
    include '../koneksi.php';

    $username = $_POST['username'];
    $password = md5($_POST['password']);
    $hak_akses = $_POST['hak_akses'];

    mysqli_query($koneksi,"insert into admin values('','$username','$password', '$hak_akses')");

    echo "<script type='text/javascript'>alert('Data ditambah'); window.location.href='sub_users.php';</script>";
?>
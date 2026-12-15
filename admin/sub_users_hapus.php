<?php
include '../koneksi.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $hapus = mysqli_query($koneksi, "delete from admin where id='$id'");

    if (!$hapus) {
        die("Query gagal : " . mysqli_error($koneksi));
    }
}

echo "<script type='text/javascript'>alert('Data berhasil dihapus'); window.location.href='sub_users.php';</script>";
exit;
?>

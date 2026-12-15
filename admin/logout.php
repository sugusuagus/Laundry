<?php
// Mengaktifkan agar data session bisa dihapus
session_start();
// Menghapus semua data session (proses logout)
session_destroy();
// Mengalihkan user kembali ke halaman login dengan pesan logout
header("location:../index.php?pesan=logout");
// Menghancurkan script setelah redirect 
exit;
?>
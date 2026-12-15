<?php
    // Membuat koneksi ke database MySQL (host, username, password, nama database)
    $koneksi = mysqli_connect("localhost","root","","laundry");
    // Mengecek apakah koneksi ke database gagal
    if (mysqli_connect_errno()) {
        // Menampilkan pesan error jika koneksi gagal
        echo "Koneksi Database Gagal:" . mysqli_connect_errno();
    }
?>   
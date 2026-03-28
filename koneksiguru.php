<?php
    $hostname="localhost";
    $username="root";
    $password2="";
    $database="data_guru";

    $koneksi=mysqli_connect ($hostname, $username,$password2, $database);
    
    if($koneksiguru){
        echo "koneksi database berhasil";
    }
    else{
        die("koneksi ke database gagal").mysqli_connect_error();
    }
?>
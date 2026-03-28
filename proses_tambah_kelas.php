<?php
if($_POST){
    $nama_kelas=$_POST['nama_kelas'];
    $kelompok=$_POST['kelompok'];
    $angkatan=$_POST['angkatan'];
    if(empty($nama_kelas)){
        echo "<script>alert('nama kelas tidak boleh kosong');location.href='tambah_kelas.php';</script>";
    }elseif(empty($angkatan)){
        echo "<script>alert('angkatan tidak boleh kosong');location.href='tambah_kelas.php';</script>";
    }elseif(empty($kelompok)){
        echo "<script>alert('kelompok tidak boleh kosong');location.href='tambah_kelas.php';</script>";
    }else{
        include "koneksi.php";
        $insert=mysqli_query($koneksi,"insert into kelas(nama_kelas, angkatan, kelompok) value ('".$nama_kelas."','".$angkatan."','".$kelompok."')");
        if($insert){
            echo"<script>alert('sukses menabahkan kelas');location.href='tambah_kelas.php';</script>";
        }else{
            echo"<script>alert('gagal menabahkan kelas');location.href='tambah_kelas.php';</script>";           
        }
    }
}
?>
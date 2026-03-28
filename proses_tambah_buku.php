<?php
if($_POST){
    $id_buku=$_POST['id_buku'];
    $nama_buku=$_POST['nama_buku'];
    $pengarang=$_POST['pengarang'];
    $deskripsi=$_POST['deskripsi'];
    
    if(empty($id_buku)){
        echo "<script>alert('id buku tidak boleh kosong');location.href='tambah_buku.php';</script>";

    } elseif(empty($nama_buku)){
        echo "<script>alert('nama buku tidak boleh kosong');location.href='tambah_buku.php';</script>";
    } elseif(empty($pengarang)){
        echo "<script>alert('pengarang tidak boleh kosong');location.href='tambah_buku.php';</script>";
    } elseif(empty($deskripsi)){
        echo "<script>alert('deskripsi tidak boleh kosong');location.href='tambah_buku.php';</script>";
    } else {
        include "koneksi.php";
        $insert=mysqli_query($koneksi,"insert into siswa (id_buku, nama_buku, pengarang, deskripsi) value ('".$id_buku."','".$nama_buku."','".$pengarang."','".$deskripsi."'')") or die(mysqli_error($koneksi));
        if($insert){
            echo "<script>alert('Sukses menambahkan siswa');location.href='tambah_buku.php';</script>";
        } else {
            echo "<script>alert('Gagal menambahkan siswa');location.href='tambah_buku.php';</script>";
        }
    }
}
?>

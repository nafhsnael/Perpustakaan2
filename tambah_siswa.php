<?php 
session_start();
    if($_SESSION['status_login']!=true){
        header('location: login.php');
    }
?>    
<!DOCTYPE html>
<html>
    <head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
        <title></title>
    </head>
    <body>
        <h3>Tambah Siswa</h3>
        <form action="proses_tambah_siswa.php" method="post">
            nama siswa :
            <input type="text" name="nama_siswa" value="" class="form-control">
            Tanggal Lahir : 
            <input type="date" name="tanggal_lahir" value="" class="form-control">
            Gender : 
        <select name="gender" class="form-control">
            <option></option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select>
        Alamat : 
        <textarea name="alamat" class="form-control" rows="4"></textarea>
        Kelas :
        <select name="id_kelas" class="form-control">
            <option></option>
<?php 
    include"koneksi.php";
    $qry_kelas=mysqli_query($koneksi, "select * from kelas");
    while($data_kelas=mysqli_fetch_array($qry_kelas)){
        echo '<option value="'.$data_kelas['id_kelas'].'">'.$data_kelas['nama_kelas'].'</option>';    
    }
?>
    </select>
    username : 
    <input type="text" name="username" value="" class="from-control">
    password :
    <input type="password" name="password" value="" class="from-control">
    <input type="submit" name="simpan" value="Tambah Siswa" class="btn btn-primary"><br>
    </form>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</body>
</html>
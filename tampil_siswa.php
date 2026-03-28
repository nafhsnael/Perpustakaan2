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
        <h3>Tampil Siswa</h3>
        <table class="table table-hover table-striped">
        <thead>
            <tr>
            <th>NO</th><th>NAMA SISWA</th><th>TANGGAL LAHIR</th>
            <th>ALAMAT</th><th>GENDER</th>
            <th>USERNAME</th><th>KELAS</th><th>AKSI</th>
            </tr>
        </thead>
        <tbody>
<?php 
        include "koneksi.php";
        $qry_siswa=mysqli_query($koneksi,"select * from siswa join kelas on kelas.id_kelas=siswa.id_kelas");
        $no=0;
        while($data_siswa=mysqli_fetch_array($qry_siswa)){
        $no++;?>
        <tr>
        <td><?=$no?></td><td><?=$data_siswa['nama_siswa']?></td> <td><?=$data_siswa['tanggal_lahir']?></td> <td><?=$data_siswa['alamat']?></td><td><?=$data_siswa['gender']?></td> <td><?=$data_siswa['username']?></td> 
        <td><?=$data_siswa['nama_kelas']?></td> 
        <td><a href="ubah_siswa.php?id_siswa=<?=$data_siswa['id_siswa']?>" class="btn btn-success">Ubah</a> | <a href="hapus.php?id_siswa=<?=$data_siswa['id_siswa']?>" onclick="return confirm('Apakah anda yakin menghapus data ini?')" class="btn btn-danger">Hapus</a></td>
        </tr>
<?php 
        }
        
?>
    <a href="tambah_siswa.php" class="btn btn-primary">Tambah siswa</a>
    </body>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</body>
</html>

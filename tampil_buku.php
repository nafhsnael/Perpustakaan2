<!DOCTYPE html>
<html>
    <head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
        <title></title>
    </head>
    <body>
        <h3>Tampil Buku</h3>
        <table class="table table-hover table-striped">
        <thead>
            <tr>
            <th>NO</th><th>NAMA BUKU</th><th>PENGARANG</th>
            <th>DESKRIPSI</th><th>FOTO</th><th>AKSI</th>
            </tr>
        </thead>
        <tbody>
<?php 
        include "koneksi.php";
        $qry_buku=mysqli_query($koneksi,"select * from buku join siswa on siswa.id_siswa=buku.id_siswa");
        $no=0;
        while($data_siswa=mysqli_fetch_array($qry_buku)){
        $no++;?>
        <tr>
        <td><?=$no?></td><td><?=$data_buku['nama_buku']?></td> <td><?=$data_buku['pengarang']?></td> <td><?=$data_buku['deskripsi']?></td><td><?=$data_buku['foto']?></td>
        <td><a href="ubah_buku.php?id_buku=<?=$data_buku['id_buku']?>" class="btn btn-success">Ubah</a> | <a href="hapus_item.php?id_buku=<?=$data_buku['id_buku']?>" onclick="return confirm('Apakah anda yakin menghapus data ini?')" class="btn btn-danger">Hapus</a></td>
        </tr>
<?php 
        }
        
?>
<a href="tambah_buku.php" class="btn btn-primary">Tambah Buku</a>
    </body>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</body>
</html>

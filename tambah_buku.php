<!DOCTYPE html>
<html>
    <head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
        <title></title>
    </head>
    <body>
        <h3>Tambah Buku</h3>
        <form action="proses_tambah_buku.php" method="post">
            nama buku :
            <input type="text" name="nama_buku" value="" class="form-control">
            pengarang : 
            <input type="text" name="pengarang" value="" class="form-control">
            deskripsi : 
            <input type="text" name="deskripsi" value="" class="form-control">
            foto:
            <select name="id_kelas" class="form-control">
            <option></option>
<?php 
    include"koneksi.php";
    $qry_buku=mysqli_query($koneksi, "select * from siswa");
    while($data_buku=mysqli_fetch_array($qry_siswa)){
        echo '<option value="'.$data_siswa['id_siswa'].'">'.$data_siswa['nama_siswa'].'</option>';    
    }
?>
    </select>
    <input type="submit" name="simpan" value="Tambah Siswa" class="btn btn-primary"><br>
    </form>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</body>
</html>
<?php
include 'koneksi.php';
if(isset($_POST['submit'])){
    $code     = $_POST['code'];
    $nama     = $_POST['nama'];
    $alamat   = $_POST['alamat'];
    $jurusan = $_POST['jurusan'];
    $insert = mysqli_query($koneksi, "INSERT INTO gurus (code, nama, alamat, jurusan) VALUES ('$code', '$nama', '$alamat','$jurusan')");

    if($insert){
        header("Location: readd.php");
    }
}
?> 
<form method="POST">
    Code: <input type="text" name="code" required><br>
    Nama: <input type="text" name="nama" required><br>
    Alamat: <input type="text" name="alamat"><br>
    Jurusan: <input type="text" name="jurusan"><br>
    <button type="submit" name="submit">Simpan</button>
</form>
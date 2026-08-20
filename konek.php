<?php
// 1.sertakan file koneksi yang tadi dibuat
include "permana.php";

// 2.tulis perintah SQL 
$sql = "SELECT *FROM GURUS";
$hasil = mysqli_query($koneksi, $sql);

// 3.cek apakah ada datanya
if (mysqli_num_rows($hasil) > 0) {
echo "<table border='1'> 
       <tr> 
           <th>code</th> 
           <th>nama</th>
           <th>alamat</th>
           <th>jurusan</th>
        </tr>";
        
 //4. looping untuk menampilkan baris data
 while($row = mysqli_fetch_assoc($hasil)) {
   echo "<tr>
            <td>" . $row['code'] . "</td>
            <td>" . $row['nama'] . "</td>
            <td>" . $row['alamat'] . "</td>
            <td>" . $row['jurusan'] . "</td>
         </tr>";
 }
 echo "</table";
 }  else {
   echo "data tidak ditemukan.";
 }
 
 //5. tutup koneksi
 mysqli_close($koneksi);
 ?>
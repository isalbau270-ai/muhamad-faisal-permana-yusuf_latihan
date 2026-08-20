<?php
$aksi = $_GET['aksi'];
$nilai = $_POST['nilai'];
$kelas = $_POST['kelas'];
$namasiswa = $_POST['namasiswa'];


switch ($kelas) {
    case "X";
    $namakelas = "Kelas X";
    break;
    case "XI";
    $namakelas = "Kelas XI";
    break;
    case "XII";
    $namakelas = "Kelas XII";
    break;
    default;
    $namakelas = "Kelasnya pilih dong kak";

}

if($aksi = "switch"){
    if($nilai >= 80){
        $grade = "A";
    } elseif($nilai >= 70 && $nilai < 80){
        $grade = "B";
    } elseif($nilai >= 60){
        $grade = "C";
    } elseif($nilai >= 50 && $nilai < 60){
        $grade = "D";
    }
      else{
        $grade = "E";
    }
}else{
    $grade = "gradenya ga diisi";
}
?>
<h2>Tabel data siswa</h2>
<table border="1">
    <thead>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Nilai</th>
    </tr>
    <tr>
      <td>1</td>
        <td><?php echo $namasiswa; ?></td>
        <td><?php echo $namakelas; ?></td>
        <td><?php echo $grade; ?></td>
    </tr>
</tbody>
</table>

</body>
</html>
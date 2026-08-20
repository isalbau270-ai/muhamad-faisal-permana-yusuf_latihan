<?php
$angka = [[
           "a" => "10,11,12,13,14,15,16,17,18"
          ],
          [ 
           "b" => "20,21,22,23,24,25"
          ],
          [
           "c" => "30,31,32,33,34,35"
          ],
];
 $i = 0;
while($i < count($angka)){
  echo $angka[$i]['a']."<br>";
  echo $angka[$i]['b']."<br>";
  echo $angka[$i]['c']."<br>";
  $i++;
}
?>
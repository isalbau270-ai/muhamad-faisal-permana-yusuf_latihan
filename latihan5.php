<?

$hari = "selasa";

switch ($hari){
 case 'senin':
    echo "hari " . $hari . "<br>";
    echo " seragam : Putih abu";
    break;
    
 case ($hari == 'selasa' || $hari == 'kamis'):
    echo "Hari " . $hari . "<br>";
    echo "Seragam Jurusan";
    break;
    
 case 'rabu':
   echo "Hari " . $hari . "<br>";
   echo "Seragam : Almet";
   break;
   
 case 'jumat':
   echo "Hari " . $hari . "<br>";
   echo "Seragam Pramuka";
   break;
   
 default:
   echo "Hari " . $hari . "<br>";
   echo "Hari Libur, silahkan pake baju yang kamu suka";
   break;
   
   
}
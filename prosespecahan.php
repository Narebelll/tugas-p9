<?php
$uang = $_POST['uang'];

$pec100 = intval($uang/100000);
$sisa = $uang%100000;

$pec50 = intval($sisa/50000);
$sisa = $sisa%50000;

$pec20 = intval($sisa/20000);
$sisa = $sisa%20000;

$pec5 = intval($sisa/5000);
$sisa = $sisa%5000;

$pec100r = intval($sisa/100);
$sisa = $sisa%100;

$pec50r = intval($sisa/50);

echo "Jumlah Uang : Rp.".number_format($uang,0,",",".")."<br><br>";

echo "Rp.100000 = $pec100 lembar<br>";
echo "Rp.50000 = $pec50 lembar<br>";
echo "Rp.20000 = $pec20 lembar<br>";
echo "Rp.5000 = $pec5 lembar<br>";
echo "Rp.100 = $pec100r keping<br>";
echo "Rp.50 = $pec50r keping<br>";
?>

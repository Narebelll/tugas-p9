<?php
$saldoAwal = $_POST['saldoAwal'];
$bunga = $_POST['bunga'];
$bulan = $_POST['bulan'];

$saldoAkhir = $saldoAwal + ($saldoAwal * ($bunga/100) * $bulan);

echo "Saldo awal : Rp.".number_format($saldoAwal,0,",",".")."<br>";
echo "Bunga / bulan : $bunga % <br>";
echo "Lama menabung : $bulan bulan <br><br>";

echo "<b>Saldo Akhir : Rp.".number_format($saldoAkhir,0,",",".")."</b>";
?>

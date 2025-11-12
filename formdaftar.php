<!DOCTYPE html>
<html>
<head>
    <title>Form Pendaftaran Mahasiswa Baru</title>
</head>
<body>

<h2>Form Pendaftaran Mahasiswa Baru Universitas X</h2>

<form action="prosesdaftar.php" method="get">

<table>

<tr>
    <td>Nama Lengkap</td><td>:</td>
    <td><input type="text" name="nama" size="30"></td>
</tr>

<tr>
    <td>Tempat Lahir</td><td>:</td>
    <td><input type="text" name="tempat" size="30"></td>
</tr>

<tr>
    <td>Tanggal Lahir</td><td>:</td>
    <td>
        <select name="tgl">
            <?php for($i=1;$i<=31;$i++){ echo "<option>$i</option>"; } ?>
        </select>

        <select name="bln">
            <?php for($i=1;$i<=12;$i++){ echo "<option>$i</option>"; } ?>
        </select>

        <select name="thn">
            <?php for($i=1980;$i<=2005;$i++){ echo "<option>$i</option>"; } ?>
        </select>
    </td>
</tr>

<tr>
    <td>Alamat Rumah</td><td>:</td>
    <td><textarea name="alamat" rows="5" cols="30"></textarea></td>
</tr>

<tr>
    <td>Jenis Kelamin</td><td>:</td>
    <td>
        <input type="radio" name="jk" value="Pria"> Pria
        <input type="radio" name="jk" value="Wanita"> Wanita
    </td>
</tr>

<tr>
    <td>Asal Sekolah</td><td>:</td>
    <td><input type="text" name="sekolah" size="30"></td>
</tr>

<tr>
    <td>Nilai UAN</td><td>:</td>
    <td><input type="text" name="nilai" size="10"></td>
</tr>

<tr>
    <td colspan="3" align="center">
        <input type="submit" value="Submit">
        <input type="reset" value="Reset">
    </td>
</tr>

</table>

</form>

</body>
</html>

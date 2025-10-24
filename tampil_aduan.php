<?php require_once('Connections/koneksi_pengaduan.php'); ?>
<?php
if (!function_exists("GetSQLValueString")) {
function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{
  if (PHP_VERSION < 6) {
    $theValue = get_magic_quotes_gpc() ? stripslashes($theValue) : $theValue;
  }

  $theValue = function_exists("mysql_real_escape_string") ? mysql_real_escape_string($theValue) : mysql_escape_string($theValue);

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? doubleval($theValue) : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}
}

mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_Rpengaduan = "SELECT * FROM pengaduan";
$Rpengaduan = mysql_query($query_Rpengaduan, $koneksi_pengaduan) or die(mysql_error());
$row_Rpengaduan = mysql_fetch_assoc($Rpengaduan);
$totalRows_Rpengaduan = mysql_num_rows($Rpengaduan);

$colname_user_login = "-1";
if (isset($_GET['id_petugas'])) {
  $colname_user_login = $_GET['id_petugas'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_user_login = sprintf("SELECT * FROM petugas WHERE id_petugas = %s", GetSQLValueString($colname_user_login, "int"));
$user_login = mysql_query($query_user_login, $koneksi_pengaduan) or die(mysql_error());
$row_user_login = mysql_fetch_assoc($user_login);
$totalRows_user_login = mysql_num_rows($user_login);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<h2>Tampil Data Pengaduan</h2>
<p>
  <a href="cetak_laporan_aduan.php?id_petugas=<?php echo $row_user_login['id_petugas']; ?>" target="_top"><input type="submit" name="Tambah aduan" id="Tambah aduan" value="Cetak Laporan" /></a>
</p>
<table width="935" border="1">
  <tr>
    <td width="178">ID_Pengaduan</td>
    <td width="181">Tanggal_Pengaduan</td>
    <td width="112">NIK</td>
    <td width="159">Isi_Laporan</td>
    <td width="100">Foto</td>
    <td width="128">Status</td>
    <td colspan="2">Aksi</td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo $row_Rpengaduan['id_pengaduan']; ?></td>
      <td><?php echo $row_Rpengaduan['tgl_pengaduan']; ?></td>
      <td><?php echo $row_Rpengaduan['nik']; ?></td>
      <td><?php echo $row_Rpengaduan['isi_laporan']; ?></td>
      <td><img src="gambar dan foto/<?php echo $row_Rpengaduan['foto']; ?>" width="100" height="100" /></td>
      <td><?php echo $row_Rpengaduan['status']; ?></td>
      <td width="31"><a href="detail_aduan_petugas.php?id_pengaduan=<?php echo $row_Rpengaduan['id_pengaduan']; ?>">Detail</a></td>
      <td width="31"><a href="verval_aduan.php?id_pengaduan=<?php echo $row_Rpengaduan['id_pengaduan']; ?>">Verval</a></td>
    </tr>
    <?php } while ($row_Rpengaduan = mysql_fetch_assoc($Rpengaduan)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($Rpengaduan);

mysql_free_result($user_login);
?>

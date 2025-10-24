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
$query_laporan = "SELECT pengaduan .*, tanggapan.tanggapan FROM pengaduan LEFT JOIN tanggapan ON pengaduan.id_pengaduan=tanggapan.id_pengaduan";
$laporan = mysql_query($query_laporan, $koneksi_pengaduan) or die(mysql_error());
$row_laporan = mysql_fetch_assoc($laporan);
$totalRows_laporan = mysql_num_rows($laporan);

$colname_userlogin = "-1";
if (isset($_GET['id_petugas'])) {
  $colname_userlogin = $_GET['id_petugas'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_userlogin = sprintf("SELECT * FROM petugas WHERE id_petugas = %s", GetSQLValueString($colname_userlogin, "int"));
$userlogin = mysql_query($query_userlogin, $koneksi_pengaduan) or die(mysql_error());
$row_userlogin = mysql_fetch_assoc($userlogin);
$totalRows_userlogin = mysql_num_rows($userlogin);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<table width="1107" border="0">
  <tr>
    <td width="96"><img src="logo COLORFUL.png" width="118" height="124" alt="logo" /></td>
    <td width="991"><h3>SMK NEGERI 5 KENDAL</h3>
    <p>Jalan Raya Bogosari Kecamatan Pageruyung Kabupaten Kendal 51361</p>
    <p>Phone : (0294) 451581 Email : smkn5kendal@yahoo.co.id Website : smknlimakendal.sch.id</p></td>
  </tr>
</table>
<p><strong>REKAP LAPORAN PENGADUAN MASYARAKAT </strong></p>
<table border="1">
  <tr>
    <td>id_pengaduan</td>
    <td>tgl_pengaduan</td>
    <td>nik</td>
    <td>isi_laporan</td>
    <td>foto</td>
    <td>status</td>
    <td>tanggapan</td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo $row_laporan['id_pengaduan']; ?></td>
      <td><?php echo $row_laporan['tgl_pengaduan']; ?></td>
      <td><?php echo $row_laporan['nik']; ?></td>
      <td><?php echo $row_laporan['isi_laporan']; ?></td>
      <td><?php echo $row_laporan['foto']; ?></td>
      <td><?php echo $row_laporan['status']; ?></td>
      <td><?php echo $row_laporan['tanggapan']; ?></td>
    </tr>
    <?php } while ($row_laporan = mysql_fetch_assoc($laporan)); ?>
</table>
<p>&nbsp;</p>
<table width="300" border="0">
  <tr>
    <td>Kendal,</td>
  </tr>
  <tr>
    <td>Petugas</td>
  </tr>
  <tr>
    <td><?php echo $row_userlogin['nama_petugas']; ?></td>
  </tr>
</table>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($laporan);

mysql_free_result($userlogin);
?>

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

$colname_aduan = "-1";
if (isset($_GET['nik'])) {
  $colname_aduan = $_GET['nik'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_aduan = sprintf("SELECT * FROM pengaduan WHERE nik = %s", GetSQLValueString($colname_aduan, "text"));
$aduan = mysql_query($query_aduan, $koneksi_pengaduan) or die(mysql_error());
$row_aduan = mysql_fetch_assoc($aduan);
$totalRows_aduan = mysql_num_rows($aduan);

$colname_userlogin = "-1";
if (isset($_GET['nik'])) {
  $colname_userlogin = $_GET['nik'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_userlogin = sprintf("SELECT * FROM masyarakat WHERE nik = %s", GetSQLValueString($colname_userlogin, "text"));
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
<p>Tampil Data Pengaduan </p>
<?php if ($totalRows_aduan == 0) { // Show if recordset empty ?>
  <p>Maaf anda belum pernah mengirimkan aduan, Silahkan klik <a href="tambah_aduan.php?nik=<?php echo $row_userlogin['nik']; ?>" target="f_masyarakat">Lapor aduan</a> untuk membuat aduan baru</p>
  <?php } // Show if recordset empty ?>
<?php if ($totalRows_aduan > 0) { // Show if recordset not empty ?>
  <table border="1">
    <tr>
      <td>ID_Pengaduan</td>
      <td>Tanggal_pengaduan</td>
      <td>NIK</td>
      <td>Isi_Laporan</td>
      <td>Foto</td>
      <td>Status</td>
      <td>Aksi</td>
    </tr>
    <?php do { ?>
      <tr>
        <td height="112"><?php echo $row_aduan['id_pengaduan']; ?></td>
        <td><?php echo $row_aduan['tgl_pengaduan']; ?></td>
        <td><?php echo $row_aduan['nik']; ?></td>
        <td><?php echo $row_aduan['isi_laporan']; ?></td>
        <td><img src="gambar dan foto/<?php echo $row_aduan['foto']; ?>" width="200" height="200" /></td>
        <td><?php echo $row_aduan['status']; ?></td>
        <td><a href="detail_aduan_mas.php?id_pengaduan=<?php echo $row_aduan['id_pengaduan']; ?>" target="f_masyarakat">Detail</a></td>
      </tr>
      <?php } while ($row_aduan = mysql_fetch_assoc($aduan)); ?>
  </table>
  <?php } // Show if recordset not empty ?>
</body>
</html>
<?php
mysql_free_result($aduan);

mysql_free_result($userlogin);
?>

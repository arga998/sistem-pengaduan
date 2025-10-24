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
if (isset($_GET['id_pengaduan'])) {
  $colname_aduan = $_GET['id_pengaduan'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_aduan = sprintf("SELECT * FROM pengaduan WHERE id_pengaduan = %s", GetSQLValueString($colname_aduan, "int"));
$aduan = mysql_query($query_aduan, $koneksi_pengaduan) or die(mysql_error());
$row_aduan = mysql_fetch_assoc($aduan);
$totalRows_aduan = mysql_num_rows($aduan);

$colname_tanggapan = "-1";
if (isset($_GET['id_tanggapan'])) {
  $colname_tanggapan = $_GET['id_tanggapan'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_tanggapan = sprintf("SELECT * FROM tanggapan WHERE id_tanggapan = %s", GetSQLValueString($colname_tanggapan, "int"));
$tanggapan = mysql_query($query_tanggapan, $koneksi_pengaduan) or die(mysql_error());
$row_tanggapan = mysql_fetch_assoc($tanggapan);
$totalRows_tanggapan = mysql_num_rows($tanggapan);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<center>
  <p><strong>Detail Laporan pengaduan
  </strong></p>
  <table width="391" border="0">
    <tr>
      <td width="108">ID Aduan</td>
      <td width="10">:</td>
      <td width="259"><?php echo $row_aduan['id_pengaduan']; ?></td>
    </tr>
    <tr>
      <td>Tanggal Aduan</td>
      <td>:</td>
      <td><?php echo $row_aduan['tgl_pengaduan']; ?></td>
    </tr>
    <tr>
      <td>Isi</td>
      <td>:</td>
      <td><?php echo $row_aduan['isi_laporan']; ?></td>
    </tr>
    <tr>
      <td>Foto</td>
      <td>:</td>
      <td><img src="gambar dan foto/<?php echo $row_aduan['foto']; ?>" width="200" height="200" /></td>
    </tr>
    <tr>
      <td>Tanggapan</td>
      <td>:</td>
      <td><?php if ($totalRows_tanggapan == 0) { // Show if recordset empty ?>
          <p>Belum ada tanggapan</p>
          <?php } // Show if recordset empty ?>
<p><?php echo $row_tanggapan['tanggapan']; ?></p>
      <p>
        <?php if ($totalRows_tanggapan > 0) { // Show if recordset not empty ?>
          Ditanggapi pada tanggal
  <?php } // Show if recordset not empty ?>
<?php echo $row_tanggapan['tgl_tanggapan']; ?></p></td>
    </tr>
    <tr>
      <td>Status</td>
      <td>:</td>
      <td><?php echo $row_aduan['status']; ?></td>
    </tr>
    <tr>
      <td><form id="form1" name="form1" method="post" action="">
        <a href="tampil_aduan_masyarakat.php">
        <button>Kembali</button>
        </a>
      </form></td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <p>&nbsp;</p>
</center>
</body>
</html>
<?php
mysql_free_result($aduan);

mysql_free_result($tanggapan);
?>

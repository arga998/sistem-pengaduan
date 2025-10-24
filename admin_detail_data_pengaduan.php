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

$colname_pengaduan = "-1";
if (isset($_GET['id_pengaduan'])) {
  $colname_pengaduan = $_GET['id_pengaduan'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_pengaduan = sprintf("SELECT * FROM pengaduan WHERE id_pengaduan = %s", GetSQLValueString($colname_pengaduan, "int"));
$pengaduan = mysql_query($query_pengaduan, $koneksi_pengaduan) or die(mysql_error());
$row_pengaduan = mysql_fetch_assoc($pengaduan);
$totalRows_pengaduan = mysql_num_rows($pengaduan);

$colname_pengaduan = "-1";
if (isset($_GET['id_pengaduan'])) {
  $colname_pengaduan = $_GET['id_pengaduan'];
}

mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);

$colname_Tanggapan = "-1";
if (isset($_GET['id_pengaduan'])) {
  $colname_Tanggapan = $_GET['id_pengaduan'];
}


$query_Tanggapan = sprintf("SELECT * FROM tanggapan WHERE id_pengaduan = %s", GetSQLValueString($colname_Tanggapan, "int"));
$Tanggapan = mysql_query($query_Tanggapan, $koneksi_pengaduan) or die(mysql_error());
$row_Tanggapan = mysql_fetch_assoc($Tanggapan);
$totalRows_Tanggapan = mysql_num_rows($Tanggapan);

$colname_user_login = "-1";
if (isset($_GET['id_petugas'])) {
  $colname_user_login = $_GET['id_petugas'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_user_login = sprintf("SELECT * FROM petugas WHERE id_petugas = %s", GetSQLValueString($colname_user_login, "int"));
$user_login = mysql_query($query_user_login, $koneksi_pengaduan) or die(mysql_error());
$row_user_login = mysql_fetch_assoc($user_login);
$totalRows_user_login = mysql_num_rows($user_login);

$colname_tanggapan = "-1";
if (isset($_GET['id_pengaduan'])) {
  $colname_tanggapan = $_GET['id_pengaduan'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_tanggapan = sprintf("SELECT * FROM tanggapan WHERE id_pengaduan = %s", GetSQLValueString($colname_tanggapan, "int"));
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
  <p><strong>Detail laporan pengaduan
  </strong></p>
  <table width="491" border="0">
    <tr>
      <td width="193">ID Pegaduan</td>
      <td width="18">:</td>
      <td width="266"><?php echo $row_pengaduan['id_pengaduan']; ?></td>
    </tr>
    <tr>
      <td>Tanggal Pengaduan</td>
      <td>:</td>
      <td><?php echo $row_pengaduan['tgl_pengaduan']; ?></td>
    </tr>
    <tr>
      <td>NIK</td>
      <td>:</td>
      <td><?php echo $row_pengaduan['nik']; ?></td>
    </tr>
    <tr>
      <td>Isi</td>
      <td>:</td>
      <td><?php echo $row_pengaduan['isi_laporan']; ?></td>
    </tr>
    <tr>
      <td>Foto</td>
      <td>:</td>
      <td><img src="gambar dan foto/<?php echo $row_pengaduan['foto']; ?>" width="100" height="100" /></td>
    </tr>
    <tr>
      <td>Tanggapan</td>
      <td>:</td>
      <td><?php if ($totalRows_Tanggapan == 0) { // Show if recordset empty ?>
        <p>Belum ada tanggapan <a href="admin_tambah_tanggapan.php?id_petugas=<?php echo $row_user_login['id_petugas']; ?>&id_pengaduan=<?php echo $row_pengaduan['id_pengaduan']; ?>" target="f_admin">Beri Tanggapan</a></p>
<?php } // Show if recordset empty ?>
        <p>&nbsp;</p>
        <?php if ($totalRows_Tanggapan > 0) { // Show if recordset not empty ?>
  <p>
    <?php if ($totalRows_Tanggapan > 0) { // Show if recordset not empty ?>
      <?php echo $row_Tanggapan['tanggapan']; ?>Ditanggapi pada tanggal
      <?php } // Show if recordset not empty ?>
    <?php echo $row_Tanggapan['tgl_tanggapan']; ?><a href="admin_update_tanggapan.php?id_tanggapan=<?php echo $row_Tanggapan['id_tanggapan']; ?>&amp;id_petugas=<?php echo $row_user_login['id_petugas']; ?>">Update Tanggapan</a></p>
  <?php } // Show if recordset not empty ?>      </td>
    </tr>
    <tr>
      <td>Status</td>
      <td>:</td>
      <td><?php echo $row_pengaduan['status']; ?></td>
    </tr>
    <tr>
      <td><form id="form1" name="form1" method="post" action="">
        <a href="admin_tampil_data_pengaduan.php">
        <button>Kembali</button>
        </a>        </a>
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
mysql_free_result($pengaduan);

mysql_free_result($Tanggapan);

mysql_free_result($user_login);

mysql_free_result($tanggapan);
?>

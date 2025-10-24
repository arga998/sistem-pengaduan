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
$query_masyarakat = "SELECT * FROM masyarakat";
$masyarakat = mysql_query($query_masyarakat, $koneksi_pengaduan) or die(mysql_error());
$row_masyarakat = mysql_fetch_assoc($masyarakat);
$totalRows_masyarakat = mysql_num_rows($masyarakat);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<h2>Tampilkan Data Masyarakat</h2>
<table border="1">
  <tr>
    <td>NIK</td>
    <td>Nama</td>
    <td>Username</td>
    <td>Password</td>
    <td>Telepon</td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo $row_masyarakat['nik']; ?></td>
      <td><?php echo $row_masyarakat['nama']; ?></td>
      <td><?php echo $row_masyarakat['username']; ?></td>
      <td><?php echo $row_masyarakat['password']; ?></td>
      <td><?php echo $row_masyarakat['telp']; ?></td>
    </tr>
    <?php } while ($row_masyarakat = mysql_fetch_assoc($masyarakat)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($masyarakat);
?>

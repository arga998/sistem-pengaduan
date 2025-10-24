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

$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO tanggapan (id_tanggapan, id_pengaduan, tgl_tanggapan, tanggapan, id_petugas) VALUES (%s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['id_tanggapan'], "int"),
                       GetSQLValueString($_POST['id_pengaduan'], "int"),
                       GetSQLValueString($_POST['tgl_tanggapan'], "date"),
                       GetSQLValueString($_POST['tanggapan'], "text"),
                       GetSQLValueString($_POST['id_petugas'], "int"));

  mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
  $Result1 = mysql_query($insertSQL, $koneksi_pengaduan) or die(mysql_error());

  $insertGoTo = "tampil_aduan.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}

$colname_user_login = "-1";
if (isset($_GET['id_petugas'])) {
  $colname_user_login = $_GET['id_petugas'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_user_login = sprintf("SELECT * FROM petugas WHERE id_petugas = %s", GetSQLValueString($colname_user_login, "int"));
$user_login = mysql_query($query_user_login, $koneksi_pengaduan) or die(mysql_error());
$row_user_login = mysql_fetch_assoc($user_login);
$totalRows_user_login = mysql_num_rows($user_login);

$colname_pengaduan = "-1";
if (isset($_GET['id_pengaduan'])) {
  $colname_pengaduan = $_GET['id_pengaduan'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_pengaduan = sprintf("SELECT * FROM pengaduan WHERE id_pengaduan = %s", GetSQLValueString($colname_pengaduan, "int"));
$pengaduan = mysql_query($query_pengaduan, $koneksi_pengaduan) or die(mysql_error());
$row_pengaduan = mysql_fetch_assoc($pengaduan);
$totalRows_pengaduan = mysql_num_rows($pengaduan);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<p><strong>Tambah Tanggapan</strong></p>
<form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
  <table align="center">
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">Id_pengaduan:</td>
      <td><input name="id_pengaduan" type="text" value="<?php echo $row_pengaduan['id_pengaduan']; ?>" size="32" readonly="readonly" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">Tgl_tanggapan:</td>
      <td><input type="text" name="tgl_tanggapan" value="" size="32" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right" valign="top">Tanggapan:</td>
      <td><textarea name="tanggapan" cols="50" rows="5"></textarea></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">Id_petugas:</td>
      <td><input name="id_petugas" type="text" value="<?php echo $row_user_login['id_petugas']; ?>" size="32" readonly="readonly" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">&nbsp;</td>
      <td><input type="submit" value="Insert record" /></td>
    </tr>
  </table>
  <input type="hidden" name="id_tanggapan" value="" />
  <input type="hidden" name="MM_insert" value="form1" />
</form>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($user_login);

mysql_free_result($pengaduan);
?>

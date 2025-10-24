<?php require_once('Connections/koneksi_pengaduan.php'); ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}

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

/* ================== PROSES INSERT ================== */
$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_insert"])) && ($_POST["MM_insert"] == "form1")) {
  $insertSQL = sprintf("INSERT INTO tanggapan (id_pengaduan, tgl_tanggapan, tanggapan, id_petugas) VALUES (%s, %s, %s, %s)",
                       GetSQLValueString($_POST['id_pengaduan'], "int"),
                       GetSQLValueString($_POST['tgl_tanggapan'], "date"),
                       GetSQLValueString($_POST['tanggapan'], "text"),
                       GetSQLValueString($_POST['id_petugas'], "int"));

  mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
  $Result1 = mysql_query($insertSQL, $koneksi_pengaduan) or die(mysql_error());

  header("Location: tampil_aduan.php");
  exit;
}

/* ================== AMBIL DATA PENGADUAN ================== */
$colname_pengaduan = "-1";
if (isset($_GET['id_pengaduan'])) {
  $colname_pengaduan = $_GET['id_pengaduan'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_pengaduan = sprintf("SELECT * FROM pengaduan WHERE id_pengaduan = %s", GetSQLValueString($colname_pengaduan, "int"));
$pengaduan = mysql_query($query_pengaduan, $koneksi_pengaduan) or die(mysql_error());
$row_pengaduan = mysql_fetch_assoc($pengaduan);

/* ================== AMBIL DATA PETUGAS LOGIN ================== */
$colname_user_login = "-1";
if (isset($_SESSION['MM_Username'])) {
  $colname_user_login = $_SESSION['MM_Username'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_user_login = sprintf("SELECT * FROM petugas WHERE username = %s", GetSQLValueString($colname_user_login, "text"));
$user_login = mysql_query($query_user_login, $koneksi_pengaduan) or die(mysql_error());
$row_user_login = mysql_fetch_assoc($user_login);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Tambah Tanggapan</title>
</head>

<body>
<center>
  <h3>TAMBAH TANGGAPAN</h3>
  <form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
    <table align="center" border="0" cellpadding="5">
      <tr valign="baseline">
        <td align="right">ID Pengaduan:</td>
        <td><input type="text" name="id_pengaduan" value="<?php echo $row_pengaduan['id_pengaduan']; ?>" readonly="readonly" /></td>
      </tr>
      <tr valign="baseline">
        <td align="right">Tanggal Tanggapan:</td>
        <td><input type="date" name="tgl_tanggapan" required /></td>
      </tr>
      <tr valign="baseline">
        <td align="right" valign="top">Isi Tanggapan:</td>
        <td><textarea name="tanggapan" cols="50" rows="5" required></textarea></td>
      </tr>
      <tr valign="baseline">
        <td align="right">ID Petugas:</td>
        <td><input type="text" name="id_petugas" value="<?php echo $row_user_login['id_petugas']; ?>" readonly="readonly" /></td>
      </tr>
      <tr valign="baseline">
        <td></td>
        <td><input type="submit" value="Kirim Tanggapan" /></td>
      </tr>
    </table>
    <input type="hidden" name="MM_insert" value="form1" />
  </form>
</center>
</body>
</html>
<?php
mysql_free_result($pengaduan);
mysql_free_result($user_login);
?>
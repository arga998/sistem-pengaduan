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

/* ================= UPDATE TANGGAPAN ================== */
$editFormAction = $_SERVER['PHP_SELF'];
if (isset($_SERVER['QUERY_STRING'])) {
  $editFormAction .= "?" . htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE tanggapan SET id_pengaduan=%s, tgl_tanggapan=%s, tanggapan=%s, id_petugas=%s WHERE id_tanggapan=%s",
                       GetSQLValueString($_POST['id_pengaduan'], "int"),
                       GetSQLValueString($_POST['tgl_tanggapan'], "date"),
                       GetSQLValueString($_POST['tanggapan'], "text"),
                       GetSQLValueString($_POST['id_petugas'], "int"),
                       GetSQLValueString($_POST['id_tanggapan'], "int"));

  mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
  $Result1 = mysql_query($updateSQL, $koneksi_pengaduan) or die(mysql_error());

  header("Location: admin_tampil_data_pengaduan.php");

  exit;
}

/* ================= AMBIL DATA TANGGAPAN ================== */
$colname_tanggapan = "-1";
if (isset($_GET['id_tanggapan'])) {
  $colname_tanggapan = $_GET['id_tanggapan'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_tanggapan = sprintf("SELECT * FROM tanggapan WHERE id_tanggapan = %s", GetSQLValueString($colname_tanggapan, "int"));
$tanggapan = mysql_query($query_tanggapan, $koneksi_pengaduan) or die(mysql_error());
$row_tanggapan = mysql_fetch_assoc($tanggapan);

/* ================= AMBIL DATA PETUGAS LOGIN ================== */
$colname_Ruserlogin = "-1";
if (isset($_SESSION['MM_Username'])) {
  $colname_Ruserlogin = $_SESSION['MM_Username'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_Ruserlogin = sprintf("SELECT * FROM petugas WHERE username = %s", GetSQLValueString($colname_Ruserlogin, "text"));
$Ruserlogin = mysql_query($query_Ruserlogin, $koneksi_pengaduan) or die(mysql_error());
$row_Ruserlogin = mysql_fetch_assoc($Ruserlogin);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
  <table align="center">
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">Id_pengaduan:</td>
      <td><input type="text" name="id_pengaduan" value="<?php echo htmlentities($row_tanggapan['id_pengaduan'], ENT_COMPAT, 'utf-8'); ?>" size="32" readonly="readonly" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">Tgl_tanggapan:</td>
      <td><input type="date" name="tgl_tanggapan" value="<?php echo htmlentities($row_tanggapan['tgl_tanggapan'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right" valign="top">Tanggapan:</td>
      <td><textarea name="tanggapan" cols="50" rows="5"><?php echo htmlentities($row_tanggapan['tanggapan'], ENT_COMPAT, 'utf-8'); ?></textarea></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">Id_petugas:</td>
      <td><input type="text" name="id_petugas" value="<?php echo $row_Ruserlogin['id_petugas']; ?>" size="32" readonly="readonly" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">&nbsp;</td>
      <td><input type="submit" value="Update record" /></td>
    </tr>
  </table>
  <input type="hidden" name="MM_update" value="form1" />
  <input type="hidden" name="id_tanggapan" value="<?php echo $row_tanggapan['id_tanggapan']; ?>" />
</form>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($tanggapan);

mysql_free_result($Ruserlogin);
?>

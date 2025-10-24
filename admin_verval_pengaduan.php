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

if ((isset($_POST["MM_update"])) && ($_POST["MM_update"] == "form1")) {
  $updateSQL = sprintf("UPDATE pengaduan SET tgl_pengaduan=%s, nik=%s, isi_laporan=%s, foto=%s, status=%s WHERE id_pengaduan=%s",
                       GetSQLValueString($_POST['tgl_pengaduan'], "date"),
                       GetSQLValueString($_POST['nik'], "text"),
                       GetSQLValueString($_POST['isi_laporan'], "text"),
                       GetSQLValueString($_POST['foto'], "text"),
                       GetSQLValueString($_POST['status'], "text"),
                       GetSQLValueString($_POST['id_pengaduan'], "int"));

  mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
  $Result1 = mysql_query($updateSQL, $koneksi_pengaduan) or die(mysql_error());

  $updateGoTo = "admin_tampil_data_pengaduan.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $updateGoTo .= (strpos($updateGoTo, '?')) ? "&" : "?";
    $updateGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $updateGoTo));
}

$colname_Rpengaduan = "-1";
if (isset($_GET['id_pengaduan'])) {
  $colname_Rpengaduan = $_GET['id_pengaduan'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_Rpengaduan = sprintf("SELECT * FROM pengaduan WHERE id_pengaduan = %s", GetSQLValueString($colname_Rpengaduan, "int"));
$Rpengaduan = mysql_query($query_Rpengaduan, $koneksi_pengaduan) or die(mysql_error());
$row_Rpengaduan = mysql_fetch_assoc($Rpengaduan);
$totalRows_Rpengaduan = mysql_num_rows($Rpengaduan);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<p>Verval Pengaduan</p>
<form action="<?php echo $editFormAction; ?>" method="post" name="form1" id="form1">
  <table align="center">
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">Id_pengaduan:</td>
      <td><?php echo $row_Rpengaduan['id_pengaduan']; ?></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">Tgl_pengaduan:</td>
      <td><input name="tgl_pengaduan" type="text" value="<?php echo htmlentities($row_Rpengaduan['tgl_pengaduan'], ENT_COMPAT, 'utf-8'); ?>" size="32" readonly="readonly" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">Nik:</td>
      <td><input name="nik" type="text" value="<?php echo htmlentities($row_Rpengaduan['nik'], ENT_COMPAT, 'utf-8'); ?>" size="32" readonly="readonly" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">Isi_laporan:</td>
      <td><input type="text" name="isi_laporan" value="<?php echo htmlentities($row_Rpengaduan['isi_laporan'], ENT_COMPAT, 'utf-8'); ?>" size="32" /></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">Status:</td>
      <td><select name="status">
        <option value="0" <?php if (!(strcmp(0, htmlentities($row_Rpengaduan['status'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>0</option>
        <option value="proses" <?php if (!(strcmp("proses", htmlentities($row_Rpengaduan['status'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>proses</option>
        <option value="selesai" <?php if (!(strcmp("selesai", htmlentities($row_Rpengaduan['status'], ENT_COMPAT, 'utf-8')))) {echo "SELECTED";} ?>>selesai</option>
      </select></td>
    </tr>
    <tr valign="baseline">
      <td nowrap="nowrap" align="right">&nbsp;</td>
      <td><input type="submit" value="Update record" /></td>
    </tr>
  </table>
  <input type="hidden" name="foto" value="<?php echo htmlentities($row_Rpengaduan['foto'], ENT_COMPAT, 'utf-8'); ?>" />
  <input type="hidden" name="MM_update" value="form1" />
  <input type="hidden" name="id_pengaduan" value="<?php echo $row_Rpengaduan['id_pengaduan']; ?>" />
</form>
<p>&nbsp;</p>
</body>
</html>
<?php
mysql_free_result($Rpengaduan);
?>

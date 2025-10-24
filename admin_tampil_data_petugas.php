<?php require_once('Connections/koneksi_pengaduan.php'); ?>
<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "admin";
$MM_donotCheckaccess = "false";

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  // For security, start by assuming the visitor is NOT authorized. 
  $isValid = False; 

  // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
  // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
  if (!empty($UserName)) { 
    // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
    // Parse the strings into arrays. 
    $arrUsers = Explode(",", $strUsers); 
    $arrGroups = Explode(",", $strGroups); 
    if (in_array($UserName, $arrUsers)) { 
      $isValid = true; 
    } 
    // Or, you may restrict access to only certain users based on their username. 
    if (in_array($UserGroup, $arrGroups)) { 
      $isValid = true; 
    } 
    if (($strUsers == "") && false) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "index_petugas.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",$MM_authorizedUsers, $_SESSION['MM_Username'], $_SESSION['MM_UserGroup'])))) {   
  $MM_qsChar = "?";
  $MM_referrer = $_SERVER['PHP_SELF'];
  if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
  if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) > 0) 
  $MM_referrer .= "?" . $_SERVER['QUERY_STRING'];
  $MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
  header("Location: ". $MM_restrictGoTo); 
  exit;
}
?>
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
$query_Rdatapetugas = "SELECT * FROM petugas";
$Rdatapetugas = mysql_query($query_Rdatapetugas, $koneksi_pengaduan) or die(mysql_error());
$row_Rdatapetugas = mysql_fetch_assoc($Rdatapetugas);
$totalRows_Rdatapetugas = mysql_num_rows($Rdatapetugas);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<p>Tampilkan Data Petugas</p>
<a href="admin_tambah_data_petugas.php" target="f_admin">
<button>
<p>Tambah Data Petugas</p>
</button>
</a>
<table border="1">
  <tr>
    <td>id_petugas</td>
    <td>nama_petugas</td>
    <td>username</td>
    <td>password</td>
    <td>telp</td>
    <td>level</td>
    <td>Aksi</td>
  </tr>
  <?php do { ?>
    <tr>
      <td><?php echo $row_Rdatapetugas['id_petugas']; ?></td>
      <td><?php echo $row_Rdatapetugas['nama_petugas']; ?></td>
      <td><?php echo $row_Rdatapetugas['username']; ?></td>
      <td><?php echo $row_Rdatapetugas['password']; ?></td>
      <td><?php echo $row_Rdatapetugas['telp']; ?></td>
      <td><?php echo $row_Rdatapetugas['level']; ?></td>
      <td><a href="admin_update_data_petugas.php?id_petugas=<?php echo $row_Rdatapetugas['id_petugas']; ?>">Edit</a> | <a href="admin_delete_data_petugas.php?id_petugas=<?php echo $row_Rdatapetugas['id_petugas']; ?>">Delete</a></td>
    </tr>
    <?php } while ($row_Rdatapetugas = mysql_fetch_assoc($Rdatapetugas)); ?>
</table>
</body>
</html>
<?php
mysql_free_result($Rdatapetugas);
?>

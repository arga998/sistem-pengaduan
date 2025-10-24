<?php require_once('Connections/koneksi_pengaduan.php'); ?>
<?php require_once('Connections/koneksi_pengaduan.php'); ?>
<?php
//initialize the session
if (!isset($_SESSION)) {
  session_start();
}

// ** Logout the current user. **
$logoutAction = $_SERVER['PHP_SELF']."?doLogout=true";
if ((isset($_SERVER['QUERY_STRING'])) && ($_SERVER['QUERY_STRING'] != "")){
  $logoutAction .="&". htmlentities($_SERVER['QUERY_STRING']);
}

if ((isset($_GET['doLogout'])) &&($_GET['doLogout']=="true")){
  //to fully log out a visitor we need to clear the session varialbles
  $_SESSION['MM_Username'] = NULL;
  $_SESSION['MM_UserGroup'] = NULL;
  $_SESSION['PrevUrl'] = NULL;
  unset($_SESSION['MM_Username']);
  unset($_SESSION['MM_UserGroup']);
  unset($_SESSION['PrevUrl']);
	
  $logoutGoTo = "index.php";
  if ($logoutGoTo) {
    header("Location: $logoutGoTo");
    exit;
  }
}
?>
<?php
if (!isset($_SESSION)) {
  session_start();
}
$MM_authorizedUsers = "petugas";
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

$MM_restrictGoTo = "login_petugas.php";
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

$colname_user_login = "-1";
if (isset($_SESSION['MM_Username'])) {
  $colname_user_login = $_SESSION['MM_Username'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_user_login = sprintf("SELECT * FROM petugas WHERE username = %s", GetSQLValueString($colname_user_login, "text"));
$user_login = mysql_query($query_user_login, $koneksi_pengaduan) or die(mysql_error());
$row_user_login = mysql_fetch_assoc($user_login);
$totalRows_user_login = mysql_num_rows($user_login);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home - Pengaduan Masyarakat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f4ec;
            background-size: cover;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .header {
            width: 100%;
            background: #ffffff;
            padding: 10px 20px;
            font-size: 26px;
            font-weight: bold;
            color: #333;
            line-height: 70px;
            text-align: left;
            border-bottom: 3px solid #e0e0e0;
            display: flex;
            align-items: center;
        }

        .header .logo {
            width: 60px;
            height: 60px;
            margin-right: 15px;
        }

        .marquee {
            width: 100%;
            background: #ffebcd;
            color: #333;
            padding: 8px 0;
            font-size: 16px;
            font-weight: bold;
        }

        .menu {
            width: 100%;
            background-color: #b22222;
            padding: 15px 0;
            margin-top: 0;
            text-align: center;
        }

        .menu a {
            margin: 0 35px;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
        }

        .menu a:hover {
            color: #ffd447;
        }

        .content {
            width: 80%;
            margin: 20px auto;
            background: #fff8f0;
            padding: 20px;
            text-align: left;
            font-size: 14px;
            min-height: 400px;
            color: #000;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .content-box {
            background-color: #fff;
            border: 1px solid #ffdab9;
            padding: 15px;
            border-radius: 5px;
        }

        .footer {
            width: 100%;
            background: #b22222;
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: 20px;
            font-size: 14px;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="logo COLORFUL.png" alt="Logo" class="logo">Layanan Aduan SMKN 5 Kendal
    </div>

    <div class="marquee">
        <marquee>Selamat Datang di Layanan Pengaduan Online SMK Negeri 5 Kendal - Sampaikan laporan Anda dengan sopan dan bijak</marquee>
    </div>

    <div class="menu">
        <a href="index_petugas.php">Home</a><a href="tampil_masyarakat.php" target="f_petugas"> Data Masyarakat </a><a href="tampil_aduan.php?id_petugas=<?php echo $row_user_login['id_petugas']; ?>" target="f_petugas">Data Pengaduan</a><a href="tampil_aduan.php" target="f_petugas"></a><a href="<?php echo $logoutAction ?>">Logout</a>
    </div>

    <div class="content">
        <h2>Selamat Datang  <?php echo $row_user_login['nama_petugas']; ?></h2>
      <div class="content-box">
        <iframe name="f_petugas" frameborder="0" width="950px" height="600px"></iframe>

        </div>
      <p>&nbsp;</p>
    </div>

    <div class="footer">
        &copy; 2025 Arga | SMK Negeri 5 Kendal
    </div>
</body>
</html>
<?php
mysql_free_result($user_login);

mysql_free_result($user_login);
?>

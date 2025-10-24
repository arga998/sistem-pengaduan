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
$query_Rlaporan = "SELECT pengaduan .*, tanggapan.tanggapan FROM pengaduan LEFT JOIN tanggapan ON pengaduan.id_pengaduan=tanggapan.id_pengaduan";
$Rlaporan = mysql_query($query_Rlaporan, $koneksi_pengaduan) or die(mysql_error());
$row_Rlaporan = mysql_fetch_assoc($Rlaporan);
$totalRows_Rlaporan = mysql_num_rows($Rlaporan);

$colname_userlogin = "-1";
if (isset($_GET['id_petugas'])) {
  $colname_userlogin = $_GET['id_petugas'];
}
mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
$query_userlogin = sprintf("SELECT * FROM petugas WHERE id_petugas = %s", GetSQLValueString($colname_userlogin, "int"));
$userlogin = mysql_query($query_userlogin, $koneksi_pengaduan) or die(mysql_error());
$row_userlogin = mysql_fetch_assoc($userlogin);
$totalRows_userlogin = mysql_num_rows($userlogin);

// Mengambil data petugas yang sedang login dari session
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pengaduan Masyarakat</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            color: #333;
        }
        .container {
            width: 100%;
            max-width: 190mm; /* A4 width minus margins */
            margin: 0 auto;
        }
        .header-table {
            width: 100%;
            border-bottom: 3px solid #000;
            margin-bottom: 20px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo {
            width: 90px;
            height: auto;
        }
        .school-info {
            text-align: center;
        }
        .school-info h1 {
            font-size: 16pt;
            margin: 0;
        }
        .school-info p {
            font-size: 10pt;
            margin: 2px 0;
        }
        .report-title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 25px;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10pt;
            table-layout: fixed; /* Key for controlling width */
        }
        .report-table th, .report-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
            word-wrap: break-word; /* Key for wrapping text */
        }
        .report-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        .signature-section {
            width: 100%;
            margin-top: 50px;
        }
        .signature-box {
            width: 300px;
            float: right;
            text-align: center;
        }
        .signature-box .date-line {
            margin-bottom: 70px;
        }
        .signature-box .name-line {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td style="width: 100px;">
                    <img src="logo COLORFUL.png" alt="Logo" class="logo" />
                </td>
                <td class="school-info">
                    <h1>PEMERINTAH KABUPATEN KENDAL</h1>
                    <h1>SMK NEGERI 5 KENDAL</h1>
                    <p>Jalan Raya Bogosari, Kecamatan Pageruyung, Kabupaten Kendal 51361</p>
                    <p>Telepon: (0294) 451581 | Email: smkn5kendal@yahoo.co.id | Website: smknlimakendal.sch.id</p>
                </td>
            </tr>
        </table>

        <!-- Judul Laporan -->
        <h2 class="report-title">LAPORAN PENGADUAN MASYARAKAT</h2>
      <p>&nbsp;</p>
      <table border="1">
        <tr>
          <td>id_pengaduan</td>
          <td>tgl_pengaduan</td>
          <td>nik</td>
          <td>isi_laporan</td>
          <td>foto</td>
          <td>status</td>
          <td>tanggapan</td>
        </tr>
        <?php do { ?>
          <tr>
            <td><?php echo $row_Rlaporan['id_pengaduan']; ?></td>
            <td><?php echo $row_Rlaporan['tgl_pengaduan']; ?></td>
            <td><?php echo $row_Rlaporan['nik']; ?></td>
            <td><?php echo $row_Rlaporan['isi_laporan']; ?></td>
            <td><?php echo $row_Rlaporan['foto']; ?></td>
            <td><?php echo $row_Rlaporan['status']; ?></td>
            <td><?php echo $row_Rlaporan['tanggapan']; ?></td>
          </tr>
          <?php } while ($row_Rlaporan = mysql_fetch_assoc($Rlaporan)); ?>
      </table>

      <!-- Tabel Laporan -->
        <p style="text-align: center; font-style: italic;">Tidak ada data laporan untuk dicetak.</p>

        <!-- Tanda Tangan -->
        <div class="signature-section">
            <div class="signature-box">
                <p class="date-line">Kendal, </p>
                <p class="name-line"><?php echo $row_userlogin['nama_petugas']; ?></p>
                <p>Petugas</p>
            </div>
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>
<?php
mysql_free_result($Rlaporan);

mysql_free_result($userlogin);
?>

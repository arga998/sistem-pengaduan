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
  $insertSQL = sprintf("INSERT INTO masyarakat (nik, nama, username, password, telp) VALUES (%s, %s, %s, %s, %s)",
                       GetSQLValueString($_POST['nik'], "text"),
                       GetSQLValueString($_POST['nama'], "text"),
                       GetSQLValueString($_POST['username'], "text"),
                       GetSQLValueString($_POST['password'], "text"),
                       GetSQLValueString($_POST['telp'], "text"));

  mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
  $Result1 = mysql_query($insertSQL, $koneksi_pengaduan) or die(mysql_error());

  $insertGoTo = "login.php";
  if (isset($_SERVER['QUERY_STRING'])) {
    $insertGoTo .= (strpos($insertGoTo, '?')) ? "&" : "?";
    $insertGoTo .= $_SERVER['QUERY_STRING'];
  }
  header(sprintf("Location: %s", $insertGoTo));
}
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
        <a href="index.php">Home</a><a href="login.php">Login</a>
    </div>

    <div class="content">
        <blockquote>
          <blockquote>
            <blockquote>
              <blockquote>
                <blockquote>
                  <blockquote>
                    <blockquote>
                      <blockquote>
                        <h2>HALAMAN REGISTRASI Pengguna Baru</h2>
                      </blockquote>
                    </blockquote>
                  </blockquote>
                </blockquote>
              </blockquote>
            </blockquote>
          </blockquote>
        </blockquote>
      <p>&nbsp;</p>
      <form method="post" name="form1" action="<?php echo $editFormAction; ?>">
        <table align="center">
          <tr valign="baseline">
            <td nowrap align="right">Nik:</td>
            <td><input type="text" name="nik" value="" size="32"></td>
          </tr>
          <tr valign="baseline">
            <td nowrap align="right">Nama:</td>
            <td><input type="text" name="nama" value="" size="32"></td>
          </tr>
          <tr valign="baseline">
            <td nowrap align="right">Username:</td>
            <td><input type="text" name="username" value="" size="32"></td>
          </tr>
          <tr valign="baseline">
            <td nowrap align="right">Password:</td>
            <td><input type="text" name="password" value="" size="32"></td>
          </tr>
          <tr valign="baseline">
            <td nowrap align="right">Telepon:</td>
            <td><input type="text" name="telp" value="" size="32"></td>
          </tr>
          <tr valign="baseline">
            <td nowrap align="right">&nbsp;</td>
            <td><input type="submit" value="Insert record"></td>
          </tr>
        </table>
        <input type="hidden" name="MM_insert" value="form1">
      </form>
      <p>&nbsp;</p>
    </div>

    <div class="footer">
        &copy; 2025 Arga | SMK Negeri 5 Kendal
    </div>
</body>
</html>

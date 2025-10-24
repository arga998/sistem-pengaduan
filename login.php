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
?>
<?php
// *** Validate request to login to this site.
if (!isset($_SESSION)) {
  session_start();
}

$loginFormAction = $_SERVER['PHP_SELF'];
if (isset($_GET['accesscheck'])) {
  $_SESSION['PrevUrl'] = $_GET['accesscheck'];
}

if (isset($_POST['user'])) {
  $loginUsername=$_POST['user'];
  $password=$_POST['pass'];
  $MM_fldUserAuthorization = "";
  $MM_redirectLoginSuccess = "index_masyarakat.php";
  $MM_redirectLoginFailed = "login.php";
  $MM_redirecttoReferrer = false;
  mysql_select_db($database_koneksi_pengaduan, $koneksi_pengaduan);
  
  $LoginRS__query=sprintf("SELECT username, password FROM masyarakat WHERE username=%s AND password=%s",
    GetSQLValueString($loginUsername, "text"), GetSQLValueString($password, "text")); 
   
  $LoginRS = mysql_query($LoginRS__query, $koneksi_pengaduan) or die(mysql_error());
  $loginFoundUser = mysql_num_rows($LoginRS);
  if ($loginFoundUser) {
     $loginStrGroup = "";
    
	if (PHP_VERSION >= 5.1) {session_regenerate_id(true);} else {session_regenerate_id();}
    //declare two session variables and assign them
    $_SESSION['MM_Username'] = $loginUsername;
    $_SESSION['MM_UserGroup'] = $loginStrGroup;	      

    if (isset($_SESSION['PrevUrl']) && false) {
      $MM_redirectLoginSuccess = $_SESSION['PrevUrl'];	
    }
    header("Location: " . $MM_redirectLoginSuccess );
  }
  else {
    header("Location: ". $MM_redirectLoginFailed );
  }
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
        <h2>Login User</h2>
  <div class="content-box">
            <form ACTION="<?php echo $loginFormAction; ?>" name="form1" method="POST">
              <table width="860" height="96" border="0">
                <tr>
                  <td>Username</td>
                  <td><label for="user"></label>
                  <input type="text" name="user" id="user"></td>
                </tr>
                <tr>
                  <td>Password</td>
                  <td><label for="pass"></label>
                  <input type="text" name="pass" id="pass"></td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td><input type="submit" name="submit" id="submit" value="LOGIN">
                  <input type="reset" name="submit2" id="submit2" value="RESET"></td>
                </tr>
              </table>
            </form>
    <p>&nbsp;</p>
        </div>
  <p>Belum punya akun? Silahkan lakukan <a href="register.php">Registrasi</a></p>
  <p>Anda sebagai petugas? Silahkan lakukan <a href="login_petugas.php">Login Petugas</a></p>
</div>

    <div class="footer">
        &copy; 2025 Arga | SMK Negeri 5 Kendal
    </div>
</body>
</html>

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
        <h2>Selamat Datang di Web Pengaduan SMKN 5 Kendal</h2>
        <div class="content-box">
            <p>Aplikasi ini memudahkan masyarakat untuk menyampaikan laporan pengaduan kepada pihak terkait secara online.  
            Silakan gunakan menu di atas untuk mengakses berbagai fitur yang tersedia.</p>
            
            <h3>Langkah-langkah Pengaduan:</h3>
            <ol>
                <li>Melakukan pendaftaran/registrasi untuk mendapatkan akun.</li>
                <li>Melakukan login akun pada halaman login.</li>
                <li>Masukkan username dan password sesuai akun yang telah didaftarkan.</li>
                <li>Klik tambah pengaduan untuk menuliskan laporan pengaduan.</li>
                <li>Klik kirim aduan untuk memproses pengaduan.</li>
                <li>Gunakan bahasa yang sopan dan tidak menyinggung pihak lain.</li>
            </ol>

            <p>
                Silahkan melakukan <a href="login.php">Login</a> untuk melakukan pengaduan masyarakat secara online.  
                Atau silahkan melakukan <a href="register.php">Registrasi</a> terlebih dahulu jika belum mempunyai akun.
            </p>
        </div>
    </div>

    <div class="footer">
        &copy; 2025 Arga | SMK Negeri 5 Kendal
    </div>
</body>
</html>

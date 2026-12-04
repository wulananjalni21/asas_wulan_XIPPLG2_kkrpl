<!DOCTYPE html>
<html>
<head>
    <title>Beranda</title>
    <style>
        body {
            background-color: #e9f5e1;
            font-family: Arial;
            margin: 0;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: white;
            width: 900px;
            margin: 20px auto;
            padding: 10px 25px;
            border-radius: 10px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
        }

        .logo img {
            width: 35px;
        }

        .menu a {
            margin-left: 20px;
            color: gray;
            text-decoration: none;
        }

        .menu a.aktif {
            color: black;
            font-weight: bold;
        }

        .isi {
            width: 900px;
            margin: auto;
        }

        .kotak {
            background-color: #d6e6dc;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .hero h1 {
            font-family: "Arial Narrow", Arial;
            font-size: 40px;
            margin-top: 0;
        }

        .hero p {
            font-family: Georgia, serif;
            width: 350px;
            margin-bottom: 25px;
        }

        .hero img {
            width: 380px;
        }

        .judul {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .judul h2 {
            font-family: "Arial Narrow", Arial;
            margin: 0;
        }

        .bulat {
            width: 22px;
            height: 22px;
            background-color: #3fbf5a;
            border-radius: 50%;
        }

        .fasilitas {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            text-align: center;
            margin-top: 20px;
        }

        .fasilitas div {
            padding: 10px;
            border-right: 2px solid #4caf50;
        }

        .fasilitas div:last-child {
            border-right: none;
        }

        .fasilitas img {
            height: 60px;
        }

        .fasilitas p {
            font-family: Georgia, serif;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="logo">
            <img src="rpl.png">
            <span>PPLG</span>
        </div>
        <div class="menu">
            <a href="index.html" class="aktif">Beranda</a>
            <a href="dataguru.html">Data Guru</a>
            <a href="tentang.html">Tentang</a>
        </div>
    </div>

    <div class="isi">

        <div class="kotak hero">
            <div>
                <h1>Jurusan PPLG</h1>
                <p>Pengembangan Perangkat Lunak Dan Gim</p>
                <p>Belajar, Berkarya, Dan Berinovasi Dibidang Teknologi Digital</p>
            </div>
            <img src="pc.png">
        </div>

        <div class="kotak">
            <div class="judul">
                <div class="bulat"></div>
                <h2>Fasilitas Jurusan</h2>
            </div>

            <div class="fasilitas">
                <div>
                    <img src="pc2.png">
                    <p>Laboratorium Komputer</p>
                </div>
                <div>
                    <img src="headset.png">
                    <p>Peralatan Gim</p>
                </div>
                <div>
                    <img src="wifi.png">
                    <p>Akses Internet Cepat</p>
                </div>
            </div>
        </div>

    </div>

</body>
</html><?php /**PATH C:\laragon\www\laravel-wulan\resources\views/dashboard.blade.php ENDPATH**/ ?>
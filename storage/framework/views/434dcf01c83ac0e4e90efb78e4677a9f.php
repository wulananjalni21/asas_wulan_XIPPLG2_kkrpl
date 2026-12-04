<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tentang</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Poppins', sans-serif; background: linear-gradient(180deg, #e9f3e3 0%, #cfe3c8 100%); min-height: 100vh; color: #111; padding: 20px; }
    .wrap { max-width: 1100px; margin: 0 auto; }

    nav { background: #fff; border-radius: 14px; padding: 12px 24px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
    .logo { display: flex; align-items: center; gap: 12px; font-size: 22px; font-weight: 500; color: #333; text-decoration: none; }
    .logo svg { width: 38px; height: 38px; }
    .menu { display: flex; gap: 28px; }
    .menu a { text-decoration: none; color: #555; font-weight: 500; font-size: 16px; }
    .menu a:hover { color: #000; }
    .menu a.active { color: #000; font-weight: 700; }

    .judul { display: flex; align-items: center; gap: 16px; margin: 28px 0 0 40px; }
    .judul i { font-size: 36px; }
    .judul h1 { font-size: 34px; font-weight: 700; }
    .sub { font-family: 'Lora', serif; font-size: 16px; margin: 4px 0 0 92px; }

    .profil { display: flex; align-items: center; gap: 40px; margin: 28px 0 0 40px; }
    .profil img { width: 250px; height: 300px; object-fit: cover; border-radius: 20px; }
    .kartu { flex: 1; background: rgba(255,255,255,.45); border-radius: 18px; padding: 28px 36px; }
    .kartu h2 { font-size: 28px; font-weight: 700; margin-bottom: 18px; }
    .data { display: flex; align-items: center; gap: 18px; font-family: 'Lora', serif; font-size: 17px; margin-bottom: 16px; }
    .data i { width: 36px; font-size: 26px; color: #777; text-align: center; }

    .deskripsi { background: rgba(255,255,255,.45); border-radius: 18px; margin: 24px 0 0 40px; padding: 20px 28px; font-family: 'Lora', serif; font-size: 17px; line-height: 1.6; }

    @media (max-width: 800px) {
      .judul, .profil, .deskripsi { margin-left: 0; }
      .sub { margin-left: 0; }
      .judul h1 { font-size: 26px; }
      .profil { flex-direction: column; }
      .profil img { width: 100%; max-width: 250px; }
      .kartu { width: 100%; padding: 20px; }
      .data { font-size: 15px; }
      .menu { gap: 16px; }
      .menu a { font-size: 14px; }
    }
  </style>
</head>
<body>
<div class="wrap">

  <nav>
    <a href="/" class="logo">
      <svg viewBox="0 0 40 40"><path d="M6 4h10v32H6z" fill="#0e8f93"/><circle cx="26" cy="15" r="11" fill="#13a89e"/></svg>
      PPLG
    </a>
    <div class="menu">
      <a href="/">Beranda</a>
      <a href="/data-guru">Data Guru</a>
      <a href="/tentang" class="active">Tentang</a>
    </div>
  </nav>

  <div class="judul">
    <i class="fa-solid fa-user"></i>
    <h1>Tentang Pembuat</h1>
  </div>
  <p class="sub">Informasi singkat mengenai pembuat website ini</p>

  <div class="profil">
    <img src="<?php echo e(asset('img/foto.webp')); ?>" alt="Foto Wulan Anjalni">

    <div class="kartu">
      <h2>Wulan Anjalni</h2>
      <div class="data">
        <i class="fa-solid fa-graduation-cap"></i>
        <span>Kelas/Jurusan : XI PPLG 2</span>
      </div>
      <div class="data">
        <i class="fa-solid fa-envelope"></i>
        <span>Email : wulannanjalniii@gmail.com</span>
      </div>
      <div class="data">
        <i class="fa-solid fa-phone"></i>
        <span>No. Hp : 08775524724</span>
      </div>
    </div>
  </div>

  <div class="deskripsi">
    Kreatif, mandiri, dan selalu ingin berkembang. Memiliki ketertarikan pada dunia teknologi, desain, dan kreativitas digital. Terus belajar untuk meraih masa depan yang lebih baik.
  </div>

</div>
</body>
</html><?php /**PATH C:\laragon\www\laravel-wulan\resources\views/tentang.blade.php ENDPATH**/ ?>
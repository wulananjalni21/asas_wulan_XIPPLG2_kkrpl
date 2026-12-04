<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Beranda</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Lora:wght@500;600&display=swap" rel="stylesheet">

  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg, #e9f3e3 0%, #cfe3c8 100%);
      min-height: 100vh;
      color: #111;
      padding: 20px;
    }
    .wrap { max-width: 1100px; margin: 0 auto; }

    nav {
      background: #fff;
      border-radius: 14px;
      padding: 12px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }
    .logo { display: flex; align-items: center; gap: 12px; font-size: 22px; font-weight: 500; color: #333; text-decoration: none; }
    .logo svg { width: 38px; height: 38px; }
    .menu { display: flex; gap: 28px; }
    .menu a { text-decoration: none; color: #555; font-weight: 500; font-size: 16px; }
    .menu a:hover { color: #000; }
    .menu a.active { color: #000; font-weight: 700; }

    .hero {
      background: rgba(255,255,255,.45);
      border-radius: 18px;
      margin: 22px 0 0 40px;
      padding: 36px 48px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
    }
    .hero h1 { font-size: 42px; font-weight: 700; margin-bottom: 20px; }
    .hero p { font-family: 'Lora', serif; font-weight: 600; font-size: 19px; line-height: 1.5; max-width: 420px; margin-bottom: 18px; }
    .hero img { width: 340px; max-width: 100%; }

    .fasilitas {
      background: rgba(255,255,255,.45);
      border-radius: 18px;
      margin: 28px 0 0 70px;
      padding: 24px 36px 28px;
    }
    .fasilitas h2 { display: flex; align-items: center; gap: 12px; font-size: 20px; font-weight: 600; margin-bottom: 18px; }
    .dot { width: 24px; height: 24px; border-radius: 50%; background: #3ec756; position: relative; }
    .dot::after { content: ''; position: absolute; inset: 8px; border-radius: 50%; background: #fff; }
    .items { display: grid; grid-template-columns: repeat(3, 1fr); }
    .item { text-align: center; padding: 8px 16px; border-left: 2px solid #5fd06f; }
    .item:first-child { border-left: none; }
    .item img { width: 56px; height: 56px; object-fit: contain; margin-bottom: 8px; }
    .item span { display: block; font-family: 'Lora', serif; font-weight: 500; font-size: 15px; color: #333; }

    @media (max-width: 800px) {
      .hero { flex-direction: column; margin-left: 0; padding: 28px 24px; text-align: center; }
      .hero h1 { font-size: 32px; }
      .fasilitas { margin-left: 0; padding: 20px; }
      .items { grid-template-columns: 1fr; gap: 12px; }
      .item { border-left: none; border-top: 2px solid #5fd06f; padding-top: 16px; }
      .item:first-child { border-top: none; }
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
      <a href="/" class="active">Beranda</a>
      <a href="/data-guru">Data Guru</a>
      <a href="/tentang">Tentang</a>
    </div>
  </nav>

  <section class="hero">
    <div>
      <h1>Jurusan PPLG</h1>
      <p>Pengembangan Perangkat Lunak Dan Gim</p>
      <p>Belajar, Berkarya, Dan Berinovasi, Dibidang Teknologi Digital</p>
    </div>
    <img src="<?php echo e(asset('img/pc.png')); ?>" alt="Komputer">
  </section>

  <section class="fasilitas">
    <h2><span class="dot"></span> Fasilitas Jurusan</h2>
    <div class="items">
      <div class="item">
        <img src="<?php echo e(asset('img/pc2.png')); ?>" alt="">
        <span>Laboratorium Komputer</span>
      </div>
      <div class="item">
        <img src="<?php echo e(asset('img/headset.png')); ?>" alt="">
        <span>Peralatan Gim</span>
      </div>
      <div class="item">
        <img src="<?php echo e(asset('img/wifi.png')); ?>" alt="">
        <span>Akses Internet Cepat</span>
      </div>
    </div>
  </section>

</div>
</body>
</html><?php /**PATH C:\laragon\www\laravel-wulan\resources\views/beranda.blade.php ENDPATH**/ ?>
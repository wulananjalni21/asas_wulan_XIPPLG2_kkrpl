<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Guru</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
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

    .box { background: rgba(255,255,255,.45); border-radius: 18px; margin-top: 22px; padding: 28px 36px 32px; }
    .judul { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
    .judul svg { width: 40px; height: 40px; }
    .judul h1 { font-size: 34px; font-weight: 700; }

    .baris {
      display: grid;
      grid-template-columns: 56px 1fr 1fr;
      align-items: center;
      gap: 12px;
      background: rgba(255,255,255,.55);
      border: 1px solid #b9c9b4;
      border-radius: 10px;
      padding: 12px 20px;
      margin-bottom: 8px;
      font-family: 'Lora', serif;
      font-size: 16px;
    }
    .baris .ikon svg { width: 30px; height: 30px; }
    .info .atas, .info .bawah { display: flex; gap: 18px; }
    .info .atas { margin-bottom: 6px; }
    .info .kode { width: 52px; color: #444; }
    .info .nama { font-weight: 500; }
    .mapel { display: flex; gap: 18px; }
    .mapel .kode { width: 52px; }

    @media (max-width: 800px) {
      .box { padding: 20px 14px; }
      .judul h1 { font-size: 26px; }
      .baris { grid-template-columns: 40px 1fr; font-size: 14px; }
      .mapel { grid-column: 2; }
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
      <a href="/data-guru" class="active">Data Guru</a>
      <a href="/tentang">Tentang</a>
    </div>
  </nav>

  <?php
    $gurus = [
      ['kode' => 'G001', 'nama' => 'Lisye Diana Inggriani', 'nip' => '19980888978865', 'kmapel' => 'M001', 'mapel' => 'Mata Pelajaran Pilihan'],
      ['kode' => 'G002', 'nama' => 'Andi Mohammad Permadi', 'nip' => '19980888978865', 'kmapel' => 'M002', 'mapel' => 'Desain Figma'],
      ['kode' => 'G003', 'nama' => 'Suminar', 'nip' => '19980888978865', 'kmapel' => 'M003', 'mapel' => 'Laporan BRD'],
      ['kode' => 'G004', 'nama' => 'Bintang Anugrahing Widhi', 'nip' => '19980888978865', 'kmapel' => 'M004', 'mapel' => 'Laravel'],
      ['kode' => 'G005', 'nama' => 'Deni Nurul', 'nip' => '19980888978865', 'kmapel' => 'M005', 'mapel' => 'DataBase'],
    ];
  ?>

  <section class="box">
    <div class="judul">
      <svg viewBox="0 0 40 40" fill="#3ec756">
        <circle cx="20" cy="12" r="5"/><path d="M10 28c0-5 4-8 10-8s10 3 10 8z"/>
        <circle cx="7" cy="15" r="3.5"/><path d="M0 28c0-4 3-6 7-6 1 0 2 .2 3 .5-2 1.5-3 3.500-3 5.500z"/>
        <circle cx="33" cy="15" r="3.5"/><path d="M40 28c0-4-3-6-7-6-1 0-2 .2-3 .5 2 1.500 3 3.500 3 5.500z"/>
      </svg>
      <h1>Data Guru</h1>
    </div>

    <?php $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="baris">
      <div class="ikon">
        <svg viewBox="0 0 30 30" fill="none" stroke="#333" stroke-width="2" stroke-linecap="round">
          <circle cx="15" cy="10" r="5"/><path d="M5 26c0-6 4-9 10-9s10 3 10 9"/>
        </svg>
      </div>

      <div class="info">
        <div class="atas">
          <span class="kode"><?php echo e($guru['kode']); ?></span>
          <span class="nama"><?php echo e($guru['nama']); ?></span>
        </div>
        <div class="bawah">
          <span class="kode">Nip</span>
          <span><?php echo e($guru['nip']); ?></span>
        </div>
      </div>

      <div class="mapel">
        <span class="kode"><?php echo e($guru['kmapel']); ?></span>
        <span><?php echo e($guru['mapel']); ?></span>
      </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </section>

</div>
</body>
</html><?php /**PATH C:\laragon\www\laravel-wulan\resources\views/dataguru.blade.php ENDPATH**/ ?>
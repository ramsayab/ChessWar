<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#0e0c0a">
  <title>Download Chess War untuk Android</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ url('/css/style.css') }}">
  <link rel="stylesheet" href="{{ url('/css/download.css') }}">
</head>
<body class="download-page">
  <nav class="main-nav download-nav">
    <a class="nav-logo" href="/">Chess<span>War</span></a>
    <a class="back-link" href="/">Kembali ke beranda <span aria-hidden="true">↗</span></a>
  </nav>

  <main>
    <section class="download-hero">
      <div class="download-glow" aria-hidden="true"></div>
      <div class="download-copy">
        <p class="download-eyebrow"><span></span> Chess War · Android Edition</p>
        <h1>Strategi baru.<br><em>Di mana saja.</em></h1>
        <p class="download-intro">Bawa pertarungan catur penuh kejutan ke ponselmu. Pilih power, susun strategi, dan ubah jalannya papan—langsung dari Android.</p>

        <div class="apk-details">
          <div class="android-mark" aria-hidden="true">
            <svg viewBox="0 0 32 32" fill="none">
              <path d="M8 12.5a8 8 0 0 1 16 0v9a2 2 0 0 1-2 2h-1v3h-3v-3h-4v3h-3v-3h-1a2 2 0 0 1-2-2v-9Z" fill="currentColor"/>
              <path d="m10 5 2 3m10-3-2 3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
              <circle cx="13" cy="12" r="1" fill="#17130d"/>
              <circle cx="19" cy="12" r="1" fill="#17130d"/>
            </svg>
          </div>
          <div>
            <strong>ChessWar.apk</strong>
            <span>Android APK <i></i> {{ $apkSize }} MB</span>
          </div>
        </div>

        <a class="download-button" href="{{ route('download.apk') }}">
          <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          Download untuk Android
          <span aria-hidden="true">→</span>
        </a>
        <p class="download-note">Unduhan langsung · File APK resmi Chess War</p>
      </div>

      <div class="download-art" aria-label="Ilustrasi papan catur Chess War">
        <div class="art-orbit orbit-one"></div>
        <div class="art-orbit orbit-two"></div>
        <div class="art-board" aria-hidden="true">
          @for ($square = 0; $square < 64; $square++)
            <span class="{{ (intdiv($square, 8) + $square % 8) % 2 === 0 ? 'light-square' : 'dark-square' }}"></span>
          @endfor
          <span class="art-piece art-king">♚</span>
          <span class="art-piece art-knight">♞</span>
          <span class="art-piece art-rook">♜</span>
        </div>
        <span class="art-caption">MAKE YOUR MOVE</span>
      </div>
    </section>

    <section class="install-guide">
      <div class="guide-heading">
        <p class="download-eyebrow"><span></span> MULAI BERMAIN</p>
        <h2>Tiga langkah menuju papan.</h2>
      </div>
      <div class="guide-steps">
        <article class="guide-step">
          <span>01</span>
          <div><h3>Unduh file</h3><p>Tekan tombol download dan tunggu file APK selesai diunduh.</p></div>
        </article>
        <article class="guide-step">
          <span>02</span>
          <div><h3>Izinkan instalasi</h3><p>Jika diminta, izinkan browser memasang aplikasi dari sumber ini di pengaturan Android.</p></div>
        </article>
        <article class="guide-step">
          <span>03</span>
          <div><h3>Pasang & mainkan</h3><p>Buka ChessWar.apk, selesaikan instalasi, lalu siapkan strategi terbaikmu.</p></div>
        </article>
      </div>
      <p class="install-footnote">Android mungkin menampilkan peringatan untuk aplikasi yang dipasang di luar Play Store. Lanjutkan hanya jika kamu mempercayai sumber file ini.</p>
    </section>
  </main>
</body>
</html>

{{--
  Homepage publik dengan susunan AIDA:
  1. Attention : judul utama dan contoh tiket yang bisa dicoba
  2. Interest  : alur kerja satu event dari awal sampai hari acara
  3. Desire    : perbandingan tampilan Admin dan Staff
  4. Action    : ajakan membuat akun atau masuk

  Semua data event di halaman ini adalah contoh statis. Jangan menampilkan data
  dari model Event di sini: pengunjung belum login, sehingga pembatasan pemilik
  (EventOwnerScope) tidak berlaku.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Evencraft - Kelola event dan workshop</title>
  <meta name="description" content="Evencraft membantu penyelenggara mengelola event, silabus, pembicara, tiket, dan registrasi peserta di satu tempat.">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

  <style>
    :root {
      --indigo: #4f46e5;
      --indigo-deep: #312e81;
      --ink: #1e1b4b;
      --lilac: #e0e7ff;
      --yellow: #ffd23f;
      --text: #475569;
      --line: #cbd5e1;
      --display: 'Bricolage Grotesque', 'Inter', 'Segoe UI', sans-serif;
      --body: 'Inter', -apple-system, 'Segoe UI', Roboto, sans-serif;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    /* Transisi halus saat berpindah antarhalaman (browser lama mengabaikannya) */
    @view-transition { navigation: auto; }

    body {
      font-family: var(--body);
      font-size: 1.0625rem;
      line-height: 1.6;
      color: var(--text);
      background: #ffffff;
      overflow-x: hidden;
    }

    a { color: inherit; }

    h1, h2, h3 {
      font-family: var(--display);
      color: var(--ink);
      line-height: 1.08;
      text-wrap: balance;
    }

    h2 {
      font-size: clamp(2rem, 4.2vw, 3.25rem);
      font-weight: 800;
      letter-spacing: -0.025em;
    }

    .wrap {
      width: min(1160px, 100% - 48px);
      margin-inline: auto;
    }

    :focus-visible {
      outline: 3px solid var(--indigo);
      outline-offset: 3px;
    }

    section[tabindex]:focus { outline: none; }

    .button {
      display: inline-block;
      padding: 14px 24px;
      border: 2px solid transparent;
      border-radius: 8px;
      font-weight: 600;
      line-height: 1.2;
      text-decoration: none;
    }

    .button-yellow { background: var(--yellow); color: var(--ink); }
    .button-yellow:hover { background: #ffdf70; }
    .button-outline { border-color: #a5b4fc; color: #ffffff; }
    .button-outline:hover { background: var(--indigo-deep); }

    .button-row {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }

    /* 1. Attention */
    .attention {
      background: var(--indigo);
      color: #ffffff;
    }

    .attention :focus-visible,
    .action :focus-visible { outline-color: #ffffff; }

    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-block: 22px;
    }

    .brand {
      font-family: var(--display);
      font-size: 1.5rem;
      font-weight: 800;
      letter-spacing: -0.02em;
      text-decoration: none;
    }

    .topbar nav {
      display: flex;
      gap: 28px;
      font-weight: 500;
    }

    .topbar nav a { text-decoration: none; }
    .topbar nav a:hover { text-decoration: underline; text-underline-offset: 5px; }

    .hero {
      display: grid;
      grid-template-columns: minmax(0, 1fr) minmax(0, 1.05fr);
      align-items: center;
      gap: 64px;
      padding-block: 72px 112px;
    }

    .hero h1 {
      color: #ffffff;
      font-size: clamp(2.6rem, 5.6vw, 4.6rem);
      font-weight: 800;
      letter-spacing: -0.035em;
      line-height: 0.98;
    }

    .hero-copy > p {
      max-width: 46ch;
      margin-block: 26px 34px;
      font-size: 1.15rem;
      color: #eef2ff;
    }

    /* Tiket: badan dan sobekan dipisah supaya sobekannya bisa lepas */
    .ticket {
      display: flex;
      color: var(--ink);
      transform: rotate(-4deg);
      animation: ticket-in 0.7s cubic-bezier(0.2, 0.8, 0.2, 1) both;
    }

    @keyframes ticket-in {
      from { transform: translateX(80px) rotate(5deg); opacity: 0; }
    }

    .ticket-main,
    .ticket-stub {
      background: var(--yellow);
      padding: 30px;
    }

    .ticket-main {
      flex: 1;
      min-width: 0;
      border-radius: 14px 0 0 14px;
      -webkit-mask: radial-gradient(circle 14px at 100% 0, #0000 98%, #000) top / 100% 51% no-repeat,
                    radial-gradient(circle 14px at 100% 100%, #0000 98%, #000) bottom / 100% 51% no-repeat;
      mask: radial-gradient(circle 14px at 100% 0, #0000 98%, #000) top / 100% 51% no-repeat,
            radial-gradient(circle 14px at 100% 100%, #0000 98%, #000) bottom / 100% 51% no-repeat;
    }

    .ticket-main h3 {
      font-size: clamp(1.5rem, 2.6vw, 2.1rem);
      font-weight: 800;
      letter-spacing: -0.02em;
      margin-bottom: 26px;
    }

    .ticket dl {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px 20px;
    }

    .ticket dt { font-size: 0.85rem; }
    .ticket dd { font-weight: 600; line-height: 1.3; }

    .ticket-stub {
      width: 172px;
      flex-shrink: 0;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 20px;
      padding-inline: 22px;
      border-left: 3px dashed var(--ink);
      border-radius: 0 14px 14px 0;
      transform-origin: 0 100%;
      transition: transform 0.5s cubic-bezier(0.3, 1.4, 0.5, 1);
      -webkit-mask: radial-gradient(circle 14px at 0 0, #0000 98%, #000) top / 100% 51% no-repeat,
                    radial-gradient(circle 14px at 0 100%, #0000 98%, #000) bottom / 100% 51% no-repeat;
      mask: radial-gradient(circle 14px at 0 0, #0000 98%, #000) top / 100% 51% no-repeat,
            radial-gradient(circle 14px at 0 100%, #0000 98%, #000) bottom / 100% 51% no-repeat;
    }

    .ticket.is-present .ticket-stub { transform: translateX(14px) rotate(7deg); }

    .stub-status span { display: block; font-size: 0.85rem; }

    .stub-status strong {
      font-family: var(--display);
      font-size: 1.45rem;
      line-height: 1.1;
    }

    .stub-button {
      padding: 11px 8px;
      border: 0;
      border-radius: 6px;
      background: var(--ink);
      color: #ffffff;
      font: 600 0.9rem/1.2 var(--body);
      cursor: pointer;
    }

    .stub-button:hover { background: var(--indigo-deep); }
    .ticket .stub-button:focus-visible { outline-color: var(--ink); }

    .ticket-note {
      margin-top: 34px;
      font-size: 0.9rem;
      color: #e0e7ff;
    }

    /* 2. Interest */
    .interest { padding-block: 112px; }

    .interest-grid {
      display: grid;
      grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);
      gap: 72px;
      align-items: start;
    }

    .interest-intro {
      position: sticky;
      top: 48px;
    }

    .interest-intro p { margin-top: 22px; max-width: 42ch; }

    .steps { list-style: none; counter-reset: step; }

    .steps li {
      counter-increment: step;
      display: grid;
      grid-template-columns: 64px 1fr;
      padding-block: 24px;
      border-top: 1px solid var(--line);
    }

    .steps li:last-child { border-bottom: 1px solid var(--line); }

    .steps li::before {
      content: counter(step);
      grid-row: span 2;
      font: 800 2.4rem/1 var(--display);
      color: var(--indigo);
    }

    .steps h3 { font-size: 1.35rem; font-weight: 600; }
    .steps p { margin-top: 6px; max-width: 54ch; }

    /* 3. Desire */
    .desire {
      background: var(--lilac);
      padding-block: 104px;
      color: #3b3f63;
    }

    .desire-head {
      display: grid;
      grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
      gap: 32px 72px;
      align-items: end;
      margin-bottom: 44px;
    }

    .role-switch {
      display: inline-flex;
      padding: 0;
      border: 2px solid var(--ink);
      border-radius: 8px;
      overflow: hidden;
      background: #ffffff;
    }

    .role-switch label { position: relative; cursor: pointer; }

    .role-switch input {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      cursor: pointer;
    }

    .role-switch span {
      display: block;
      padding: 11px 22px;
      font-weight: 600;
      color: var(--ink);
    }

    .role-switch input:checked + span { background: var(--ink); color: #ffffff; }
    .role-switch input:focus-visible + span { outline: 3px solid var(--indigo); outline-offset: -5px; }

    .role-result { margin-block: 18px 14px; font-weight: 500; color: var(--ink); }

    .event-list {
      list-style: none;
      background: #ffffff;
      border-radius: 4px;
    }

    .event-list li {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 150px 120px;
      gap: 20px;
      align-items: center;
      padding: 18px 24px;
    }

    .event-list li + li { border-top: 1px solid var(--lilac); }
    .event-list li[hidden] { display: none; }
    .event-list strong { color: var(--ink); font-weight: 600; }

    .desire-points {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 40px;
      margin-top: 56px;
    }

    .desire-points h3 { font-size: 1.25rem; font-weight: 600; margin-bottom: 8px; }

    /* 4. Action */
    .action {
      background: var(--ink);
      color: #e0e7ff;
      padding-block: 104px 40px;
    }

    .action h2 { color: #ffffff; max-width: 17ch; font-size: clamp(2.3rem, 5.4vw, 4.2rem); }
    .action .lead { margin-block: 22px 34px; max-width: 52ch; }

    .site-footer {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 8px 24px;
      margin-top: 104px;
      padding-top: 24px;
      border-top: 1px solid #4338ca;
      font-size: 0.9rem;
    }

    @media (max-width: 960px) {
      .hero,
      .interest-grid,
      .desire-head { grid-template-columns: minmax(0, 1fr); }

      .hero { gap: 56px; padding-block: 48px 80px; }
      .interest, .desire { padding-block: 80px; }
      .interest-grid { gap: 44px; }
      .interest-intro { position: static; }
      .desire-points { grid-template-columns: minmax(0, 1fr); gap: 28px; }
      .action { padding-top: 80px; }
      .site-footer { margin-top: 72px; }
    }

    @media (max-width: 600px) {
      .topbar nav { gap: 18px; }
      .topbar .nav-section { display: none; }
      .ticket { transform: rotate(-2deg); }
      .ticket-main { padding: 22px 18px; }
      .ticket dl { grid-template-columns: minmax(0, 1fr); gap: 10px; }
      .ticket-main h3 { margin-bottom: 18px; }
      .ticket-stub { width: 124px; padding: 22px 14px; }
      .stub-status strong { font-size: 1.2rem; }
      .ticket.is-present .ticket-stub { transform: translateX(6px) rotate(4deg); }
      .steps li { grid-template-columns: 48px 1fr; }
      .event-list li { grid-template-columns: minmax(0, 1fr) auto; gap: 2px 16px; padding: 16px 18px; }
      .event-list strong { grid-column: 1 / -1; }
    }

    @media (prefers-reduced-motion: reduce) {
      .ticket { animation: none; }
      .ticket-stub { transition: none; }
    }
  </style>
</head>
<body>

  <!-- 1. ATTENTION -->
  <header class="attention" id="attention">
    <div class="wrap topbar">
      <a href="{{ route('home') }}" class="brand">Evencraft</a>
      <nav aria-label="Navigasi utama">
        <a href="#interest" class="nav-section">Cara kerja</a>
        <a href="#desire" class="nav-section">Hak akses</a>
        @auth
          <a href="{{ route('events.index') }}">Buka daftar event</a>
        @else
          <a href="{{ route('login') }}">Masuk</a>
          <a href="{{ route('register') }}">Buat akun</a>
        @endauth
      </nav>
    </div>

    <div class="wrap hero">
      <div class="hero-copy">
        <h1>Kelola event dari silabus sampai daftar hadir</h1>
        <p>Evencraft menyimpan materi, pembicara, tiket, dan peserta di bawah event yang sama, jadi Anda tidak perlu mencocokkan banyak spreadsheet menjelang hari acara.</p>
        <div class="button-row">
          @auth
            <a href="{{ route('events.index') }}" class="button button-yellow">Buka daftar event</a>
          @else
            <a href="{{ route('register') }}" class="button button-yellow">Buat akun</a>
            <a href="{{ route('login') }}" class="button button-outline">Masuk</a>
          @endauth
        </div>
      </div>

      <div>
        <div class="ticket" id="ticket">
          <div class="ticket-main">
            <h3>Workshop Laravel untuk Pemula</h3>
            <dl>
              <div><dt>Peserta</dt><dd>Nadia Putri</dd></div>
              <div><dt>Kategori tiket</dt><dd>Mahasiswa, Rp&nbsp;50.000</dd></div>
              <div><dt>Silabus</dt><dd>3 modul, 270&nbsp;menit</dd></div>
              <div><dt>Pembayaran</dt><dd>Paid</dd></div>
            </dl>
          </div>
          <div class="ticket-stub">
            <div class="stub-status" aria-live="polite">
              <span>Kehadiran</span>
              <strong id="stubStatus">Belum Hadir</strong>
            </div>
            <button type="button" class="stub-button" id="stubButton">Tandai hadir</button>
          </div>
        </div>
        <p class="ticket-note">Contoh registrasi. Coba tandai pesertanya hadir.</p>
      </div>
    </div>
  </header>

  <main>
    <!-- 2. INTEREST -->
    <section class="interest" id="interest">
      <div class="wrap interest-grid">
        <div class="interest-intro">
          <h2>Satu event, enam langkah, satu tempat</h2>
          <p>Setiap langkah memakai data dari langkah sebelumnya. Saat mendaftarkan peserta, misalnya, pilihan tiketnya hanya berisi tiket milik event itu.</p>
        </div>

        <ol class="steps">
          <li>
            <h3>Buat event</h3>
            <p>Isi kode, judul, kategori, dan durasi. Simpan sebagai Draft sampai siap dipublikasikan.</p>
          </li>
          <li>
            <h3>Susun silabus</h3>
            <p>Bagi materi menjadi modul bernomor lengkap dengan durasinya.</p>
          </li>
          <li>
            <h3>Tugaskan pembicara</h3>
            <p>Hubungkan pembicara dengan event dan modul yang ia bawakan.</p>
          </li>
          <li>
            <h3>Atur kategori tiket</h3>
            <p>Tentukan harga, kuota, sisa kursi, dan benefit untuk tiap kategori.</p>
          </li>
          <li>
            <h3>Daftarkan peserta</h3>
            <p>Setiap registrasi mendapat kode sendiri dan status pembayaran yang bisa difilter.</p>
          </li>
          <li>
            <h3>Catat kehadiran</h3>
            <p>Pada hari acara, ubah status peserta menjadi Hadir.</p>
          </li>
        </ol>
      </div>
    </section>

    <!-- 3. DESIRE -->
    <section class="desire" id="desire">
      <div class="wrap">
        <div class="desire-head">
          <h2>Tim bekerja bersama, data event tetap pada pemiliknya</h2>
          <p>Staff fokus pada event yang ia pegang. Admin memantau semuanya. Pilih peran untuk melihat perbedaannya.</p>
        </div>

        <div class="role-switch" role="radiogroup" aria-label="Lihat sebagai">
          <label><input type="radio" name="role" value="admin" checked><span>Admin</span></label>
          <label><input type="radio" name="role" value="staff"><span>Staff (Raka)</span></label>
        </div>

        <p class="role-result" id="roleResult" aria-live="polite">Admin melihat semua 4 event.</p>

        <ul class="event-list" id="eventList">
          <li data-owner="raka"><strong>Workshop Laravel untuk Pemula</strong><span>Pemilik: Raka</span><span>Published</span></li>
          <li data-owner="sinta"><strong>Kelas Digital Marketing UMKM</strong><span>Pemilik: Sinta</span><span>Published</span></li>
          <li data-owner="raka"><strong>Seminar Keamanan Siber</strong><span>Pemilik: Raka</span><span>Draft</span></li>
          <li data-owner="sinta"><strong>Bootcamp Analisis Data</strong><span>Pemilik: Sinta</span><span>Archived</span></li>
        </ul>

        <div class="desire-points">
          <div>
            <h3>Berlaku untuk seluruh isi event</h3>
            <p>Silabus, tiket, benefit, dan registrasi mengikuti pemilik event-nya.</p>
          </div>
          <div>
            <h3>Penghapusan hanya oleh Admin</h3>
            <p>Staff dapat menambah dan mengubah data, tetapi tidak dapat menghapusnya.</p>
          </div>
          <div>
            <h3>Bisa disambungkan ke aplikasi lain</h3>
            <p>REST API dengan token login memakai aturan akses yang sama.</p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- 4. ACTION -->
  <footer class="action" id="action">
    <div class="wrap">
      @auth
        <h2>Lanjutkan event Anda, {{ auth()->user()->name }}</h2>
        <p class="lead">Anda sudah masuk. Buka daftar event atau langsung buat yang baru.</p>
        <div class="button-row">
          <a href="{{ route('events.index') }}" class="button button-yellow">Buka daftar event</a>
          <a href="{{ route('events.create') }}" class="button button-outline">Buat event</a>
        </div>
      @else
        <h2>Mulai dengan event Anda yang berikutnya</h2>
        <p class="lead">Buat akun dengan nama, email, dan password. Setelah itu Anda langsung masuk dan bisa membuat event pertama.</p>
        <div class="button-row">
          <a href="{{ route('register') }}" class="button button-yellow">Buat akun</a>
          <a href="{{ route('login') }}" class="button button-outline">Masuk</a>
        </div>
      @endauth

      <div class="site-footer">
        <span>&copy; {{ date('Y') }} Evencraft</span>
        <span>Sistem pengelolaan event dan workshop</span>
      </div>
    </div>
  </footer>

  <script>
    // Scroll halus saat menu navbar yang menuju bagian halaman ditekan.
    // Memakai animasi sendiri karena scroll-behavior CSS mati jika animasi sistem dinonaktifkan.
    let scrollFrame = null;

    function stopScroll() {
      cancelAnimationFrame(scrollFrame);
    }

    function smoothScrollTo(target) {
      stopScroll();
      const start = window.scrollY;
      const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
      const distance = Math.min(target.getBoundingClientRect().top + start, maxScroll) - start;
      const duration = 800;
      let startTime = null;

      function step(now) {
        startTime ??= now;
        const progress = Math.min((now - startTime) / duration, 1);
        const eased = progress < 0.5 ? 4 * progress ** 3 : 1 - (-2 * progress + 2) ** 3 / 2;
        window.scrollTo(0, start + distance * eased);
        if (progress < 1) scrollFrame = requestAnimationFrame(step);
      }

      scrollFrame = requestAnimationFrame(step);
    }

    document.querySelectorAll('.topbar nav a[href^="#"]').forEach((link) => {
      link.addEventListener('click', (event) => {
        if (event.ctrlKey || event.metaKey || event.shiftKey) return;
        const target = document.querySelector(link.hash);
        if (!target) return;

        event.preventDefault();
        history.pushState(null, '', link.hash);
        target.setAttribute('tabindex', '-1');
        target.focus({ preventScroll: true });
        smoothScrollTo(target);
      });
    });

    // Pengunjung yang menggulir sendiri langsung mengambil alih
    ['wheel', 'touchstart', 'keydown'].forEach((type) => {
      window.addEventListener(type, stopScroll, { passive: true });
    });

    const ticket = document.getElementById('ticket');
    const stubStatus = document.getElementById('stubStatus');
    const stubButton = document.getElementById('stubButton');

    stubButton.addEventListener('click', () => {
      const present = ticket.classList.toggle('is-present');
      stubStatus.textContent = present ? 'Hadir' : 'Belum Hadir';
      stubButton.textContent = present ? 'Batalkan' : 'Tandai hadir';
    });

    const roleResult = document.getElementById('roleResult');
    const eventRows = document.querySelectorAll('#eventList li');

    function showRole(role) {
      eventRows.forEach((row) => {
        row.hidden = role === 'staff' && row.dataset.owner !== 'raka';
      });
      roleResult.textContent = role === 'staff'
        ? 'Raka hanya melihat 2 event miliknya.'
        : 'Admin melihat semua 4 event.';
    }

    document.querySelectorAll('input[name="role"]').forEach((input) => {
      input.addEventListener('change', () => showRole(input.value));
      if (input.checked) showRole(input.value);
    });
  </script>
</body>
</html>

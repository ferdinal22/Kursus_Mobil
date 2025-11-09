<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Afrian Driving School - Kursus Mengemudi Profesional</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --primary: #0f172a;   /* dark navy */
      --secondary: #1e293b; /* slate */
      --accent1: #06b6d4;   /* cyan */
      --accent2: #8b5cf6;   /* purple */
      --danger: #ef4444;
      --light: #ffffff;
      --gray: #9ca3af;
    }
    * { box-sizing: border-box; transition: all .3s ease; margin: 0; padding: 0; }
    body {
      font-family: 'Poppins', sans-serif;
      background: var(--primary);
      color: var(--light);
      line-height: 1.6;
    }
    a { text-decoration: none; color: inherit; }
    ul { list-style: none; }

    /* NAVBAR */
    header {
      backdrop-filter: blur(10px);
      background: rgba(15,23,42,0.8);
      border-bottom: 1px solid rgba(255,255,255,0.1);
      position: sticky; top: 0; z-index: 1000;
    }
    nav {
      display: flex; justify-content: space-between; align-items: center;
      padding: 18px 0; width: 90%; max-width: 1200px; margin: auto;
    }
    .logo {
      font-size: 1.5em; font-weight: 700;
      background: linear-gradient(135deg, var(--accent1), var(--accent2));
      -webkit-background-clip: text; color: transparent;
    }
    .nav-links { display: flex; gap: 25px; }
    .nav-links a { font-weight: 500; color: var(--gray); }
    .nav-links a:hover { color: var(--accent1); }

    /* HERO */
    .hero {
      background: linear-gradient(rgba(15,23,42,0.7), rgba(15,23,42,0.8)),
                  url('https://images.unsplash.com/photo-1551836022-4c4c79ecde15?auto=format&fit=crop&w=1950&q=80') center/cover;
      text-align: center; padding: 150px 20px;
      border-bottom-left-radius: 40px; border-bottom-right-radius: 40px;
    }
    .hero h1 { font-size: 3em; font-weight: 700; margin-bottom: 20px; }
    .hero p { font-size: 1.2em; color: var(--gray); margin-bottom: 30px; }
    .btn {
      padding: 12px 28px; border-radius: 10px; font-weight: 600; cursor: pointer;
      text-transform: uppercase; margin: 5px; display: inline-block;
    }
    .btn-primary {
      background: linear-gradient(135deg, var(--accent1), var(--accent2));
      color: var(--light);
      box-shadow: 0 4px 15px rgba(139,92,246,0.4);
    }
    .btn-primary:hover { transform: translateY(-3px); }
    .btn-outline {
      border: 2px solid var(--light); background: transparent; color: var(--light);
    }
    .btn-outline:hover { background: var(--light); color: var(--accent2); }

    /* SECTION */
    .section { padding: 90px 20px; }
    .section h2 {
      text-align: center; font-size: 2.2em; margin-bottom: 50px;
      background: linear-gradient(135deg, var(--accent1), var(--accent2));
      -webkit-background-clip: text; color: transparent;
    }
    .cards {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 25px; width: 90%; max-width: 1200px; margin: auto;
    }
    .card {
      background: var(--secondary); padding: 30px; border-radius: 20px;
      text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.3);
      transition: transform .3s, box-shadow .3s;
    }
    .card:hover { transform: translateY(-10px); box-shadow: 0 12px 30px rgba(0,0,0,0.5); }
    .card i {
      font-size: 3em;
      background: linear-gradient(135deg, var(--accent1), var(--accent2));
      -webkit-background-clip: text; color: transparent;
      margin-bottom: 15px;
    }

    /* CTA */
    .cta {
      background: linear-gradient(135deg, var(--accent1), var(--accent2));
      color: var(--light);
      text-align: center; padding: 80px 20px; border-radius: 30px;
      width: 90%; max-width: 1000px; margin: 50px auto;
    }
    .cta h2 { font-size: 2em; margin-bottom: 15px; }

    /* FOOTER */
    footer {
      background: var(--secondary); color: var(--gray);
      padding: 50px 20px; margin-top: 50px;
    }
    .footer-grid {
      display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px; width: 90%; max-width: 1200px; margin: auto;
    }
    .footer-grid h4 { margin-bottom: 15px; color: var(--light); }
    .footer-bottom { text-align: center; margin-top: 20px; font-size: 0.9em; opacity: 0.7; }
    .footer-grid a { margin-right: 10px; font-size: 1.2em; color: var(--gray); }
    .footer-grid a:hover { color: var(--accent1); }
  </style>
</head>
<body>
  <!-- NAVBAR -->
  <header>
    <nav>
      <div class="logo">🚘 Afrian Driving School</div>
      <ul class="nav-links">
        <li><a href="#">Beranda</a></li>
        <li><a href="#">Program</a></li>
        <li><a href="#">Jadwal</a></li>
        <li><a href="#">Testimoni</a></li>
        <li><a href="#">Kontak</a></li>
        @guest
          <li><a href="{{ route('login') }}">Login</a></li>
          @if (Route::has('register'))
            <li><a href="{{ route('register') }}">Daftar</a></li>
          @endif
        @else
          <li><a href="{{ url('/dashboard') }}">Dashboard</a></li>
          <li><a href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Logout</a></li>
          <form id="logout-form" action="{{ route('logout') }}" method="POST">@csrf</form>
        @endguest
      </ul>
    </nav>
  </header>

  <!-- HERO -->
  <section class="hero">
    <h1>Belajar Mengemudi Mudah & Aman</h1>
    <p>Afrian Driving School membantu Anda menjadi pengemudi yang percaya diri dengan instruktur berpengalaman.</p>
    <a href="{{ url('/layanan') }}" class="btn btn-primary">Lihat Program</a>
    <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
  </section>

  <!-- PROGRAM -->
  <section class="section">
    <h2>Program Kursus</h2>
    <div class="cards">
      <div class="card">
        <i class="fas fa-car"></i>
        <h3>Mobil Manual</h3>
        <p>Belajar mengemudi mobil transmisi manual dari dasar hingga mahir.</p>
      </div>
      <div class="card">
        <i class="fas fa-car-side"></i>
        <h3>Mobil Matic</h3>
        <p>Kursus praktis untuk mobil otomatis, cocok untuk pemula.</p>
      </div>
      <div class="card">
        <i class="fas fa-clock"></i>
        <h3>Paket Intensif</h3>
        <p>Program singkat & fokus untuk Anda yang ingin cepat bisa menyetir.</p>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta">
    <h2>Siap Memulai Perjalanan Anda?</h2>
    <p>Daftarkan diri Anda sekarang dan rasakan pengalaman belajar mengemudi yang menyenangkan bersama Afrian Driving School.</p>
    <a href="{{ route('register') }}" class="btn btn-primary">Daftar Sekarang</a>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-grid">
      <div>
        <h4>Tentang Kami</h4>
        <p>Afrian Driving School adalah lembaga kursus mengemudi terpercaya dengan instruktur profesional.</p>
      </div>
      <div>
        <h4>Kontak</h4>
        <p><i class="fas fa-map-marker-alt"></i> Pekanbaru, Riau</p>
        <p><i class="fas fa-phone"></i> +62 812-3456-7890</p>
        <p><i class="fas fa-envelope"></i> info@afriandriving.com</p>
      </div>
      <div>
        <h4>Ikuti Kami</h4>
        <a href="#"><i class="fab fa-facebook"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; {{ date('Y') }} Afrian Driving School. All Rights Reserved.</p>
    </div>
  </footer>
</body>
</html>

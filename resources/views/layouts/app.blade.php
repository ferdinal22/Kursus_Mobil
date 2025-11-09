<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Afrian school')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: #0f172a;
            color: #f9fafb;
        }

        .navbar-sticky-wrapper {
            position: sticky;
            top: 0;
            z-index: 1030;
            backdrop-filter: blur(10px);
            background: rgba(15, 23, 42, 0.8);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .navbar {
            padding-top: 0;
            padding-bottom: 0;
            background: transparent !important;
        }

        .navbar-brand {
            font-weight: 700;
            background: linear-gradient(135deg, #06b6d4, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .navbar .nav-link {
            color: #e5e7eb !important;
            font-weight: 500;
            transition: 0.3s;
        }

        .navbar .nav-link:hover {
            color: #38bdf8 !important;
        }

        .dropdown-menu {
            border-radius: 12px;
            background: #1e293b;
            color: white;
            border: none;
            box-shadow: 0 6px 20px rgba(0,0,0,0.25);
        }

        .dropdown-menu.show {
            max-height: 70vh;
            overflow-y: auto;
            animation: fadeDown 0.25s ease-in-out;
        }

        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .dropdown-item {
            color: #e5e7eb;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, #06b6d4, #8b5cf6);
            color: white;
        }

        .hero-section {
            margin-top: -75px;
            background: linear-gradient(120deg, rgba(15,23,42,0.85), rgba(15,23,42,0.9)),
                        url('https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=1500&q=80') no-repeat center/cover;
            color: white;
            padding: 140px 20px;
            text-align: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
        }

        .hero-section h1 {
            font-size: 3rem;
            font-weight: 700;
            background: linear-gradient(135deg, #06b6d4, #8b5cf6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-section .lead {
            font-size: 1.2rem;
            margin-top: 20px;
            margin-bottom: 30px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            color: #d1d5db;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #06b6d4, #8b5cf6);
            color: white;
            border: none;
        }

        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(139,92,246,0.5);
        }

        .btn-outline-light:hover {
            background: #f9fafb;
            color: #8b5cf6;
        }

        .glass-alert {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(12px);
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.2);
            padding: 15px 20px;
            color: #f9fafb;
        }

        footer {
            background: #1e293b;
            color: #9ca3af;
            text-align: center;
            padding: 25px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
    </style>
    @stack('styles')
</head>

<body>
    <div class="navbar-sticky-wrapper">
        <nav class="navbar navbar-expand-lg navbar-dark py-3">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/dashboard') }}">
                    <i class="bi bi-lightning-charge-fill me-2"></i> Afrian School
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Transaksi</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('journals.index') }}">Jurnal Umum</a></li>
                                <li><a class="dropdown-item" href="{{ route('journals.penyesuaian') }}">Jurnal Penyesuaian</a></li>
                                <li><a class="dropdown-item" href="{{ route('journals.penutup') }}">Jurnal Penutup</a></li>
                                <li><a class="dropdown-item" href="{{ route('ledger.index') }}">Buku Besar</a></li>
                                <li><a class="dropdown-item" href="{{ route('cashbank.index') }}">Kas & Bank</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Data Kursus</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('siswas.index') }}">Siswa Kursus</a></li>
                                <li><a class="dropdown-item" href="{{ route('instrukturs.index') }}">Instruktur Kursus</a></li>
                                <li><a class="dropdown-item" href="{{ route('mobils.index') }}">Data Mobil</a></li>
                                <li><a class="dropdown-item" href="{{ route('jadwal.index') }}">Jadwal Kursus</a></li>
                                <li><a class="dropdown-item" href="{{ route('pembayarans.index') }}">Pembayaran</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Laporan</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('laporan.jurnal-umum') }}">Jurnal Umum</a></li>
                                <li><a class="dropdown-item" href="{{ route('laporan.neraca-saldo') }}">Neraca Saldo</a></li>
                                <li><a class="dropdown-item" href="{{ route('laporan.laba-rugi') }}">Laba Rugi</a></li>
                                <li><a class="dropdown-item" href="{{ route('laporan.neraca') }}">Neraca</a></li>
                                <li><a class="dropdown-item" href="{{ route('laporan.perubahan-modal') }}">Perubahan Modal</a></li>
                                <li><a class="dropdown-item" href="{{ route('laporan.arus-kas') }}">Arus Kas</a></li>
                            </ul>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Pengaturan</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Manajemen User</a></li>
                                <li>
                                    <form action="{{ route('transaksi.reset') }}" method="POST" 
                                        onsubmit="return confirm('Yakin ingin mengosongkan semua data transaksi?')">
                                        @csrf
                                        <button class="btn btn-danger w-100" type="submit">Kosongkan</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>

                    <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                {{ Auth::user()->name ?? 'Guest' }}
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                
                <li>
            <a class="dropdown-item" href="{{ route('profile.edit-photo') }}">
                <i class="bi bi-person-circle me-2"></i> Ubah Foto Profil
            </a>
        </li>

        <li><hr class="dropdown-divider"></li>
                
            <li>
            <a class="dropdown-item" href="{{ route('profile.about-me') }}">
                <i class="bi bi-info-circle me-2"></i> Tentang Saya
            </a>
        </li>


                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item" type="submit">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>

    <div class="container-fluid p-0">
        @yield('content')

        @if (!trim($__env->yieldContent('content')))
        <section class="hero-section">
            <div class="container text-center">
                <h1 class="animate__animated animate__fadeInDown">Afrian Driving School</h1>
                <p class="lead animate__animated animate__fadeInUp">Belajar mengemudi jadi lebih mudah dan aman.</p>
                <div class="mt-4 animate__animated animate__fadeInUp animate__delay-1s">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-gradient me-3"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-gradient me-3"><i class="bi bi-box-arrow-in-right me-2"></i> Login</a>
                        <a href="{{ route('register') }}" class="btn btn-outline-light"><i class="bi bi-person-plus me-2"></i> Daftar</a>
                    @endauth
                </div>
            </div>
        </section>
        @endif
    </div>

    <div class="container mt-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show glass-alert">
                {{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- ======= TAMBAHAN: TABEL & DIAGRAM KURSUS MOBIL ======= -->
    <div class="container my-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="background: linear-gradient(135deg, #06b6d4, #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                Data Kursus Mobil
            </h2>
            <p class="text-light">Laporan singkat data kendaraan dan instruktur Afrian School</p>
        </div>

        <div class="card bg-dark text-light shadow-lg border-0 mb-5">
            <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #06b6d4, #8b5cf6);">
                <h5 class="mb-0"><i class="bi bi-car-front me-2"></i> Tabel Data Mobil Kursus</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mobil</th>
                            <th>Nomor Polisi</th>
                            <th>Merk</th>
                            <th>Warna</th>
                            <th>Instruktur</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>1</td><td>Toyota Avanza</td><td>BA 1234 AF</td><td>Toyota</td><td>Hitam</td><td>Andi Saputra</td></tr>
                        <tr><td>2</td><td>Daihatsu Xenia</td><td>BA 4321 FS</td><td>Daihatsu</td><td>Silver</td><td>Rina Kurnia</td></tr>
                        <tr><td>3</td><td>Honda Brio</td><td>BA 8765 KL</td><td>Honda</td><td>Merah</td><td>Wahyu Hidayat</td></tr>
                        <tr><td>4</td><td>Suzuki Ertiga</td><td>BA 1122 GH</td><td>Suzuki</td><td>Biru</td><td>Dewi Lestari</td></tr>
                        <tr><td>5</td><td>Toyota Yaris</td><td>BA 9988 JK</td><td>Toyota</td><td>Kuning</td><td>Andi Saputra</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card bg-dark text-light shadow-lg border-0">
            <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #06b6d4, #8b5cf6);">
                <h5 class="mb-0"><i class="bi bi-bar-chart-line me-2"></i> Diagram Jumlah Mobil per Instruktur</h5>
            </div>
            <div class="card-body">
                <canvas id="mobilChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Afrian School. Semua Hak Dilindungi.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('mobilChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Andi Saputra', 'Rina Kurnia', 'Wahyu Hidayat', 'Dewi Lestari'],
                datasets: [{
                    label: 'Jumlah Mobil',
                    data: [2, 1, 1, 1],
                    backgroundColor: [
                        'rgba(6, 182, 212, 0.7)',
                        'rgba(139, 92, 246, 0.7)',
                        'rgba(34, 197, 94, 0.7)',
                        'rgba(239, 68, 68, 0.7)'
                    ],
                    borderColor: 'rgba(255,255,255,0.3)',
                    borderWidth: 1,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { labels: { color: '#f3f4f6' } },
                    title: {
                        display: true,
                        text: 'Jumlah Mobil yang Dipegang Setiap Instruktur',
                        color: '#f9fafb',
                        font: { size: 16 }
                    }
                },
                scales: {
                    x: { ticks: { color: '#f3f4f6' }, grid: { color: 'rgba(255,255,255,0.1)' } },
                    y: { ticks: { color: '#f3f4f6' }, grid: { color: 'rgba(255,255,255,0.1)' } }
                }
            }
        });
    </script>
    @stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoteDulu - Platform Voting Online Terpercaya</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #4a6bff;
            --primary-dark: #3a56d4;
            --secondary: #ff6b6b;
        }
        
        .hero-section {
            background: linear-gradient(135deg, #f5f7ff 0%, #e6ebff 100%);
            padding: 180px 0;
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            background: rgba(74, 107, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .feature-icon i {
            font-size: 30px;
            color: var(--primary);
        }
        
        .poll-card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .poll-card:hover {
            transform: translateY(-5px);
        }
        
        .poll-header {
            background: var(--primary);
            color: white;
        }
        
        .step-number {
            width: 80px;
            height: 80px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: 700;
            margin: 0 auto 20px;
        }
        
        .cta-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
        }
        
        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        .footer-links a {
            color: #bbb;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="sticky-top bg-white shadow-sm">
        <nav class="navbar navbar-expand-lg navbar-light py-3">
            <div class="container">
                <a class="navbar-brand fw-bold fs-3 text-primary" href="#">
                    <i class="bi bi-bar-chart-fill me-2"></i>VoteDulu
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link active" ></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" > </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" ></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" ></a>
                        </li>
                    </ul>
                    
                   <div class="d-flex gap-2">
  <!-- Pastikan link login/register seperti ini -->
<a href="{{ route('login') }}" class="btn btn-primary">Login</a>
<a href="{{ route('register') }}" class="btn btn-outline-primary">Register</a>
</div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">
                        Platform Voting Online <span class="text-primary">Terpercaya</span>
                    </h1>
                    <p class="lead mb-4 text-muted">
                        VoteDulu memudahkan Anda membuat dan berpartisipasi dalam berbagai jajak pendapat secara online dengan sistem yang aman, transparan, dan mudah digunakan.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="/register" class="btn btn-primary btn-lg px-4">Mulai Sekarang</a>
                        <a href="#polls" class="btn btn-outline-primary btn-lg px-4">Jelajahi Voting</a>
                    </div>
                </div>
               <div class="col-lg-6 text-center">
 <div class="voting-animation">
    <div class="chart-bar" style="--color: #1e40af; --height: 120px; --delay: 0s;"></div>
    <div class="chart-bar" style="--color: #3b82f6; --height: 160px; --delay: 0.2s;"></div>
    <div class="chart-bar" style="--color: #bfdbfe; --height: 80px; --delay: 0.4s;"></div>
    <div class="chart-bar" style="--color: #1d4ed8; --height: 140px; --delay: 0.6s;"></div>
</div>
</div>

<style>
.voting-animation {
    display: flex;
    align-items: end;
    justify-content: center;
    gap: 20px;
    height: 200px;
    margin: 0 auto;
}

.chart-bar {
    width: 40px;
    height: var(--height);
    background: var(--color);
    border-radius: 5px;
    animation: growUp 1s ease-out var(--delay) both;
}

@keyframes growUp {
    from { height: 0; opacity: 0; }
    to { height: var(--height); opacity: 1; }
}
</style>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Mengapa Memilih VoteDulu?</h2>
                <p class="text-muted lead">Platform voting online dengan fitur lengkap untuk kebutuhan jajak pendapat Anda</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Aman & Terpercaya</h4>
                        <p class="text-muted">Keamanan data dan hasil voting terjamin dengan sistem enkripsi modern.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="feature-icon">
                            <i class="bi bi-lightning"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Cepat & Mudah</h4>
                        <p class="text-muted">Buat voting dalam hitungan menit dengan antarmuka yang intuitif.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center p-4">
                        <div class="feature-icon">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Analitik Real-time</h4>
                        <p class="text-muted">Pantau hasil voting secara real-time dengan grafik yang informatif.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Active Polls Section -->
    <section id="polls" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Jajak Pendapat Aktif</h2>
                <p class="text-muted lead">Ikuti voting yang sedang berlangsung dan suarakan pendapat Anda</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="card poll-card h-100">
                        <div class="card-header poll-header">
                            <h5 class="card-title mb-2">Pemilihan Ketua OSIS 2023</h5>
                            <div class="d-flex justify-content-between text-white-50 small">
                                <span><i class="bi bi-clock me-1"></i> 2 hari lagi</span>
                                <span><i class="bi bi-people me-1"></i> 542 peserta</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="poll1" id="option1">
                                    <label class="form-check-label" for="option1">Kandidat A - Andi Pratama</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="poll1" id="option2">
                                    <label class="form-check-label" for="option2">Kandidat B - Sari Indah</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="poll1" id="option3">
                                    <label class="form-check-label" for="option3">Kandidat C - Rizki Maulana</label>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <button class="btn btn-primary btn-vote">Vote Sekarang</button>
                                <small class="text-muted"><i class="bi bi-people me-1"></i> 542</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card poll-card h-100">
                        <div class="card-header poll-header">
                            <h5 class="card-title mb-2">Penilaian Kinerja Dosen Terbaik</h5>
                            <div class="d-flex justify-content-between text-white-50 small">
                                <span><i class="bi bi-clock me-1"></i> 5 hari lagi</span>
                                <span><i class="bi bi-people me-1"></i> 312 peserta</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="poll2" id="option4">
                                    <label class="form-check-label" for="option4">Dr. Ahmad Fauzi, M.Kom</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="poll2" id="option5">
                                    <label class="form-check-label" for="option5">Prof. Siti Rahayu, Ph.D</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="poll2" id="option6">
                                    <label class="form-check-label" for="option6">Dr. Budi Santoso, M.Sc</label>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <button class="btn btn-primary btn-vote">Vote Sekarang</button>
                                <small class="text-muted"><i class="bi bi-people me-1"></i> 312</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="card poll-card h-100">
                        <div class="card-header poll-header">
                            <h5 class="card-title mb-2">Pemilihan Menu Kantin Favorit</h5>
                            <div class="d-flex justify-content-between text-white-50 small">
                                <span><i class="bi bi-clock me-1"></i> 1 minggu lagi</span>
                                <span><i class="bi bi-people me-1"></i> 189 peserta</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="poll3" id="option7">
                                    <label class="form-check-label" for="option7">Nasi Goreng Spesial</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="poll3" id="option8">
                                    <label class="form-check-label" for="option8">Ayam Bakar Madu</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="poll3" id="option9">
                                    <label class="form-check-label" for="option9">Gado-gado</label>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <button class="btn btn-primary btn-vote">Vote Sekarang</button>
                                <small class="text-muted"><i class="bi bi-people me-1"></i> 189</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-3">Bagaimana Cara Kerjanya?</h2>
                <p class="text-muted lead">Hanya dengan 3 langkah mudah, Anda dapat membuat atau berpartisipasi dalam voting</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <div class="step-number">1</div>
                    <h4 class="fw-bold mb-3">Daftar / Masuk</h4>
                    <p class="text-muted">Buat akun atau masuk ke akun Anda yang sudah ada</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="step-number">2</div>
                    <h4 class="fw-bold mb-3">Buat atau Ikuti</h4>
                    <p class="text-muted">Buat voting baru atau ikuti voting yang sedang berlangsung</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="step-number">3</div>
                    <h4 class="fw-bold mb-3">Vote & Pantau</h4>
                    <p class="text-muted">Berikan suara Anda dan pantau hasilnya secara real-time</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5">
        <div class="container text-center">
            <h2 class="fw-bold mb-3">Siap Memulai Voting Anda?</h2>
            <p class="lead mb-4 opacity-75">Bergabunglah dengan ribuan pengguna yang telah mempercayakan VoteDulu untuk kebutuhan voting mereka</p>
            <div class="d-flex gap-3 justify-content-center flex-wrap">
                <a href="/register" class="btn btn-light btn-lg px-4">Buat Voting Sekarang</a>
                <a href="#" class="btn btn-outline-light btn-lg px-4">Pelajari Lebih Lanjut</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h4 class="fw-bold mb-3">VoteDulu</h4>
                    <p class="text-white-50 mb-3">Platform voting online terpercaya untuk berbagai kebutuhan jajak pendapat dengan sistem yang aman dan transparan.</p>
                    <div class="social-links d-flex gap-2">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-2">
                    <h5 class="fw-bold mb-3">Tautan Cepat</h5>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2"><a href="#">Beranda</a></li>
                        <li class="mb-2"><a href="#">Jajak Pendapat</a></li>
                        <li class="mb-2"><a href="#">Hasil Voting</a></li>
                        <li class="mb-2"><a href="#">Buat Voting</a></li>
                        <li class="mb-2"><a href="#">Tentang Kami</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="fw-bold mb-3">Bantuan</h5>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2"><a href="#">Pusat Bantuan</a></li>
                        <li class="mb-2"><a href="#">FAQ</a></li>
                        <li class="mb-2"><a href="#">Kebijakan Privasi</a></li>
                        <li class="mb-2"><a href="#">Syarat & Ketentuan</a></li>
                        <li class="mb-2"><a href="#">Hubungi Kami</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="fw-bold mb-3">Kontak</h5>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Jl. Teknologi No. 123, Jakarta</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i>+62 21 1234 5678</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i>info@votedulu.com</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 text-white-50">
            <div class="text-center text-white-50">
                <p class="mb-0">&copy; 2023 VoteDulu. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Voting functionality
        document.addEventListener('DOMContentLoaded', function() {
            const voteButtons = document.querySelectorAll('.btn-vote');
            
            voteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const card = this.closest('.card');
                    const radioButtons = card.querySelectorAll('input[type="radio"]');
                    let selected = false;
                    
                    // Check if any option is selected
                    radioButtons.forEach(radio => {
                        if (radio.checked) {
                            selected = true;
                        }
                    });
                    
                    if (!selected) {
                        alert('Silakan pilih salah satu opsi sebelum melakukan voting!');
                        return;
                    }
                    
                    // Simulate vote submission
                    this.textContent = 'Terima Kasih!';
                    this.disabled = true;
                    this.classList.remove('btn-primary');
                    this.classList.add('btn-success');
                    
                    // Disable all options
                    radioButtons.forEach(radio => {
                        radio.disabled = true;
                    });
                    
                    // Show success message
                    setTimeout(() => {
                        alert('Vote Anda telah berhasil dikirim!');
                    }, 500);
                });
            });
        });
    </script>
</body>
</html>
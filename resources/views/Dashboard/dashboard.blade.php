<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Bank Sampah SWSC</title>

<!-- Bootstrap CSS CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome untuk ikon (opsional) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<!-- Custom Style -->
<style>
    /* Mengatur margin atas untuk konten agar tidak terlalu rapat dengan navbar */
    body {
        padding-top: 56px; 
    }
    .navbar-custom {
        background-color: #1a237e;
    }
    /* Menggunakan min-height 100vh untuk mengisi layar, dikurangi tinggi navbar */
    .main-content {
        min-height: calc(100vh - 56px);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .text-custom-blue {
        color: #1a237e;
    }
    .btn-custom {
        background-color: #3f51b5;
        border-color: #3f51b5;
        transition: transform 0.3s ease;
    }
    .btn-custom:hover {
        transform: scale(1.05);
        background-color: #303f9f;
        border-color: #303f9f;
    }

    /* VISI MISI & ABOUT */
    .section-wrapper {
        background-color: #fff;
        padding: 60px 20px;
    }
    .section-header {
        text-align: center;
        margin-bottom: 40px;
        font-weight: bold;
        font-size: 2.2em;
        color: #1a237e;
    }
    .services-row {
        display: flex; /* <-- Menggunakan Flexbox */
        justify-content: center;
        align-items: stretch; /* <-- PENTING: Untuk menyamakan tinggi card */
        gap: 20px;
        margin-bottom: 60px;
        flex-wrap: wrap;
    }
    .service-item {
        flex: 1;
        padding: 0; /* Hapus padding di sini agar card mengisi penuh item */
        min-width: 300px; 
        text-align: justify;
    }
    
    /* PENTING: Untuk meratakan tengah paragraf ABOUT */
    .about-content {
        display: flex;
        flex-direction: column; 
        align-items: center; 
        text-align: center; 
    }
    .about-paragraph {
        max-width: 800px; 
        font-size: 1em;
        line-height: 1.6;
        color: #333;
        margin-bottom: 1.5em; 
    }
    .visi-misi-list p {
        margin-bottom: 0.5em;
        text-align: justify; 
    }
    .visi-misi-card {
        padding: 20px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        height: 100%; /* <-- PENTING: Memaksa card mengisi tinggi penuh item flexbox */
        display: flex;
        flex-direction: column;
    }
    .visi-misi-card h4 {
        color: #1a237e;
        font-weight: 700;
        margin-bottom: 15px;
        text-align: center;
    }
</style>

</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-lg fixed-top">
    <div class="container-fluid container-xl">
        <i class="fas fa-recycle text-white me-2 fa-lg"></i>
        <span class="navbar-brand mb-0 h1">BANK SAMPAH SWSC</span>
    </div>
</nav>

<!-- LANDING PAGE -->
<main class="main-content">
    <div class="container container-xl p-4">
        <div class="row align-items-center justify-content-between">

            <!-- Teks Hero Section -->
            <div class="col-md-6 text-md-start text-center mb-5 mb-md-0">
                <h1 class="display-3 fw-bolder text-dark lh-sm mb-3">
                    
                    SELAMAT DATANG DI <br>
                    <span class="text-custom-blue">BANK SAMPAH SWSC!</span>
                </h1>

                <p class="lead text-secondary mb-5">
                    Ubah barang tidak terpakai menjadi sesuatu yang lebih berharga.
                </p>

                <!-- Tombol START -->
                <a href="{{ route('login') }}" class="btn-start">
                    <button class="btn btn-custom text-white fw-bold py-3 px-5 rounded shadow-lg">
                        START
                    </button>
                </a>
            </div>

            <!-- Ilustrasi Hero Section -->
            <div class="col-md-6 d-flex justify-content-center">
                <img src="{{ asset('images/logo_swsc.png') }}" alt="Logo SWSC" class="hero-logo d-none d-sm-inline-block"
                     class="img-fluid rounded shadow-lg"
                     alt="Ilustrasi Bank Sampah Digital"
                     style="max-width: 85%;">
            </div>
        </div>
    </div>
</main>

<!-- VISI MISI SECTION -->
<section class="section-wrapper">
    <div class="container">

        <!-- JUDUL VISI MISI - Sudah Rata Tengah -->
        <div class="section-header">VISI MISI</div>

        <div class="services-row">

            <!-- Card Visi -->
            <div class="service-item">
                <div class="visi-misi-card">
                    <h4>Visi</h4>
                    <div class="visi-misi-list">
                        <p>Menjadi pusat unggulan pengelolaan limbah berkelanjutan yang islami berkemajuan, terpecaya, dan mandiri, berbasis ilmu pengetahuan dan inovasi teknologi, serta menjadi *green campus* terkemuka di tingkat nasional.</p>
                    </div>
                </div>
            </div>

            <!-- Card Misi -->
            <div class="service-item">
                 <div class="visi-misi-card">
                    <h4>Misi</h4>
                    <div class="visi-misi-list">
                        <p>1. Menanamkan nilai islami dalam budaya kebersihan kampus.</p>
                        <p>2. Menyelenggarakan pendidikan lingkungan dan kampanye *green campus*.</p>
                        <p>3. Mengembangkan riset dan inovasi teknologi pengelolaan limbah.</p>
                        <p>4. Melaksanakan pengabdian masyarakat berbasis lingkungan.</p>
                        <p>5. Mendorong kewirausahaan hijau melalui daur ulang dan produk ramah lingkungan.</p>
                        <p>6. Membangun jejaring dan kemitraan untuk mendukung implementasi program kampus hijau.</p>
                    </div>
                </div>
            </div>

        </div>

        <!-- ABOUT SECTION -->
        <div class="section-header">ABOUT</div>

        <!-- Paragraf ABOUT - Sudah Rata Tengah -->
        <div class="about-content">
            <div class="about-paragraph">
                SWSC adalah singkatan dari Sustainable Solution Center di Universitas Muhammadiyah Makassar (Unismuh), yang berfokus pada solusi pengelolaan sampah berkelanjutan. Bank sampah dan rumah kompos SWSC adalah inisiatif masyarakat yang berperan dalam pembangunan kesadaran lingkungan dan kewirausahaan hijau.
            </div>
        </div>

    </div>
</section>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
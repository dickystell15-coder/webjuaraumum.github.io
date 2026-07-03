<?php require 'includes/header.php'; ?>

<style>
    :root {
        --gold: #c9a13b;
        --gold-light: #e6c874;
        --navy: #0b1220;
        --navy-soft: #131c2e;
    }
    body { font-family: 'Inter', sans-serif; }
    .font-serif { font-family: 'Playfair Display', serif; }

    /* HERO */
    .hero-lux {
        position: relative;
        background: radial-gradient(1200px 500px at 20% -10%, #1c2941 0%, var(--navy) 55%), var(--navy);
        border-radius: 1.25rem;
        color: #f5f1e8;
        padding: 3.5rem 3rem;
        overflow: hidden;
        border: 1px solid rgba(201,161,59,.25);
    }
    .hero-lux::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(201,161,59,.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(201,161,59,.06) 1px, transparent 1px);
        background-size: 42px 42px;
        pointer-events: none;
    }
    .hero-lux::after {
        content: "";
        position: absolute;
        right: -60px; top: -60px;
        width: 260px; height: 260px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(201,161,59,.25) 0%, transparent 70%);
        pointer-events: none;
    }
    .kicker {
        letter-spacing: 3px;
        text-transform: uppercase;
        font-size: .72rem;
        color: var(--gold-light);
        font-weight: 600;
    }
    .gold-divider {
        width: 64px; height: 2px;
        background: linear-gradient(90deg, var(--gold), transparent);
        margin: 1.1rem 0 1.3rem;
    }
    .hero-lux h1 { font-size: clamp(1.6rem, 5vw, 2.4rem); line-height: 1.2; }
    .hero-lux p.lead-lux { color: rgba(245,241,232,.7); max-width: 620px; font-size: clamp(.88rem, 2.4vw, 1rem); }

    @media (max-width: 575.98px) {
        .hero-lux { padding: 2.2rem 1.4rem; border-radius: 1rem; }
        .hero-lux .btn { display: block; width: 100%; margin-left: 0 !important; margin-top: .6rem; }
        .step-num-lux { font-size: 1.3rem; }
        .section-title-lux { font-size: 1.25rem; }
    }

    /* SECTION HEADS */
    .section-kicker {
        letter-spacing: 2.5px;
        text-transform: uppercase;
        font-size: .7rem;
        font-weight: 600;
        color: var(--gold);
    }
    .section-title-lux {
        font-size: 1.5rem;
        color: var(--navy);
    }

    /* ABOUT CARD */
    .card-lux {
        border: 1px solid #ece4d0;
        border-radius: 1rem;
        background: #fffdf8;
        box-shadow: 0 10px 30px rgba(11,18,32,.05);
    }

    /* STEP CARDS */
    .step-lux {
        border: 1px solid #ece4d0;
        border-radius: .9rem;
        background: #fff;
        padding: 1.4rem;
        height: 100%;
        transition: all .2s ease;
        position: relative;
    }
    .step-lux:hover {
        border-color: var(--gold);
        box-shadow: 0 12px 28px rgba(201,161,59,.15);
        transform: translateY(-3px);
    }
    .step-num-lux {
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--gold);
        line-height: 1;
        margin-bottom: .6rem;
        display: block;
    }
    .step-lux .title { font-weight: 600; color: var(--navy); margin-bottom: .3rem; }
    .step-lux .desc { color: #6b7280; font-size: .86rem; }
    .pill-benefit, .pill-cost {
        display: inline-block;
        font-size: .68rem;
        font-weight: 600;
        padding: .15rem .55rem;
        border-radius: 999px;
        margin-right: .3rem;
    }
    .pill-benefit { background: #eaf6ee; color: #1e7a3d; }
    .pill-cost { background: #fdf1e3; color: #b0691a; }

    /* MENU SHORTCUTS */
    .menu-lux {
        text-decoration: none;
        border-radius: 1rem;
        display: block;
        padding: 1.5rem 1.25rem;
        background: linear-gradient(160deg, #ffffff 0%, #fdfbf5 100%);
        border: 1px solid #ece4d0;
        height: 100%;
        color: var(--navy);
        transition: all .2s ease;
    }
    .menu-lux:hover {
        color: var(--navy);
        border-color: var(--gold);
        box-shadow: 0 14px 30px rgba(201,161,59,.18);
        transform: translateY(-4px);
    }
    .menu-icon-lux {
        width: 46px; height: 46px;
        border-radius: .7rem;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.25rem;
        background: var(--navy);
        color: var(--gold-light);
        margin-bottom: 1rem;
    }
    .menu-lux .name { font-weight: 600; font-size: .95rem; }
    .menu-lux .sub { color: #9aa0aa; font-size: .78rem; }
    .menu-lux .arrow { color: var(--gold); font-size: .85rem; opacity: 0; transition: opacity .2s ease; }
    .menu-lux:hover .arrow { opacity: 1; }
</style>

<!-- HERO -->
<div class="hero-lux mb-5">
    <div class="position-relative">
        <span class="kicker"><i class="bi bi-gem me-1"></i> Sistem Pendukung Keputusan</span>
        <div class="gold-divider"></div>
        <h1 class="font-serif fw-bold mb-3">Pemilihan Juara Umum</h1>
        <p class="lead-lux mb-4">
            Menentukan juara umum secara objektif, terukur, dan transparan menggunakan
            metode <strong style="color:#f5f1e8;">Simple Additive Weighting (SAW)</strong> &mdash;
            disusun dari kriteria penilaian yang diberi bobot secara cermat.
        </p>
        <a href="ranking.php" class="btn btn-sm px-4 py-2 rounded-pill fw-semibold"
           style="background: var(--gold); color: var(--navy); border:none;">
            <i class="bi bi-trophy me-1"></i> Lihat Hasil Ranking
        </a>
        <a href="kriteria.php" class="btn btn-sm px-4 py-2 rounded-pill fw-semibold ms-2"
           style="background: transparent; color:#f5f1e8; border:1px solid rgba(245,241,232,.35);">
            Mulai Kelola Data
        </a>
    </div>
</div>

<!-- APA ITU SAW -->
<div class="card card-lux mb-5">
    <div class="card-body p-4 p-md-5">
        <div class="section-kicker mb-1">Tentang Metode</div>
        <h5 class="font-serif section-title-lux mb-3">Apa itu Metode SAW?</h5>
        <p class="text-muted mb-0" style="max-width: 760px;">
            Metode SAW dikenal juga dengan istilah metode penjumlahan terbobot. Konsep
            dasarnya adalah mencari penjumlahan terbobot dari rating kinerja pada setiap
            alternatif dari semua atribut/kriteria. Metode ini membutuhkan proses
            normalisasi matriks keputusan (X) ke suatu skala yang dapat diperbandingkan
            dengan semua rating alternatif yang ada.
        </p>
    </div>
</div>

<!-- LANGKAH-LANGKAH -->
<div class="mb-3">
    <div class="section-kicker mb-1">Metodologi</div>
    <h5 class="font-serif section-title-lux">Langkah-Langkah Perhitungan SAW</h5>
</div>
<div class="row g-3 mb-5">
    <div class="col-md-6 col-lg-4">
        <div class="step-lux">
            <span class="step-num-lux">01</span>
            <div class="title">Tentukan Kriteria</div>
            <div class="desc">Menentukan kriteria yang akan digunakan sebagai acuan pengambilan keputusan.</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="step-lux">
            <span class="step-num-lux">02</span>
            <div class="title">Tentukan Bobot &amp; Jenis</div>
            <div class="desc">Menentukan bobot untuk setiap kriteria serta jenisnya (Benefit atau Cost).</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="step-lux">
            <span class="step-num-lux">03</span>
            <div class="title">Susun Matriks Keputusan</div>
            <div class="desc">Membuat matriks berdasarkan nilai setiap alternatif pada setiap kriteria.</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="step-lux">
            <span class="step-num-lux">04</span>
            <div class="title">Normalisasi Matriks</div>
            <div class="desc">
                <span class="pill-benefit">Benefit</span> nilai &divide; nilai maksimal kolom.<br>
                <span class="pill-cost">Cost</span> nilai minimal kolom &divide; nilai.
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="step-lux">
            <span class="step-num-lux">05</span>
            <div class="title">Hitung Nilai Preferensi</div>
            <div class="desc">Mengalikan matriks ternormalisasi dengan bobot kriteria, lalu menjumlahkannya (V).</div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4">
        <div class="step-lux">
            <span class="step-num-lux">06</span>
            <div class="title">Tentukan Juara Umum</div>
            <div class="desc">Alternatif dengan nilai preferensi tertinggi merupakan alternatif terbaik.</div>
        </div>
    </div>
</div>

<!-- AKSES CEPAT MENU -->
<div class="mb-3">
    <div class="section-kicker mb-1">Navigasi</div>
    <h5 class="font-serif section-title-lux">Mulai Sekarang</h5>
</div>
<div class="row g-3 mb-2">
    <div class="col-6 col-md-4 col-lg-2">
        <a href="kriteria.php" class="menu-lux">
            <div class="menu-icon-lux"><i class="bi bi-sliders"></i></div>
            <div class="name">Data Kriteria</div>
            <div class="sub mb-2">Kelola bobot &amp; jenis</div>
            <span class="arrow">Buka <i class="bi bi-arrow-right"></i></span>
        </a>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <a href="alternatif.php" class="menu-lux">
            <div class="menu-icon-lux"><i class="bi bi-people"></i></div>
            <div class="name">Data Alternatif</div>
            <div class="sub mb-2">Kelola daftar peserta</div>
            <span class="arrow">Buka <i class="bi bi-arrow-right"></i></span>
        </a>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <a href="penilaian.php" class="menu-lux">
            <div class="menu-icon-lux"><i class="bi bi-clipboard-data"></i></div>
            <div class="name">Data Penilaian</div>
            <div class="sub mb-2">Input nilai per kriteria</div>
            <span class="arrow">Buka <i class="bi bi-arrow-right"></i></span>
        </a>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <a href="perhitungan.php" class="menu-lux">
            <div class="menu-icon-lux"><i class="bi bi-calculator"></i></div>
            <div class="name">Perhitungan SAW</div>
            <div class="sub mb-2">Lihat proses hitung</div>
            <span class="arrow">Buka <i class="bi bi-arrow-right"></i></span>
        </a>
    </div>
    <div class="col-6 col-md-4 col-lg-2">
        <a href="ranking.php" class="menu-lux">
            <div class="menu-icon-lux"><i class="bi bi-trophy"></i></div>
            <div class="name">Hasil Ranking</div>
            <div class="sub mb-2">Lihat juara umum</div>
            <span class="arrow">Buka <i class="bi bi-arrow-right"></i></span>
        </a>
    </div>
</div>

<div class="text-center mt-5 pt-4" style="border-top: 1px solid #ece4d0;">
    <div class="d-inline-flex align-items-center gap-2 text-muted" style="font-size:.82rem; letter-spacing:.4px;">
        <i class="bi bi-gem" style="color: var(--gold);"></i>
        <span>Powered by <strong style="color: var(--navy);">Dicky Wahyudi</strong> &amp; <strong style="color: var(--navy);">Wahyudi Bayu Pamungkas</strong></span>
    </div>
</div>

<?php require 'includes/footer.php'; ?>

<?php
include '../config/connection.php';

// Initialize search query
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
if (!empty($search)) {
    $stmt = $connect->prepare("SELECT * FROM achievements 
                               WHERE title LIKE ? OR description LIKE ? 
                               ORDER BY created_at DESC");
    $searchParam = "%" . $search . "%";
    $stmt->bind_param("ss", $searchParam, $searchParam);
} else {
    $stmt = $connect->prepare("SELECT * FROM achievements ORDER BY created_at DESC");
}

$stmt->execute();
$result = $stmt->get_result();
$no_results = ($result->num_rows === 0);

include './partials/header.php';
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penghargaan - Company Profile</title>
    <style>
        :root {
            --primary: #6a11cb;
            --secondary: #2575fc;
            --accent: #20c997;
            --light: #f8f9fa;
            --dark: #2c3e50;
            --gray: #6c757d;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
        }

        .achievements-hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 4rem 0;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .achievements-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.05)"/></svg>');
            background-size: cover;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .breadcrumb-nav {
            background: transparent;
            padding: 0;
            margin-bottom: 1.5rem;
        }

        .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .breadcrumb-item a:hover {
            color: white;
        }

        .breadcrumb-item.active {
            color: white;
        }

        .page-title {
            font-weight: 800;
            margin-bottom: 1rem;
            color: #fff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .page-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        .search-container {
            position: relative;
            max-width: 500px;
            margin: 0 auto;
        }

        .search-box {
            border-radius: 50px;
            padding: 0.8rem 1.5rem;
            border: 2px solid transparent;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .search-box:focus {
            border-color: var(--primary);
            box-shadow: 0 5px 20px rgba(106, 17, 203, 0.2);
        }

        .search-btn {
            position: absolute;
            right: 5px;
            top: 5px;
            border-radius: 50px;
            padding: 0.6rem 1.2rem;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            border: none;
            color: white;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.4);
        }

        .achievements-container {
            padding: 2rem 0;
        }

        .achievements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .achievements-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .achievements-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .card-img-container {
            position: relative;
            overflow: hidden;
            height: 220px;
        }

        .card-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .achievements-card:hover .card-img {
            transform: scale(1.1);
        }

        .card-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0) 60%);
            opacity: 0;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            padding: 20px;
        }

        .achievements-card:hover .card-overlay {
            opacity: 1;
        }

        .view-btn {
            background: rgba(255, 255, 255, 0.9);
            color: var(--primary);
            border: none;
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            transform: translateY(20px);
            opacity: 0;
            text-decoration: none;
        }

        .achievements-card:hover .view-btn {
            transform: translateY(0);
            opacity: 1;
        }

        .view-btn:hover {
            background: var(--primary);
            color: white;
        }

        .card-content {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-title {
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.8rem;
            font-size: 1.3rem;
            line-height: 1.4;
        }

        .card-excerpt {
            color: var(--gray);
            margin-bottom: 1.5rem;
            flex-grow: 1;
            line-height: 1.6;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: var(--gray);
        }

        .read-more-btn {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .read-more-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(61, 60, 63, 0.3);
            color: white;
        }

        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .no-results-icon {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 1.5rem;
        }

        .search-suggestions {
            margin-top: 2rem;
        }

        .suggestion-title {
            font-size: 1.1rem;
            margin-bottom: 1rem;
            color: var(--dark);
        }

        .suggestion-list {
            list-style: none;
            padding: 0;
        }

        .suggestion-list li {
            margin-bottom: 0.5rem;
        }

        .suggestion-list a {
            color: var(--primary);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .suggestion-list a:hover {
            color: var(--secondary);
            text-decoration: underline;
        }

        .results-info {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .results-count {
            font-weight: 600;
        }

        .clear-search {
            color: white;
            text-decoration: none;
            opacity: 0.8;
            transition: opacity 0.3s ease;
        }

        .clear-search:hover {
            opacity: 1;
        }

        .back-btn-container {
            margin-top: 3rem;
            text-align: right;
            padding-right: 1rem;
        }

        .back-btn {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .back-btn:hover {
            background: linear-gradient(to right, var(--secondary), var(--primary));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3);
        }

        /* Loading indicator */
        .search-loading {
            position: absolute;
            right: 60px;
            top: 50%;
            transform: translateY(-50%);
            display: none;
        }

        .search-loading.spinner-border {
            width: 20px;
            height: 20px;
            border-width: 2px;
        }

        @media (max-width: 768px) {
            .achievements-hero {
                padding: 3rem 0;
            }

            .achievements-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .results-info {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .search-loading {
                right: 50px;
            }
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <section class="achievements-hero">
        <div class="container">
            <div class="hero-content">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="breadcrumb-nav">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php#achievements">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Penghargaan</li>
                    </ol>
                </nav>

                <div class="text-center">
                    <h1 class="page-title display-4 fw-bold">Daftar Penghargaan</h1>
                    <p class="page-subtitle">
                        Daftar penghargaan SMKN 3 Banjar merupakan rangkuman berbagai prestasi yang berhasil diraih oleh siswa, guru, maupun sekolah dalam berbagai ajang kompetisi.
                    </p>

                    <!-- Search Form -->
                    <div class="search-container mt-4">
                        <form method="GET" action="list_achievements.php" class="position-relative" id="searchForm">
                            <input type="text" name="search" id="searchInput" class="form-control search-box"
                                placeholder="Cari penghargaan..." value="<?= htmlspecialchars($search) ?>" autocomplete="off">
                            <div class="search-loading spinner-border text-light" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <!-- <button type="submit" class="search-btn">
                                <i class="fas fa-search"></i>
                            </button> -->
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container achievements-container">
        <!-- Results Info -->
        <?php if (!empty($search)): ?>
            <div class="">
                <div class="d-flex align-items-center justify-content-center">
                  
                   
                        <?php if ($no_results): ?>
                            - <span class="text-danger">Tidak ada hasil yang ditemukan</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <!-- achievements List -->
        <?php if (!$no_results): ?>
            <div class="achievements-grid">
                <?php while ($achievements = $result->fetch_object()): ?>
                    <div class="achievements-card">
                        <div class="card-img-container">
                            <img src="../storages/achievements/<?= htmlspecialchars($achievements->image) ?>"
                                class="card-img"
                                alt="<?= htmlspecialchars($achievements->title) ?>">
                        </div>

                        <div class="card-content">
                            <h3 class="card-title"><?= htmlspecialchars($achievements->title) ?></h3>

                            <div class="card-excerpt">
                                <?= htmlspecialchars(mb_substr((string)($achievements->description ?? ''), 0, 100)) ?>...
                            </div>

                            <div class="card-meta">
                                <div class="meta-items">
                                    <span class="meta-item">
                                        <i class="far fa-calendar"></i>
                                        <?= date('d M Y', strtotime($achievements->created_at ?? 'now')) ?>
                                    </span>
                                </div>
                            </div>

                            <a href="./detail_achievements.php?id=<?= $achievements->id ?>&redirect=list_achievements.php"
                                class="read-more-btn mt-3">
                                <i class="fas fa-book-open me-1"></i> Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <!-- No Results -->
            <div class="no-results">
                <div class="no-results-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="mb-3">Tidak ada penghargaan yang ditemukan</h3>
                <p class="text-muted mb-4">
                    <?php if (!empty($search)): ?>
                        Maaf, tidak ada hasil yang sesuai dengan pencarian "<strong><?= htmlspecialchars($search) ?></strong>".
                    <?php else: ?>
                        Belum ada penghargaan yang tersedia saat ini.
                    <?php endif; ?>
                </p>

                <div class="search-suggestions">
                    <h4 class="suggestion-title">Saran:</h4>
                    <ul class="suggestion-list">
                        <li>Periksa ejaan kata kunci pencarian Anda</li>
                        <li>Coba gunakan kata kunci yang lebih umum</li>
                        <li>Jelajahi semua penghargaan yang tersedia</li>
                    </ul>
                </div>

                <a href="list_achievements.php" class="read-more-btn mt-4">
                    <i class="fas fa-list me-1"></i> Lihat Semua Penghargaan
                </a>
            </div>
        <?php endif; ?>

        <div class="back-btn-container">
            <a href="index.php#achievements" class="back-btn">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <?php include './partials/footer.php'; ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchForm = document.getElementById('searchForm');

            // Event listener untuk input - langsung submit tanpa delay
            searchInput.addEventListener('input', function() {
                searchForm.submit();
            });

            // Fokuskan ke input search saat halaman dimuat
            searchInput.focus();

            // Letakkan kursor di akhir teks yang sudah ada
            searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchForm = document.getElementById('searchForm');
            const searchLoading = document.querySelector('.search-loading');
            const searchBtn = document.querySelector('.search-btn');

            // Fokuskan pada input search dan letakkan kursor di akhir teks
            if (searchInput) {
                searchInput.focus();
                // Letakkan kursor di akhir teks yang sudah ada
                searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
            }

            // Animasi untuk kartu
            const cards = document.querySelectorAll('.achievements-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';

                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 + (index * 100));
            });

            // Tampilkan loading indicator hanya saat form disubmit
            searchForm.addEventListener('submit', function(e) {
                // Jika input kosong, jangan tampilkan loading
                if (searchInput.value.trim() === '') {
                    e.preventDefault();
                    return;
                }

                // Tampilkan loading indicator
                if (searchLoading) {
                    searchLoading.style.display = 'block';
                }

                // Nonaktifkan tombol sementara
                if (searchBtn) {
                    searchBtn.disabled = true;
                }
            });

            // Simpan posisi kursor saat mengetik
            if (searchInput) {
                let lastCursorPosition = searchInput.value.length;

                searchInput.addEventListener('click', function() {
                    lastCursorPosition = this.selectionStart;
                });

                searchInput.addEventListener('keyup', function() {
                    lastCursorPosition = this.selectionStart;
                });

                searchInput.addEventListener('input', function() {
                    // Pertahankan posisi kursor
                    this.setSelectionRange(lastCursorPosition, lastCursorPosition);
                });
            }
        });
    </script>
</body>

</html>
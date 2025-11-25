<?php
include '../config/connection.php';

// Initialize search query
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Build query
if (!empty($search)) {
    $stmt = $connect->prepare("SELECT * FROM announcements 
                               WHERE announcement_title LIKE ? OR announcement_description LIKE ? 
                               ORDER BY created_at DESC");
    $searchParam = "%" . $search . "%";
    $stmt->bind_param("ss", $searchParam, $searchParam);
} else {
    $stmt = $connect->prepare("SELECT * FROM announcements ORDER BY created_at DESC");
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
    <title>Daftar Pengumuman - Company Profile</title>
    <style>
        .page-title {
            font-weight: 800;

            opacity: 0.9;

            margin: 0 auto;
            color: #fff;

        }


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

        .announcements-hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 4rem 0;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .announcements-hero::before {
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

        .announcements-container {
            padding: 2rem 0;
        }

        .announcements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .announcements-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .announcements-card:hover {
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

        .announcements-card:hover .card-img {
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

        .announcements-card:hover .card-overlay {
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

        .announcements-card:hover .view-btn {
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
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3);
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

        @media (max-width: 768px) {
            .announcements-hero {
                padding: 3rem 0;
            }

            .announcements-grid {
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
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <section class="announcements-hero">
        <div class="container">
            <div class="hero-content">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="breadcrumb-nav">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php#announcements">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pengumuman</li>
                    </ol>
                </nav>

                <div class="text-center">
                    <h1 class="page-title display-4 -bold">Daftar Pengumuman</h1>
                    <p class="page-subtitle">
                        Informasi terbaru dan penting seputar kegiatan serta pengumuman resmi SMK Negeri 3 Banjar.
                    </p>

                    <!-- Search Form -->
                    <div class="search-container mt-4">
                        <form id="searchForm" method="GET" action="list_announcements.php" class="position-relative">
                            <input type="text" id="searchInput" name="search" class="form-control search-box"
                                placeholder="Cari Pengumuman..." value="<?= htmlspecialchars($search) ?>">
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container announcements-container">
        <!-- Results Info -->
        <?php if (!empty($search)): ?>
            <div class="results-info">
                <span class="results-count">
                    Ditemukan <?= $result->num_rows ?> hasil untuk "<strong><?= htmlspecialchars($search) ?></strong>"
                </span>
                <a href="list_announcements.php" class="clear-search">Hapus Pencarian</a>
            </div>
        <?php endif; ?>

        <!-- announcements List -->
        <?php if (!$no_results): ?>
            <div class="announcements-grid">
                <?php while ($announcements = $result->fetch_object()): ?>
                    <div class="announcements-card">
                        <div class="card-img-container">
                            <img src="../storages/announcements/<?= htmlspecialchars($announcements->announcement_image) ?>"
                                class="card-img"
                                alt="<?= htmlspecialchars($announcements->announcement_title) ?>">
                        </div>

                        <div class="card-content">
                            <h3 class="card-title"><?= htmlspecialchars($announcements->announcement_title) ?></h3>

                            <div class="card-meta">
                                <div class="meta-items">
                                    <span class="meta-item">
                                        <i class="far fa-calendar"></i>
                                        <?= date('d M Y', strtotime($announcements->created_at ?? 'now')) ?>
                                    </span>
                                </div>
                            </div>

                            <div class="article-body mt-2">
                                <?= htmlspecialchars(mb_substr((string)($announcements->announcement_description ?? ''), 0, 100)) ?>...
                            </div>

                            <a href="./ditail_announcements.php?id=<?= $announcements->id ?>&redirect=list_announcements.php"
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
                <h3 class="mb-3">Tidak ada Pengumuman yang ditemukan</h3>
                <p class="text-muted mb-4">
                    <?php if (!empty($search)): ?>
                        Maaf, tidak ada hasil yang sesuai dengan pencarian "<strong><?= htmlspecialchars($search) ?></strong>".
                    <?php else: ?>
                        Belum ada Pengumuman yang tersedia saat ini.
                    <?php endif; ?>
                </p>

                <div class="search-suggestions">
                    <h4 class="suggestion-title">Saran:</h4>
                    <ul class="suggestion-list">
                        <li>Periksa ejaan kata kunci pencarian Anda</li>
                        <li>Coba gunakan kata kunci yang lebih umum</li>
                        <li>Jelajahi semua Pengumuman yang tersedia</li>
                    </ul>
                </div>

                <a href="list_announcements.php" class="read-more-btn mt-4">
                    <i class="fas fa-list me-1"></i> Lihat Semua Pengumuman
                </a>
            </div>

        <?php endif; ?>

        <div class="d-flex justify-content-end mt-3">
            <a href="index.php#announcements" class="back-btn">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <?php include './partials/footer.php'; ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const searchForm = document.getElementById('searchForm');

            if (searchInput && searchForm) {
                // Submit otomatis setiap kali user mengetik
                searchInput.addEventListener('input', function() {
                    searchForm.submit();
                });

                // Fokus ke search saat load
                if (searchInput.value) {
                    searchInput.focus();
                    searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
                }
            }
        });
    </script>

    <script>
        // Animasi untuk kartu
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.announcements-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';

                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 100 + (index * 100));
            });

            // Focus pada search input
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput && searchInput.value) {
                searchInput.focus();
                searchInput.select();
            }
        });
    </script>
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
</body>

</html>

<style>
    .back-btn-container {
        position: fixed;
        bottom: 20px;
        /* jarak dari bawah */
        right: 20px;
        /* jarak dari kanan */
        z-index: 9999;
        /* biar selalu di atas konten */
    }

    .back-btn {
        display: inline-block;
        background: linear-gradient(45deg, var(--primary), var(--secondary));
        color: #fff;
        padding: 10px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    .back-btn:hover {
        background: var(--secondary);
        transform: translateY(-2px);
    }
</style>
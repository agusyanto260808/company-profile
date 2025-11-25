<?php
include '../config/connection.php';

// Initialize search query
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Tentukan kolom tanggal yg benar
$dateColumn = "created_at"; // GANTI sesuai nama kolom di tabel galleries

// Build base query
if (!empty($search)) {
    $stmt = $connect->prepare("SELECT * FROM galleries WHERE title LIKE ? ORDER BY $dateColumn DESC");
    $searchParam = "%" . $search . "%";
    $stmt->bind_param("s", $searchParam);
} else {
    $stmt = $connect->prepare("SELECT * FROM galleries ORDER BY $dateColumn DESC");
}

$stmt->execute();
$result = $stmt->get_result();
$no_results = ($result->num_rows === 0);

include './partials/header.php';
?>

<style>
    .results-count {
        font-weight: 600;
    }

    .results-info {
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    :root {
        --primary-color: #6a11cb;
        --secondary-color: #2575fc;
        --accent-color: #ff6b6b;
        --text-color: #2d3436;
        --light-bg: #f8f9fa;
        --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        --hover-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
    }

    body {
        background-color: var(--light-bg);
        font-family: 'Poppins', sans-serif;
        color: var(--text-color);
    }

    .page-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        color: white;
        padding: 4rem 0 3rem;
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
        text-align: center;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%23ffffff' fill-opacity='0.1' d='M0,128L48,117.3C96,107,192,85,288,112C384,139,480,213,576,218.7C672,224,768,160,864,138.7C960,117,1056,139,1152,149.3C1248,160,1344,160,1392,160L1440,160L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
        background-size: cover;
        background-position: center;
    }

    .search-container {
        width: 100%;
        max-width: 400px;
        margin: 0 auto;
        position: relative;
    }

    .search-container .form-control {
        border-radius: 30px;
        padding: 12px 20px;
        border: 2px solid #e9ecef;
        padding-right: 50px;
        transition: border-color 0.3s ease;
    }

    .search-container .form-control:focus {
        box-shadow: none;
        border-color: var(--primary-color);
    }

    .search-container .btn {
        position: absolute;
        right: 5px;
        top: 50%;
        transform: translateY(-50%);
        border-radius: 50%;
        width: 40px;
        height: 40px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-color);
        border: 2px solid var(--primary-color);
        transition: all 0.3s ease;
    }

    .search-container .btn:hover {
        background: var(--secondary-color);
        border-color: var(--secondary-color);
    }

    .galleries-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        height: 100%;
        background: white;
        display: flex;
        flex-direction: column;
    }

    .galleries-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--hover-shadow);
    }

    .galleries-card-img-container {
        width: 100%;
        height: 220px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .galleries-card-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .galleries-card:hover .galleries-card-img-container img {
        transform: scale(1.05);
    }

    .galleries-card-body {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 90px;
    }

    .galleries-card-title {
        font-weight: 700;
        font-size: 1.1rem;
        margin: 0;
        color: var(--text-color);
        text-align: center;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.4;
    }

    .back-btn-container {
        margin-top: 3rem;
        text-align: right;
        padding-right: 1rem;
    }

    .back-btn {
        background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 30px;
        font-weight: 500;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .back-btn:hover {
        background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3);
    }

    .no-results {
        padding: 4rem 1rem;
        text-align: center;
        background: white;
        border-radius: 16px;
        box-shadow: var(--card-shadow);
    }

    .no-results-icon {
        font-size: 4rem;
        color: #dee2e6;
        margin-bottom: 1.5rem;
    }

    .search-info {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: var(--card-shadow);
        border-left: 4px solid var(--primary-color);
        text-align: center;
    }

    .section-title {
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: white;
    }

    .section-subtitle {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1.1rem;
    }

    @media (max-width: 768px) {
        .page-header {
            padding: 2.5rem 0 2rem;
        }

        .search-container {
            max-width: 100%;
        }

        .galleries-card-img-container {
            height: 200px;
        }

        .galleries-card-body {
            padding: 1rem;
            min-height: 80px;
        }

        .galleries-card-title {
            font-size: 1rem;
        }
    }
</style>

<!-- Page Header -->
<div class="page-header">
    <div class="container position-relative">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="section-title">Galeri Kami</h1>
                <p class="section-subtitle">Jelajahi koleksi gambar dan momen menarik yang telah kami kumpulkan.</p>
            </div>
        </div>

        <div class="row justify-content-center mt-4">
            <div class="col-lg-6">
                <!-- Search Form -->
                <div class="search-container">
                    <form method="GET" action="list_galleries.php" class="d-flex position-relative" id="searchForm">
                        <input type="text" name="search" id="searchInput" class="form-control" placeholder="Cari galeri..."
                            value="<?= htmlspecialchars($search) ?>" autocomplete="off">
                        <!-- <button class="btn" type="submit">
                            <i class="bi bi-search"></i>
                        </button> -->
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5">
    <!-- Pencarian Info -->
    <?php if (!empty($search)): ?>
        <div class="results-info">
            <span class="results-count">
                Ditemukan <?= $result->num_rows ?> hasil untuk "<strong><?= htmlspecialchars($search) ?></strong>"
            </span>
            <a href="list_galleries.php" class="clear-search">Hapus Pencarian</a>
        </div>
    <?php endif; ?>

    <!-- Galleries List -->
    <?php if (!$no_results): ?>
        <div class="row g-4">
            <?php while ($galleries = $result->fetch_object()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="galleries-card">
                        <div class="galleries-card-img-container">
                            <img src="../storages/galleries/<?= htmlspecialchars($galleries->image) ?>"
                                alt="<?= htmlspecialchars($galleries->title) ?>">
                        </div>

                        <div class="galleries-card-body">
                            <h5 class="galleries-card-title"><?= htmlspecialchars($galleries->title) ?></h5>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="no-results">
            <div class="no-results-icon">
                <i class="bi bi-image-alt"></i>
            </div>
            <h4 class="text-muted mb-3">Tidak ada galeri yang ditemukan</h4>
            <p class="text-muted mb-4">Silakan coba dengan kata kunci lain atau lihat semua galeri kami.</p>
            <a href="list_galleries.php" class="btn btn-primary">
                <i class="bi bi-grid me-1"></i> Lihat Semua Galeri
            </a>
        </div>
    <?php endif; ?>

    <!-- Tombol Kembali di Bawah -->
    <div class="back-btn-container">
        <a href="index.php#galleries" class="back-btn">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>
</div>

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

<?php include './partials/footer.php'; ?>
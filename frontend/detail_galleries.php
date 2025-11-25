<?php
include '../config/connection.php';

$id = (int)($_GET['id'] ?? 0);

// Query galeri detail
$stmt = $connect->prepare("SELECT * FROM galleries WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$galleries = $result->fetch_object();

if (!$galleries) {
    die("<div class='alert alert-danger text-center py-4'>Data tidak ditemukan</div>");
}

$redirect = $_GET['redirect'] ?? 'list_galleries.php';

include './partials/header.php';
?>

<style>
    body {
        background-color: #f8f9fa;
        font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
        line-height: 1.6;
    }

    /* ========== Hero Section ========== */
    .galleries-hero {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        color: white;
        padding: 5rem 0 4rem;
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
    }

    .galleries-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.05)"/></svg>');
        background-size: cover;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .galleries-title {
        font-weight: 800;
        margin-bottom: 1rem;
        color: #fff;
        /* judul jadi putih */
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .galleries-meta {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
        opacity: 0.9;
    }

    .breadcrumb-wrapper {
        margin-top: 15px;
    }

    .breadcrumb {
        background: transparent;
        margin: 0;
        padding: 0;
        font-size: 0.95rem;
        justify-content: center;
    }

    .breadcrumb-item+.breadcrumb-item::before {
        content: "/";
        color: rgba(255, 255, 255, 0.7);
        margin: 0 8px;
    }

    .breadcrumb-item a {
        color: rgba(255, 255, 255, 0.85);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .breadcrumb-item a:hover {
        color: #fff;
    }

    .breadcrumb-item.active {
        color: #fff;
        font-weight: 600;
    }

    /* ========== Konten Utama ========== */
    .galleries-image {
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        margin: 2rem 0 3rem;
        border: 5px solid white;
        max-height: 600px;
        width: 100%;
        object-fit: contain;
    }

    .galleries-content {
        font-size: 1.05rem;
        line-height: 1.8;
        background: white;
        padding: 2rem 2.5rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 3rem;
    }

    .galleries-content p {
        margin-bottom: 1.5rem;
    }

    .action-bar {
        display: flex;
        justify-content: flex-end;
        padding-top: 1.5rem;
        border-top: 1px solid #e9ecef;
        margin-top: 2rem;
    }

    /* ========== Tombol konsisten ========== */
    .btn-back,
    .btn-read {
        background: linear-gradient(45deg, #6a11cb, #2575fc);
        border: none;
        border-radius: 25px;
        padding: 10px 22px;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(106, 17, 203, 0.3);
        text-decoration: none;
        min-width: 150px;
        /* biar ukuran tombol rata */
        text-align: center;
    }

    .btn-back:hover,
    .btn-read:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(106, 17, 203, 0.4);
        color: white;
    }

    /* ========== Related Section ========== */
    .related-section {
        padding: 3rem 0;
    }

    .section-title {
        position: relative;
        padding-bottom: 1rem;
        margin-bottom: 2.5rem;
        font-weight: 700;
        color: #2c3e50;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 80px;
        height: 4px;
        background: linear-gradient(45deg, #6a11cb, #2575fc);
        border-radius: 2px;
    }

    .related-card {
        transition: all 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
        border: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .related-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .related-img {
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s ease;
        width: 100%;
    }

    .related-card:hover .related-img {
        transform: scale(1.05);
    }

    .related-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .related-title {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.8rem;
        font-size: 1.1rem;
        line-height: 1.4;
        flex-grow: 1;
    }

    .related-meta {
        color: #6c757d;
        font-size: 0.85rem;
        margin-bottom: 1.2rem;
    }

    .related-body .btn-read {
        align-self: flex-start;
    }
</style>

<body>
    <!-- Hero Section -->
    <section class="galleries-hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center hero-content">
                    <h1 class="galleries-title display-4 fw-bold">
                        <?= htmlspecialchars($galleries->title) ?>
                    </h1>
                    <div class="galleries-meta">
                        <div class="meta-item">
                            <i class="far fa-calendar"></i>
                            <span><?= date('d M Y', strtotime($galleries->created_at ?? 'now')) ?></span>
                        </div>
                    </div>
                    <nav aria-label="breadcrumb" class="breadcrumb-wrapper">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item">
                                <a href="index.php#galleries"><i class="fas fa-home me-1"></i> Home</a>
                            </li>
                            <li class="breadcrumb-item"><a href="list_galleries.php">Galeri</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Detail</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Content -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <!-- Gambar -->
                <div class="text-center">
                    <img src="../storages/galleries/<?= htmlspecialchars($galleries->image) ?>"
                        class="img-fluid galleries-image"
                        alt="<?= htmlspecialchars($galleries->title) ?>">
                </div>

                <!-- Deskripsi -->
                <article class="galleries-content">
                    <?= $galleries->description ?>
                    <div class="action-bar">
                        <a href="<?= htmlspecialchars($redirect) ?>" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali ke Galeri
                        </a>
                    </div>
                </article>

                <!-- Related -->
                <section class="related-section">
                    <h2 class="section-title"><i class="fas fa-images me-2"></i> Galeri Terkait</h2>
                    <div class="row">
                        <?php
                        $relatedStmt = $connect->prepare("
                            SELECT id, title, image,description, created_at 
                            FROM galleries 
                            WHERE id != ? 
                            ORDER BY id DESC 
                            LIMIT 3
                        ");
                        $relatedStmt->bind_param("i", $id);
                        $relatedStmt->execute();
                        $relatedResult = $relatedStmt->get_result();

                        if ($relatedResult && $relatedResult->num_rows > 0):
                            while ($related = $relatedResult->fetch_object()):
                        ?>
                                <div class="col-md-4 mb-4 d-flex">
                                    <div class="card related-card flex-fill">
                                        <img src="../storages/galleries/<?= htmlspecialchars($related->image) ?>"
                                            class="card-img-top related-img"
                                            alt="<?= htmlspecialchars($related->title) ?>">
                                        <div class="related-body">
                                            <h5 class="related-title"><?= htmlspecialchars($related->title) ?></h5>
                                            <div class="related-meta">
                                                <i class="far fa-calendar me-1"></i>
                                                <?= date('d M Y', strtotime($related->created_at)) ?>
                                            </div>
                                            <p class="related-preview flex-grow-1">
                                                <?= htmlspecialchars(mb_substr((string)($related->description ?? ''), 0, 100)) ?>...
                                            </p>
                                            <a href="?id=<?= $related->id ?>" class="btn-read">
                                                Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                        <?php endwhile;
                        endif; ?>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <?php include './partials/footer.php'; ?>
</body>

</html>
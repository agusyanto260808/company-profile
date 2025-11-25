<?php
include '../config/connection.php';

$id = (int)($_GET['id'] ?? 0);

// Ambil data announcements berdasarkan id
$qSelect = "SELECT * FROM announcements WHERE id = $id";
$result  = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$announcements = $result->fetch_object();
if (!$announcements) {
    die("<div class='alert alert-danger'>Data tidak ditemukan</div>");
}

$redirect = $_GET['redirect'] ?? 'list_announcements.php';
?>

<?php include './partials/header.php'; ?>

<style>
    .announcements-title {
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        color: #fff;
    }

    .breadcrumb-wrapper {
        margin-top: 10px;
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
        color: rgba(0, 0, 0, 0.7);
        margin: 0 8px;
    }

    .breadcrumb-item a {
        color: #fff;
        text-decoration: none;
        transition: color 0.3s;
    }

    .breadcrumb-item a:hover {
        color: #e0e0e0;
    }

    .breadcrumb-item.active {
        color: #fff;
        font-weight: 600;
    }

    .announcements-title {
        font-size: 2.5rem;
        /* tadinya display-4 terlalu besar */
        margin-bottom: 1rem;
    }



    body {
        background-color: #f8f9fa;
        font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
        line-height: 1.6;
    }

    .announcements-hero {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        color: white;
        padding: 5rem 0 4rem;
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

    .announcements-title {
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
    }

    .announcements-meta {
        display: flex;
        align-items: center;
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

    .announcements-image {
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        margin: 2rem 0 3rem;
        border: 5px solid white;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .announcements-image:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    }

    .announcements-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #444;
        background: white;
        padding: 2.5rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 3rem;
    }

    .announcements-content p {
        margin-bottom: 1.8rem;
    }

    .announcements-content h2,
    .announcements-content h3,
    .announcements-content h4 {
        color: #2c3e50;
        margin: 2.5rem 0 1.5rem;
        font-weight: 700;
    }

    .announcements-content blockquote {
        border-left: 4px solid #6a11cb;
        padding-left: 1.5rem;
        margin: 2rem 0;
        font-style: italic;
        color: #6c757d;
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 0 10px 10px 0;
    }

    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem 0;
        border-top: 1px solid #e9ecef;
        margin-top: 3rem;
    }

    .author-badge {
        background: linear-gradient(45deg, #6a11cb, #2575fc);
        color: white;
        padding: 8px 20px;
        border-radius: 25px;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(106, 17, 203, 0.2);
    }

    .btn-back {
        background: linear-gradient(45deg, #6a11cb, #2575fc);
        border: none;
        border-radius: 50px;
        padding: 10px 25px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(106, 17, 203, 0.3);
    }

    .btn-back:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(106, 17, 203, 0.4);
        color: white;
    }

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
    }

    .related-card:hover .related-img {
        transform: scale(1.05);
    }

    .related-body {
        padding: 1.5rem;
    }

    .related-title {
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.8rem;
        font-size: 1.1rem;
        line-height: 1.4;
    }

    .related-meta {
        color: #6c757d;
        font-size: 0.85rem;
        margin-bottom: 1.2rem;
    }

    .btn-read {
        background: linear-gradient(45deg, #6a11cb, #2575fc);
        border: none;
        border-radius: 25px;
        padding: 8px 20px;
        color: white;
        font-weight: 500;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .btn-read:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3);
        color: white;
    }

    @media (max-width: 768px) {
        .announcements-hero {
            padding: 3rem 0 2rem;
        }

        .announcements-title {
            font-size: 2rem;
        }

        .announcements-content {
            padding: 1.5rem;
        }

        .action-bar {
            flex-direction: column;
            gap: 1.5rem;
            text-align: center;
        }
    }
</style>

<body>
    <!-- Hero Section -->
    <section class="announcements-hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center hero-content">
                    <h1 class="announcements-title display-4 fw-bold">
                        <?= htmlspecialchars($announcements->announcement_title) ?>
                    </h1>

                    <div class="announcements-meta">
                        <div class="meta-item">
                            <i class="far fa-calendar"></i>
                            <span><?= date('d M Y', strtotime($announcements->created_at ?? 'now')) ?></span>
                        </div>
                    </div>

                    <nav aria-label="breadcrumb" class="breadcrumb-wrapper">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item">
                                <a href="index.php#announcements"><i class="fas fa-home me-1"></i> Home</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="list_announcements.php">Pengumuman</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Detail</li>
                        </ol>
                    </nav>

                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Gambar Utama -->
                <div class="text-center">
                    <img src="../storages/announcements/<?= htmlspecialchars($announcements->announcement_image) ?>"
                        class="img-fluid announcements-image w-100"
                        alt="<?= htmlspecialchars($announcements->announcement_title) ?>">
                </div>

                <!-- Konten Artikel -->
                <!-- Konten Artikel -->
                <article class="announcements-content">
                    <?php if (!empty($announcements->head)): ?>
                        <div class="lead fw-semibold mb-4" style="font-size: 1.3rem; color: #6a11cb;">
                            <?= htmlspecialchars($announcements->head) ?>
                        </div>
                    <?php endif; ?>

                    <div class="article-body">
                        <?= !empty($announcements->announcement_description)
                            ? nl2br(htmlspecialchars($announcements->announcement_description))
                            : '<em>Tidak ada deskripsi</em>' ?>
                    </div>

                    <!-- Action Bar -->
                    <div class="action-bar">
                        <div class="author-info">
                            <span class="author-badge">
                                <i class="fas fa-user-edit"></i>
                                Ditulis oleh <?= htmlspecialchars($announcements->author ?? 'Admin') ?>
                            </span>
                        </div>

                        <a href="<?= htmlspecialchars($redirect) ?>" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </article>

                <!-- Related Articles -->
                <section class="related-section">
                    <h2 class="section-title">
                        <i class="fas fa-book-open me-2"></i> Artikel Terkait
                    </h2>

                    <div class="row">
                        <?php
                        $relatedQuery = "SELECT id, announcement_title, announcement_image, announcement_description, created_at 
                         FROM announcements 
                         WHERE id != $id 
                         ORDER BY created_at DESC 
                         LIMIT 3";
                        $relatedResult = mysqli_query($connect, $relatedQuery);

                        if ($relatedResult && $relatedResult->num_rows > 0):
                            while ($related = $relatedResult->fetch_object()):
                        ?>
                                <div class="col-lg-4 col-md-6 mb-4">
                                    <div class="card related-card h-100">
                                        <img src="../storages/announcements/<?= htmlspecialchars($related->announcement_image) ?>"
                                            class="card-img-top related-img"
                                            alt="<?= htmlspecialchars($related->announcement_title) ?>">

                                        <div class="card-body related-body d-flex flex-column">
                                            <h5 class="related-title">
                                                <?= htmlspecialchars($related->announcement_title) ?>
                                            </h5>
                                            <div class="related-meta mb-2">
                                                <i class="far fa-calendar me-1"></i>
                                                <?= date('d M Y', strtotime($related->created_at)) ?>
                                            </div>
                                            <p class="related-desc flex-grow-1">
                                                <?= htmlspecialchars(mb_substr((string)($related->announcement_description ?? ''), 0, 100)) ?>...
                                            </p>

                                            <a href="?id=<?= $related->id ?>" class="btn btn-read mt-auto">
                                                Baca Selengkapnya <i class="fas fa-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            endwhile;
                        else:
                            ?>
                            <div class="col-12 text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3"></i>
                                    <p>Tidak ada artikel terkait</p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

            </div>
        </div>
    </div>

    <?php include './partials/footer.php'; ?>

    <script>
        // Smooth scroll untuk anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Animasi fade in untuk konten
        document.addEventListener('DOMContentLoaded', function() {
            const contentElements = document.querySelectorAll('.announcements-content, .related-card');
            contentElements.forEach((element, index) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';

                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, 100 + (index * 100));
            });
        });
    </script>
</body>

</html>

<style>
    .announcements-image {
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        margin: 2rem 0 3rem;
        border: 5px solid white;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        max-height: 600px;
        /* Biar ga terlalu tinggi */
        width: 100%;
        height: auto;
        /* Biar sesuai ukuran asli */
        object-fit: contain;
        /* tampil full tanpa crop */
    }

    .related-img {
        height: 220px;
        /* agak besar biar mirip utama */
        width: 100%;
        object-fit: cover;
        /* tetap crop rapih */
        transition: transform 0.5s ease;
    }
</style>
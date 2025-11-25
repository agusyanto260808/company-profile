<?php
include '../config/connection.php';

$id = (int)($_GET['id'] ?? 0);

// Ambil data majors berdasarkan id
$qSelect = "SELECT * FROM majors WHERE id = $id";
$result  = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$majors = $result->fetch_object();
if (!$majors) {
    die("<div class='alert alert-danger'>Data tidak ditemukan</div>");
}

$redirect = $_GET['redirect'] ?? 'list_majors.php';
?>

<?php include './partials/header.php'; ?>

<style>
    .breadcrumb .active {
        color: #ffffffff !important;
        /* kuning emas biar mencolok */
        font-weight: 700;
        text-shadow: 0 0 6px rgba(203, 203, 203, 0.6);
    }

    body {
        background-color: #f8f9fa;
        font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #333;
        line-height: 1.6;
    }

    .majors-hero {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        color: white;
        padding: 5rem 0 4rem;
        margin-bottom: 3rem;
        position: relative;
        overflow: hidden;
    }

    .majors-hero::before {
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

    .majors-title {
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 1.5rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        color: #fff;
        /* ✅ judul jadi putih */
    }


    .majors-meta {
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

    .majors-image {
        border-radius: 20px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        margin: 2rem 0 3rem;
        border: 5px solid white;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
    }

    .majors-image:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    }

    .majors-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #444;
        background: white;
        padding: 2.5rem;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 3rem;
    }

    .majors-content p {
        margin-bottom: 1.8rem;
    }

    .majors-content h2,
    .majors-content h3,
    .majors-content h4 {
        color: #2c3e50;
        margin: 2.5rem 0 1.5rem;
        font-weight: 700;
    }

    .majors-content blockquote {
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
        display: block;
        width: 100%;
        height: 180px;
        /* seragam */
        object-fit: contain;
        /* biar logo tidak gepeng */
        background: #fff;
        /* untuk logo transparan */
        padding: 15px;
        margin: 0 auto;
        border-bottom: 1px solid #eee;
        border-radius: 10px;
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
        .majors-hero {
            padding: 3rem 0 2rem;
        }

        .majors-title {
            font-size: 2rem;
        }

        .majors-content {
            padding: 1.5rem;
        }

        .action-bar {
            flex-direction: column;
            gap: 1.5rem;
            text-align: center;
        }
    }

    /* Container untuk gambar utama */
    .majors-image-container {
        width: 100%;
        height: 400px;
        /* atur seragam tinggi gambar utama */
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        border: 5px solid #fff;
        margin: 2rem 0 3rem;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    /* Gambar utama */
    .majors-image {
        max-width: 39%;
        max-height: 50%;
        object-fit: contain;
        /* biar logo/foto tidak gepeng */
        padding: 20px;
    }

    /* Gambar pada related card */
    .related-img {
        width: 100%;
        height: 80px;
        /* seragam tinggi gambar related */
        object-fit: contain;
        background: #fff;
        padding: 15px;
        display: block;
        margin: 0 auto;
        border-bottom: 1px solid #eee;
    }

    /* Related image polos tanpa background card */
    .relatedi-img {
        width: 70%;
        height: 180px;
        /* tinggi seragam */
        object-fit: cover;
        /* gambar jadi penuh */
        border: none;
        /* hilangkan border */
        padding: 0;
        /* hilangkan padding */
        display: block;
        margin: 0 auto;
        border-radius: 10px;
        /* opsional: sudut melengkung */
    }
</style>

<body>
    <!-- Hero Section -->
    <section class="majors-hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10 text-center hero-content">
                    <h1 class="majors-title display-4 fw-bold text-white">
                        <?= htmlspecialchars($majors->major_name) ?>
                    </h1>

                    <div class="majors-meta">
                        <!-- <div class="meta-item">
                            <i class="far fa-calendar"></i>
                            <span><?= date('d M Y', strtotime($majors->created_at ?? 'now')) ?></span>
                        </div> -->
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                <li class="breadcrumb-item">
                                    <a href="index.php#majors"><i class="fas fa-home me-1"></i> Home</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="list_majors.php"><i class="fas fa-book me-1"></i> Jurusan</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    Detail
                                </li>
                            </ol>
                        </nav>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Gambar Utama -->
                <div class="container text-center">

                    <img src="../storages/majors/<?= htmlspecialchars($majors->major_image) ?>"
                        class="majors-image"
                        alt="<?= htmlspecialchars($majors->major_name) ?>">
                </div>
                <!-- Konten Artikel -->
                <article class="majors-content">
                    <?php if (!empty($majors->head)): ?>
                        <div class="lead fw-semibold mb-4" style="font-size: 1.3rem; color: #6a11cb;">
                            <?= $majors->head ?>
                        </div>
                    <?php endif; ?>

                    <div class="article-body">
                        <?= $majors->major_description ?>
                    </div>

                    <!-- Action Bar -->
                    <div class="action-bar">
                        <div class="author-info">
                            <span class="author-badge">
                                <i class="fas fa-user-edit"></i>
                                Ditulis oleh <?= htmlspecialchars($majors->author ?? 'Admin') ?>
                            </span>
                        </div>

                        <a href="<?= htmlspecialchars($redirect) ?>" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </article>

                <!-- Related Articles -->
                <!-- Related Articles -->
                <section class="related-section">
                    <h2 class="section-title">
                        <i class="fas fa-book-open me-2"></i> Artikel Terkait
                    </h2>

                    <div class="row">
                        <?php
                        $relatedQuery = "SELECT id, major_name, major_image, major_description, created_at 
                         FROM majors 
                         WHERE id != $id 
                         ORDER BY created_at DESC 
                         LIMIT 3";
                        $relatedResult = mysqli_query($connect, $relatedQuery);

                        if ($relatedResult && $relatedResult->num_rows > 0):
                            while ($related = $relatedResult->fetch_object()):
                        ?>
                                <div class="col-lg-4 col-md-6 mb-4 d-flex">
                                    <div class="card related-card h-100 w-100">
                                        <img src="../storages/majors/<?= htmlspecialchars($related->major_image) ?>"
                                            class="card-img-top related-img"
                                            alt="<?= htmlspecialchars($related->major_name) ?>">

                                        <div class="card-body related-body d-flex flex-column">
                                            <h5 class="related-title"><?= htmlspecialchars($related->major_name) ?></h5>

                                            <!-- <div class="related-meta mb-2">
                                                <i class="far fa-calendar me-1"></i>
                                                <?= date('d M Y', strtotime($related->created_at ?? 'now')) ?>
                                            </div> -->

                                            <div class="article-body mb-3 flex-grow-1">
                                                <?= htmlspecialchars(mb_substr((string)($related->major_description ?? ''), 0, 100)) ?>...
                                            </div>

                                            <a href="?id=<?= $related->id ?>" class="btn btn-read mt-auto align-self-start">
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
            const contentElements = document.querySelectorAll('.majors-content, .related-card');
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
    /* Breadcrumb di dalam hero */
    .majors-meta {
        display: flex;
        flex-direction: column;
        /* tumpuk biar lebih rapi */
        align-items: center;
        gap: 10px;
        /* jarak antar item */
    }

    .breadcrumb {
        background: transparent;
        padding: 0;
        margin: 0;
        font-size: 0.95rem;
    }

    .breadcrumb-item+.breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.6);
        /* pemisah / */
        content: "/";
        padding: 0 8px;
    }

    .breadcrumb a {
        color: #fff;
        /* default putih */
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .breadcrumb a:hover {
        color: #00ff88;
        /* hijau neon saat hover */
    }

    .breadcrumb .active {
        color: rgba(255, 255, 255, 0.7);
        /* abu lembut */
        font-weight: 500;
    }

    .majors-image {
        max-width: 50%;
        max-height: 100%;
        object-fit: contain;
        padding: 20px;
    }


    .majors-image-container:hover .majors-image {
        transform: scale(1.05);
        /* efek zoom halus */
    }

    /* Gambar pada related card */
    .related-img {
        display: block;
        width: 100%;
        height: 150px;
        /* seragam */
        object-fit: contain;
        /* biar logo utuh */
        background: #fff;
        /* kalau logo transparan */
        padding: 15px;
        margin: 0 auto;
        border-bottom: 1px solid #eee;
    }

    .related-img {
        width: 100%;
        height: 200px;
        /* Tinggi seragam biar rapi */
        object-fit: contain;
        /* Menjaga logo tidak ketarik */
        background: #fff;
        /* Biar ada background putih untuk logo transparan */
        padding: 20px;
        /* Kasih ruang biar logonya tidak mepet */
        border-bottom: 1px solid #eee;
        /* Pemisah antara gambar & isi card */
    }

    .related-img {
        display: block;
        max-width: 100%;
        max-height: 180px;
        /* batas tinggi logo */
        width: auto;
        height: auto;
        margin: 0 auto;
        /* center horizontal */
        object-fit: contain;
        background: #fff;
        padding: 15px;
        /* jarak biar gak mepet */
    }
</style>
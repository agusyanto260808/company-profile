<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

$current_page   = basename($_SERVER['PHP_SELF']);
$current_folder = basename(dirname($_SERVER['PHP_SELF']));

// Helper untuk cek admin
function isAdmin()
{
  return isset($_SESSION['user_email']) && $_SESSION['user_email'] === 'agus@gmail.com';
}
?>

<!--  Body Wrapper -->
<div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6"
  data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">

  <!-- Sidebar Start -->
  <aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
      <!-- Logo -->
      <div class="brand-logo d-flex align-items-center justify-content-between mb-2">
        <a href="../dashboard/index.php" class="text-nowrap logo-img d-flex align-items-center">
          <img src="../../template-admin/src/assets/images/logos/logo smk.png" width="50" alt="Logo SMK" class="p-1" />
          <span class="ms-2 fw-bold text-dark">SMK Negeri 3 Banjar</span>
        </a>
        <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
          <i class="ti ti-x fs-8"></i>
        </div>
      </div>

      <!-- Sidebar navigation-->
      <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
        <ul id="sidebarnav">

          <!-- Dashboard -->
          <li class="sidebar-item">
            <a class="sidebar-link <?= $current_folder === 'dashboard' ? 'active' : '' ?>"
              href="../dashboard/index.php">
              <span><i class="ti ti-layout-dashboard"></i></span>
              <span class="hide-menu">Dashboard</span>
            </a>
          </li>

          <!-- Menu hanya untuk Admin -->
          <?php if (isAdmin()): ?>
            <li class="sidebar-item">
              <a class="sidebar-link <?= $current_folder === 'about' ? 'active' : '' ?>"
                href="../about/index.php">
                <span><i class="ti ti-info-circle"></i></span>
                <span class="hide-menu">Tentang Kami</span>
              </a>
            </li>
          <?php endif; ?>

          <!-- Menu Umum -->
          <li class="sidebar-item">
            <a class="sidebar-link <?= $current_folder === 'achievements' ? 'active' : '' ?>"
              href="../achievements/index.php">
              <span><i class="ti ti-trophy"></i></span>
              <span class="hide-menu">Penghargaan</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a class="sidebar-link <?= $current_folder === 'announcements' ? 'active' : '' ?>"
              href="../announcements/index.php">
              <span><i class="ti ti-bell"></i></span>
              <span class="hide-menu">Pengumuman</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a class="sidebar-link <?= $current_folder === 'blog' ? 'active' : '' ?>"
              href="../blog/index.php">
              <span><i class="ti ti-news"></i></span>
              <span class="hide-menu">Berita</span>
            </a>
          </li>

          <!-- Menu hanya untuk Admin -->
          <?php if (isAdmin()): ?>
            <li class="sidebar-item">
              <a class="sidebar-link <?= $current_folder === 'contact' ? 'active' : '' ?>"
                href="../contact/index.php">
                <span><i class="ti ti-phone"></i></span>
                <span class="hide-menu">Kontak</span>
              </a>
            </li>
          <?php endif; ?>

          <!-- Menu Umum -->
          <li class="sidebar-item">
            <a class="sidebar-link <?= $current_folder === 'galleries' ? 'active' : '' ?>"
              href="../galleries/index.php">
              <span><i class="ti ti-photo"></i></span>
              <span class="hide-menu">Galeri</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a class="sidebar-link <?= $current_folder === 'message' ? 'active' : '' ?>"
              href="../message/index.php">
              <span><i class="ti ti-mail"></i></span>
              <span class="hide-menu">Pesan</span>
            </a>
          </li>

          <li class="sidebar-item">
            <a class="sidebar-link <?= $current_folder === 'testimonials' ? 'active' : '' ?>"
              href="../testimonials/index.php">
              <span><i class="ti ti-message-dots"></i></span>
              <span class="hide-menu">Testimoni</span>
            </a>
          </li>

          <!-- Menu hanya untuk Admin -->
          <?php if (isAdmin()): ?>
            <li class="sidebar-item">
              <a class="sidebar-link <?= $current_folder === 'headmasters' ? 'active' : '' ?>"
                href="../headmasters/index.php">
                <span><i class="ti ti-building"></i></span>
                <span class="hide-menu">Kepala Sekolah</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link <?= $current_folder === 'majors' ? 'active' : '' ?>"
                href="../majors/index.php">
                <span><i class="ti ti-school"></i></span>
                <span class="hide-menu">Jurusan</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link <?= $current_folder === 'social_media' ? 'active' : '' ?>"
                href="../social_media/index.php">
                <span><i class="ti ti-share"></i></span>
                <span class="hide-menu">Sosial Media</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link <?= $current_folder === 'teachers' ? 'active' : '' ?>"
                href="../teachers/index.php">
                <span><i class="ti ti-users"></i></span>
                <span class="hide-menu">Guru</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link <?= $current_folder === 'visi_missions' ? 'active' : '' ?>"
                href="../visi_missions/index.php">
                <span><i class="ti ti-target-arrow"></i></span>
                <span class="hide-menu">Visi & Misi</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link <?= $current_folder === 'users' ? 'active' : '' ?>"
                href="../users/index.php">
                <span><i class="ti ti-user"></i></span>
                <span class="hide-menu">User</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link <?= $current_folder === 'user_activity' ? 'active' : '' ?>"
                href="../user_activity/index.php">
                <span><i class="ti ti-activity"></i></span>
                <span class="hide-menu">Aktivitas</span>
              </a>
            </li>
          <?php endif; ?>

        </ul>
      </nav>
      <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
  </aside>
  <!--  Sidebar End -->
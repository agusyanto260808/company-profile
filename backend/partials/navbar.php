<div class="body-wrapper">
  <?php if (!isset($activePage)) {
    $activePage = '';
  } ?>

  <!--  Header Start -->
  <header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light shadow-navbar">
      <div class="navbar-collapse justify-content-end px-0" id="navbarNav">

        <!-- Search Box -->
        <!-- <div class="search-container me-auto ms-3">
          <?php if (in_array($activePage, ['index'])): ?>
            <form method="GET" id="searchForm">
              <div class="input-group">
                <span class="input-group-text bg-light border-0">
                  <i class="ti ti-search"></i>
                </span>
                <input type="text" name="search" class="form-control border-0 bg-light" placeholder="Cari..."
                  value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
                  aria-label="Search" id="searchInput">
              </div>
            </form>
          <?php endif; ?>
        </div> -->

        <!-- Admin Dropdown -->
        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
          <li class="nav-item me-3 d-flex align-items-center">
            <!-- Nama + Role di kiri -->
            <span class="fw-semibold text-dark d-none d-md-inline">
              <?= htmlspecialchars($_SESSION['admin_role'] ?? 'Guest'); ?>
            </span>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link d-flex align-items-center px-2 py-1 rounded-pill admin-dropdown" href="javascript:void(0)"
              id="drop2" data-bs-toggle="dropdown" aria-expanded="false">

              <!-- Avatar -->
              <img src="https://t4.ftcdn.net/jpg/00/65/77/27/360_F_65772719_A1UV5kLi5nCEWI0BNLLiFaBPEkUbv5Fv.jpg"
                alt="Admin"
                width="38"
                height="38"
                class="rounded-circle me-2 border border-2 border-primary">

              <!-- Icon Dropdown -->
              <i class="ti ti-chevron-down ms-1 text-muted"></i>
            </a>
            <!-- Dropdown Menu -->
            <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
              <div class="message-body">
                <a href="../../actions/auth/logout.php" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
              </div>
            </div>
          </li>
        </ul>

      </div>
    </nav>
  </header>
  <!--  Header End -->

  <div class="container-fluid">
    <style>
      /* Avatar */
      .navbar .nav-item img {
        border-radius: 50%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
      }

      .navbar .nav-item img:hover {
        transform: scale(1.05);
        box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
      }

      /* Navbar shadow */
      .shadow-navbar {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      }

      /* Search box */
      .search-container {
        width: 300px;
      }

      .search-container .input-group {
        border-radius: 20px;
        background-color: #f8f9fa;
        padding: 5px;
      }

      .search-container .form-control:focus {
        box-shadow: none;
        background-color: #f8f9fa;
      }

      .search-container .input-group-text {
        background-color: transparent;
        border: none;
      }

      /* Admin dropdown */
      .admin-dropdown {
        transition: background-color 0.2s ease, box-shadow 0.2s ease;
      }

      .admin-dropdown:hover {
        background-color: #f1f5f9;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
      }

      /* Responsive */
      @media (max-width: 768px) {
        .search-container {
          width: 200px;
        }
      }
    </style>
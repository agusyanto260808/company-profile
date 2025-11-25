<script src="../../template-admin/src/assets/libs/jquery/dist/jquery.min.js"></script>
<script src="../../template-admin/src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../template-admin/src/assets/js/sidebarmenu.js"></script>
<script src="../../template-admin/src/assets/js/app.min.js"></script>
<script src="../../template-admin/src/assets/libs/apexcharts/dist/apexcharts.min.js"></script>
<script src="../../template-admin/src/assets/libs/simplebar/dist/simplebar.js"></script>
<script src="../../template-admin/src/assets/js/dashboard.js"></script>

<!-- jQuery & DataTables JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // === Toggle Password ===
        const togglePassword = document.querySelector('#togglePassword');
        if (togglePassword) {
            const passwordInput = document.querySelector('#passwordInput');
            const icon = togglePassword.querySelector('i');

            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                if (type === 'password') {
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                } else {
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                }
            });
        }

        // === DataTables ===
        var table = $("table").DataTable({
            pageLength: 5,
            lengthMenu: [5, 10, 20, 50, 100],
            dom: 'Bfrtip',

        });

        // === Custom Search Input dengan debounce ===
        let searchTimeout;
        $('#searchInput').on('input', function() {
            clearTimeout(searchTimeout);
            const searchValue = $(this).val();

            searchTimeout = setTimeout(function() {
                table.search(searchValue).draw();
            }, 400); // tunggu 400ms setelah berhenti mengetik
        });

        // Isi otomatis jika ada parameter ?search di URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('search')) {
            const searchValue = urlParams.get('search');
            $('#searchInput').val(searchValue);
            table.search(searchValue).draw();
        }
    });
    // Live search dengan debounce
    let searchTimeout;
    $('#searchInput').on('input', function() {
        clearTimeout(searchTimeout);
        const searchValue = $(this).val();

        searchTimeout = setTimeout(function() {
            table.search(searchValue).draw();
        }, 400);
    });
</script>



<style>
    /* Sembunyikan filter default DataTables */
    .dataTables_filter {
        display: none;
    }

    /* Input pencarian custom */
    #searchInput {
        padding: 8px 12px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        width: 300px;
        margin-bottom: 15px;
    }

    /* Loading indikator (kalau mau dipakai) */
    .search-loading {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid #f3f3f3;
        border-top: 2px solid #3498db;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-left: 10px;
        vertical-align: middle;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    /* Tombol export */
    .dt-buttons {
        margin-bottom: 15px;
    }

    .dt-buttons .btn {
        margin-right: 5px;
    }
</style>
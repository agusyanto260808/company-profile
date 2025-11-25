<?php
include '../../app.php'; // << ini yang penting, biar $connect tersedia

if (!isset($_GET['id'])) {
    echo "
<script>
alert('Tidak bisa memilih Id ini');
window.location.href='../../pages/testimonials/index.php';
</script>
";
    exit;
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM testimonials WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$testimonials = $result->fetch_object();
if (!$testimonials) {
    die("Data tidak ditemukan");
}

<?php
include '../../app.php'; // << ini yang penting, biar $connect tersedia

if (!isset($_GET['id'])) {
    echo "
<script>
alert('Tidak bisa memilih Id ini');
window.location.href='../../pages/galleries/index.php';
</script>
";
    exit;
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM galleries WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$galleries = $result->fetch_object();
if (!$galleries) {
    die("Data tidak ditemukan");
}

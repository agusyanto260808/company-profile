<?php
include '../../app.php'; // << ini yang penting, biar $connect tersedia

if (!isset($_GET['id'])) {
    echo "
<script>
alert('Tidak bisa memilih Id ini');
window.location.href='../../pages/majors/index.php';
</script>
";
    exit;
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM majors WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$majors = $result->fetch_object();
if (!$majors) {
    die("Data tidak ditemukan");
}

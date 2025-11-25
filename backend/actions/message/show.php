<?php
include '../../app.php'; // << ini yang penting, biar $connect tersedia

if (!isset($_GET['id'])) {
    echo "
<script>
alert('Tidak bisa memilih Id ini');
window.location.href='../../pages/message/index.php';
</script>
";
    exit;
}

$id = $_GET['id'];

$qSelect = "SELECT * FROM message WHERE id='$id'";
$result = mysqli_query($connect, $qSelect) or die(mysqli_error($connect));

$message = $result->fetch_object();
if (!$message) {
    die("Data tidak ditemukan");
}

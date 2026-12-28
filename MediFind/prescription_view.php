<?php
session_start();
include 'database.php';

if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    exit("Access denied.");
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = mysqli_prepare($conn,
    "SELECT prescription_file FROM prescriptions WHERE prescription_id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    http_response_code(404);
    exit("Prescription not found.");
}

$filename = basename($row['prescription_file']);
$path = __DIR__ . "/uploads/prescriptions/" . $filename;

if (!is_file($path)) {
    http_response_code(404);
    exit("File not found.");
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $path);
finfo_close($finfo);

if (!in_array($mime, ['image/jpeg', 'image/png', 'application/pdf'])) {
    http_response_code(403);
    exit("Invalid file type.");
}

header("Content-Type: " . $mime);
header("Content-Disposition: inline; filename=\"prescription\"");
header("X-Content-Type-Options: nosniff");

readfile($path);
exit();
?>
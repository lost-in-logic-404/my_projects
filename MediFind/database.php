<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "medifind_db"
);

if (!$conn) {
    die("Database connection failed");
}
?>
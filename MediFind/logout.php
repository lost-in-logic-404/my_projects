<?php
session_start();

$_SESSION = [];

session_destroy();

echo "<script>
    alert('You have logged out successfully!');
    window.location.href = 'login.php';
</script>";

exit;
?>


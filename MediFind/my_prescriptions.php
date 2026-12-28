<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = mysqli_prepare($conn,
    "SELECT * FROM prescriptions WHERE user_id = ? ORDER BY prescription_id DESC"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

include 'header.php';
?>

<style>
.prescription-list {
    max-width: 850px;
    margin: 30px auto;
}

.prescription-card {
    background: white;
    padding: 20px;
    margin-bottom: 15px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.status {
    font-weight: bold;
    color: #087f5b;
}

.prescription-card a {
    color: #087f5b;
}
</style>

<div class="prescription-list">

    <h2>My Prescriptions</h2>

    <a href="upload_prescription.php">Upload New Prescription</a>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <div class="prescription-card">

                <h3>Prescription #<?php echo $row['prescription_id']; ?></h3>

                <p>
                    Uploaded:
                    <?php echo htmlspecialchars($row['uploaded_at']); ?>
                </p>

                <p>
                    Notes:
                    <?php echo htmlspecialchars($row['notes'] ?? 'None'); ?>
                </p>

                <p class="status">
                    Status: <?php echo htmlspecialchars($row['status']); ?>
                </p>

            </div>

        <?php } ?>

    <?php } else { ?>

        <p>You have not uploaded any prescriptions yet.</p>

    <?php } ?>

</div>

<?php
mysqli_stmt_close($stmt);
include 'footer.php';
?>
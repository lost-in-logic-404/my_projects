<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['upload'])) {

    $user_id = $_SESSION['user_id'];
    $notes = trim($_POST['notes']);

    if (!isset($_FILES['prescription']) || $_FILES['prescription']['error'] != 0) {
        $message = "Please select a prescription file.";
    } else {

        $file = $_FILES['prescription'];
        $allowed = ['image/jpeg', 'image/png', 'application/pdf'];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $file_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($file_type, $allowed)) {
            $message = "Only JPG, PNG and PDF files are allowed.";
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $message = "File size must be less than 5 MB.";
        } else {

            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = bin2hex(random_bytes(16)) . "." . strtolower($extension);

            $folder = "uploads/prescriptions/";
            $destination = $folder . $filename;

            if (move_uploaded_file($file['tmp_name'], $destination)) {

                $stmt = mysqli_prepare($conn,
                    "INSERT INTO prescriptions (user_id, prescription_file, notes)
                     VALUES (?, ?, ?)"
                );

                mysqli_stmt_bind_param($stmt, "iss", $user_id, $filename, $notes);

                if (mysqli_stmt_execute($stmt)) {
                    $message = "Prescription uploaded successfully!";
                } else {
                    unlink($destination);
                    $message = "Unable to save prescription.";
                }

                mysqli_stmt_close($stmt);

            } else {
                $message = "File upload failed.";
            }
        }
    }
}

include 'header.php';
?>

<style>
.prescription-box {
    max-width: 550px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.prescription-box h2 {
    color: #087f5b;
    text-align: center;
}

.prescription-box input,
.prescription-box textarea {
    width: 100%;
    padding: 12px;
    margin: 12px 0;
    border: 1px solid #ccc;
    border-radius: 7px;
    box-sizing: border-box;
}

.prescription-box button {
    width: 100%;
    padding: 12px;
    background: #087f5b;
    color: white;
    border: none;
    border-radius: 7px;
    cursor: pointer;
}

.message {
    text-align: center;
    color: #087f5b;
    margin: 15px 0;
}
</style>

<div class="prescription-box">

    <h2>Upload Prescription</h2>

    <p>Upload your doctor's prescription for verification by authorized pharmacy staff.</p>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Select Prescription</label>

        <input type="file" name="prescription"
               accept=".jpg,.jpeg,.png,.pdf" required>

        <label>Additional Notes</label>

        <textarea name="notes" rows="4"
                  placeholder="Enter any additional information"></textarea>

        <button type="submit" name="upload">Upload Prescription</button>

    </form>

    <p style="text-align:center;">
        <a href="my_prescriptions.php">View My Prescriptions</a>
    </p>

</div>

<?php include 'footer.php'; ?>
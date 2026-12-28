<?php
session_start();
include 'database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if (isset($_POST['verify'])) {

    $prescription_id = (int)$_POST['prescription_id'];
    $medicine_id = (int)$_POST['medicine_id'];

    $check = mysqli_prepare($conn,
        "SELECT prescription_id FROM prescriptions
         WHERE prescription_id = ?"
    );

    mysqli_stmt_bind_param($check, "i", $prescription_id);
    mysqli_stmt_execute($check);
    $check_result = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($check_result) > 0 && $medicine_id > 0) {

        $medicine_check = mysqli_prepare($conn,
            "SELECT medicine_id FROM medicines WHERE medicine_id = ?"
        );

        mysqli_stmt_bind_param($medicine_check, "i", $medicine_id);
        mysqli_stmt_execute($medicine_check);
        $medicine_result = mysqli_stmt_get_result($medicine_check);

        if (mysqli_num_rows($medicine_result) > 0) {

            mysqli_begin_transaction($conn);

            $insert = mysqli_prepare($conn,
                "INSERT IGNORE INTO prescription_medicines
                 (prescription_id, medicine_id)
                 VALUES (?, ?)"
            );

            mysqli_stmt_bind_param($insert, "ii",
                $prescription_id, $medicine_id
            );

            if (mysqli_stmt_execute($insert)) {

                $update = mysqli_prepare($conn,
                    "UPDATE prescriptions
                     SET status = 'Verified'
                     WHERE prescription_id = ?"
                );

                mysqli_stmt_bind_param($update, "i", $prescription_id);

                if (mysqli_stmt_execute($update)) {
                    mysqli_commit($conn);
                    $message = "Prescription verified successfully.";
                } else {
                    mysqli_rollback($conn);
                    $message = "Unable to verify prescription.";
                }

                mysqli_stmt_close($update);

            } else {
                mysqli_rollback($conn);
                $message = "Unable to save prescribed medicine.";
            }

            mysqli_stmt_close($insert);

        } else {
            $message = "Please select a valid medicine.";
        }

        mysqli_stmt_close($medicine_check);

    } else {
        $message = "Invalid prescription or medicine.";
    }

    mysqli_stmt_close($check);
}

if (isset($_POST['reject'])) {

    $prescription_id = (int)$_POST['prescription_id'];

    mysqli_begin_transaction($conn);

    $delete = mysqli_prepare($conn,
        "DELETE FROM prescription_medicines
         WHERE prescription_id = ?"
    );

    mysqli_stmt_bind_param($delete, "i", $prescription_id);
    mysqli_stmt_execute($delete);
    mysqli_stmt_close($delete);

    $stmt = mysqli_prepare($conn,
        "UPDATE prescriptions
         SET status = 'Rejected'
         WHERE prescription_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $prescription_id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_commit($conn);
        $message = "Prescription rejected successfully.";
    } else {
        mysqli_rollback($conn);
        $message = "Unable to reject prescription.";
    }

    mysqli_stmt_close($stmt);
}

if (isset($_POST['pending'])) {

    $prescription_id = (int)$_POST['prescription_id'];

    mysqli_begin_transaction($conn);

    $delete = mysqli_prepare($conn,
        "DELETE FROM prescription_medicines
         WHERE prescription_id = ?"
    );

    mysqli_stmt_bind_param($delete, "i", $prescription_id);
    mysqli_stmt_execute($delete);
    mysqli_stmt_close($delete);

    $stmt = mysqli_prepare($conn,
        "UPDATE prescriptions
         SET status = 'Pending'
         WHERE prescription_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $prescription_id);

    if (mysqli_stmt_execute($stmt)) {
        mysqli_commit($conn);
        $message = "Prescription status changed to Pending.";
    } else {
        mysqli_rollback($conn);
        $message = "Unable to update prescription.";
    }

    mysqli_stmt_close($stmt);
}

$result = mysqli_query($conn,
    "SELECT prescriptions.*, users.name, users.email
     FROM prescriptions
     INNER JOIN users
     ON prescriptions.user_id = users.id
     ORDER BY prescriptions.prescription_id DESC"
);

$medicines = mysqli_query($conn,
    "SELECT medicine_id, medicine_name
     FROM medicines
     ORDER BY medicine_name"
);
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Prescriptions | MediFind</title>

<style>
* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f9f6;
    margin: 0;
    padding: 25px;
    color: #203b32;
}

.container {
    max-width: 1250px;
    margin: auto;
}

h2 {
    text-align: center;
    color: #087f5b;
    margin-bottom: 25px;
}

.message {
    text-align: center;
    color: #087f5b;
    background: #e2f5eb;
    padding: 12px;
    border-radius: 7px;
}

.table-container {
    overflow-x: auto;
    background: white;
    padding: 15px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

th {
    background: #087f5b;
    color: white;
}

tr:hover {
    background: #f5fbf7;
}

select {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    margin-bottom: 7px;
    width: 150px;
}

button {
    padding: 8px 12px;
    border: none;
    background: #087f5b;
    color: white;
    cursor: pointer;
    border-radius: 5px;
    margin: 3px;
}

button:hover {
    opacity: 0.85;
}

.reject {
    background: #c0392b;
}

.pending {
    background: #777;
}

a {
    color: #087f5b;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    text-decoration: underline;
}

.status {
    font-weight: bold;
}
</style>

</head>

<body>

<div class="container">

    <h2>Manage Prescriptions</h2>

    <?php if ($message != "") { ?>

        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>

    <div class="table-container">

        <table>

            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Email</th>
                <th>Prescription</th>
                <th>Notes</th>
                <th>Status</th>
                <th>Verify Medicine</th>
            </tr>

            <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td>
                            <?php echo $row['prescription_id']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['email']); ?>
                        </td>

                        <td>
                            <a href="prescription_view.php?id=<?php echo $row['prescription_id']; ?>"
                               target="_blank">
                                View Prescription
                            </a>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['notes'] ?? 'None'); ?>
                        </td>

                        <td class="status">
                            <?php echo htmlspecialchars($row['status']); ?>
                        </td>

                        <td>

                            <form method="POST">

                                <input type="hidden"
                                       name="prescription_id"
                                       value="<?php echo $row['prescription_id']; ?>">

                                <select name="medicine_id" required>

                                    <option value="">Select Medicine</option>

                                    <?php
                                    mysqli_data_seek($medicines, 0);

                                    while ($med = mysqli_fetch_assoc($medicines)) {
                                    ?>

                                        <option value="<?php echo $med['medicine_id']; ?>">
                                            <?php echo htmlspecialchars($med['medicine_name']); ?>
                                        </option>

                                    <?php } ?>

                                </select>

                                <br>

                                <button type="submit" name="verify">
                                    Verify
                                </button>

                                <button type="submit" name="reject"
                                        class="reject">
                                    Reject
                                </button>

                                <button type="submit" name="pending"
                                        class="pending">
                                    Pending
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="7">
                        No prescriptions uploaded yet.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <br>

    <a href="admin_dashboard.php">← Back to Admin Dashboard</a>

</div>

</body>
</html>
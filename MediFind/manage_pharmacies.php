<?php
session_start();
include 'database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";
$edit_pharmacy = null;

if (isset($_POST['add_pharmacy'])) {
    $pharmacy_name = trim($_POST['pharmacy_name']);
    $address = trim($_POST['address']);
    $contact_number = trim($_POST['contact_number']);
    $email = trim($_POST['email']);

    if ($pharmacy_name == "" || $address == "" || $contact_number == "" || $email == "") {
        $message = "Please fill all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Enter a valid email address.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO pharmacies (pharmacy_name, address, contact_number, email) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $pharmacy_name, $address, $contact_number, $email);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Pharmacy added successfully.";
        } else {
            $message = "Unable to add pharmacy. Please check the database.";
        }
    }
}

if (isset($_POST['update_pharmacy'])) {
    $id = (int)$_POST['pharmacy_id'];
    $pharmacy_name = trim($_POST['pharmacy_name']);
    $address = trim($_POST['address']);
    $contact_number = trim($_POST['contact_number']);
    $email = trim($_POST['email']);

    if ($pharmacy_name == "" || $address == "" || $contact_number == "" || $email == "") {
        $message = "Please fill all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Enter a valid email address.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE pharmacies SET pharmacy_name=?, address=?, contact_number=?, email=? WHERE pharmacy_id=?");
        mysqli_stmt_bind_param($stmt, "ssssi", $pharmacy_name, $address, $contact_number, $email, $id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Pharmacy updated successfully.";
        } else {
            $message = "Unable to update pharmacy.";
        }
    }
}

if (isset($_POST['delete_pharmacy'])) {
    $id = (int)$_POST['pharmacy_id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM pharmacies WHERE pharmacy_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Pharmacy deleted successfully.";
    } else {
        $message = "This pharmacy cannot be deleted because it may be linked to stock or reservations.";
    }
}

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM pharmacies WHERE pharmacy_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $edit_pharmacy = mysqli_fetch_assoc($result);
}

$result = mysqli_query($conn, "SELECT * FROM pharmacies ORDER BY pharmacy_id DESC");
?>

<?php
$page_title = "MediFind | Manage Pharmacies";
include 'header.php';
?>

<style>
.manage-container {
    max-width: 1100px;
    margin: 35px auto;
    padding: 20px;
}

.manage-container h2 {
    color: #087f5b;
    margin-bottom: 20px;
}

.pharmacy-form {
    background: white;
    padding: 25px;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.pharmacy-form input {
    width: 100%;
    padding: 11px;
    margin: 8px 0 16px;
    border: 1px solid #ccc;
    border-radius: 7px;
    box-sizing: border-box;
}

.pharmacy-form button {
    background: #087f5b;
    color: white;
    padding: 11px 22px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
}

.pharmacy-form button:hover {
    background: #066b4c;
}

.message {
    background: #e8f5ee;
    color: #087f5b;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 20px;
}

.table-box {
    background: white;
    padding: 20px;
    border-radius: 13px;
    overflow-x: auto;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th, td {
    padding: 13px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background: #087f5b;
    color: white;
}

.edit-btn, .delete-btn {
    padding: 7px 12px;
    border: none;
    border-radius: 5px;
    color: white;
    cursor: pointer;
    text-decoration: none;
}

.edit-btn {
    background: #087f5b;
}

.delete-btn {
    background: #c0392b;
}

.back-btn {
    display: inline-block;
    margin-bottom: 20px;
    color: #087f5b;
    text-decoration: none;
    font-weight: bold;
}

.back-btn:hover {
        text-decoration: underline;
}

</style>

<div class="manage-container">

    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>

    <h2>Manage Pharmacies</h2>

    <?php if ($message != "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="pharmacy-form">

        <h3><?php echo $edit_pharmacy ? "Update Pharmacy" : "Add New Pharmacy"; ?></h3>

        <form method="POST">

            <?php if ($edit_pharmacy) { ?>
                <input type="hidden" name="pharmacy_id" value="<?php echo $edit_pharmacy['pharmacy_id']; ?>">
            <?php } ?>

            <label>Pharmacy Name</label>
            <input type="text" name="pharmacy_name" placeholder="Enter pharmacy name" required value="<?php echo htmlspecialchars($edit_pharmacy['pharmacy_name'] ?? ''); ?>">

            <label>Address</label>
            <input type="text" name="address" placeholder="Enter pharmacy address" required value="<?php echo htmlspecialchars($edit_pharmacy['address'] ?? ''); ?>">

            <label>Contact Number</label>
            <input type="text" name="contact_number" placeholder="Enter contact number" required value="<?php echo htmlspecialchars($edit_pharmacy['contact_number'] ?? ''); ?>">

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter email address" required value="<?php echo htmlspecialchars($edit_pharmacy['email'] ?? ''); ?>">

            <br><br>

            <?php if ($edit_pharmacy) { ?>
                <button type="submit" name="update_pharmacy">Update Pharmacy</button>
                <a href="manage_pharmacies.php" class="back-btn">Cancel</a>
            <?php } else { ?>
                <button type="submit" name="add_pharmacy">Add Pharmacy</button>
            <?php } ?>

        </form>

    </div>

    <div class="table-box">

        <h3>All Pharmacies</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Pharmacy Name</th>
                <th>Address</th>
                <th>Contact Number</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>

            <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo $row['pharmacy_id']; ?></td>

                        <td><?php echo htmlspecialchars($row['pharmacy_name']); ?></td>

                        <td><?php echo htmlspecialchars($row['address']); ?></td>

                        <td><?php echo htmlspecialchars($row['contact_number']); ?></td>

                        <td><?php echo htmlspecialchars($row['email']); ?></td>

                        <td>
                            <a class="edit-btn" href="manage_pharmacies.php?edit=<?php echo $row['pharmacy_id']; ?>">Edit</a>

                            <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this pharmacy?');">
                                <input type="hidden" name="pharmacy_id" value="<?php echo $row['pharmacy_id']; ?>">
                                <button type="submit" name="delete_pharmacy" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6" style="text-align:center;">No pharmacies found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
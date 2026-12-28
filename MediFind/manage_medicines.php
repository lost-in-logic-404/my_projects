<?php
session_start();
include 'database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";
$edit_medicine = null;

if (isset($_POST['add_medicine'])) {
    $medicine_name = trim($_POST['medicine_name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $prescription_required = isset($_POST['prescription_required']) ? 1 : 0;

    if ($medicine_name == "" || $category == "") {
        $message = "Please enter medicine name and category.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO medicines (medicine_name, category, description, prescription_required) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssi", $medicine_name, $category, $description, $prescription_required);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Medicine added successfully.";
        } else {
            $message = "Unable to add medicine.";
        }
    }
}

if (isset($_POST['update_medicine'])) {
    $id = (int)$_POST['medicine_id'];
    $medicine_name = trim($_POST['medicine_name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $prescription_required = isset($_POST['prescription_required']) ? 1 : 0;

    if ($medicine_name == "" || $category == "") {
        $message = "Please enter medicine name and category.";
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE medicines SET medicine_name=?, category=?, description=?, prescription_required=? WHERE medicine_id=?");
        mysqli_stmt_bind_param($stmt, "sssii", $medicine_name, $category, $description, $prescription_required, $id);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Medicine updated successfully.";
        } else {
            $message = "Unable to update medicine.";
        }
    }
}

if (isset($_POST['delete_medicine'])) {
    $id = (int)$_POST['medicine_id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM medicines WHERE medicine_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Medicine deleted successfully.";
    } else {
        $message = "Medicine cannot be deleted because it may be linked to existing records.";
    }
}

if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM medicines WHERE medicine_id=?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $edit_medicine = mysqli_fetch_assoc($result);
}

$result = mysqli_query($conn, "SELECT * FROM medicines ORDER BY medicine_id DESC");
?>

<?php
$page_title = "MediFind | Manage Medicines";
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

.medicine-form {
    background: white;
    padding: 25px;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.medicine-form input[type="text"],
.medicine-form textarea {
    width: 100%;
    padding: 11px;
    margin: 8px 0 16px;
    border: 1px solid #ccc;
    border-radius: 7px;
    box-sizing: border-box;
}

.medicine-form textarea {
    height: 85px;
    resize: vertical;
}

.medicine-form button {
    background: #087f5b;
    color: white;
    padding: 11px 22px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
}

.medicine-form button:hover {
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

    <h2>Manage Medicines</h2>

    <?php if ($message != "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="medicine-form">

        <h3><?php echo $edit_medicine ? "Update Medicine" : "Add New Medicine"; ?></h3>

        <form method="POST">

            <?php if ($edit_medicine) { ?>
                <input type="hidden" name="medicine_id" value="<?php echo $edit_medicine['medicine_id']; ?>">
            <?php } ?>

            <label>Medicine Name</label>
            <input type="text" name="medicine_name" required value="<?php echo htmlspecialchars($edit_medicine['medicine_name'] ?? ''); ?>">

            <label>Category</label>
            <input type="text" name="category" required value="<?php echo htmlspecialchars($edit_medicine['category'] ?? ''); ?>">

            <label>Description</label>
            <textarea name="description"><?php echo htmlspecialchars($edit_medicine['description'] ?? ''); ?></textarea>

            <label>
                <input type="checkbox" name="prescription_required" value="1"
                    <?php echo ($edit_medicine && $edit_medicine['prescription_required'] == 1) ? 'checked' : ''; ?>>
                Prescription Required
            </label>

            <br><br>

            <?php if ($edit_medicine) { ?>
                <button type="submit" name="update_medicine">Update Medicine</button>
                <a href="manage_medicines.php" class="back-btn">Cancel</a>
            <?php } else { ?>
                <button type="submit" name="add_medicine">Add Medicine</button>
            <?php } ?>

        </form>

    </div>

    <div class="table-box">

        <h3>All Medicines</h3>

        <table>

            <tr>
                <th>ID</th>
                <th>Medicine Name</th>
                <th>Category</th>
                <th>Description</th>
                <th>Prescription</th>
                <th>Actions</th>
            </tr>

            <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo $row['medicine_id']; ?></td>

                        <td><?php echo htmlspecialchars($row['medicine_name']); ?></td>

                        <td><?php echo htmlspecialchars($row['category']); ?></td>

                        <td><?php echo htmlspecialchars($row['description'] ?? ''); ?></td>

                        <td>
                            <?php echo $row['prescription_required'] ? "Yes" : "No"; ?>
                        </td>

                        <td>
                            <a class="edit-btn" href="manage_medicines.php?edit=<?php echo $row['medicine_id']; ?>">Edit</a>

                            <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this medicine?');">
                                <input type="hidden" name="medicine_id" value="<?php echo $row['medicine_id']; ?>">
                                <button type="submit" name="delete_medicine" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6" style="text-align:center;">No medicines found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
<?php
session_start();
include 'database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$error = "";
$success = "";

if (isset($_POST['add_stock'])) {

    $pharmacy_id = (int)$_POST['pharmacy_id'];
    $medicine_id = (int)$_POST['medicine_id'];
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];

    if ($pharmacy_id <= 0 || $medicine_id <= 0 || $quantity < 0 || $price <= 0) {
        $error = "Please enter valid stock details.";
    } else {

        $stmt = mysqli_prepare($conn, "INSERT INTO pharmacy_medicines (pharmacy_id, medicine_id, quantity, price) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE quantity = VALUES(quantity), price = VALUES(price)");

        mysqli_stmt_bind_param($stmt, "iiid", $pharmacy_id, $medicine_id, $quantity, $price);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Stock added or updated successfully.";
        } else {
            $error = "Unable to save stock details.";
        }

        mysqli_stmt_close($stmt);
    }
}

if (isset($_POST['update_stock'])) {

    $pharmacy_id = (int)$_POST['pharmacy_id'];
    $medicine_id = (int)$_POST['medicine_id'];
    $quantity = (int)$_POST['quantity'];
    $price = (float)$_POST['price'];

    if ($pharmacy_id <= 0 || $medicine_id <= 0 || $quantity < 0 || $price <= 0) {
        $error = "Please enter valid quantity and price.";
    } else {

        $stmt = mysqli_prepare($conn, "UPDATE pharmacy_medicines SET quantity=?, price=? WHERE pharmacy_id=? AND medicine_id=?");

        mysqli_stmt_bind_param($stmt, "idii", $quantity, $price, $pharmacy_id, $medicine_id);

        if (mysqli_stmt_execute($stmt)) {
            $success = "Stock updated successfully.";
        } else {
            $error = "Stock update failed.";
        }

        mysqli_stmt_close($stmt);
    }
}

if (isset($_POST['delete_stock'])) {

    $pharmacy_id = (int)$_POST['pharmacy_id'];
    $medicine_id = (int)$_POST['medicine_id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM pharmacy_medicines WHERE pharmacy_id=? AND medicine_id=?");

    mysqli_stmt_bind_param($stmt, "ii", $pharmacy_id, $medicine_id);

    if (mysqli_stmt_execute($stmt)) {
        $success = "Stock deleted successfully.";
    } else {
        $error = "Unable to delete stock.";
    }

    mysqli_stmt_close($stmt);
}

$pharmacies = mysqli_query($conn, "SELECT pharmacy_id, pharmacy_name FROM pharmacies ORDER BY pharmacy_name ASC");

$medicines = mysqli_query($conn, "SELECT medicine_id, medicine_name FROM medicines ORDER BY medicine_name ASC");

$stock_query = "SELECT pm.pharmacy_id, pm.medicine_id, pm.quantity, pm.price,
                p.pharmacy_name, m.medicine_name
                FROM pharmacy_medicines pm
                INNER JOIN pharmacies p ON pm.pharmacy_id = p.pharmacy_id
                INNER JOIN medicines m ON pm.medicine_id = m.medicine_id
                ORDER BY p.pharmacy_name ASC";

$stock_result = mysqli_query($conn, $stock_query);

$page_title = "MediFind | Manage Stock";
include 'header.php';
?>

<style>
.stock-container {
    max-width: 1150px;
    margin: 35px auto;
    padding: 20px;
}

.stock-container h2 {
    text-align: center;
    color: #087f5b;
    margin-bottom: 25px;
}

.stock-form {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
    margin-bottom: 30px;
}

.stock-form h3 {
    color: #203b32;
    margin-bottom: 20px;
}

.stock-form label {
    display: block;
    margin-bottom: 7px;
    font-weight: bold;
    color: #203b32;
}

.stock-form input,
.stock-form select {
    width: 100%;
    padding: 11px;
    margin-bottom: 17px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
}

.stock-btn {
    background: #087f5b;
    color: white;
    padding: 11px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.stock-btn:hover {
    background: #066b4c;
}

.stock-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

.stock-table th,
.stock-table td {
    padding: 12px;
    border: 1px solid #ddd;
    text-align: center;
}

.stock-table th {
    background: #087f5b;
    color: white;
}

.stock-table tr:nth-child(even) {
    background: #f4f9f6;
}

.stock-table input {
    width: 85px;
    padding: 7px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.update-btn {
    background: #087f5b;
    color: white;
    border: none;
    padding: 7px 12px;
    border-radius: 5px;
    cursor: pointer;
}

.delete-btn {
    background: #dc3545;
    color: white;
    border: none;
    padding: 7px 12px;
    border-radius: 5px;
    cursor: pointer;
}

.message {
    padding: 12px;
    margin-bottom: 18px;
    border-radius: 6px;
    text-align: center;
}

.success {
    background: #d4edda;
    color: #155724;
}

.error {
    background: #f8d7da;
    color: #721c24;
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

.table-wrapper {
    overflow-x: auto;
}

@media(max-width: 700px) {
    .stock-container {
        padding: 10px;
    }

    .stock-table {
        min-width: 850px;
    }
}
</style>

<div class="stock-container">

    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>

    <h2>Manage Medicine Stock</h2>

    <?php if ($success != "") { ?>
        <div class="message success">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php } ?>

    <?php if ($error != "") { ?>
        <div class="message error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <div class="stock-form">

        <h3>Add / Update Pharmacy Stock</h3>

        <form method="POST">

            <label>Select Pharmacy</label>

            <select name="pharmacy_id" required>
                <option value="">Select Pharmacy</option>

                <?php while ($p = mysqli_fetch_assoc($pharmacies)) { ?>
                    <option value="<?php echo $p['pharmacy_id']; ?>">
                        <?php echo htmlspecialchars($p['pharmacy_name']); ?>
                    </option>
                <?php } ?>

            </select>

            <label>Select Medicine</label>

            <select name="medicine_id" required>
                <option value="">Select Medicine</option>

                <?php while ($m = mysqli_fetch_assoc($medicines)) { ?>
                    <option value="<?php echo $m['medicine_id']; ?>">
                        <?php echo htmlspecialchars($m['medicine_name']); ?>
                    </option>
                <?php } ?>

            </select>

            <label>Available Quantity</label>
            <input type="number" name="quantity" min="0" placeholder="Enter quantity" required>

            <label>Price (₹)</label>
            <input type="number" name="price" min="0.01" step="0.01" placeholder="Enter price" required>

            <button type="submit" name="add_stock" class="stock-btn">
                Save Stock
            </button>

        </form>

    </div>

    <h3>Available Pharmacy Stock</h3>

    <div class="table-wrapper">

        <table class="stock-table">

            <tr>
                <th>Pharmacy</th>
                <th>Medicine</th>
                <th>Quantity</th>
                <th>Price (₹)</th>
                <th>Update</th>
                <th>Delete</th>
            </tr>

            <?php if ($stock_result && mysqli_num_rows($stock_result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($stock_result)) { ?>

                    <?php $form_id = "update_" . $row['pharmacy_id'] . "_" . $row['medicine_id']; ?>

                    <tr>

                        <td><?php echo htmlspecialchars($row['pharmacy_name']); ?></td>

                        <td><?php echo htmlspecialchars($row['medicine_name']); ?></td>

                        <td>
                            <input type="number"
                                   name="quantity"
                                   form="<?php echo $form_id; ?>"
                                   value="<?php echo $row['quantity']; ?>"
                                   min="0" required>
                        </td>

                        <td>
                            <input type="number"
                                   name="price"
                                   form="<?php echo $form_id; ?>"
                                   value="<?php echo $row['price']; ?>"
                                   min="0.01" step="0.01" required>
                        </td>

                        <td>
                            <form method="POST" id="<?php echo $form_id; ?>">
                                <input type="hidden" name="pharmacy_id" value="<?php echo $row['pharmacy_id']; ?>">
                                <input type="hidden" name="medicine_id" value="<?php echo $row['medicine_id']; ?>">
                                <button type="submit" name="update_stock" class="update-btn">Update</button>
                            </form>
                        </td>

                        <td>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this stock?');">
                                <input type="hidden" name="pharmacy_id" value="<?php echo $row['pharmacy_id']; ?>">
                                <input type="hidden" name="medicine_id" value="<?php echo $row['medicine_id']; ?>">
                                <button type="submit" name="delete_stock" class="delete-btn">Delete</button>
                            </form>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="6">No stock records available.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
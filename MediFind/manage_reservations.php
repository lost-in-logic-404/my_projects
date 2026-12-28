<?php
session_start();
include 'database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if (isset($_POST['update_status'])) {

    $reservation_id = (int)$_POST['reservation_id'];
    $new_status = $_POST['status'];

    if ($new_status == "Approved" || $new_status == "Rejected") {

        mysqli_begin_transaction($conn);

        try {

            $stmt = mysqli_prepare($conn, "SELECT medicine_id, pharmacy_id, quantity, status FROM reservations WHERE reservation_id=? FOR UPDATE");
            mysqli_stmt_bind_param($stmt, "i", $reservation_id);
            mysqli_stmt_execute($stmt);

            $reservation_result = mysqli_stmt_get_result($stmt);
            $reservation = mysqli_fetch_assoc($reservation_result);

            if (!$reservation) {
                throw new Exception("Reservation not found.");
            }

            if ($reservation['status'] != "Pending") {
                throw new Exception("Only pending reservations can be updated.");
            }

            $stmt = mysqli_prepare($conn, "UPDATE reservations SET status=? WHERE reservation_id=? AND status='Pending'");
            mysqli_stmt_bind_param($stmt, "si", $new_status, $reservation_id);

            if (!mysqli_stmt_execute($stmt) || mysqli_stmt_affected_rows($stmt) != 1) {
                throw new Exception("Unable to update reservation.");
            }

            if ($new_status == "Rejected") {

                $stmt = mysqli_prepare($conn, "UPDATE pharmacy_medicines SET quantity = quantity + ? WHERE pharmacy_id=? AND medicine_id=?");
                mysqli_stmt_bind_param($stmt, "iii", $reservation['quantity'], $reservation['pharmacy_id'], $reservation['medicine_id']);

                if (!mysqli_stmt_execute($stmt) || mysqli_stmt_affected_rows($stmt) != 1) {
                    throw new Exception("Unable to restore medicine stock.");
                }
            }

            mysqli_commit($conn);
            $message = "Reservation " . strtolower($new_status) . " successfully.";

        } catch (Exception $e) {
            mysqli_rollback($conn);
            $message = $e->getMessage();
        }

    } else {
        $message = "Invalid reservation status.";
    }
}

$result = mysqli_query($conn, "SELECT r.reservation_id, r.user_id, r.pharmacy_id, r.medicine_id, r.quantity, r.status, u.name, u.email, m.medicine_name, p.pharmacy_name, pm.price FROM reservations r JOIN users u ON r.user_id=u.id JOIN medicines m ON r.medicine_id=m.medicine_id JOIN pharmacies p ON r.pharmacy_id=p.pharmacy_id LEFT JOIN pharmacy_medicines pm ON pm.pharmacy_id=r.pharmacy_id AND pm.medicine_id=r.medicine_id ORDER BY r.reservation_id DESC");

$page_title = "MediFind | Manage Reservations";
include 'header.php';
?>

<style>
.manage-container {
    max-width: 1200px;
    margin: 35px auto;
    padding: 20px;
}

.manage-container h2 {
    color: #087f5b;
    margin-bottom: 20px;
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
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1050px;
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

.status {
    padding: 6px 10px;
    border-radius: 5px;
    font-weight: bold;
    display: inline-block;
}

.pending {
    background: #fff3cd;
    color: #856404;
}

.approved {
    background: #d4edda;
    color: #155724;
}

.rejected {
    background: #f8d7da;
    color: #721c24;
}

.action-form {
    display: flex;
    gap: 7px;
    align-items: center;
}

.action-form select {
    padding: 7px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.action-form button {
    background: #087f5b;
    color: white;
    padding: 8px 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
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

    <h2>Manage Reservations</h2>

    <?php if ($message != "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="table-box">

        <h3>All Customer Reservations</h3>

        <table>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Medicine</th>
                <th>Pharmacy</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo $row['reservation_id']; ?></td>

                        <td><?php echo htmlspecialchars($row['name']); ?></td>

                        <td><?php echo htmlspecialchars($row['email']); ?></td>

                        <td><?php echo htmlspecialchars($row['medicine_name']); ?></td>

                        <td><?php echo htmlspecialchars($row['pharmacy_name']); ?></td>

                        <td><?php echo $row['quantity']; ?></td>

                        <td>
                            <?php
                            if ($row['price'] !== null) {
                                echo "₹" . number_format($row['price'] * $row['quantity'], 2);
                            } else {
                                echo "N/A";
                            }
                            ?>
                        </td>

                        <td>
                            <span class="status <?php echo strtolower($row['status']); ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>

                        <td>

                            <?php if ($row['status'] == "Pending") { ?>

                                <form method="POST" class="action-form" onsubmit="return confirm('Are you sure you want to update this reservation?');">

                                    <input type="hidden" name="reservation_id" value="<?php echo $row['reservation_id']; ?>">

                                    <select name="status" required>
                                        <option value="Approved">Approve</option>
                                        <option value="Rejected">Reject</option>
                                    </select>

                                    <button type="submit" name="update_status">Update</button>

                                </form>

                            <?php } else { ?>

                                No action

                            <?php } ?>

                        </td>
                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="9" style="text-align:center;">No reservations found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
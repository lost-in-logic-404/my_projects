<?php
session_start();
include 'database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$message = "";

if (isset($_POST['delete_user'])) {

    $user_id = (int)$_POST['user_id'];

    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE id=?");
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $user_result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($user_result) == 0) {
        $message = "Customer not found.";
    } else {

        $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM reservations WHERE user_id=?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        $reservation_result = mysqli_stmt_get_result($stmt);
        $reservation_data = mysqli_fetch_assoc($reservation_result);

        $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM prescriptions WHERE user_id=?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        $prescription_result = mysqli_stmt_get_result($stmt);
        $prescription_data = mysqli_fetch_assoc($prescription_result);

        if ($reservation_data['total'] > 0 || $prescription_data['total'] > 0) {

            $message = "This customer cannot be deleted because reservation or prescription records are linked to the account.";

        } else {

            $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id=?");
            mysqli_stmt_bind_param($stmt, "i", $user_id);

            if (mysqli_stmt_execute($stmt)) {
                $message = "Customer deleted successfully.";
            } else {
                $message = "Unable to delete customer.";
            }
        }
    }
}

$result = mysqli_query($conn, "SELECT id, name, email FROM users ORDER BY id DESC");

$page_title = "MediFind | Manage Users";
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

.message {
    background: #e8f5ee;
    color: #087f5b;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 20px;
}

.table-box {
    background: white;
    padding: 25px;
    border-radius: 13px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background: #087f5b;
    color: white;
}

.delete-btn {
    background: #c0392b;
    color: white;
    padding: 8px 13px;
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
</style>

<div class="manage-container">

    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>

    <h2>Manage Customers</h2>

    <?php if ($message != "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <div class="table-box">

        <h3>Registered Customers</h3>

        <table>

            <tr>
                <th>Customer ID</th>
                <th>Customer Name</th>
                <th>Email Address</th>
                <th>Action</th>
            </tr>

            <?php if ($result && mysqli_num_rows($result) > 0) { ?>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row['name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['email']); ?>
                        </td>

                        <td>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this customer?');">

                                <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">

                                <button type="submit" name="delete_user" class="delete-btn">
                                    Delete
                                </button>

                            </form>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="4" style="text-align:center;">
                        No registered customers found.
                    </td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

<?php include 'footer.php'; ?>
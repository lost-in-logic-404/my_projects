<?php
session_start();
include "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$medicine_id = isset($_GET['medicine_id']) ? intval($_GET['medicine_id']) : 0;
$pharmacy_id = isset($_GET['pharmacy_id']) ? intval($_GET['pharmacy_id']) : 0;

if ($medicine_id <= 0 || $pharmacy_id <= 0) {
    header("Location: search_medicine.php");
    exit();
}

$query = "SELECT m.medicine_name, m.category, m.prescription_required,
                 p.pharmacy_name, p.address,
                 pm.quantity, pm.price
          FROM medicines m
          INNER JOIN pharmacy_medicines pm
          ON m.medicine_id = pm.medicine_id
          INNER JOIN pharmacies p
          ON pm.pharmacy_id = p.pharmacy_id
          WHERE m.medicine_id = ?
          AND p.pharmacy_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $medicine_id, $pharmacy_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$medicine = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$medicine) {
    header("Location: search_medicine.php");
    exit();
}

$message = "";
$messageType = "";
$show_prescription_links = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $reserve_quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;

    if ($reserve_quantity <= 0) {

        $message = "Please enter a valid quantity.";
        $messageType = "error";

    } elseif ($reserve_quantity > $medicine['quantity']) {

        $message = "Sorry, only " . $medicine['quantity'] . " units are available.";
        $messageType = "error";

    } else {

        $has_prescription = true;

        if ($medicine['prescription_required'] == 1) {

            $check = mysqli_prepare($conn,
                "SELECT pm.id
                 FROM prescription_medicines pm
                 INNER JOIN prescriptions p
                 ON pm.prescription_id = p.prescription_id
                 WHERE p.user_id = ?
                 AND pm.medicine_id = ?
                 AND p.status = 'Verified'
                 LIMIT 1"
            );

            mysqli_stmt_bind_param($check, "ii", $user_id, $medicine_id);
            mysqli_stmt_execute($check);

            $verified = mysqli_stmt_get_result($check);
            $has_prescription = mysqli_num_rows($verified) > 0;

            mysqli_stmt_close($check);
        }

        if (!$has_prescription) {

            $message = "A verified prescription is required for this medicine. Please upload your prescription.";
            $messageType = "error";
            $show_prescription_links = true;

        } else {

            mysqli_begin_transaction($conn);

            try {

                $update = mysqli_prepare($conn,
                    "UPDATE pharmacy_medicines
                     SET quantity = quantity - ?
                     WHERE medicine_id = ?
                     AND pharmacy_id = ?
                     AND quantity >= ?"
                );

                mysqli_stmt_bind_param(
                    $update,
                    "iiii",
                    $reserve_quantity,
                    $medicine_id,
                    $pharmacy_id,
                    $reserve_quantity
                );

                if (!mysqli_stmt_execute($update) ||
                    mysqli_stmt_affected_rows($update) != 1) {

                    throw new Exception("Available stock has changed. Please try again.");
                }

                mysqli_stmt_close($update);

                $insert = mysqli_prepare($conn,
                    "INSERT INTO reservations
                    (user_id, pharmacy_id, medicine_id, quantity, status)
                    VALUES (?, ?, ?, ?, 'Pending')"
                );

                mysqli_stmt_bind_param(
                    $insert,
                    "iiii",
                    $user_id,
                    $pharmacy_id,
                    $medicine_id,
                    $reserve_quantity
                );

                if (!mysqli_stmt_execute($insert)) {
                    throw new Exception("Reservation could not be created.");
                }

                $reservation_id = mysqli_insert_id($conn);

                mysqli_stmt_close($insert);

                mysqli_commit($conn);

                header("Location: reservation_success.php?id=" . $reservation_id);
                exit();

            } catch (Exception $e) {

                mysqli_rollback($conn);

                $message = $e->getMessage();
                $messageType = "error";
            }
        }
    }
}

include "header.php";
?>

<div class="reserve-container">

    <h2>Reserve Medicine</h2>

    <?php if ($message != "") { ?>

        <div class="reserve-message <?php echo $messageType; ?>">

            <?php echo htmlspecialchars($message); ?>

            <?php if ($show_prescription_links) { ?>

                <br><br>

                <a href="upload_prescription.php">Upload Prescription</a>
                |
                <a href="my_prescriptions.php">My Prescriptions</a>

            <?php } ?>

        </div>

    <?php } ?>

    <div class="medicine-info">

        <h3><?php echo htmlspecialchars($medicine['medicine_name']); ?></h3>

        <p>
            <strong>Category:</strong>
            <?php echo htmlspecialchars($medicine['category']); ?>
        </p>

        <p>
            <strong>Pharmacy:</strong>
            <?php echo htmlspecialchars($medicine['pharmacy_name']); ?>
        </p>

        <p>
            <strong>Address:</strong>
            <?php echo htmlspecialchars($medicine['address']); ?>
        </p>

        <p>
            <strong>Price:</strong>
            ₹<?php echo number_format($medicine['price'], 2); ?>
        </p>

        <p>
            <strong>Available Quantity:</strong>
            <?php echo $medicine['quantity']; ?>
        </p>

        <p>
            <strong>Prescription Required:</strong>
            <?php echo $medicine['prescription_required'] == 1 ? "Yes" : "No"; ?>
        </p>

    </div>

    <?php if ($medicine['quantity'] > 0) { ?>

        <form method="POST" class="reserve-form">

            <label>Enter Quantity:</label>

            <input
                type="number"
                name="quantity"
                min="1"
                max="<?php echo $medicine['quantity']; ?>"
                value="1"
                required
            >

            <button type="submit" name="reserve">
                Confirm Reservation
            </button>

        </form>

    <?php } else { ?>

        <p class="out-of-stock">
            Medicine is currently out of stock.
        </p>

    <?php } ?>

    <a href="check_availability.php?id=<?php echo $medicine_id; ?>" class="back-link">
        Back to Availability
    </a>

</div>

<style>
.reserve-container {
    max-width: 550px;
    margin: 40px auto;
    padding: 30px;
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.10);
}

.reserve-container h2 {
    text-align: center;
    color: #087f5b;
    margin-bottom: 25px;
}

.medicine-info {
    background: #f4f9f6;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.medicine-info h3 {
    color: #087f5b;
    margin-top: 0;
}

.medicine-info p {
    margin: 12px 0;
    color: #203b32;
}

.reserve-form label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

.reserve-form input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 7px;
    margin-bottom: 18px;
    box-sizing: border-box;
}

.reserve-form button {
    width: 100%;
    padding: 13px;
    background: #087f5b;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 16px;
    cursor: pointer;
}

.reserve-form button:hover {
    background: #066b4c;
}

.reserve-message {
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 18px;
}

.reserve-message.error {
    background: #ffecec;
    color: #a40000;
}

.reserve-message a {
    color: #087f5b;
    font-weight: bold;
}

.out-of-stock {
    color: #a40000;
    text-align: center;
}

.back-link {
    display: inline-block;
    margin-top: 20px;
    color: #087f5b;
    text-decoration: none;
    font-weight: bold;
}
</style>

<?php include "footer.php"; ?>
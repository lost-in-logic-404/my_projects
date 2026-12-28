<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$pageTitle = "MediFind | Reservation Successful";

if (!isset($_GET['id'])) {
    header("Location: search_medicine.php");
    exit();
}

$reservation_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

$sql = "SELECT reservations.*, medicines.medicine_name,
        medicines.category, pharmacies.pharmacy_name,
        pharmacies.address, pharmacies.phone,
        pharmacy_medicines.price
        FROM reservations
        INNER JOIN medicines
        ON reservations.medicine_id = medicines.medicine_id
        INNER JOIN pharmacies
        ON reservations.pharmacy_id = pharmacies.pharmacy_id
        INNER JOIN pharmacy_medicines
        ON reservations.medicine_id = pharmacy_medicines.medicine_id
        AND reservations.pharmacy_id = pharmacy_medicines.pharmacy_id
        WHERE reservations.reservation_id='$reservation_id'
        AND reservations.user_id='$user_id'";

$result = mysqli_query($conn, $sql);
$reservation = mysqli_fetch_assoc($result);

if (!$reservation) {
    header("Location: search_medicine.php");
    exit();
}

include 'header.php';
?>

<style>
.success-container {
    width: 90%;
    max-width: 750px;
    margin: 40px auto;
    padding: 35px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    text-align: center;
}

.success-icon {
    width: 75px;
    height: 75px;
    line-height: 75px;
    margin: 0 auto 15px;
    background: #e3f5eb;
    color: #087f5b;
    border-radius: 50%;
    font-size: 40px;
}

.success-container h2 {
    color: #087f5b;
    margin-bottom: 10px;
}

.success-message {
    color: #526b5e;
    margin-bottom: 25px;
}

.reservation-details {
    text-align: left;
    background: #f4f9f6;
    padding: 25px;
    border-radius: 12px;
    margin-top: 25px;
}

.reservation-details h3 {
    color: #087f5b;
    margin-bottom: 18px;
}

.detail-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 12px 0;
    border-bottom: 1px solid #dcebe3;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-row strong {
    color: #203b32;
}

.detail-row span {
    color: #526b5e;
    text-align: right;
}

.pending-status {
    color: #b7791f !important;
    font-weight: bold;
}

.success-buttons {
    margin-top: 25px;
}

.success-buttons a {
    display: inline-block;
    padding: 12px 22px;
    margin: 7px;
    background: #087f5b;
    color: white;
    text-decoration: none;
    border-radius: 7px;
}

.success-buttons a:hover {
    background: #066b4c;
}

@media(max-width: 600px) {
    .success-container {
        padding: 20px;
    }

    .detail-row {
        flex-direction: column;
        gap: 5px;
    }

    .detail-row span {
        text-align: left;
    }
}
</style>

<div class="success-container">

    <div class="success-icon">✓</div>

    <h2>Reservation Successful!</h2>

    <p class="success-message">
        Your medicine reservation has been placed successfully.
    </p>

    <div class="reservation-details">

        <h3>Reservation Details</h3>

        <div class="detail-row">
            <strong>Reservation ID:</strong>
            <span>#<?php echo $reservation['reservation_id']; ?></span>
        </div>

        <div class="detail-row">
            <strong>Medicine Name:</strong>
            <span><?php echo htmlspecialchars($reservation['medicine_name']); ?></span>
        </div>

        <div class="detail-row">
            <strong>Category:</strong>
            <span><?php echo htmlspecialchars($reservation['category']); ?></span>
        </div>

        <div class="detail-row">
            <strong>Pharmacy Name:</strong>
            <span><?php echo htmlspecialchars($reservation['pharmacy_name']); ?></span>
        </div>

        <div class="detail-row">
            <strong>Pharmacy Address:</strong>
            <span><?php echo htmlspecialchars($reservation['address']); ?></span>
        </div>

        <div class="detail-row">
            <strong>Contact:</strong>
            <span><?php echo htmlspecialchars($reservation['phone']); ?></span>
        </div>

        <div class="detail-row">
            <strong>Quantity:</strong>
            <span><?php echo $reservation['quantity']; ?></span>
        </div>

        <div class="detail-row">
            <strong>Price:</strong>
            <span>₹<?php echo number_format($reservation['price'] * $reservation['quantity'], 2); ?></span>
        </div>

        <div class="detail-row">
            <strong>Reservation Status:</strong>
            <span class="pending-status">
                <?php echo htmlspecialchars($reservation['status']); ?>
            </span>
        </div>

    </div>

    <div class="success-buttons">

        <a href="search_medicine.php">Find More Medicines</a>

        <a href="home.php">Back to Home</a>

    </div>

</div>

<?php
include 'footer.php';
mysqli_close($conn);
?>
<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$pageTitle = "MediFind | My Reservations";

$user_id = (int)$_SESSION['user_id'];

$sql = "SELECT reservations.*, medicines.medicine_name,
        pharmacies.pharmacy_name, pharmacies.address,
        pharmacy_medicines.price
        FROM reservations
        INNER JOIN medicines
        ON reservations.medicine_id = medicines.medicine_id
        INNER JOIN pharmacies
        ON reservations.pharmacy_id = pharmacies.pharmacy_id
        INNER JOIN pharmacy_medicines
        ON reservations.medicine_id = pharmacy_medicines.medicine_id
        AND reservations.pharmacy_id = pharmacy_medicines.pharmacy_id
        WHERE reservations.user_id='$user_id'
        ORDER BY reservations.reservation_id DESC";

$result = mysqli_query($conn, $sql);

include 'header.php';
?>

<style>
.my-reservations {
    width: 92%;
    max-width: 1150px;
    margin: 40px auto;
}

.my-reservations h2 {
    text-align: center;
    color: #087f5b;
    margin-bottom: 10px;
}

.page-description {
    text-align: center;
    color: #526b5e;
    margin-bottom: 30px;
}

.reservation-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 22px;
}

.reservation-card {
    background: white;
    padding: 23px;
    border-radius: 13px;
    border: 1px solid #dcebe3;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

.reservation-card h3 {
    color: #087f5b;
    margin-bottom: 15px;
}

.reservation-card p {
    margin: 12px 0;
    color: #526b5e;
    line-height: 1.5;
}

.reservation-card strong {
    color: #203b32;
}

.reservation-id {
    display: inline-block;
    background: #e3f5eb;
    color: #087f5b;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    margin-bottom: 15px;
    font-weight: bold;
}

.status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: bold;
}

.pending {
    background: #fff3d6;
    color: #a36b00;
}

.confirmed {
    background: #e3f5eb;
    color: #087f5b;
}

.cancelled {
    background: #fde8e8;
    color: #b83232;
}

.total-price {
    color: #087f5b !important;
    font-weight: bold;
    font-size: 17px;
}

.empty-message {
    background: white;
    text-align: center;
    padding: 40px 20px;
    border-radius: 13px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

.empty-message h3 {
    color: #087f5b;
    margin-bottom: 12px;
}

.empty-message p {
    color: #526b5e;
    margin-bottom: 20px;
}

.search-btn {
    display: inline-block;
    padding: 11px 22px;
    background: #087f5b;
    color: white;
    text-decoration: none;
    border-radius: 7px;
}

.search-btn:hover {
    background: #066b4c;
}

@media(max-width: 600px) {
    .my-reservations {
        width: 95%;
    }
}
</style>

<div class="my-reservations">

    <h2>My Reservations</h2>

    <p class="page-description">
        View all your medicine reservations in one place.
    </p>

    <?php if ($result && mysqli_num_rows($result) > 0) { ?>

        <div class="reservation-list">

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <div class="reservation-card">

                    <span class="reservation-id">
                        Reservation #<?php echo $row['reservation_id']; ?>
                    </span>

                    <h3>
                        <?php echo htmlspecialchars($row['medicine_name']); ?>
                    </h3>

                    <p>
                        <strong>Pharmacy:</strong>
                        <?php echo htmlspecialchars($row['pharmacy_name']); ?>
                    </p>

                    <p>
                        <strong>Address:</strong>
                        <?php echo htmlspecialchars($row['address']); ?>
                    </p>

                    <p>
                        <strong>Quantity:</strong>
                        <?php echo $row['quantity']; ?>
                    </p>

                    <p class="total-price">
                        Total Price: ₹<?php echo number_format($row['price'] * $row['quantity'], 2); ?>
                    </p>

                    <p>
                        <strong>Status:</strong>

                        <?php
                        $status = strtolower($row['status']);
                        $statusClass = 'pending';

                        if ($status == 'confirmed') {
                            $statusClass = 'confirmed';
                        } elseif ($status == 'cancelled') {
                            $statusClass = 'cancelled';
                        }
                        ?>

                        <span class="status <?php echo $statusClass; ?>">
                            <?php echo htmlspecialchars($row['status']); ?>
                        </span>
                    </p>

                </div>

            <?php } ?>

        </div>

    <?php } else { ?>

        <div class="empty-message">

            <h3>No Reservations Yet!</h3>

            <p>
                You have not reserved any medicines yet.
                Find your required medicine and reserve it.
            </p>

            <a href="search_medicine.php" class="search-btn">
                Find Medicines
            </a>

        </div>

    <?php } ?>

</div>

<?php
include 'footer.php';
mysqli_close($conn);
?>
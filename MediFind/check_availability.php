<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$pageTitle = "MediFind | Check Availability";

if (!isset($_GET['id'])) {
    header("Location: search_medicine.php");
    exit();
}

$id = (int)$_GET['id'];

$sql = "SELECT * FROM medicines WHERE medicine_id='$id'";
$result = mysqli_query($conn, $sql);
$medicine = mysqli_fetch_assoc($result);

if (!$medicine) {
    echo "Medicine not found!";
    exit();
}

$sql2 = "SELECT pharmacies.*, pharmacy_medicines.quantity,
         pharmacy_medicines.price
         FROM pharmacy_medicines
         INNER JOIN pharmacies
         ON pharmacies.pharmacy_id = pharmacy_medicines.pharmacy_id
         WHERE pharmacy_medicines.medicine_id='$id'";

$result2 = mysqli_query($conn, $sql2);

include 'header.php';
?>

<style>
.availability-container {
    width: 90%;
    max-width: 1100px;
    margin: 35px auto;
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.availability-container h2 {
    text-align: center;
    color: #087f5b;
    margin-bottom: 25px;
}

.medicine-heading {
    background: #f4f9f6;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
}

.medicine-heading h3 {
    color: #087f5b;
    margin-bottom: 10px;
}

.medicine-heading p {
    margin: 8px 0;
}

.availability-title {
    color: #087f5b;
    margin-bottom: 20px;
}

.availability-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.availability-card {
    background: #f4f9f6;
    padding: 22px;
    border: 1px solid #dcebe3;
    border-radius: 12px;
}

.availability-card h3 {
    color: #087f5b;
    margin-bottom: 15px;
}

.availability-card p {
    margin: 12px 0;
    color: #203b30;
}

.available {
    color: #087f5b;
    font-weight: bold;
}

.low-stock {
    color: #b7791f;
    font-weight: bold;
}

.out-stock {
    color: #c0392b;
    font-weight: bold;
}

.reserve-btn {
    display: inline-block;
    margin-top: 15px;
    padding: 10px 18px;
    background: #087f5b;
    color: white;
    text-decoration: none;
    border-radius: 7px;
}

.reserve-btn:hover {
    background: #066b4c;
}

.no-data {
    color: #c0392b;
    padding: 15px;
}

.back-btn {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 22px;
    background: #526b5e;
    color: white;
    text-decoration: none;
    border-radius: 7px;
}

.back-btn:hover {
    background: #354b3f;
}

@media(max-width: 600px) {
    .availability-container {
        padding: 20px;
    }

    .availability-list {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="availability-container">

    <h2>Check Medicine Availability</h2>

    <div class="medicine-heading">

        <h3><?php echo htmlspecialchars($medicine['medicine_name']); ?></h3>

        <p>
            <strong>Category:</strong>
            <?php echo htmlspecialchars($medicine['category']); ?>
        </p>

        <p>
            <strong>Manufacturer:</strong>
            <?php echo htmlspecialchars($medicine['manufacturer']); ?>
        </p>

    </div>

    <h3 class="availability-title">Pharmacy Stock Details</h3>

    <div class="availability-list">

        <?php if (mysqli_num_rows($result2) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($result2)) { ?>

                <div class="availability-card">

                    <h3><?php echo htmlspecialchars($row['pharmacy_name']); ?></h3>

                    <p>
                        <strong>Address:</strong>
                        <?php echo htmlspecialchars($row['address']); ?>
                    </p>

                    <p>
                        <strong>Phone:</strong>
                        <?php echo htmlspecialchars($row['phone']); ?>
                    </p>

                    <p>
                        <strong>Price:</strong>
                        ₹<?php echo $row['price']; ?>
                    </p>

                    <p>
                        <strong>Available Quantity:</strong>
                        <?php echo $row['quantity']; ?>
                    </p>

                    <p>
                        <strong>Status:</strong>

                        <?php if ($row['quantity'] <= 0) { ?>

                            <span class="out-stock">Out of Stock</span>

                        <?php } elseif ($row['quantity'] <= 10) { ?>

                            <span class="low-stock">Low Stock</span>

                        <?php } else { ?>

                            <span class="available">Available</span>

                        <?php } ?>

                    </p>

                    <?php if ($row['quantity'] > 0) { ?>

                        <a href="reserve_medicine.php?medicine_id=<?php echo $id; ?>&pharmacy_id=<?php echo $row['pharmacy_id']; ?>" class="reserve-btn">
                            Reserve Medicine
                        </a>

                    <?php } ?>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p class="no-data">
                No pharmacy availability found for this medicine.
            </p>

        <?php } ?>

    </div>

    <a href="medicine_details.php?id=<?php echo $id; ?>" class="back-btn">
        Back to Medicine Details
    </a>

</div>

<?php
include 'footer.php';
mysqli_close($conn);
?>
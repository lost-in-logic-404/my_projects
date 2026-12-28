<?php
session_start();
include 'database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$pageTitle = "MediFind | Medicine Details";

if (!isset($_GET['id'])) {
    header("Location: search_medicine.php");
    exit();
}

$id = (int)$_GET['id'];

$sql = "SELECT * FROM medicines WHERE medicine_id='$id'";
$result = mysqli_query($conn, $sql);
$medicine = mysqli_fetch_assoc($result);

if (!$medicine) {
    header("Location: search_medicine.php");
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
.medicine-details {
    width: 90%;
    max-width: 1000px;
    margin: 35px auto;
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.medicine-details h2 {
    text-align: center;
    color: #087f5b;
    margin-bottom: 25px;
}

.medicine-info {
    background: #f4f9f6;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 30px;
}

.medicine-info h3 {
    color: #087f5b;
    margin-bottom: 15px;
}

.medicine-info p,
.pharmacy-card p {
    margin: 12px 0;
    color: #203b30;
}

.pharmacy-heading {
    color: #087f5b;
    margin-bottom: 20px;
}

.pharmacy-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.pharmacy-card {
    background: #f4f9f6;
    padding: 20px;
    border: 1px solid #dcebe3;
    border-radius: 12px;
}

.pharmacy-card h3 {
    color: #087f5b;
    margin-bottom: 15px;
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

.back-btn,
.check-btn {
    display: inline-block;
    margin-top: 25px;
    padding: 12px 22px;
    background: #087f5b;
    color: white;
    text-decoration: none;
    border-radius: 7px;
}

.back-btn:hover,
.check-btn:hover {
    background: #066b4c;
}

.check-btn {
    margin-left: 10px;
}

@media(max-width: 600px) {
    .medicine-details {
        padding: 20px;
    }

    .pharmacy-list {
        grid-template-columns: 1fr;
    }

    .check-btn {
        margin-left: 0;
    }
}
</style>

<div class="medicine-details">

    <h2>Medicine Details</h2>

    <div class="medicine-info">

        <h3>
            <?php echo htmlspecialchars($medicine['medicine_name']); ?>
        </h3>

        <p>
            <strong>Category:</strong>
            <?php echo htmlspecialchars($medicine['category']); ?>
        </p>

        <p>
            <strong>Manufacturer:</strong>
            <?php echo htmlspecialchars($medicine['manufacturer']); ?>
        </p>

        <p>
            <strong>Description:</strong>
            <?php echo htmlspecialchars($medicine['description']); ?>
        </p>

    </div>

    <h3 class="pharmacy-heading">Pharmacy Availability</h3>

    <div class="pharmacy-list">

        <?php if (mysqli_num_rows($result2) > 0) { ?>

            <?php while ($row = mysqli_fetch_assoc($result2)) { ?>

                <div class="pharmacy-card">

                    <h3>
                        <?php echo htmlspecialchars($row['pharmacy_name']); ?>
                    </h3>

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
                        <strong>Quantity:</strong>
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

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>No pharmacy found for this medicine.</p>

        <?php } ?>

    </div>

    <a href="search_medicine.php" class="back-btn">
        Back to Search
    </a>

    <a href="check_availability.php?id=<?php echo $id; ?>" class="check-btn">
        Check Availability
    </a>

</div>

<?php
include 'footer.php';
mysqli_close($conn);
?>
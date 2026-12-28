<?php
session_start();
include "database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$search = "";

if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

$sql = "SELECT
            m.medicine_id,
            m.medicine_name,
            m.category,
            m.manufacturer,
            m.description,
            p.pharmacy_id,
            p.pharmacy_name,
            p.address,
            pm.quantity,
            pm.price
        FROM medicines m
        INNER JOIN pharmacy_medicines pm
            ON m.medicine_id = pm.medicine_id
        INNER JOIN pharmacies p
            ON pm.pharmacy_id = p.pharmacy_id
        WHERE
            m.medicine_name LIKE ?
            OR m.category LIKE ?
            OR m.manufacturer LIKE ?
        ORDER BY m.medicine_name ASC";

$stmt = mysqli_prepare($conn, $sql);

$keyword = "%" . $search . "%";

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $keyword,
    $keyword,
    $keyword
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Find Medicine | MediFind</title>

    <link rel="stylesheet" href="m_style.css">
</head>

<body>

<?php include "header.php"; ?>

<div class="search-page">

    <h1>Find Your Medicine</h1>

    <p>Search medicines and check their availability at nearby pharmacies.</p>

    <form method="GET" action="search_medicine.php" class="medicine-search">

        <input
            type="text"
            name="search"
            placeholder="Enter medicine name or category..."
            value="<?= htmlspecialchars($search) ?>"
            required
        >

        <button type="submit">Search</button>

    </form>

    <h2>Medicine Search Results</h2>

    <div class="medicine-results">

        <?php if (mysqli_num_rows($result) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                <?php
                    if ($row['quantity'] <= 0) {
                        $status = "Out of Stock";
                        $class = "out-stock";
                    } elseif ($row['quantity'] <= 10) {
                        $status = "Low Stock";
                        $class = "low-stock";
                    } else {
                        $status = "Available";
                        $class = "available";
                    }
                ?>

                <div class="medicine-card">

                    <h3>
                        <?= htmlspecialchars($row['medicine_name']) ?>
                    </h3>

                    <p>
                        <strong>Category:</strong>
                        <?= htmlspecialchars($row['category']) ?>
                    </p>

                    <p>
                        <strong>Manufacturer:</strong>
                        <?= htmlspecialchars($row['manufacturer']) ?>
                    </p>

                    <p>
                        <strong>Pharmacy:</strong>
                        <?= htmlspecialchars($row['pharmacy_name']) ?>
                    </p>

                    <p>
                        <strong>Location:</strong>
                        <?= htmlspecialchars($row['address']) ?>
                    </p>

                    <p>
                        <strong>Price:</strong>
                        ₹<?= number_format((float)$row['price'], 2) ?>
                    </p>

                    <p>
                        <strong>Quantity:</strong>
                        <?= (int)$row['quantity'] ?>
                    </p>

                    <p>
                        <strong>Status:</strong>
                        <span class="<?= $class ?>">
                            <?= $status ?>
                        </span>
                    </p>

                    <a
                        href="medicine_details.php?id=<?= (int)$row['medicine_id'] ?>"
                        class="view-medicine-btn"
                    >
                        View Details
                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p class="no-results">
                No medicines found. Please try another search.
            </p>

        <?php endif; ?>

    </div>

</div>

<?php include "footer.php"; ?>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>

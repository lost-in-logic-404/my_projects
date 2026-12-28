<?php
session_start();
include 'database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_name = $_SESSION['admin_name'];

function getCount($conn, $table) {
    $allowed_tables = ['users', 'medicines', 'pharmacies', 'reservations', 'prescriptions'];

    if (!in_array($table, $allowed_tables)) {
        return 0;
    }

    $query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM $table");

    if ($query) {
        $row = mysqli_fetch_assoc($query);
        return $row['total'];
    }

    return 0;
}

$total_users = getCount($conn, 'users');
$total_medicines = getCount($conn, 'medicines');
$total_pharmacies = getCount($conn, 'pharmacies');
$total_reservations = getCount($conn, 'reservations');
$total_prescriptions = getCount($conn, 'prescriptions');

$page_title = "MediFind | Admin Dashboard";
include 'header.php';
?>

<style>
.dashboard-container {
    max-width: 1200px;
    margin: 35px auto;
    padding: 20px;
}

.dashboard-heading {
    background: #087f5b;
    color: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 30px;
}

.dashboard-heading h2 {
    margin: 0 0 10px;
    font-size: 28px;
}

.dashboard-heading p {
    margin: 0;
    font-size: 16px;
}

.dashboard-container h3 {
    color: #203b32;
    margin-bottom: 20px;
}

.stats-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 20px;
    margin-bottom: 35px;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
    border-bottom: 4px solid #087f5b;
}

.stat-card h3 {
    font-size: 30px;
    color: #087f5b;
    margin: 10px 0;
}

.stat-card p {
    color: #666;
    margin: 0;
    font-weight: bold;
}

.admin-menu {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
}

.dashboard-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
}

.dashboard-card h3 {
    color: #087f5b;
    margin-bottom: 12px;
}

.dashboard-card p {
    color: #666;
    min-height: 45px;
    line-height: 1.5;
}

.dashboard-btn {
    display: inline-block;
    background: #087f5b;
    color: white;
    padding: 10px 18px;
    border-radius: 7px;
    text-decoration: none;
    margin-top: 10px;
}

.dashboard-btn:hover {
    background: #066b4c;
    color: white;
}

.logout-btn {
    display: inline-block;
    background: white;
    color: #087f5b;
    padding: 10px 20px;
    border-radius: 7px;
    text-decoration: none;
    font-weight: bold;
    margin-top: 18px;
}

.logout-btn:hover {
    background: #e8f5ef;
}

@media (max-width: 600px) {
    .dashboard-heading {
        padding: 20px;
    }

    .dashboard-heading h2 {
        font-size: 23px;
    }

    .dashboard-container {
        padding: 10px;
    }
}
</style>

<div class="dashboard-container">

    <div class="dashboard-heading">
        <h2>Welcome, <?php echo htmlspecialchars($admin_name); ?>!</h2>
        <p>Manage your MediFind website from your admin dashboard.</p>

        <a href="admin_logout.php" class="logout-btn">Logout</a>
    </div>

    <h3>Dashboard Overview</h3>

    <div class="stats-container">

        <div class="stat-card">
            <p>Total Customers</p>
            <h3><?php echo $total_users; ?></h3>
        </div>

        <div class="stat-card">
            <p>Total Medicines</p>
            <h3><?php echo $total_medicines; ?></h3>
        </div>

        <div class="stat-card">
            <p>Total Pharmacies</p>
            <h3><?php echo $total_pharmacies; ?></h3>
        </div>

        <div class="stat-card">
            <p>Total Reservations</p>
            <h3><?php echo $total_reservations; ?></h3>
        </div>

        <div class="stat-card">
            <p>Total Prescriptions</p>
            <h3><?php echo $total_prescriptions; ?></h3>
        </div>

    </div>

    <h3>Admin Management</h3>

    <div class="admin-menu">

        <div class="dashboard-card">
            <h3>💊 Manage Medicines</h3>
            <p>Add, update and delete medicines from MediFind.</p>
            <a href="manage_medicines.php" class="dashboard-btn">Manage Medicines</a>
        </div>

        <div class="dashboard-card">
            <h3>🏥 Manage Pharmacies</h3>
            <p>Add, update and delete pharmacy details.</p>
            <a href="manage_pharmacies.php" class="dashboard-btn">Manage Pharmacies</a>
        </div>

        <div class="dashboard-card">
            <h3>📦 Manage Stock</h3>
            <p>Manage medicine quantity and prices in pharmacies.</p>
            <a href="manage_stock.php" class="dashboard-btn">Manage Stock</a>
        </div>

        <div class="dashboard-card">
            <h3>📋 Manage Reservations</h3>
            <p>View, approve and reject customer reservations.</p>
            <a href="manage_reservations.php" class="dashboard-btn">Manage Reservations</a>
        </div>

        <div class="dashboard-card">
            <h3>👥 Manage Users</h3>
            <p>View registered customer details.</p>
            <a href="manage_users.php" class="dashboard-btn">Manage Users</a>
        </div>

        <div class="dashboard-card">
            <h3>📝 Manage Prescriptions</h3>
            <p>View uploaded prescriptions and verify or reject them.</p>
            <a href="manage_prescriptions.php" class="dashboard-btn">Manage Prescriptions</a>
        </div>

        <div class="dashboard-card">
            <h3>💬 Manage Feedback</h3>
            <p>View feedback and suggestions submitted by customers.</p>
            <a href="user_feedback.php" class="dashboard-btn">View Feedback</a>
        </div>

    </div>

</div>

<?php include 'footer.php'; ?>
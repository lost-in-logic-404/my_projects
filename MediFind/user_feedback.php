<?php
session_start();
include 'database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$query = "SELECT feedback.*, users.name, users.email
          FROM feedback
          INNER JOIN users ON feedback.user_id = users.id
          ORDER BY feedback.feedback_id DESC";

$result = mysqli_query($conn, $query);

$page_title = "MediFind | Manage Feedback";
include 'header.php';
?>

<style>
.feedback-container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
}

.feedback-container h2 {
    text-align: center;
    color: #087f5b;
    margin-bottom: 25px;
}

.feedback-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
}

.feedback-table th,
.feedback-table td {
    padding: 14px;
    border: 1px solid #ddd;
    text-align: left;
}

.feedback-table th {
    background: #087f5b;
    color: white;
}

.feedback-table tr:nth-child(even) {
    background: #f4f9f6;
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


.no-feedback {
    text-align: center;
    padding: 20px;
    background: white;
    border-radius: 8px;
    color: #666;
}

@media(max-width: 700px) {
    .feedback-container {
        overflow-x: auto;
    }

    .feedback-table {
        min-width: 750px;
    }
}
</style>

<div class="feedback-container">

    <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>

    <h2>Customer Feedback</h2>

    <?php if ($result && mysqli_num_rows($result) > 0) { ?>

        <table class="feedback-table">

            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Date</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <tr>
                    <td><?php echo $row['feedback_id']; ?></td>

                    <td><?php echo htmlspecialchars($row['name']); ?></td>

                    <td><?php echo htmlspecialchars($row['email']); ?></td>

                    <td><?php echo htmlspecialchars($row['subject']); ?></td>

                    <td><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>

                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                </tr>

            <?php } ?>

        </table>

    <?php } else { ?>

        <div class="no-feedback">
            No feedback available.
        </div>

    <?php } ?>

</div>

<?php include 'footer.php'; ?>
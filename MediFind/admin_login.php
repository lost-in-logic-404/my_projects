<?php
session_start();
include 'database.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = "Please enter email and password.";
    } else {

        $stmt = mysqli_prepare($conn, "SELECT admin_id, admin_name, email, password FROM admins WHERE email=?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if ($admin = mysqli_fetch_assoc($result)) {

            if (password_verify($password, $admin['password'])) {

                session_regenerate_id(true);

                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['admin_name'] = $admin['admin_name'];

                header("Location: admin_dashboard.php");
                exit();

            } else {
                $error = "Invalid email or password.";
            }

        } else {
            $error = "Invalid email or password.";
        }

        mysqli_stmt_close($stmt);
    }
}

$page_title = "MediFind | Admin Login";
include 'header.php';
?>

<style>
.login-container {
    max-width: 420px;
    margin: 50px auto;
    padding: 35px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.10);
}

.login-container h2 {
    text-align: center;
    color: #087f5b;
    margin-bottom: 10px;
}

.login-container p {
    text-align: center;
    color: #666;
    margin-bottom: 25px;
}

.login-container label {
    display: block;
    margin-bottom: 7px;
    font-weight: bold;
    color: #203b32;
}

.login-container input {
    width: 100%;
    padding: 12px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 7px;
    box-sizing: border-box;
}

.login-container button {
    width: 100%;
    padding: 12px;
    background: #087f5b;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 16px;
    cursor: pointer;
}

.login-container button:hover {
    background: #066b4c;
}

.error {
    background: #f8d7da;
    color: #721c24;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 18px;
    text-align: center;
}

.back-link {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #087f5b;
    text-decoration: none;
}
</style>

<div class="login-container">

    <h2>Admin Login</h2>
    <p>Login to manage MediFind</p>

    <?php if ($error != "") { ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter admin email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter password" required>

        <button type="submit" name="login">Login</button>

    </form>

    <a href="home.php" class="back-link">Back to Home</a>

</div>

<?php include 'footer.php'; ?>
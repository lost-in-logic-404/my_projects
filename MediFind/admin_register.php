<?php
session_start();
include 'database.php';

if (isset($_SESSION['admin_id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$error = "";

if (isset($_POST['register'])) {

    $admin_name = trim($_POST['admin_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($admin_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = "Please fill all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (strlen($password) < 8) {
        $error = "Password must contain at least 8 characters.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {

        $stmt = mysqli_prepare($conn, "SELECT admin_id FROM admins WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {

            $error = "Email is already registered.";

        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt2 = mysqli_prepare($conn, "INSERT INTO admins (admin_name, email, password) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt2, "sss", $admin_name, $email, $hashed_password);

            if (mysqli_stmt_execute($stmt2)) {
                mysqli_stmt_close($stmt2);
                mysqli_stmt_close($stmt);

                header("Location: admin_login.php?registered=1");
                exit();
            } else {
                $error = "Registration failed. Please try again.";
                mysqli_stmt_close($stmt2);
            }
        }

        mysqli_stmt_close($stmt);
    }
}

$page_title = "MediFind | Admin Registration";
include 'header.php';
?>

<style>
.register-container {
    max-width: 430px;
    margin: 40px auto;
    padding: 35px;
    background: #ffffff;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.10);
}

.register-container h2 {
    text-align: center;
    color: #087f5b;
    margin-bottom: 10px;
}

.register-container p {
    text-align: center;
    color: #666;
    margin-bottom: 25px;
}

.register-container label {
    display: block;
    margin-bottom: 7px;
    font-weight: bold;
    color: #203b32;
}

.register-container input {
    width: 100%;
    padding: 12px;
    margin-bottom: 17px;
    border: 1px solid #ccc;
    border-radius: 7px;
    box-sizing: border-box;
    font-size: 15px;
}

.register-container input:focus {
    outline: none;
    border-color: #087f5b;
}

.register-container button {
    width: 100%;
    padding: 12px;
    background: #087f5b;
    color: white;
    border: none;
    border-radius: 7px;
    font-size: 16px;
    cursor: pointer;
}

.register-container button:hover {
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

.login-link {
    display: block;
    text-align: center;
    margin-top: 20px;
    color: #087f5b;
    text-decoration: none;
}

.login-link:hover {
    text-decoration: underline;
}
</style>

<div class="register-container">

    <h2>Admin Registration</h2>
    <p>Create your MediFind admin account</p>

    <?php if ($error != "") { ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>Admin Name</label>
        <input type="text"
               name="admin_name"
               placeholder="Enter admin name"
               value="<?php echo htmlspecialchars($_POST['admin_name'] ?? ''); ?>"
               required>

        <label>Email Address</label>
        <input type="email"
               name="email"
               placeholder="Enter email address"
               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
               required>

        <label>Password</label>
        <input type="password"
               name="password"
               placeholder="Create password"
               minlength="8"
               required>

        <label>Confirm Password</label>
        <input type="password"
               name="confirm_password"
               placeholder="Confirm password"
               minlength="8"
               required>

        <button type="submit" name="register">Register</button>

    </form>

    <a href="admin_login.php" class="login-link">
        Already registered? Login
    </a>

</div>

<?php include 'footer.php'; ?>
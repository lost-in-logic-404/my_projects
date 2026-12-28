<?php
session_start();
include "database.php";

$message = "";
$messageType = "";

if (isset($_POST['reset_password'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($email) || empty($password) || empty($confirm_password)) {

        $message = "Please fill in all fields.";
        $messageType = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Enter a valid email address.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";
        $messageType = "error";

    } elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";
        $messageType = "error";

    } else {

        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) === 1) {

            $update_sql = "UPDATE users SET password = ? WHERE email = ?";
            $update_stmt = mysqli_prepare($conn, $update_sql);

            mysqli_stmt_bind_param(
                $update_stmt,
                "ss",
                $password,
                $email
            );

            if (mysqli_stmt_execute($update_stmt)) {

                $message = "Password reset successfully! Please log in.";
                $messageType = "success";

            } else {

                $message = "Unable to reset password. Please try again.";
                $messageType = "error";
            }

            mysqli_stmt_close($update_stmt);

        } else {

            $message = "No account found with this email address.";
            $messageType = "error";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password | MediFind</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .forgot-container {
            max-width: 430px;
            margin: 0px auto;
            padding: 30px;
            background: transparent;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.10);
        }

        .forgot-container h2 {
            text-align: center;
            color: #203b32;
            margin-bottom: 10px;
        }

        .forgot-container p {
            text-align: center;
            color: #60756b;
            margin-bottom: 25px;
        }

        .forgot-container label {
            display: block;
            margin: 15px 0 7px;
            color: #203b32;
            font-weight: 600;
        }

        .forgot-container input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd8d0;
            border-radius: 6px;
            box-sizing: border-box;
            outline: none;
        }

        .forgot-container input:focus {
            border-color: #2e7d5b;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 65px;
        }

        .show-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #2e7d5b;
            font-weight: 600;
            cursor: pointer;
        }

        .forgot-container button[type="submit"] {
            width: 100%;
            margin-top: 22px;
            padding: 12px;
            background: #2e7d5b;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .forgot-container button[type="submit"]:hover {
            background: #245f47;
        }

        .message {
            padding: 12px;
            border-radius: 6px;
            margin: 15px 0;
            text-align: center;
        }

        .message.success {
            background: #e5f5eb;
            color: #20633f;
        }

        .message.error {
            background: #fdeaea;
            color: #a12626;
        }

        .back-login {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #2e7d5b;
            text-decoration: none;
            font-weight: 600;
        }

        .back-login:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="forgot-container">

    <h2>Forgot Password?</h2>

    <p>Enter your registered email and create a new password.</p>

    <?php if (!empty($message)): ?>
        <div class="message <?= htmlspecialchars($messageType) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <label for="email">Registered Email</label>
        <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter your registered email"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
            required
        >

        <label for="password">New Password</label>

        <div class="password-wrapper">
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter new password"
                minlength="8"
                required
            >

            <button
                type="button"
                class="show-password"
                onclick="togglePassword('password', this)"
            >Show</button>
        </div>

        <label for="confirm_password">Confirm New Password</label>

        <div class="password-wrapper">
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                placeholder="Confirm new password"
                minlength="8"
                required
            >

            <button
                type="button"
                class="show-password"
                onclick="togglePassword('confirm_password', this)"
            >Show</button>
        </div>

        <button type="submit" name="reset_password">
            Reset Password
        </button>

    </form>

    <a href="login.php" class="back-login">← Back to Login</a>

</div>

<script>
function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);

    if (input.type === "password") {
        input.type = "text";
        button.textContent = "Hide";
    } else {
        input.type = "password";
        button.textContent = "Show";
    }
}
</script>

</body>
</html>


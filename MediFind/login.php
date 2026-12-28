<?php
session_start();
include "database.php";

if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit;
}

$message = "";
$email = "";

if (isset($_GET['registered'])) {
    $message = "Registration successful! Please log in.";
}

if (isset($_SESSION['logout_success'])) {
    $message = $_SESSION['logout_success'];
    unset($_SESSION['logout_success']);
}

if (isset($_POST['login'])) {

    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Enter a valid email address.";

    } elseif ($password === "") {

        $message = "Please enter your password.";

    } else {

        $sql = "SELECT id, name, password FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $id, $name, $stored_password);

            if (mysqli_stmt_fetch($stmt) && $password === $stored_password) {

                mysqli_stmt_close($stmt);

                session_regenerate_id(true);

                $_SESSION['user_id'] = $id;
                $_SESSION['name'] = $name;
                $_SESSION['login_success'] = "Welcome to MediFind, " . $name . "!";

                header("Location: home.php");
                exit;

            } else {

                $message = "Invalid email or password.";

            }

            mysqli_stmt_close($stmt);

        } else {

            $message = "Something went wrong. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MediFind Login</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .password-wrapper {
            position: relative;
            width: 100%;
        }

        .password-wrapper input {
            width: 100%;
            box-sizing: border-box;
            padding-right: 65px;
        }

        .password-wrapper .show-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            color: #2e7d5b;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>💊 MediFind</h1>

    <h2>Welcome Back!</h2>

    <p>Login to find available medicines.</p>

    <form method="POST" action="login.php">

        <input
            type="email"
            name="email"
            placeholder="Enter Email"
            maxlength="150"
            value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
            autocomplete="email"
            required
        >

        <div class="password-wrapper">

            <input
                type="password"
                name="password"
                id="password"
                placeholder="Enter Password"
                autocomplete="current-password"
                required
            >

            <button
                type="button"
                class="show-password"
                onclick="showPassword()"
            >Show</button>

        </div>

        <p style="text-align: right; margin-top: 5px;">
            <a href="forgot_password.php">Forgot Password?</a>
        </p>

        <div class="button-group">

            <button type="reset" class="reset-btn">
                Reset
            </button>

            <button type="submit" name="login" class="submit-btn">
                Login
            </button>

        </div>

    </form>

    <?php if ($message !== "") { ?>
        <p class="message">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php } ?>

    <p>
        Don't have an account?
        <a href="register.php">Register Here</a>
    </p>

</div>

<script>
function showPassword() {
    const password = document.getElementById("password");
    const button = document.querySelector(".show-password");

    if (password.type === "password") {
        password.type = "text";
        button.textContent = "Hide";
    } else {
        password.type = "password";
        button.textContent = "Show";
    }
}
</script>

</body>
</html>


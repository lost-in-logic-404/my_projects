<?php
session_start();
include "database.php";

if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit;
}

$message = "";
$name = "";
$email = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    if ($name === "") {

        $message = "Please enter your name.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Enter a valid email address.";

    } elseif (strlen($password) < 8) {

        $message = "Password must be at least 8 characters long.";

    } else {

        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);

            if (mysqli_stmt_num_rows($stmt) > 0) {

                $message = "This email is already registered.";

                mysqli_stmt_close($stmt);

            } else {

                mysqli_stmt_close($stmt);

                $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
                $stmt = mysqli_prepare($conn, $sql);

                if ($stmt) {

                    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);

                    if (mysqli_stmt_execute($stmt)) {

                        mysqli_stmt_close($stmt);
                        mysqli_close($conn);

                        header("Location: login.php?registered=1");
                        exit;

                    } else {

                        $message = "Registration failed. Please try again.";
                        mysqli_stmt_close($stmt);

                    }

                } else {

                    $message = "Something went wrong. Please try again.";

                }
            }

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

    <title>MediFind Register</title>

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
            flex: none;
            min-height: auto;
            padding: 5px;
        }

        .password-wrapper .show-password:hover {
            background: transparent;
            color: #066b4c;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>💊 MediFind</h1>

    <h2>Create Account</h2>

    <p>Register to find available medicines.</p>

    <?php if ($message !== "") { ?>
        <p class="message">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php } ?>

    <form method="POST" action="register.php">

        <label for="name">Full Name</label>

        <input
            type="text"
            name="name"
            id="name"
            placeholder="Enter Full Name"
            maxlength="100"
            value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
            autocomplete="name"
            required
        >

        <label for="email">Email Address</label>

        <input
            type="email"
            name="email"
            id="email"
            placeholder="Enter Email"
            maxlength="150"
            value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
            autocomplete="email"
            required
        >

        <label for="password">Password</label>

        <div class="password-wrapper">

            <input
                type="password"
                name="password"
                id="password"
                placeholder="Create Password"
                minlength="8"
                autocomplete="new-password"
                required
            >

            <button
                type="button"
                class="show-password"
                onclick="showPassword()"
            >Show</button>

        </div>

        <div class="button-group">

            <button type="reset" class="reset-btn">
                Reset
            </button>

            <button type="submit" name="register" class="submit-btn">
                Register
            </button>

        </div>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login Here</a>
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

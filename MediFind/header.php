<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pageTitle = $pageTitle ?? "MediFind | Find Medicines";

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f9f6;
            color: #203b32;
            min-height: 100vh;
        }

        .site-header {
            background: #ffffff;
            padding: 15px 4%;
            border-bottom: 3px solid #245b45;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar {
            max-width: 1400px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 25px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            flex-shrink: 0;
        }

        .logo-icon {
            width: 46px;
            height: 46px;
            background: linear-gradient(135deg, #245b45, #168653);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 25px;
            box-shadow: 0 4px 10px rgba(36, 91, 69, 0.2);
        }

        .logo-text h2 {
            color: #245b45;
            font-size: 25px;
            line-height: 1.2;
            letter-spacing: 0.3px;
        }

        .logo-text span {
            color: #168653;
        }

        .logo-text p {
            color: #75867c;
            font-size: 10px;
            letter-spacing: 1.2px;
            margin-top: 3px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .nav-links > a {
            position: relative;
            text-decoration: none;
            color: #344f42;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 0;
            transition: color 0.3s ease;
            white-space: nowrap;
        }

        .nav-links > a::after {
            content: "";
            position: absolute;
            width: 0;
            height: 3px;
            left: 0;
            bottom: 3px;
            background: #168653;
            border-radius: 5px;
            transition: width 0.3s ease;
        }

        .nav-links > a:hover,
        .nav-links > a.active {
            color: #168653;
        }

        .nav-links > a:hover::after,
        .nav-links > a.active::after {
            width: 100%;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .nav-btn {
            display: inline-block;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .login-btn {
            color: #245b45;
            border: 1px solid #245b45;
            background: #ffffff;
        }

        .login-btn:hover {
            background: #e8f6ed;
            transform: translateY(-2px);
        }

        .register-btn {
            color: #ffffff;
            background: #245b45;
            border: 1px solid #245b45;
        }

        .register-btn:hover {
            background: #168653;
            border-color: #168653;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(36, 91, 69, 0.18);
        }

        .admin-btn {
            color: #ffffff;
            background: #526b5e;
            border: 1px solid #526b5e;
        }

        .admin-btn:hover {
            background: #354b3f;
            transform: translateY(-2px);
        }

        .logout-btn {
            color: #ffffff;
            background: #c0392b;
            border: 1px solid #c0392b;
        }

        .logout-btn:hover {
            background: #a5281c;
            transform: translateY(-2px);
        }

        .user-welcome {
            color: #245b45;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .menu-toggle {
            display: none;
            border: none;
            background: #e8f6ed;
            color: #245b45;
            font-size: 25px;
            width: 42px;
            height: 42px;
            border-radius: 9px;
            cursor: pointer;
        }

        .main-content {
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 25px 4%;
            min-height: 65vh;
        }

        @media (max-width: 1150px) {
            .navbar {
                flex-wrap: wrap;
                gap: 15px;
            }

            .nav-links {
                gap: 17px;
            }

            .nav-actions {
                gap: 7px;
            }

            .nav-btn {
                padding: 9px 11px;
            }
        }

        @media (max-width: 900px) {
            .menu-toggle {
                display: block;
                margin-left: auto;
            }

            .navbar {
                position: relative;
            }

            .nav-links,
            .nav-actions {
                display: none;
                width: 100%;
            }

            .nav-links.show {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: 3px;
                padding: 10px 0;
                border-top: 1px solid #e0eee5;
            }

            .nav-links > a {
                padding: 12px;
                border-radius: 7px;
            }

            .nav-links > a:hover,
            .nav-links > a.active {
                background: #e8f6ed;
            }

            .nav-links > a::after {
                display: none;
            }

            .nav-actions.show {
                display: flex;
                flex-wrap: wrap;
                justify-content: flex-start;
                padding: 10px 0;
                border-top: 1px solid #e0eee5;
            }
        }

        @media (max-width: 480px) {
            .site-header {
                padding: 12px 4%;
            }

            .logo-icon {
                width: 40px;
                height: 40px;
                font-size: 22px;
            }

            .logo-text h2 {
                font-size: 22px;
            }

            .logo-text p {
                font-size: 9px;
            }

            .main-content {
                padding: 18px 4%;
            }
        }
    </style>
</head>

<body>

<header class="site-header">
    <nav class="navbar">

        <a href="home.php" class="logo">
            <div class="logo-icon">💊</div>

            <div class="logo-text">
                <h2>Medi<span>Find</span></h2>
                <p>YOUR MEDICINE PARTNER</p>
            </div>
        </a>

        <button
            type="button"
            class="menu-toggle"
            id="menuToggle"
            aria-label="Toggle navigation menu"
            aria-expanded="false"
            aria-controls="navLinks navActions"
        >☰</button>

        <div class="nav-links" id="navLinks">
            <a href="home.php"
               class="<?= $currentPage === 'home.php' ? 'active' : '' ?>">Home</a>

            <a href="about.php"
               class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About</a>

            <a href="search_medicine.php"
               class="<?= $currentPage === 'search_medicine.php' ? 'active' : '' ?>">Find Medicines</a>

            <a href="my_reservations.php"
               class="<?= $currentPage === 'my_reservations.php' ? 'active' : '' ?>">Reserved</a>

            <a href="upload_prescription.php"
               class="<?= $currentPage === 'upload_prescription.php' ? 'active' : '' ?>">Upload Prescription</a>               

            <a href="my_prescriptions.php"
               class="<?= $currentPage === 'my_prescriptions.php' ? 'active' : '' ?>">My Prescription</a>

            <a href="contact.php"
               class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">Contact</a>

            <a href="feedback.php"
               class="<?= $currentPage === 'feedback.php' ? 'active' : '' ?>">Feedback</a>
        </div>

        <div class="nav-actions" id="navActions">

            <?php if (isset($_SESSION['user_id'])): ?>

                <span class="user-welcome">
                    Hi, <?= htmlspecialchars($_SESSION['name'] ?? 'User') ?>!
                </span>

                <a href="logout.php" class="nav-btn logout-btn">Logout</a>

            <?php else: ?>

                <a href="login.php" class="nav-btn login-btn">Login</a>

                <a href="register.php" class="nav-btn register-btn">Register</a>

            <?php endif; ?>

            <a href="admin_login.php" class="nav-btn admin-btn">Admin</a>

        </div>

    </nav>
</header>

<main class="main-content">

<script>
    menuToggle.onclick = function () {
        navLinks.classList.toggle("show");
        navActions.classList.toggle("show");

        menuToggle.textContent =
            navLinks.classList.contains("show") ? "✕" : "☰";
    };
</script>

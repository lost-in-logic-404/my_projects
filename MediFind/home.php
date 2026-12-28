<?php
session_start();


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$loginMessage = "";

if (isset($_SESSION['login_success'])) {
    $loginMessage = $_SESSION['login_success'];
    unset($_SESSION['login_success']);
}

$pageTitle = "MediFind | Home";
?>

<?php include "header.php"; ?>

<style>
    .hero {
        text-align: center;
        padding: 70px 20px;
        background: linear-gradient(
            135deg,
            #e8f6ed,
            #ffffff,
            #e2f1e8
        );
        border-radius: 20px;
        margin: 15px auto;
        box-shadow: 0 8px 25px rgba(36, 91, 69, 0.08);
    }

    .hero-icon {
        font-size: 55px;
        margin-bottom: 15px;
    }

    .hero h1 {
        font-size: 42px;
        color: #245b45;
        margin-bottom: 15px;
    }

    .hero h2 {
        font-size: 25px;
        color: #387a5a;
        margin-bottom: 18px;
    }

    .hero p {
        font-size: 17px;
        line-height: 1.8;
        color: #526b5e;
        margin-bottom: 8px;
    }

    .search-btn {
        display: inline-block;
        margin-top: 25px;
        padding: 15px 30px;
        background: #245b45;
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .search-btn:hover {
        background: #17402f;
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(36, 91, 69, 0.2);
    }

    .features {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
        margin: 35px 0 15px;
    }

    .feature-card {
        background: white;
        padding: 25px 20px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 5px 18px rgba(0, 0, 0, 0.05);
        transition: transform 0.3s ease;
    }

    .feature-card:hover {
        transform: translateY(-5px);
    }

    .feature-card .icon {
        font-size: 35px;
        margin-bottom: 12px;
    }

    .feature-card h3 {
        color: #245b45;
        margin-bottom: 10px;
    }

    .feature-card p {
        color: #65796e;
        font-size: 14px;
        line-height: 1.7;
    }

    @media (max-width: 700px) {
        .hero {
            padding: 45px 15px;
        }

        .hero h1 {
            font-size: 30px;
        }

        .hero h2 {
            font-size: 21px;
        }

        .hero p {
            font-size: 15px;
        }

        .features {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="hero">

    <div class="hero-icon">💊</div>

    <h1>Welcome to MediFind!</h1>

    <h2>
        Hello, <?= htmlspecialchars($_SESSION['name'] ?? 'User') ?>!
    </h2>

    <p>
        Find medicines and discover participating pharmacies.
    </p>

    <p>
        Check medicine availability before visiting a pharmacy.
    </p>

    <a href="search_medicine.php" class="search-btn">
        🔍 Find Medicines
    </a>

</section>

<section class="features">

    <div class="feature-card">
        <div class="icon">🔍</div>

        <h3>Search Medicines</h3>

        <p>
            Search for the medicines you need through MediFind.
        </p>
    </div>

    <div class="feature-card">
        <div class="icon">🏥</div>

        <h3>Find Pharmacies</h3>

        <p>
            Explore participating pharmacies and check their listed availability.
        </p>
    </div>

    <div class="feature-card">
        <div class="icon">📋</div>

        <h3>Check Availability</h3>

        <p>
            Check listed stock information before visiting a pharmacy.
        </p>
    </div>

</section>

<?php
if (!empty($loginMessage)) {
    echo "<script>alert('$loginMessage');</script>";
}
?>

<?php include "footer.php"; ?>


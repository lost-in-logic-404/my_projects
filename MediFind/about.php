<?php
session_start();

$pageTitle = "About Us | MediFind";
?>

<?php include "header.php"; ?>

<style>
    .about-hero {
        text-align: center;
        padding: 65px 25px;
        background: linear-gradient(135deg, #e2f3e8, #ffffff, #d8eddf);
        border-radius: 20px;
        margin-bottom: 35px;
        box-shadow: 0 8px 25px rgba(36, 91, 69, 0.08);
    }

    .about-icon {
        width: 85px;
        height: 85px;
        margin: 0 auto 20px;
        background: #ffffff;
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 45px;
        box-shadow: 0 5px 15px rgba(36, 91, 69, 0.1);
    }

    .about-hero h1 {
        font-size: 42px;
        color: #245b45;
        margin-bottom: 15px;
    }

    .about-hero h1 span {
        color: #168653;
    }

    .about-hero p {
        max-width: 750px;
        margin: auto;
        color: #526b5e;
        font-size: 17px;
        line-height: 1.9;
    }

    .about-section {
        margin: 35px 0;
    }

    .section-heading {
        text-align: center;
        color: #245b45;
        font-size: 30px;
        margin-bottom: 18px;
    }

    .section-description {
        max-width: 850px;
        margin: 0 auto 25px;
        text-align: center;
        color: #60756a;
        font-size: 16px;
        line-height: 1.9;
    }

    .mission-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 25px;
    }

    .mission-card {
        background: #ffffff;
        padding: 30px;
        border-radius: 16px;
        border: 1px solid #e0eee5;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .mission-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(36, 91, 69, 0.1);
    }

    .mission-card .card-icon {
        font-size: 38px;
        margin-bottom: 15px;
    }

    .mission-card h3 {
        color: #245b45;
        font-size: 22px;
        margin-bottom: 12px;
    }

    .mission-card p {
        color: #60756a;
        line-height: 1.8;
        font-size: 15px;
    }

    .steps-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 22px;
    }

    .step-card {
        background: #ffffff;
        padding: 25px 20px;
        text-align: center;
        border-radius: 16px;
        border: 1px solid #e0eee5;
        transition: all 0.3s ease;
    }

    .step-card:hover {
        transform: translateY(-5px);
        border-color: #8bc9a4;
    }

    .step-number {
        width: 48px;
        height: 48px;
        margin: 0 auto 15px;
        background: #245b45;
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: bold;
    }

    .step-card h3 {
        color: #245b45;
        font-size: 19px;
        margin-bottom: 10px;
    }

    .step-card p {
        color: #60756a;
        font-size: 14px;
        line-height: 1.8;
    }

    .benefits-box {
        background: #eaf5ee;
        border-radius: 18px;
        padding: 30px;
    }

    .benefits-list {
        max-width: 750px;
        margin: auto;
        list-style: none;
    }

    .benefits-list li {
        padding: 12px 0;
        color: #35594a;
        font-size: 16px;
        line-height: 1.7;
        border-bottom: 1px solid #d4e8da;
    }

    .benefits-list li:last-child {
        border-bottom: none;
    }

    .check-icon {
        color: #168653;
        font-weight: bold;
        margin-right: 10px;
    }

    .about-cta {
        text-align: center;
        background: #245b45;
        color: #ffffff;
        padding: 40px 20px;
        border-radius: 18px;
        margin-top: 40px;
    }

    .about-cta h2 {
        font-size: 28px;
        margin-bottom: 12px;
    }

    .about-cta p {
        color: #e0eee5;
        line-height: 1.8;
        margin-bottom: 22px;
    }

    .cta-button {
        display: inline-block;
        padding: 13px 25px;
        background: #ffffff;
        color: #245b45;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .cta-button:hover {
        background: #e2f3e8;
        transform: translateY(-3px);
    }

    @media (max-width: 750px) {
        .about-hero {
            padding: 45px 18px;
        }

        .about-hero h1 {
            font-size: 32px;
        }

        .about-hero p {
            font-size: 15px;
        }

        .mission-grid,
        .steps-grid {
            grid-template-columns: 1fr;
        }

        .section-heading {
            font-size: 25px;
        }

        .mission-card {
            padding: 25px;
        }

        .benefits-box {
            padding: 22px;
        }

        .about-cta h2 {
            font-size: 24px;
        }
    }
</style>

<section class="about-hero">

    <div class="about-icon">💊</div>

    <h1>About <span>MediFind</span></h1>

    <p>
        Your medicine partner for finding medicines and checking
        their availability at participating pharmacies.
        MediFind aims to make the medicine-search process
        easier, quicker, and more convenient.
    </p>

</section>

<section class="about-section">

    <h2 class="section-heading">Who We Are</h2>

    <p class="section-description">
        MediFind is a medicine availability and pharmacy reservation
        platform developed to help users search for medicines and
        discover participating pharmacies. Instead of visiting
        multiple pharmacies to ask about stock, users can check
        the availability information listed on the platform before
        planning their visit.
    </p>

</section>

<section class="about-section">

    <div class="mission-grid">

        <div class="mission-card">

            <div class="card-icon">🎯</div>

            <h3>Our Mission</h3>

            <p>
                Our mission is to simplify the process of finding
                medicines by providing a convenient platform where
                users can search for medicines and check reported
                availability at participating pharmacies.
            </p>

        </div>

        <div class="mission-card">

            <div class="card-icon">🌱</div>

            <h3>Our Vision</h3>

            <p>
                Our vision is to make medicine searching more
                accessible and organized through technology,
                helping users save time and make informed plans
                before visiting a pharmacy.
            </p>

        </div>

    </div>

</section>

<section class="about-section">

    <h2 class="section-heading">How MediFind Works</h2>

    <p class="section-description">
        Finding a medicine can be simple with these steps.
    </p>

    <div class="steps-grid">

        <div class="step-card">

            <div class="step-number">1</div>

            <h3>Search Medicine</h3>

            <p>
                Enter the name of the medicine you want to find
                using the medicine search feature.
            </p>

        </div>

        <div class="step-card">

            <div class="step-number">2</div>

            <h3>Check Availability</h3>

            <p>
                Review the availability information provided by
                participating pharmacies on the platform.
            </p>

        </div>

        <div class="step-card">

            <div class="step-number">3</div>

            <h3>Plan Your Visit</h3>

            <p>
                Contact the pharmacy to confirm stock and ask
                about reservation options before visiting.
            </p>

        </div>

    </div>

</section>

<section class="about-section">

    <h2 class="section-heading">Why Choose MediFind?</h2>

    <div class="benefits-box">

        <ul class="benefits-list">

            <li>
                <span class="check-icon">✓</span>
                Convenient medicine search in one place.
            </li>

            <li>
                <span class="check-icon">✓</span>
                Availability information from participating pharmacies.
            </li>

            <li>
                <span class="check-icon">✓</span>
                Less need to visit multiple pharmacies just to ask about stock.
            </li>

            <li>
                <span class="check-icon">✓</span>
                A simple and user-friendly interface.
            </li>

            <li>
                <span class="check-icon">✓</span>
                An organized way to explore pharmacy and reservation options.
            </li>

        </ul>

    </div>

</section>

<section class="about-cta">

    <h2>Find Your Medicine with MediFind</h2>

    <p>
        Start searching for medicines and explore the availability
        information provided by participating pharmacies.
    </p>

    <a href="search.php" class="cta-button">
        Search Medicines →
    </a>

</section>

<?php include "footer.php"; ?>
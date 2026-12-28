</main>

<footer class="footer">

    <div class="footer-content">

        <div class="footer-logo">
            <span class="footer-icon">💊</span>
            <h3>MediFind</h3>
        </div>

        <p class="footer-description">
            Find medicines and check availability
            at participating pharmacies.
        </p>

        <p class="footer-tagline">
            Your medicine partner, whenever you need it.
        </p>

        <div class="footer-divider"></div>

        <p class="copyright">
            &copy; <?= date("Y") ?> MediFind.
            All rights reserved.
        </p>

    </div>

</footer>

<style>
    .footer {
        background: #173d2e;
        color: #ffffff;
        padding: 35px 20px 20px;
        text-align: center;
        margin-top: 30px;
    }

    .footer-content {
        max-width: 850px;
        margin: auto;
    }

    .footer-logo {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .footer-icon {
        font-size: 28px;
    }

    .footer-logo h3 {
        font-size: 25px;
        letter-spacing: 0.5px;
    }

    .footer-description {
        font-size: 15px;
        line-height: 1.8;
        color: #e0eee5;
        margin-bottom: 8px;
    }

    .footer-tagline {
        font-size: 13px;
        color: #b9d8c5;
        margin-bottom: 20px;
    }

    .footer-divider {
        width: 100%;
        height: 1px;
        background: rgba(255, 255, 255, 0.2);
        margin: 20px 0;
    }

    .copyright {
        font-size: 13px;
        color: #c5d9cd;
    }
</style>


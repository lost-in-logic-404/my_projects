<?php
include "database.php";

$pageTitle = "Contact Us | MediFind";

$name = "";
$email = "";
$subject = "";
$messageText = "";
$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $subject = trim($_POST["subject"] ?? "");
    $messageText = trim($_POST["message"] ?? "");

    if (
        $name === "" ||
        $email === "" ||
        $subject === "" ||
        $messageText === ""
    ) {
        $errorMessage = "Please fill in all fields.";

    } elseif (strlen($name) > 100) {
        $errorMessage = "Name must not exceed 100 characters.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Please enter a valid email address.";

    } elseif (strlen($email) > 150) {
        $errorMessage = "Email must not exceed 150 characters.";

    } elseif (strlen($subject) > 200) {
        $errorMessage = "Subject must not exceed 200 characters.";

    } elseif (
        strlen($messageText) > 10000
    ) {
        $errorMessage = "Message is too long. Please use fewer than 10,000 characters.";

    } else {

        $sql = "INSERT INTO contact_messages
                (name, email, subject, message)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $name,
                $email,
                $subject,
                $messageText
            );

            if (mysqli_stmt_execute($stmt)) {

                $successMessage = "Thank you! Your message has been submitted successfully.";

                $name = "";
                $email = "";
                $subject = "";
                $messageText = "";

            } else {
                $errorMessage = "Unable to submit your message. Please try again.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $errorMessage = "Something went wrong. Please try again later.";
        }
    }
}
?>

<?php include "header.php"; ?>

<style>
    .contact-hero {
        text-align: center;
        padding: 35px 15px;
        margin-bottom: 30px;
    }

    .contact-hero .contact-icon {
        font-size: 48px;
        margin-bottom: 12px;
    }

    .contact-hero h1 {
        font-size: 38px;
        color: #245b45;
        margin-bottom: 12px;
    }

    .contact-hero h1 span {
        color: #168653;
    }

    .contact-hero p {
        color: #60756a;
        font-size: 16px;
        line-height: 1.8;
    }

    .contact-container {
        display: grid;
        grid-template-columns: 0.85fr 1.4fr;
        gap: 30px;
        max-width: 1050px;
        margin: 0 auto 35px;
        align-items: stretch;
    }

    .contact-info {
        background: linear-gradient(145deg, #245b45, #17402f);
        color: white;
        padding: 35px 28px;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(36, 91, 69, 0.12);
    }

    .contact-info h2 {
        font-size: 25px;
        margin-bottom: 15px;
    }

    .contact-info > p {
        color: #e0eee5;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 28px;
    }

    .info-item {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 25px;
    }

    .info-icon {
        min-width: 42px;
        height: 42px;
        background: rgba(255, 255, 255, 0.14);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .info-item h3 {
        font-size: 15px;
        margin-bottom: 5px;
    }

    .info-item p {
        color: #d4e8dc;
        font-size: 13px;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .contact-form {
        background: #ffffff;
        padding: 35px;
        border-radius: 18px;
        border: 1px solid #e0eee5;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    }

    .contact-form h2 {
        color: #245b45;
        font-size: 25px;
        margin-bottom: 8px;
    }

    .form-description {
        color: #718278;
        font-size: 14px;
        margin-bottom: 25px;
        line-height: 1.7;
    }

    .form-group {
        margin-bottom: 19px;
    }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #35594a;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #d7e5dc;
        border-radius: 9px;
        font-family: inherit;
        font-size: 14px;
        color: #203b32;
        background: #fbfdfb;
        outline: none;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #2e7d5b;
        box-shadow: 0 0 0 3px rgba(46, 125, 91, 0.1);
    }

    .form-group textarea {
        min-height: 145px;
        resize: vertical;
    }

    .submit-btn {
        width: 100%;
        padding: 14px;
        background: #245b45;
        color: white;
        border: none;
        border-radius: 9px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .submit-btn:hover {
        background: #17402f;
        transform: translateY(-2px);
        box-shadow: 0 5px 14px rgba(36, 91, 69, 0.18);
    }

    .alert {
        padding: 14px 16px;
        border-radius: 9px;
        margin-bottom: 22px;
        font-size: 14px;
        line-height: 1.6;
    }

    .success {
        background: #e5f6e9;
        color: #176537;
        border: 1px solid #b7e3c2;
    }

    .error {
        background: #fff0ef;
        color: #b42318;
        border: 1px solid #f5c5c1;
    }

    .contact-note {
        max-width: 1050px;
        margin: 0 auto;
        text-align: center;
        color: #718278;
        font-size: 13px;
        line-height: 1.8;
    }

    @media (max-width: 750px) {
        .contact-container {
            grid-template-columns: 1fr;
        }

        .contact-hero h1 {
            font-size: 30px;
        }

        .contact-info,
        .contact-form {
            padding: 25px 20px;
        }
    }
</style>

<section class="contact-hero">

    <div class="contact-icon">📩</div>

    <h1>Contact <span>Us</span></h1>

    <p>
        Have a question or suggestion about MediFind?
        We would love to hear from you.
        Send us a message using the form below.
    </p>

</section>

<section class="contact-container">

    <div class="contact-info">

        <h2>Get in Touch</h2>

        <p>
            Contact us if you need help understanding how
            MediFind works or would like to share feedback
            about the platform.
        </p>

        <div class="info-item">

            <div class="info-icon">💊</div>

            <div>
                <h3>About MediFind</h3>
                <p>
                    Medicine availability and pharmacy
                    reservation information.
                </p>
            </div>

        </div>

        <div class="info-item">

            <div class="info-icon">📨</div>

            <div>
                <h3>Send a Message</h3>
                <p>
                    Submit your question through our
                    contact form.
                </p>
            </div>

        </div>

        <div class="info-item">

            <div class="info-icon">🕒</div>

            <div>
                <h3>Response Time</h3>
                <p>
                    We will review your message.
                    A response is not guaranteed automatically.
                </p>
            </div>

        </div>

    </div>

    <div class="contact-form">

        <h2>Send Us a Message</h2>

        <p class="form-description">
            Fill in the details below to submit your enquiry.
        </p>

        <?php if ($successMessage !== ""): ?>

            <div class="alert success" role="status">
                <?= htmlspecialchars($successMessage) ?>
            </div>

        <?php endif; ?>

        <?php if ($errorMessage !== ""): ?>

            <div class="alert error" role="alert">
                <?= htmlspecialchars($errorMessage) ?>
            </div>

        <?php endif; ?>

        <form action="contact.php" method="POST">

            <div class="form-group">

                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    maxlength="100"
                    value="<?= htmlspecialchars($name) ?>"
                    autocomplete="name"
                    required
                >

            </div>

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email address"
                    maxlength="150"
                    value="<?= htmlspecialchars($email) ?>"
                    autocomplete="email"
                    required
                >

            </div>

            <div class="form-group">

                <label for="subject">Subject</label>

                <input
                    type="text"
                    id="subject"
                    name="subject"
                    placeholder="Enter the subject"
                    maxlength="200"
                    value="<?= htmlspecialchars($subject) ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="message">Your Message</label>

                <textarea
                    id="message"
                    name="message"
                    placeholder="Write your message here..."
                    maxlength="10000"
                    required
                ><?= htmlspecialchars($messageText) ?></textarea>

            </div>

            <button type="submit" class="submit-btn">
                Send Message →
            </button>

        </form>

    </div>

</section>

<p class="contact-note">
    Please do not include passwords, payment details,
    or confidential medical information in your message.
</p>

<?php include "footer.php"; ?>


<?php
include "database.php";

$pageTitle = "Feedback | MediFind";

$name = "";
$email = "";
$category = "";
$rating = "";
$comments = "";

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $rating = $_POST["rating"] ?? "";
    $comments = trim($_POST["comments"] ?? "");

    $allowedCategories = [
        "Website Experience",
        "Medicine Search",
        "Pharmacy Availability",
        "Suggestions",
        "Other"
    ];

    if (
        $name === "" ||
        $email === "" ||
        $category === "" ||
        $rating === "" ||
        $comments === ""
    ) {
        $errorMessage = "Please fill in all fields.";

    } elseif (strlen($name) > 100) {
        $errorMessage = "Name must not exceed 100 characters.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = "Please enter a valid email address.";

    } elseif (strlen($email) > 150) {
        $errorMessage = "Email must not exceed 150 characters.";

    } elseif (!in_array($category, $allowedCategories, true)) {
        $errorMessage = "Please select a valid feedback category.";

    } elseif (
        filter_var(
            $rating,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => 1, "max_range" => 5]]
        ) === false
    ) {
        $errorMessage = "Please select a rating between 1 and 5.";

    } elseif (strlen($comments) > 5000) {
        $errorMessage = "Feedback must not exceed 5000 characters.";

    } else {

        $rating = (int) $rating;

        $sql = "INSERT INTO feedback
                (name, email, category, rating, comments)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "sssis",
                $name,
                $email,
                $category,
                $rating,
                $comments
            );

            if (mysqli_stmt_execute($stmt)) {

                $successMessage = "Thank you for your feedback! Your response has been saved.";

                $name = "";
                $email = "";
                $category = "";
                $rating = "";
                $comments = "";

            } else {
                $errorMessage = "Unable to save your feedback. Please try again.";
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
    .feedback-hero {
        text-align: center;
        padding: 35px 15px;
        margin-bottom: 25px;
    }

    .feedback-icon {
        font-size: 48px;
        margin-bottom: 12px;
    }

    .feedback-hero h1 {
        font-size: 38px;
        color: #245b45;
        margin-bottom: 12px;
    }

    .feedback-hero h1 span {
        color: #168653;
    }

    .feedback-hero p {
        color: #60756a;
        font-size: 16px;
        line-height: 1.8;
    }

    .feedback-container {
        max-width: 750px;
        margin: 0 auto 35px;
        background: #ffffff;
        padding: 35px;
        border-radius: 20px;
        border: 1px solid #e0eee5;
        box-shadow: 0 8px 28px rgba(0, 0, 0, 0.05);
    }

    .feedback-container h2 {
        text-align: center;
        font-size: 25px;
        color: #245b45;
        margin-bottom: 10px;
    }

    .form-description {
        text-align: center;
        color: #718278;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 28px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #35594a;
        font-size: 14px;
        font-weight: 600;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 13px 14px;
        border: 1px solid #d7e5dc;
        border-radius: 9px;
        background: #fbfdfb;
        color: #203b32;
        font-family: inherit;
        font-size: 14px;
        outline: none;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #2e7d5b;
        box-shadow: 0 0 0 3px rgba(46, 125, 91, 0.1);
    }

    .rating-label {
        margin-bottom: 10px;
        color: #35594a;
        font-size: 14px;
        font-weight: 600;
    }

    .rating-options {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 8px;
        margin: 12px 0 8px;
    }

    .rating-options input {
        position: absolute;
        opacity: 0;
        width: 1px;
        height: 1px;
    }

    .rating-options label {
        color: #d5ddd8;
        font-size: 38px;
        cursor: pointer;
        transition: color 0.2s, transform 0.2s;
    }

    .rating-options label:hover,
    .rating-options label:hover ~ label,
    .rating-options input:checked ~ label {
        color: #f4b400;
    }

    .rating-options label:hover {
        transform: scale(1.12);
    }

    .rating-options input:focus-visible + label {
        outline: 2px solid #168653;
        outline-offset: 3px;
        border-radius: 4px;
    }

    .rating-help {
        color: #718278;
        font-size: 12px;
    }

    .form-group textarea {
        min-height: 130px;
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

    .feedback-note {
        max-width: 700px;
        margin: 0 auto;
        text-align: center;
        color: #718278;
        font-size: 13px;
        line-height: 1.8;
    }

    @media (max-width: 600px) {
        .feedback-hero h1 {
            font-size: 30px;
        }

        .feedback-container {
            padding: 25px 18px;
        }

        .rating-options label {
            font-size: 34px;
        }
    }
</style>

<section class="feedback-hero">

    <div class="feedback-icon">💚</div>

    <h1>Share Your <span>Feedback</span></h1>

    <p>
        Your opinion helps us improve MediFind.
        Tell us about your experience and share your suggestions.
    </p>

</section>

<section class="feedback-container">

    <h2>We Value Your Opinion</h2>

    <p class="form-description">
        Complete the form below to share your experience with us.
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

    <form action="feedback.php" method="POST">

        <div class="form-group">

            <label for="name">Full Name</label>

            <input
                type="text"
                id="name"
                name="name"
                placeholder="Enter your full name"
                maxlength="100"
                autocomplete="name"
                value="<?= htmlspecialchars($name) ?>"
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
                autocomplete="email"
                value="<?= htmlspecialchars($email) ?>"
                required
            >

        </div>

        <div class="form-group">

            <label for="category">Feedback Category</label>

            <select id="category" name="category" required>

                <option value="">Select a category</option>

                <option value="Website Experience"
                    <?= $category === "Website Experience" ? "selected" : "" ?>>
                    Website Experience
                </option>

                <option value="Medicine Search"
                    <?= $category === "Medicine Search" ? "selected" : "" ?>>
                    Medicine Search
                </option>

                <option value="Pharmacy Availability"
                    <?= $category === "Pharmacy Availability" ? "selected" : "" ?>>
                    Pharmacy Availability
                </option>

                <option value="Suggestions"
                    <?= $category === "Suggestions" ? "selected" : "" ?>>
                    Suggestions
                </option>

                <option value="Other"
                    <?= $category === "Other" ? "selected" : "" ?>>
                    Other
                </option>

            </select>

        </div>

        <div class="form-group">

            <p class="rating-label">How would you rate MediFind?</p>

            <div class="rating-options">

                <input
                    type="radio"
                    id="star5"
                    name="rating"
                    value="5"
                    <?= (string) $rating === "5" ? "checked" : "" ?>
                    required
                >
                <label for="star5" title="5 stars">★</label>

                <input
                    type="radio"
                    id="star4"
                    name="rating"
                    value="4"
                    <?= (string) $rating === "4" ? "checked" : "" ?>
                >
                <label for="star4" title="4 stars">★</label>

                <input
                    type="radio"
                    id="star3"
                    name="rating"
                    value="3"
                    <?= (string) $rating === "3" ? "checked" : "" ?>
                >
                <label for="star3" title="3 stars">★</label>

                <input
                    type="radio"
                    id="star2"
                    name="rating"
                    value="2"
                    <?= (string) $rating === "2" ? "checked" : "" ?>
                >
                <label for="star2" title="2 stars">★</label>

                <input
                    type="radio"
                    id="star1"
                    name="rating"
                    value="1"
                    <?= (string) $rating === "1" ? "checked" : "" ?>
                >
                <label for="star1" title="1 star">★</label>

            </div>

            <p class="rating-help">
                1 star = Poor &nbsp; | &nbsp; 5 stars = Excellent
            </p>

        </div>

        <div class="form-group">

            <label for="comments">Your Feedback</label>

            <textarea
                id="comments"
                name="comments"
                placeholder="Tell us what you liked or what we can improve..."
                maxlength="5000"
                required
            ><?= htmlspecialchars($comments) ?></textarea>

        </div>

        <button type="submit" class="submit-btn">
            Submit Feedback →
        </button>

    </form>

</section>

<p class="feedback-note">
    Please do not include passwords, payment details,
    or confidential medical information in your feedback.
</p>

<?php include "footer.php"; ?>


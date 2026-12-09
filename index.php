
<?php
$submitted = false;
$errors = [];
$data = [];

$fields = [
    "owner_name", "owner_mobile", "owner_email",
    "village", "taluk", "district",
    "team_name", "team_type", "team_size",
    "manager_name", "manager_mobile",
    "buffalo_owner", "buffalo_count",
    "buffalo_names", "buffalo_identification",
    "event_name", "event_date", "remarks"
];

foreach ($fields as $field) {
    $data[$field] = "";
}

function clean($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    foreach ($fields as $field) {
        $data[$field] = trim($_POST[$field] ?? "");
    }

    $required = [
        "owner_name" => "Owner name",
        "owner_mobile" => "Owner mobile",
        "village" => "Village",
        "taluk" => "Taluk",
        "district" => "District",
        "team_name" => "Team name",
        "manager_name" => "Manager name",
        "manager_mobile" => "Manager mobile",
        "buffalo_owner" => "Buffalo owner name",
        "buffalo_count" => "Number of buffaloes",
        "event_name" => "Event name",
        "event_date" => "Event date"
    ];

    foreach ($required as $field => $label) {
        if ($data[$field] === "") {
            $errors[] = "$label is required.";
        }
    }

    if ($data["owner_mobile"] !== "" &&
        !preg_match("/^[0-9]{10}$/", $data["owner_mobile"])) {
        $errors[] = "Owner mobile must contain exactly 10 digits.";
    }

    if ($data["manager_mobile"] !== "" &&
        !preg_match("/^[0-9]{10}$/", $data["manager_mobile"])) {
        $errors[] = "Manager mobile must contain exactly 10 digits.";
    }

    if ($data["owner_email"] !== "" &&
        !filter_var($data["owner_email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if ($data["team_size"] !== "" &&
        (!ctype_digit($data["team_size"]) ||
        (int)$data["team_size"] < 1 ||
        (int)$data["team_size"] > 100)) {
        $errors[] = "Team size must be between 1 and 100.";
    }

    if ($data["buffalo_count"] !== "" &&
        (!ctype_digit($data["buffalo_count"]) ||
        (int)$data["buffalo_count"] < 1 ||
        (int)$data["buffalo_count"] > 100)) {
        $errors[] = "Enter a valid buffalo count between 1 and 100.";
    }

    if ($data["event_date"] !== "") {
        $date = DateTime::createFromFormat("Y-m-d", $data["event_date"]);

        if (!$date || $date->format("Y-m-d") !== $data["event_date"]) {
            $errors[] = "Enter a valid event date.";
        }
    }

    if (empty($errors)) {
        $submitted = true;

        $registrationNumber = "KFL-" . date("Ymd") . "-" .
            strtoupper(bin2hex(random_bytes(3)));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kambala Information Portal</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="header">
    <div class="logo">KAMBALA</div>
    <p>Tradition • Culture • Heritage</p>
</header>

<main class="main-container">

<?php if ($submitted): ?>

    <div class="receipt-container">

        <div class="success-icon">✓</div>

        <h1>Information Submitted Successfully!</h1>

        <p class="success-message">
            Your information has been received successfully.
        </p>

        <div class="application-number">
            Reference Number:
            <strong><?php echo clean($registrationNumber); ?></strong>
        </div>

        <section class="receipt-section">
            <h2>01. Owner Information</h2>
            <div class="details">
                <p><strong>Owner Name:</strong>
                    <?php echo clean($data["owner_name"]); ?></p>

                <p><strong>Mobile:</strong>
                    <?php echo clean($data["owner_mobile"]); ?></p>

                <p><strong>Email:</strong>
                    <?php echo clean($data["owner_email"] ?: "Not provided"); ?></p>

                <p><strong>Village:</strong>
                    <?php echo clean($data["village"]); ?></p>

                <p><strong>Taluk:</strong>
                    <?php echo clean($data["taluk"]); ?></p>

                <p><strong>District:</strong>
                    <?php echo clean($data["district"]); ?></p>
            </div>
        </section>

        <section class="receipt-section">
            <h2>02. Team Information</h2>
            <div class="details">
                <p><strong>Team Name:</strong>
                    <?php echo clean($data["team_name"]); ?></p>

                <p><strong>Team Type:</strong>
                    <?php echo clean($data["team_type"] ?: "Not provided"); ?></p>

                <p><strong>Team Size:</strong>
                    <?php echo clean($data["team_size"] ?: "Not provided"); ?></p>
            </div>
        </section>

        <section class="receipt-section">
            <h2>03. Manager Information</h2>
            <div class="details">
                <p><strong>Manager Name:</strong>
                    <?php echo clean($data["manager_name"]); ?></p>

                <p><strong>Manager Mobile:</strong>
                    <?php echo clean($data["manager_mobile"]); ?></p>
            </div>
        </section>

        <section class="receipt-section">
            <h2>04. Buffalo Ownership Records</h2>
            <div class="details">
                <p><strong>Buffalo Owner:</strong>
                    <?php echo clean($data["buffalo_owner"]); ?></p>

                <p><strong>Number of Buffaloes:</strong>
                    <?php echo clean($data["buffalo_count"]); ?></p>

                <p><strong>Buffalo Names:</strong>
                    <?php echo nl2br(clean($data["buffalo_names"] ?: "Not provided")); ?></p>

                <p><strong>Identification Details:</strong>
                    <?php echo nl2br(clean($data["buffalo_identification"] ?: "Not provided")); ?></p>
            </div>
        </section>

        <section class="receipt-section">
            <h2>05. Event Information</h2>
            <div class="details">
                <p><strong>Event Name:</strong>
                    <?php echo clean($data["event_name"]); ?></p>

                <p><strong>Event Date:</strong>
                    <?php echo clean($data["event_date"]); ?></p>

                <p><strong>Additional Remarks:</strong>
                    <?php echo nl2br(clean($data["remarks"] ?: "Not provided")); ?></p>
            </div>
        </section>

        <div class="receipt-footer">
            <p>Thank you for supporting Kambala tradition.</p>
            <p>Preserving our culture and heritage.</p>
        </div>

        <div class="button-group">
            <button onclick="window.print()" class="print-btn">
                Print Receipt
            </button>

            <a href="index.php" class="back-btn">
                New Entry
            </a>
        </div>

    </div>

<?php else: ?>

    <div class="form-container">

        <div class="form-heading">
            <h1>Kambala Information Form</h1>
            <p>Enter owner, team, livestock and event information</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <strong>Please correct the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo clean($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <section class="form-section">
                <h2>01. Owner Information</h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Owner Name *</label>
                        <input type="text" name="owner_name"
                            value="<?php echo clean($data["owner_name"]); ?>"
                            placeholder="Enter owner name" required>
                    </div>

                    <div class="form-group">
                        <label>Owner Mobile Number *</label>
                        <input type="tel" name="owner_mobile"
                            maxlength="10" pattern="[0-9]{10}"
                            value="<?php echo clean($data["owner_mobile"]); ?>"
                            placeholder="10-digit mobile number" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="owner_email"
                            value="<?php echo clean($data["owner_email"]); ?>"
                            placeholder="Enter email address">
                    </div>

                    <div class="form-group">
                        <label>Village *</label>
                        <input type="text" name="village"
                            value="<?php echo clean($data["village"]); ?>"
                            placeholder="Enter village" required>
                    </div>

                    <div class="form-group">
                        <label>Taluk *</label>
                        <input type="text" name="taluk"
                            value="<?php echo clean($data["taluk"]); ?>"
                            placeholder="Enter taluk" required>
                    </div>

                    <div class="form-group">
                        <label>District *</label>
                        <input type="text" name="district"
                            value="<?php echo clean($data["district"]); ?>"
                            placeholder="Enter district" required>
                    </div>

                </div>
            </section>

            <section class="form-section">
                <h2>02. Team Information</h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Team Name *</label>
                        <input type="text" name="team_name"
                            value="<?php echo clean($data["team_name"]); ?>"
                            placeholder="Enter team name" required>
                    </div>

                    <div class="form-group">
                        <label>Team Type</label>
                        <select name="team_type">
                            <option value="">Select team type</option>
                            <option value="Traditional Team"
                                <?php if ($data["team_type"] === "Traditional Team") echo "selected"; ?>>
                                Traditional Team
                            </option>
                            <option value="Local Team"
                                <?php if ($data["team_type"] === "Local Team") echo "selected"; ?>>
                                Local Team
                            </option>
                            <option value="Other"
                                <?php if ($data["team_type"] === "Other") echo "selected"; ?>>
                                Other
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Number of Team Members</label>
                        <input type="number" name="team_size"
                            min="1" max="100"
                            value="<?php echo clean($data["team_size"]); ?>"
                            placeholder="Enter team size">
                    </div>

                </div>
            </section>

            <section class="form-section">
                <h2>03. Manager Information</h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Manager Name *</label>
                        <input type="text" name="manager_name"
                            value="<?php echo clean($data["manager_name"]); ?>"
                            placeholder="Enter manager name" required>
                    </div>

                    <div class="form-group">
                        <label>Manager Mobile Number *</label>
                        <input type="tel" name="manager_mobile"
                            maxlength="10" pattern="[0-9]{10}"
                            value="<?php echo clean($data["manager_mobile"]); ?>"
                            placeholder="10-digit mobile number" required>
                    </div>

                </div>
            </section>

            <section class="form-section">
                <h2>04. Buffalo Ownership Records</h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Buffalo Owner Name *</label>
                        <input type="text" name="buffalo_owner"
                            value="<?php echo clean($data["buffalo_owner"]); ?>"
                            placeholder="Enter buffalo owner name" required>
                    </div>

                    <div class="form-group">
                        <label>Number of Buffaloes *</label>
                        <input type="number" name="buffalo_count"
                            min="1" max="100"
                            value="<?php echo clean($data["buffalo_count"]); ?>"
                            placeholder="Enter number of buffaloes" required>
                    </div>

                    <div class="form-group full-width">
                        <label>Buffalo Names</label>
                        <textarea name="buffalo_names" rows="3"
                            placeholder="Enter names as general ownership records"><?php echo clean($data["buffalo_names"]); ?></textarea>
                    </div>

                    <div class="form-group full-width">
                        <label>Identification Details</label>
                        <textarea name="buffalo_identification" rows="3"
                            placeholder="Enter general identification information"><?php echo clean($data["buffalo_identification"]); ?></textarea>
                    </div>

                </div>
            </section>

            <section class="form-section">
                <h2>05. Event Information</h2>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Event Name *</label>
                        <input type="text" name="event_name"
                            value="<?php echo clean($data["event_name"]); ?>"
                            placeholder="Enter event name" required>
                    </div>

                    <div class="form-group">
                        <label>Event Date *</label>
                        <input type="date" name="event_date"
                            value="<?php echo clean($data["event_date"]); ?>"
                            required>
                    </div>

                    <div class="form-group full-width">
                        <label>Additional Remarks</label>
                        <textarea name="remarks" rows="4"
                            placeholder="Enter additional information"><?php echo clean($data["remarks"]); ?></textarea>
                    </div>

                </div>
            </section>

            <div class="submit-area">
                <button type="submit" class="submit-btn">
                    Submit Information
                </button>
            </div>

        </form>
    </div>

<?php endif; ?>

</main>

<footer class="footer">
    <p>© <?php echo date("Y"); ?> Kambala Festival | Tradition • Culture • Heritage</p>
</footer>

</body>
</html>


<?php
require_once "admin_check.php";
require_once "db_connect.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $graduate_id = (int) $_POST["graduate_id"];
    $credential_number = trim($_POST["credential_number"]);
    $degree_name = trim($_POST["degree_name"]);
    $certificate_type = trim($_POST["certificate_type"]);
    $issue_date = $_POST["issue_date"];

    // Generate a unique verification token
    $verification_token = bin2hex(random_bytes(32));

    $stmt = $conn->prepare(
        "INSERT INTO credentials
        (graduate_id, credential_number, degree_name,
         certificate_type, issue_date, verification_token)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        $message = "Database Error: " . $conn->error;
        $message_type = "error";

    } else {

        $stmt->bind_param(
            "isssss",
            $graduate_id,
            $credential_number,
            $degree_name,
            $certificate_type,
            $issue_date,
            $verification_token
        );

        if ($stmt->execute()) {
            $message = "Credential Registered Successfully!";
            $message_type = "success";
        } else {
            $message = "Registration Failed: " . $stmt->error;
            $message_type = "error";
        }

        $stmt->close();
    }
}

$graduates = $conn->query(
    "SELECT id, student_id, full_name
     FROM graduates
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Credential Registration</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 8px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            background: #007bff;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            cursor: pointer;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Credential Registration</h2>

    <?php if ($message != ""): ?>
        <p class="<?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Select Graduate:</label>

        <select name="graduate_id" required>
            <option value="">-- Select Graduate --</option>

            <?php while ($graduate = $graduates->fetch_assoc()): ?>
                <option value="<?php echo $graduate['id']; ?>">
                    <?php echo htmlspecialchars(
                        $graduate['student_id'] . " - " .
                        $graduate['full_name']
                    ); ?>
                </option>
            <?php endwhile; ?>

        </select>

        <label>Credential Number:</label>
        <input type="text" name="credential_number" required>

        <label>Degree Name:</label>
        <input type="text" name="degree_name"
               placeholder="e.g. BSc in Computer Science" required>

        <label>Certificate Type:</label>

        <select name="certificate_type" required>
            <option value="">-- Select Type --</option>
            <option value="Degree">Degree</option>
            <option value="Diploma">Diploma</option>
            <option value="Transcript">Transcript</option>
        </select>

        <label>Issue Date:</label>
        <input type="date" name="issue_date" required>

        <button type="submit">Register Credential</button>

    </form>

</div>

</body>
</html>

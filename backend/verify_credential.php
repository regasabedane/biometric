
<?php
require_once "db_connect.php";

$credential = null;
$message = "";
$status = "";

if (isset($_GET['token'])) {

    $token = trim($_GET['token']);

    $stmt = $conn->prepare(
        "SELECT
            credentials.credential_number,
            credentials.degree_name,
            credentials.certificate_type,
            credentials.issue_date,
            credentials.status,
            graduates.student_id,
            graduates.full_name,
            graduates.department,
            graduates.faculty,
            graduates.graduation_year
        FROM credentials
        INNER JOIN graduates
        ON credentials.graduate_id = graduates.id
        WHERE credentials.verification_token = ?"
    );

    $stmt->bind_param("s", $token);
    $stmt->execute();

    $result = $stmt->get_result();
    $credential = $result->fetch_assoc();

    $stmt->close();

    if ($credential) {
        if ($credential['status'] === "VALID") {
            $message = "AUTHENTIC CREDENTIAL";
            $status = "valid";
        } else {
            $message = "REVOKED CREDENTIAL";
            $status = "revoked";
        }
    } else {
        $message = "INVALID CREDENTIAL - NOT FOUND";
        $status = "invalid";
    }

} else {
    $message = "No verification token provided.";
    $status = "invalid";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Credential Verification</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 650px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px #ddd;
        }

        h2 {
            text-align: center;
        }

        .valid {
            color: green;
            background: #e5f7e9;
            padding: 15px;
            text-align: center;
            font-weight: bold;
        }

        .revoked, .invalid {
            color: red;
            background: #ffe5e5;
            padding: 15px;
            text-align: center;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        td {
            border: 1px solid #ddd;
            padding: 12px;
        }

        td:first-child {
            font-weight: bold;
            width: 40%;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Arba Minch University</h2>
    <h3 style="text-align:center;">Graduate Credential Verification</h3>

    <p class="<?php echo htmlspecialchars($status); ?>">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <?php if ($credential && $status === "valid"): ?>

        <h3>Verified Graduate Information</h3>

        <table>
            <tr>
                <td>Full Name</td>
                <td><?php echo htmlspecialchars($credential['full_name']); ?></td>
            </tr>

            <tr>
                <td>Student ID</td>
                <td><?php echo htmlspecialchars($credential['student_id']); ?></td>
            </tr>

            <tr>
                <td>Department</td>
                <td><?php echo htmlspecialchars($credential['department']); ?></td>
            </tr>

            <tr>
                <td>Faculty</td>
                <td><?php echo htmlspecialchars($credential['faculty']); ?></td>
            </tr>

            <tr>
                <td>Graduation Year</td>
                <td><?php echo htmlspecialchars($credential['graduation_year']); ?></td>
            </tr>

            <tr>
                <td>Credential Number</td>
                <td><?php echo htmlspecialchars($credential['credential_number']); ?></td>
            </tr>

            <tr>
                <td>Degree</td>
                <td><?php echo htmlspecialchars($credential['degree_name']); ?></td>
            </tr>

            <tr>
                <td>Certificate Type</td>
                <td><?php echo htmlspecialchars($credential['certificate_type']); ?></td>
            </tr>

            <tr>
                <td>Issue Date</td>
                <td><?php echo htmlspecialchars($credential['issue_date']); ?></td>
            </tr>

            <tr>
                <td>Credential Status</td>
                <td><?php echo htmlspecialchars($credential['status']); ?></td>
            </tr>
        </table>

    <?php endif; ?>

</div>

</body>
</html>

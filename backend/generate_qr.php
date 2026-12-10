
<?php
require_once "admin_check.php";
require_once "db_connect.php";

$credential = null;
$message = "";

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $conn->prepare(
        "SELECT credentials.id,
                credentials.credential_number,
                credentials.degree_name,
                credentials.verification_token,
                graduates.full_name,
                graduates.student_id
         FROM credentials
         INNER JOIN graduates
         ON credentials.graduate_id = graduates.id
         WHERE credentials.id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $credential = $result->fetch_assoc();

    $stmt->close();

    if (!$credential) {
        $message = "Credential not found!";
    }
}

$credentials = $conn->query(
    "SELECT id, credential_number, degree_name
     FROM credentials
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>QR Code Generation</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            text-align: center;
        }

        .container {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
        }

        select {
            padding: 10px;
            width: 80%;
            margin: 15px;
        }

        button {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            margin: 8px;
        }

        #qrcode {
            margin: 25px auto;
            width: 200px;
            min-height: 200px;
        }

        .credential-info {
            margin: 20px;
            line-height: 1.8;
        }
    </style>
</head>

<body>
<div class="container">

    <p>
        <a href="admin_dashboard.php">Back to Dashboard</a>
    </p>

    <h2>Arba Minch University</h2>
    <h3>Credential QR Code Generation</h3>

    <form method="GET">
        <label>Select Credential:</label><br>

        <select name="id" required>
            <option value="">-- Select Credential --</option>

            <?php while ($row = $credentials->fetch_assoc()): ?>
                <option
                    value="<?php echo $row['id']; ?>"
                    <?php
                    if (isset($_GET['id']) && $_GET['id'] == $row['id']) {
                        echo "selected";
                    }
                    ?>
                >
                    <?php
                    echo htmlspecialchars(
                        $row['credential_number'] . " - " . $row['degree_name']
                    );
                    ?>
                </option>
            <?php endwhile; ?>
        </select>

        <br>
        <button type="submit">Generate QR Code</button>
    </form>

    <?php if ($message != ""): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if ($credential): ?>
        <div class="credential-info">
            <h3>Credential Information</h3>

            <p><strong>Graduate:</strong>
                <?php echo htmlspecialchars($credential['full_name']); ?>
            </p>

            <p><strong>Student ID:</strong>
                <?php echo htmlspecialchars($credential['student_id']); ?>
            </p>

            <p><strong>Credential Number:</strong>
                <?php echo htmlspecialchars($credential['credential_number']); ?>
            </p>

            <p><strong>Degree:</strong>
                <?php echo htmlspecialchars($credential['degree_name']); ?>
            </p>
        </div>

        <h3>Generated QR Code</h3>
        <div id="qrcode"></div>

        <button onclick="window.print()">Print QR Code</button>

        <script>
            const token = <?php
                echo json_encode(
                    $credential['verification_token'],
                    JSON_HEX_TAG |
                    JSON_HEX_AMP |
                    JSON_HEX_APOS |
                    JSON_HEX_QUOT
                );
            ?>;

            // Public ngrok verification URL
            const verificationURL =
                "https://steep-pushpin-justice.ngrok-free.dev/biometric/backend/verify_credential.php?token="
                + encodeURIComponent(token);

            new QRCode(
                document.getElementById("qrcode"),
                {
                    text: verificationURL,
                    width: 200,
                    height: 200
                }
            );
        </script>
    <?php endif; ?>

</div>
</body>
</html>

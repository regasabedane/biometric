
<?php
session_start();

if (
    !isset($_SESSION["user_id"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION["full_name"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
        }

        header {
            background: #003366;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        .menu a {
            display: block;
            padding: 15px;
            margin: 12px 0;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .menu a:hover {
            background: #0056b3;
        }

        .logout {
            background: #dc3545 !important;
        }

        .ai-alerts {
            background: #6f42c1 !important;
        }

        .ai-alerts:hover {
            background: #59339d !important;
        }
    </style>
</head>

<body>

<header>
    <h2>Arba Minch University</h2>
    <h3>Graduate Credential Verification System</h3>
</header>

<div class="container">

    <h2>Welcome, <?php echo htmlspecialchars($admin_name); ?>!</h2>

    <p>Admin Dashboard</p>

    <div class="menu">

        <a href="register_graduate.php">
            Register Graduate
        </a>

        <a href="view_graduates.php">
            View Graduates
        </a>

        <a href="register_credential.php">
            Register Credential
        </a>

        <a href="view_credentials.php">
            View Credentials
        </a>

        <a href="generate_qr.php">
            Generate QR Code
        </a>

        <a href="view_ai_alerts.php" class="ai-alerts">
            AI Security Alerts
        </a>

        <a href="logout.php" class="logout">
            Logout
        </a>

    </div>

</div>

</body>
</html>

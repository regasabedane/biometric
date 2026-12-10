
<?php
require_once "admin_check.php";
require_once "db_connect.php";

// Get total alerts
$total_query = $conn->query(
    "SELECT COUNT(*) AS total FROM ai_alerts"
);
$total_alerts = $total_query->fetch_assoc()['total'];

// Get high risk alerts
$high_query = $conn->query(
    "SELECT COUNT(*) AS total FROM ai_alerts WHERE risk_level = 'HIGH'"
);
$high_alerts = $high_query->fetch_assoc()['total'];

// Get all AI alerts
$query = "
    SELECT
        ai_alerts.id,
        ai_alerts.verification_log_id,
        ai_alerts.anomaly_score,
        ai_alerts.alert_type,
        ai_alerts.description,
        ai_alerts.risk_level,
        ai_alerts.created_at,
        verification_logs.verification_status,
        verification_logs.verification_method,
        verification_logs.ip_address
    FROM ai_alerts
    INNER JOIN verification_logs
    ON ai_alerts.verification_log_id = verification_logs.id
    ORDER BY ai_alerts.created_at DESC
";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>AI Security Alerts</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 25px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .summary {
            display: flex;
            gap: 20px;
            margin: 25px 0;
        }

        .card {
            background: white;
            padding: 25px;
            flex: 1;
            border-radius: 10px;
            box-shadow: 0 2px 8px #ddd;
        }

        .card h2 {
            color: #333;
        }

        .card p {
            font-size: 30px;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #172b4d;
            color: white;
        }

        .high {
            color: red;
            font-weight: bold;
        }

        .medium {
            color: orange;
            font-weight: bold;
        }

        .low {
            color: green;
            font-weight: bold;
        }

        a {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: white;
            background: #172b4d;
            padding: 10px 15px;
            border-radius: 5px;
        }

        @media (max-width: 700px) {
            .summary {
                flex-direction: column;
            }

            .table-wrapper {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>AI Security Alerts Dashboard</h1>

    <a href="admin_dashboard.php">Back to Dashboard</a>

    <div class="summary">

        <div class="card">
            <h2>Total AI Alerts</h2>
            <p><?php echo $total_alerts; ?></p>
        </div>

        <div class="card">
            <h2>High Risk Alerts</h2>
            <p><?php echo $high_alerts; ?></p>
        </div>

    </div>

    <h2>Suspicious Activities Detected by AI</h2>

    <div class="table-wrapper">

        <table>
            <tr>
                <th>Alert ID</th>
                <th>Log ID</th>
                <th>Verification Method</th>
                <th>Status</th>
                <th>IP Address</th>
                <th>Anomaly Score</th>
                <th>Risk Level</th>
                <th>Date</th>
            </tr>

            <?php if ($result && $result->num_rows > 0): ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>

                        <td><?php echo htmlspecialchars($row['verification_log_id']); ?></td>

                        <td><?php echo htmlspecialchars($row['verification_method']); ?></td>

                        <td><?php echo htmlspecialchars($row['verification_status']); ?></td>

                        <td><?php echo htmlspecialchars($row['ip_address'] ?? 'Unknown'); ?></td>

                        <td><?php echo htmlspecialchars($row['anomaly_score']); ?></td>

                        <td class="<?php echo strtolower($row['risk_level']); ?>">
                            <?php echo htmlspecialchars($row['risk_level']); ?>
                        </td>

                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8">No AI alerts found.</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>

<?php
$conn->close();
?>

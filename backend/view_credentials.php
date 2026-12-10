
<?php
require_once "admin_check.php";
require_once "db_connect.php";

$sql = "SELECT
            credentials.id,
            credentials.credential_number,
            credentials.degree_name,
            credentials.certificate_type,
            credentials.issue_date,
            credentials.status,
            graduates.student_id,
            graduates.full_name
        FROM credentials
        INNER JOIN graduates
        ON credentials.graduate_id = graduates.id
        ORDER BY credentials.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Credentials</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 25px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #007bff;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }
    </style>
</head>
<body>

<h2>Registered Credentials</h2>

<p>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</p>

<table>
    <tr>
        <th>ID</th>
        <th>Student ID</th>
        <th>Graduate Name</th>
        <th>Credential Number</th>
        <th>Degree</th>
        <th>Certificate Type</th>
        <th>Issue Date</th>
        <th>Status</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                <td><?php echo htmlspecialchars($row['credential_number']); ?></td>
                <td><?php echo htmlspecialchars($row['degree_name']); ?></td>
                <td><?php echo htmlspecialchars($row['certificate_type']); ?></td>
                <td><?php echo htmlspecialchars($row['issue_date']); ?></td>
                <td><?php echo htmlspecialchars($row['status']); ?></td>
            </tr>
        <?php endwhile; ?>

    <?php else: ?>
        <tr>
            <td colspan="8">No Credentials Found.</td>
        </tr>
    <?php endif; ?>

</table>

</body>
</html>

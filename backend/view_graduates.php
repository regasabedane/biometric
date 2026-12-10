
<?php
require_once "admin_check.php";
require_once "db_connect.php";

$sql = "SELECT * FROM graduates ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registered Graduates</title>
</head>
<body>

<h2>Registered Graduates</h2>

<p>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</p>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>ID</th>
        <th>Student ID</th>
        <th>Full Name</th>
        <th>Gender</th>
        <th>Department</th>
        <th>Faculty</th>
        <th>Graduation Year</th>
        <th>Email</th>
    </tr>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($row = $result->fetch_assoc()): ?>

        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['student_id']); ?></td>
            <td><?php echo htmlspecialchars($row['full_name']); ?></td>
            <td><?php echo htmlspecialchars($row['gender']); ?></td>
            <td><?php echo htmlspecialchars($row['department']); ?></td>
            <td><?php echo htmlspecialchars($row['faculty']); ?></td>
            <td><?php echo htmlspecialchars($row['graduation_year']); ?></td>
            <td><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
        </tr>

        <?php endwhile; ?>

    <?php else: ?>

        <tr>
            <td colspan="8">No Graduates Found.</td>
        </tr>

    <?php endif; ?>

</table>

</body>
</html>

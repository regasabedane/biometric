
<?php
require_once "admin_check.php";
require_once "db_connect.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = trim($_POST["student_id"]);
    $full_name = trim($_POST["full_name"]);
    $gender = $_POST["gender"];
    $department = trim($_POST["department"]);
    $faculty = trim($_POST["faculty"]);
    $graduation_year = (int) $_POST["graduation_year"];
    $email = trim($_POST["email"]);

    $stmt = $conn->prepare(
        "INSERT INTO graduates
        (student_id, full_name, gender, department, faculty, graduation_year, email)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    if (!$stmt) {
        $message = "Database Error: " . $conn->error;
        $message_type = "error";

    } else {

        $stmt->bind_param(
            "sssssis",
            $student_id,
            $full_name,
            $gender,
            $department,
            $faculty,
            $graduation_year,
            $email
        );

        if ($stmt->execute()) {
            $message = "Graduate Registered Successfully!";
            $message_type = "success";
        } else {
            $message = "Registration Failed: " . $stmt->error;
            $message_type = "error";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Graduate Registration</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            margin-bottom: 20px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            margin-bottom: 20px;
        }

        input, select {
            padding: 8px;
            width: 280px;
        }

        button {
            padding: 10px 20px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<h2>Graduate Registration Form</h2>

<?php if ($message != ""): ?>
    <div class="<?php echo $message_type; ?>">
        <strong>
            <?php echo htmlspecialchars($message); ?>
        </strong>
    </div>
<?php endif; ?>

<form method="POST">

    <label>Student ID:</label><br>
    <input type="text" name="student_id" required><br><br>

    <label>Full Name:</label><br>
    <input type="text" name="full_name" required><br><br>

    <label>Gender:</label><br>
    <select name="gender" required>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
        <option value="Other">Other</option>
    </select><br><br>

    <label>Department:</label><br>
    <input type="text" name="department" required><br><br>

    <label>Faculty:</label><br>
    <input type="text" name="faculty" required><br><br>

    <label>Graduation Year:</label><br>
    <input type="number" name="graduation_year"
           min="2000" max="2155" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email"><br><br>

    <button type="submit">Register Graduate</button>

</form>

</body>
</html>

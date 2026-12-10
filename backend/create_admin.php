
<?php
require_once "db_connect.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($full_name) || empty($email) || empty($password)) {
        $message = "Please fill in all fields.";
    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    } else {

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();

        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "This email already exists!";
        } else {

            $password_hash = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $role = "admin";

            $stmt = $conn->prepare(
                "INSERT INTO users (full_name, email, password_hash, role)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss",
                $full_name,
                $email,
                $password_hash,
                $role
            );

            if ($stmt->execute()) {
                $message = "Admin Account Created Successfully!";
            } else {
                $message = "Error creating admin account.";
            }

            $stmt->close();
        }

        $check->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Admin Account</title>
</head>

<body>

<h2>Arba Minch University</h2>
<h3>Create Admin Account</h3>

<?php if ($message != ""): ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="POST">

    <label>Full Name:</label><br>
    <input type="text" name="full_name" required>
    <br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required>
    <br><br>

    <label>Password:</label><br>
    <input type="password" name="password" minlength="8" required>
    <br><br>

    <button type="submit">Create Admin</button>

</form>

</body>
</html>

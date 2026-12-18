<?php
include "config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($name) || empty($email) || empty($password)) {
        $message = "Please fill all fields.";
    } elseif (strlen($password) < 6) {
        $message = "Password must contain at least 6 characters.";
    } else {

        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $message = "Email already registered. Please login.";
        } else {

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
            );

            $stmt->bind_param("sss", $name, $email, $hashed_password);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit();
            } else {
                $message = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
body {
    font-family: 'Segoe UI', Arial;
    background: linear-gradient(135deg, #dbeafe, #e9d5ff, #fce7f3);
    min-height: 100vh;
    margin: 0;
    padding: 40px 20px;
}

h2 {
    text-align: center;
    color: #51458c;
    margin-top: 40px;
}

form {
    max-width: 380px;
    margin: 25px auto;
    padding: 30px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}

input {
    width: 100%;
    padding: 11px;
    margin: 10px 0 18px;
    border: 1px solid #d2d7e8;
    border-radius: 7px;
    box-sizing: border-box;
}

button {
    width: 100%;
    padding: 12px;
    background: #8056b5;
    color: white;
    border: none;
    border-radius: 7px;
    cursor: pointer;
}

button:hover {
    background: #51458c;
}

p {
    text-align: center;
}

a {
    color: #8056b5;
}
</style>
</head>

<body>

    <h2>Create Your Account</h2>

    <form method="POST">

        <label>Full Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Register</button>

    </form>

    <p style="color:red;">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <p>Already have an account? <a href="login.php">Login here</a></p>

</body>
</html>
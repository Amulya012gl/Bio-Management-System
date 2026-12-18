<?php
include "config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, name, password FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Incorrect password.";
        }

    } else {
        $message = "Email not registered.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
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
    margin-top: 60px;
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

    <h2>Login to Your Account</h2>

    <form method="POST">

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit">Login</button>

    </form>

    <p style="color:red;">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <p>New user? <a href="register.php">Register here</a></p>

</body>
</html>
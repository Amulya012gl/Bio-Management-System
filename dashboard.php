<?php
include "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial;
            background: linear-gradient(135deg, #dbeafe, #e9d5ff, #fce7f3);
            min-height: 100vh;
            padding: 40px 20px;
            box-sizing: border-box;
        }

        .container {
            max-width: 850px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        }

        h1 {
            color: #51458c;
        }

        h2 {
            color: #8056b5;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .menu a {
            display: block;
            padding: 25px 15px;
            background: #f2edff;
            color: #459656;
            text-decoration: none;
            font-weight: bold;
            border-radius: 12px;
            transition: 0.3s;
        }

        .menu a:hover {
            background: #8056b5;
            color: white;
            transform: translateY(-4px);
        }

        .logout {
            margin-top: 30px;
            display: inline-block;
            background: #8056b5;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
        }

        @media(max-width: 600px) {
            .menu {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>ONLINE BIODATA MANAGEMENT SYSTEM</h1>

    <h2>Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!</h2>

    <p>Your personal biodata dashboard</p>

    <div class="menu">

        <a href="biodata_form.php">📝<br>Create Biodata</a>

        <a href="biodata_form.php">✏️<br>Edit Biodata</a>

        <a href="preview.php">👁️<br>Preview Biodata</a>

        <a href="preview.php">📄<br>Print / Save as PDF</a>

    </div>

    <a class="logout" href="logout.php">Logout</a>

</div>

</body>
</html>
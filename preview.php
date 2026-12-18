<?php
include "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("SELECT * FROM biodata WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("No biodata found. Please create your biodata first.");
}

$data = $result->fetch_assoc();

$font = $data["font"];
$font_size = $data["font_size"];
$font_color = $data["font_color"];
$bg_color = $data["bg_color"];
$layout = $data["layout"] ?? "classic";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Biodata Preview</title>

    <style>
        body {
            font-family: Arial;
            background: #eeeeee;
            padding: 20px;
        }

        .biodata {
            max-width: 750px;
            margin: auto;
            padding: 30px;
            background: <?php echo htmlspecialchars($bg_color); ?>;
            color: <?php echo htmlspecialchars($font_color); ?>;
            font-family: <?php echo htmlspecialchars($font); ?>;
            font-size: <?php echo (int)$font_size; ?>px;
            border: 2px solid #333;
        }

        h1 {
            text-align: center;
        }

        img {
            width: 120px;
            height: 120px;
            object-fit: cover;
        }

        .buttons {
            text-align: center;
            margin: 20px;
        }
        .modern {
    border: none;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.modern h1 {
    color: #111111;
    font-size: 32px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f1f1f1;
}

.modern h2 {
    color: #351abe;
    border-left: 5px solid #5c3ac4;
    padding-left: 12px;
}
    </style>
</head>

<body>

<div class="biodata <?php echo htmlspecialchars($layout); ?>">

    <h1>MY BIODATA</h1>

    <?php if (!empty($data["photo"]) && file_exists("uploads/" . $data["photo"])): ?>
       <img src="uploads/<?php echo htmlspecialchars($data['photo']); ?>" width="150">
    <?php endif; ?>

    <h2>Personal Details</h2>

    <p><b>Name:</b> <?php echo htmlspecialchars($data["fullname"]); ?></p>
    <p><b>Date of Birth:</b> <?php echo htmlspecialchars($data["dob"] ?? ""); ?></p>
    <p><b>Gender:</b> <?php echo htmlspecialchars($data["gender"]); ?></p>
    <p><b>Phone:</b> <?php echo htmlspecialchars($data["phone"]); ?></p>
    <p><b>Address:</b> <?php echo nl2br(htmlspecialchars($data["address"])); ?></p>

    <h2>Education</h2>
    <p><?php echo nl2br(htmlspecialchars($data["education"])); ?></p>

    <h2>Career Objective</h2>
    <p><?php echo nl2br(htmlspecialchars($data["objective"])); ?></p>

    <h2>Skills</h2>
    <p><?php echo nl2br(htmlspecialchars($data["skills"])); ?></p>

    <h2>Projects</h2>
    <p><?php echo nl2br(htmlspecialchars($data["projects"])); ?></p>

    <h2>Achievements</h2>
    <p><?php echo nl2br(htmlspecialchars($data["achievements"])); ?></p>

    <h2>Hobbies</h2>
    <p><?php echo nl2br(htmlspecialchars($data["hobbies"])); ?></p>

</div>

<div class="buttons">
    <button onclick="window.print()">Print / Save as PDF</button>
    <a href="dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
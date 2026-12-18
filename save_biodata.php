<?php
include "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$fullname = $_POST["fullname"];
$dob = !empty($_POST["dob"]) ? $_POST["dob"] : NULL;
$gender = $_POST["gender"];
$phone = $_POST["phone"];
$address = $_POST["address"];
$education = $_POST["education"];
$objective = $_POST["objective"];
$skills = $_POST["skills"];
$projects = $_POST["projects"];
$achievements = $_POST["achievements"];
$hobbies = $_POST["hobbies"];

$font = $_POST["font"];
$layout = $_POST['layout'] ?? 'classic';
$font_size = (int)$_POST["font_size"];
$font_color = $_POST["font_color"];
$bg_color = $_POST["bg_color"];

// Photo upload
$photo = "";

if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {

    $allowed = ["jpg", "jpeg", "png"];
    $extension = strtolower(pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION));

    if (in_array($extension, $allowed)) {

        $photo = time() . "_" . basename($_FILES["photo"]["name"]);

        if (!move_uploaded_file(
            $_FILES["photo"]["tmp_name"],
            "uploads/" . $photo
        )) {
            die("Photo upload failed.");
        }

    } else {
        die("Only JPG, JPEG and PNG images are allowed.");
    }
}

$stmt = $conn->prepare(
    "INSERT INTO biodata
    (user_id, fullname, dob, gender, phone, address,
    education, objective, skills, projects, achievements,
    hobbies, photo, font, font_size, font_color, bg_color,layout)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)
    ON DUPLICATE KEY UPDATE
    fullname=VALUES(fullname),
    dob=VALUES(dob),
    gender=VALUES(gender),
    phone=VALUES(phone),
    address=VALUES(address),
    education=VALUES(education),
    objective=VALUES(objective),
    skills=VALUES(skills),
    projects=VALUES(projects),
    achievements=VALUES(achievements),
    hobbies=VALUES(hobbies),
    photo=IF(VALUES(photo)='', photo, VALUES(photo)),
    font=VALUES(font),
    font_size=VALUES(font_size),
    font_color=VALUES(font_color),
    bg_color=VALUES(bg_color),
    layout=VALUES(layout)"
);

$stmt->bind_param(
    "isssssssssssssisss",
    $user_id, $fullname, $dob, $gender, $phone, $address,
    $education, $objective, $skills, $projects,
    $achievements, $hobbies, $photo, $font,
    $font_size, $font_color, $bg_color,$layout
);

if ($stmt->execute()) {
    header("Location: preview.php");
    exit();
} else {
    echo "Error saving biodata: " . $stmt->error;
}
?>
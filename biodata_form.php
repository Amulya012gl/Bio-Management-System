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
$data = $result->fetch_assoc() ?? [];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Biodata</title>
    <link rel="stylesheet" href="stylee.css">
    <script src="scripts.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body>

<h1>ONLINE BIODATA CREATION SYSTEM</h1>
<h2>Enter Your Details</h2>
<form name="biodataForm" action="save_biodata.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm();">
<h3>1. Personal Details</h3>

Full Name:
<input type="text" name="fullname"
value="<?php echo htmlspecialchars($data['fullname'] ?? ''); ?>" required>

Date of Birth:
<input type="date" name="dob"
value="<?php echo htmlspecialchars($data['dob'] ?? ''); ?>">

Gender:
<select name="gender">
<option value="">Select Gender</option>
<option value="Male" <?php if (($data['gender'] ?? '') == 'Male') echo 'selected'; ?>>Male</option>
<option value="Female" <?php if (($data['gender'] ?? '') == 'Female') echo 'selected'; ?>>Female</option>
<option value="Other" <?php if (($data['gender'] ?? '') == 'Other') echo 'selected'; ?>>Other</option>
</select>

Phone Number:
<input type="text" name="phone"
value="<?php echo htmlspecialchars($data['phone'] ?? ''); ?>">

Address:
<textarea name="address"><?php echo htmlspecialchars($data['address'] ?? ''); ?></textarea>

<h3>2. Educational Details</h3>

Education:
<textarea name="education"><?php echo htmlspecialchars($data['education'] ?? ''); ?></textarea>

<h3>3. Career Details</h3>

Career Objective:
<textarea name="objective"><?php echo htmlspecialchars($data['objective'] ?? ''); ?></textarea>

Skills:
<textarea name="skills"><?php echo htmlspecialchars($data['skills'] ?? ''); ?></textarea>

Projects:
<textarea name="projects"><?php echo htmlspecialchars($data['projects'] ?? ''); ?></textarea>

Achievements:
<textarea name="achievements"><?php echo htmlspecialchars($data['achievements'] ?? ''); ?></textarea>

Hobbies:
<textarea name="hobbies"><?php echo htmlspecialchars($data['hobbies'] ?? ''); ?></textarea>

<h3>4. Upload Photograph</h3>

<input type="file" name="photo" accept="image/jpeg,image/png">

<h3>5. Customize Biodata</h3>

Font Style:
<select name="font">
<option value="Arial" <?php if (($data['font'] ?? 'Arial') == 'Arial') echo 'selected'; ?>>Arial</option>
<option value="Times New Roman" <?php if (($data['font'] ?? '') == 'Times New Roman') echo 'selected'; ?>>Times New Roman</option>
<option value="Verdana" <?php if (($data['font'] ?? '') == 'Verdana') echo 'selected'; ?>>Verdana</option>
</select>

Font Size:
<select name="font_size">
<?php foreach ([12,14,16,18] as $size): ?>
<option value="<?php echo $size; ?>"
<?php if (($data['font_size'] ?? 14) == $size) echo 'selected'; ?>>
<?php echo $size; ?>
</option>
<?php endforeach; ?>
</select>

Layout Style:

<select name="layout">
    <option value="classic">Classic</option>
    <option value="modern">Modern</option>
</select>

Font Color:
<input type="color" name="font_color"
value="<?php echo htmlspecialchars($data['font_color'] ?? '#222222'); ?>">

Background Color:
<input type="color" name="bg_color"
value="<?php echo htmlspecialchars($data['bg_color'] ?? '#ffffff'); ?>">

<br><br>
<button type="submit">Save / Update Biodata</button>

</form>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>
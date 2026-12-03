<?php
session_start();

function safe($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Biodata</title>
</head>
<body>

    <h2>Student Biodata Details</h2>

    <p>Name: <?php echo safe($_SESSION['name']); ?></p>
    <p>Matric: <?php echo safe($_SESSION['matric']); ?></p>
    <p>Age: <?php echo safe($_SESSION['age']); ?></p>
    <p>Birthday: <?php echo safe($_SESSION['birthday']); ?></p>
    <p>Gender: <?php echo safe($_SESSION['gender']); ?></p>
    <p>Course: <?php echo safe($_SESSION['course']); ?></p>
    <p>Phone number: <?php echo safe($_SESSION['phone']); ?></p>
    <p>Address: <?php echo safe($_SESSION['address']); ?></p>

    <br>
    <a href="index.php">Back to Form</a>

</body>
</html>
<?php
session_start();

$_SESSION['name'] = $_POST['name'];
$_SESSION['matric'] = $_POST['matric'];
$_SESSION['age'] = $_POST['age'];
$_SESSION['birthday'] = $_POST['birthday'];
$_SESSION['gender'] = $_POST['gender'];
$_SESSION['course'] = $_POST['course'];
$_SESSION['phone'] = $_POST['phone'];
$_SESSION['address'] = $_POST['address'];

header("Location: papar.php");
exit();

?>
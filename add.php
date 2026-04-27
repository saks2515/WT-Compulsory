<?php
include 'db.php';

$name = $_POST['name'];
$total = $_POST['total'];
$attended = $_POST['attended'];

$conn->query("INSERT INTO students(name,total_classes,attended_classes)
              VALUES('$name','$total','$attended')");

header("Location: index.php");
?>
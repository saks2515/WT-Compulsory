<?php
include 'db.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM students WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $total = $_POST['total'];
    $attended = $_POST['attended'];

    $conn->query("UPDATE students 
    SET name='$name', total_classes='$total', attended_classes='$attended'
    WHERE id=$id");

    header("Location: index.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Edit Student</h2>

<form method="POST">
    <input type="text" name="name" value="<?= $data['name'] ?>">
    <input type="number" name="total" value="<?= $data['total_classes'] ?>">
    <input type="number" name="attended" value="<?= $data['attended_classes'] ?>">
    <button name="update">Update</button>
</form>
</div>
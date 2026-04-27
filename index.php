<?php
include 'db.php';

// ✅ AUTO INSERT SAMPLE DATA (RUN ONLY IF EMPTY)
$check = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc();

if($check['total'] == 0){
    $conn->query("INSERT INTO students (name,total_classes,attended_classes) VALUES
    ('Rohan', 100, 80),
    ('Sanjay', 100, 60),
    ('Priya', 100, 90),
    ('Amit', 100, 70),
    ('Neha', 100, 85),
    ('Rahul', 100, 50)
    ");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Smart Attendance Analyzer</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>📘 Smart Attendance Analyzer</h2>

<!-- ✅ ADD FORM -->
<form action="add.php" method="POST">
    <input type="text" name="name" placeholder="Student Name" required>
    <input type="number" name="total" placeholder="Total Classes" required>
    <input type="number" name="attended" placeholder="Attended Classes" required>
    <button type="submit">Add Student</button>
</form>

<!-- ✅ TABLE -->
<table class="table">
<tr>
    <th>Name</th>
    <th>Total Classes</th>
    <th>Attended</th>
    <th>Percentage</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM students");

while($row = $result->fetch_assoc()){

    // Avoid divide by zero
    if($row['total_classes'] > 0){
        $percent = ($row['attended_classes'] / $row['total_classes']) * 100;
    } else {
        $percent = 0;
    }

    $status = ($percent >= 75) ? "Eligible" : "Not Eligible";
    $class = ($percent >= 75) ? "good" : "low";

    echo "<tr>
        <td>{$row['name']}</td>
        <td>{$row['total_classes']}</td>
        <td>{$row['attended_classes']}</td>
        <td>".round($percent,2)."%</td>
        <td class='$class'>$status</td>
        <td>
            <a href='edit.php?id={$row['id']}'>Edit</a> |
            <a href='delete.php?id={$row['id']}' 
               onclick=\"return confirm('Delete this student?')\">Delete</a>
        </td>
    </tr>";
}
?>

</table>

<br>
<a href="dashboard.php">📊 View Dashboard</a>

</div>
</body>
</html>
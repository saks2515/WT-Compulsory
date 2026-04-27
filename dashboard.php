<?php include 'db.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Attendance Dashboard</h2>

<?php
$result = $conn->query("SELECT * FROM students");

$total = 0;
$count = 0;
$low = 0;

$lowStudents = []; // store low attendance students

while($row = $result->fetch_assoc()){

    if($row['total_classes'] > 0){
        $percent = ($row['attended_classes'] / $row['total_classes']) * 100;
    } else {
        $percent = 0;
    }

    $total += $percent;
    $count++;

    if($percent < 75){
        $low++;
        $lowStudents[] = [
            'name' => $row['name'],
            'percent' => round($percent,2)
        ];
    }
}

$avg = ($count > 0) ? $total / $count : 0;

echo "<h3>Average Attendance: ".round($avg,2)."%</h3>";
echo "<h3>Low Attendance Students Count: $low</h3>";

// Prediction
if($avg >= 75){
    echo "<p class='good'>Class Eligible for Exams</p>";
} else {
    echo "<p class='low'>Warning: Overall Attendance is Low</p>";
}
?>

<hr>

<h3>Students Not Eligible (Below 75%)</h3>

<table class="table">
<tr>
<th>Name</th>
<th>Attendance %</th>
<th>Status</th>
</tr>

<?php
if(count($lowStudents) > 0){
    foreach($lowStudents as $s){
        echo "<tr>
        <td>{$s['name']}</td>
        <td>{$s['percent']}%</td>
        <td class='low'>Not Eligible</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='3'>All students are eligible</td></tr>";
}
?>

</table>

<br>
<a href="index.php">⬅ Back</a>
</div>
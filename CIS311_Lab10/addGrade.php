<?php
// Name: Dana Alessa
// Student ID: 2250030158
include 'db.php';

$studentId = trim($_POST['studentId'] ?? '');
$midterm = (float) ($_POST['midterm'] ?? 0);
$lab = (float) ($_POST['lab'] ?? 0);
$project = (float) ($_POST['project'] ?? 0);
$final = (float) ($_POST['final'] ?? 0);
$total = $midterm + $lab + $project + $final;
$grade = trim($_POST['grade'] ?? '');

$stmt = mysqli_prepare($conn, "REPLACE INTO grades (student_id, midterm, lab, project, final, total, grade) VALUES (?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sddddds", $studentId, $midterm, $lab, $project, $final, $total, $grade);
$saved = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Store Grade</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    if ($saved) {
        echo "<p>Student grade stored in database successfully !</p>";
    } else {
        echo "<p>Error: the grade could not be stored.</p>";
    }
    ?>
    <a href="gradesForm.html">back to students form</a>
</body>
</html>

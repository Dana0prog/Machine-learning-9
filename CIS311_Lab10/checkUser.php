<?php
// Name: Dana Alessa
// Student ID: 2250030158
include 'db.php';

$email = trim($_POST['email'] ?? '');
$postcode = trim($_POST['postcode'] ?? '');

$stmt = mysqli_prepare($conn, "SELECT name FROM users WHERE email = ? AND postcode = ?");
mysqli_stmt_bind_param($stmt, "ss", $email, $postcode);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $name);
$found = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="msg-box">
        <?php
        if ($found) {
            echo "Thank you " . htmlspecialchars($name) . " .. Your Information was found !";
        } else {
            echo "Thank you.. No Information was found!";
        }
        ?>
    </div>
    <p><a href="userForm.html">back to the form</a></p>
</body>
</html>

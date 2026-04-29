<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Using PHP Variables, Arrays and Operators</title>
</head>

<body>

<h1>PHP Variables, arrays and operators</h1>

<?php
// declare and initialise array
$marks = array(85, 85, 95);

// modify second element
$marks[1] = 90;

// compute average
$ave = ($marks[0] + $marks[1] + $marks[2]) / 3;

// check pass or fail
if ($ave >= 50) {
    $status = "PASSED";
} else {
    $status = "FAILED";
}

// display result
echo "<p>The average score is $ave. You $status.</p>";
?>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Lab 5a Q1</title>
</head>
<body>

<?php
$name = "LIM ZHENG YU";
$matric = "AI240112";
$course = "BIW";
$year = "Year 3";
$address = "Johor, Malaysia";
?>

<h2>Personal Information</h2>

<table border="1">
    <tr>
        <td>Name</td>
        <td><?php echo $name; ?></td>
    </tr>
    <tr>
        <td>Matric Number</td>
        <td><?php echo $matric; ?></td>
    </tr>
    <tr>
        <td>Course</td>
        <td><?php echo $course; ?></td>
    </tr>
    <tr>
        <td>Year of Study</td>
        <td><?php echo $year; ?></td>
    </tr>
    <tr>
        <td>Address</td>
        <td><?php echo $address; ?></td>
    </tr>
</table>

</body>
</html>

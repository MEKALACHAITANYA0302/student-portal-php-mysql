<?php
include 'db.php';

if(isset($_POST['save'])){

    $name = $_POST['student_name'];
    $course = $_POST['course'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO students(student_name,course,phone)
            VALUES('$name','$course','$phone')";

    mysqli_query($conn,$sql);

    echo "Student Added";
}
?><!DOCTYPE html>
<html>

<head>
    <title>Login</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>


<form method="POST">

    <input type="text" name="student_name" placeholder="Student Name"><br><br>

    <input type="text" name="course" placeholder="Course"><br><br>

    <input type="text" name="phone" placeholder="Phone"><br><br>

    <button name="save">Save</button>

</form>
<?php

$result = mysqli_query($conn,"SELECT * FROM students");

while($row = mysqli_fetch_assoc($result)){
?>

<p>
<?php echo $row['student_name']; ?> |
<?php echo $row['course']; ?> |

<a href="delete_student.php?id=<?php echo $row['id']; ?>">
Delete
</a>

</p>

<?php } ?>
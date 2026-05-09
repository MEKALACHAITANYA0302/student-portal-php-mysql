<?php
include 'db.php';

$search = $_GET['search'];

$sql = "SELECT * FROM students
        WHERE student_name LIKE '%$search%'";

$result = mysqli_query($conn,$sql);

while($row = mysqli_fetch_assoc($result)){
    echo $row['student_name']."<br>";
}
?>
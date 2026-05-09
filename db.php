<?php
$conn = mysqli_connect("127.0.0.1:3307", "root", "", "student_portal");

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>
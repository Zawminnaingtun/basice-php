<?php

$conn = mysqli_connect("localhost", "zawminnaingtun", "3577", "course_outline");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
print_r($_POST);

$course_name = $_POST['course_name'];
$course_fees = $_POST['course_fees'];

//sql
$sql = "INSERT INTO course (name, fees) VALUES ('$course_name', '$course_fees')";

//working
$query= mysqli_query($conn, $sql);

if($query){
    header("Location: course_list.php");
}

if(!$query) {
    die("Connection failed: " . mysqli_connect_error());
} else {
    echo "Course added successfully!";
}
?>
<?php
$conn = mysqli_connect("localhost", "zawminnaingtun", "3577", "course_outline");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// print_r($_POST);

$course_name = $_POST['course_name'];
$course_fees = $_POST['course_fees'];
$id = $_POST['id'];

//sql
$sql = "UPDATE course SET name = '$course_name', fees = '$course_fees' WHERE id = $id";

//working
$query= mysqli_query($conn, $sql);

if($query){
    header("Location: course_list.php");
} else {
    echo "Error updating record: " . mysqli_error($conn);
}

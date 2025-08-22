<?php
$conn = mysqli_connect("localhost", "zawminnaingtun", "3577", "course_outline");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$id = $_GET['id'];

$sql = "DELETE FROM course WHERE id = $id";

$query= mysqli_query($conn, $sql);

if($query){
    header("Location: course_list.php");
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
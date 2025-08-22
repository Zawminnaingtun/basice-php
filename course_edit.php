<?php
$conn = mysqli_connect("localhost", "zawminnaingtun", "3577", "course_outline");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
$id = $_GET['id'];
echo $id;

$sql = "SELECT * FROM course WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
if (!$row) {
    die("Record not found");
}
?>

<div class="">
        <button><a href="course_list.php">List</a></button>
        <button><a href="course_create.php">Create</a></button>
    </div>
    <br>
    <form action="course_store.php" method="post">
        <div class="">

        </div>
        <div class="">
            <label for="">Course Name</label>
            <input type="text" name="course_name">
        </div>
        <br>
        <div class="">
            <label for="">Course Fees</label>
            <input type="number" name="course_fees">
        </div>
        <br>
        <div class="">
            <button type="submit">Submit</button>
        </div>
    </form>
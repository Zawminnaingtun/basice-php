<?php
$conn = mysqli_connect("localhost", "zawminnaingtun", "3577", "course_outline");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = $_GET['id'];
// echo $id;

$sql = "SELECT * FROM course WHERE id = $id";
$query = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($query);
// print_r($row);
// if (!$row) {
//     die("Record not found");
// }
?>

<div class="">
        <button><a href="course_list.php">List</a></button>
        <button><a href="course_create.php">Create</a></button>
    </div>
    <br>
    <form action="course_update.php" method="post">
        <div class="">
            <input type="hidden" name="id" value="<?= $row['id']; ?>">
        </div>
        <div class="">
            <label for="">Course Name</label>
            <input type="text" name="course_name" value="<?= $row['name']; ?>">
        </div>
        <br>
        <div class="">
            <label for="">Course Fees</label>
            <input type="number" name="course_fees" value="<?= $row['fees']; ?>">
        </div>
        <br>
        <div class="">
            <button type="submit">Updated</button>
        </div>
    </form>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="">
        <button><a href="course_list.php">List</a></button>
        <button><a href="course_create.php">Create</a></button>
    </div>
    <br>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Fees</th>
                <!-- <th>Create Time</th> -->
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $conn = mysqli_connect("localhost", "zawminnaingtun", "3577", "course_outline");
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }
            $sql = "SELECT * FROM course";
            $result = mysqli_query($conn, $sql);

            while($row = mysqli_fetch_assoc($result)):
            ?>

            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= $row['name']; ?></td>
                <td><?= $row['fees']; ?></td>
                <!-- <td><?= $row['create_at']; ?></td> -->
                <td>
                    <a href="course_delete.php?id=<?= $row['id']; ?>">Delete</a>
                    <a href="course_edit.php?id=<?= $row['id']; ?>">Edit</a>
                </td>
            </tr>
            <?php endwhile ?>
        </tbody>
    </table>
</body>
</html>
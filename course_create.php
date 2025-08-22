<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course Form</title>
</head>
<body>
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
</body>
</html>
<?php

include 'db.php';

$id = $_GET['id'];

if (isset($_POST['update'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    mysqli_query(
        $conn,
        "UPDATE tasks
SET title='$title',
description='$description',
status='$status'
WHERE id='$id'"
    );

    header("Location: dashboard.php");
}

$result = mysqli_query(
    $conn,
    "SELECT * FROM tasks WHERE id='$id'"
);

$row = mysqli_fetch_assoc($result);
?>

<form method="POST">

    <input type="text" name="title" value="<?php echo $row['title']; ?>">

    <textarea name="description">
<?php echo $row['description']; ?>
</textarea>

    <select name="status">

        <option>Pending</option>

        <option>Completed</option>

    </select>

    <button name="update">
        Update
    </button>

</form>
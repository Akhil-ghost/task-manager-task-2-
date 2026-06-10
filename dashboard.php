<?php
session_start();

include 'db.php';

$user_id = $_SESSION['user_id'];

$result = mysqli_query(
    $conn,
    "SELECT * FROM tasks WHERE user_id='$user_id'"
);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>

    <h2>Task Dashboard</h2>

    <a href="logout.php">Logout</a>

    <h3>Add Task</h3>

    <form action="add_task.php" method="POST">

        <input type="text" name="title" placeholder="Task Title" required>

        <textarea name="description" placeholder="Description">
</textarea>

        <button>Add Task</button>

    </form>

    <hr>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

            <tr>

                <td>
                    <?php echo $row['id']; ?>
                </td>

                <td>
                    <?php echo $row['title']; ?>
                </td>

                <td>
                    <?php echo $row['description']; ?>
                </td>

                <td>
                    <?php echo $row['status']; ?>
                </td>

                <td>

                    <a href="edit_task.php?id=<?php echo $row['id']; ?>">
                        Edit
                    </a>

                    |

                    <a href="delete_task.php?id=<?php echo $row['id']; ?>">
                        Delete
                    </a>

                </td>

            </tr>

        <?php } ?>

    </table>

</body>

</html>
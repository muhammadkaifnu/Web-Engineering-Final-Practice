<?php
$mysqli = new mysqli("localhost", "root", "", "crud_app");

// Handle Create
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mysqli->query("INSERT INTO users (name, email) VALUES ('$name', '$email')");
    header("Location: index.php");
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $mysqli->query("DELETE FROM users WHERE id = $id");
    header("Location: index.php");
}

// Handle Update
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mysqli->query("UPDATE users SET name='$name', email='$email' WHERE id=$id");
    header("Location: index.php");
}

// For Edit form pre-fill
$edit = false;
$name = "";
$email = "";
$id = 0;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $res = $mysqli->query("SELECT * FROM users WHERE id=$id");
    $row = $res->fetch_assoc();
    $name = $row['name'];
    $email = $row['email'];
    $edit = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP CRUD</title>
</head>
<body>
    <h2><?php echo $edit ? "Edit User" : "Add User"; ?></h2>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="text" name="name" placeholder="Name" value="<?= $name ?>" required>
        <input type="email" name="email" placeholder="Email" value="<?= $email ?>" required>
        <button type="submit" name="<?= $edit ? 'update' : 'add' ?>">
            <?= $edit ? 'Update' : 'Add' ?>
        </button>
    </form>

    <h2>Users</h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Actions</th>
        </tr>
        <?php
        $result = $mysqli->query("SELECT * FROM users");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <a href="?edit=<?= $row['id'] ?>">Edit</a> |
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

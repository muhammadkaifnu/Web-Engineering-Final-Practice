<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>AJAX PHP CRUD</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <h2>Add User</h2>
    <form id="userForm">
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <button type="submit">Add</button>
    </form>

    <h2>User List</h2>
    <div id="userTable">Loading...</div>

    <script>
        // Fetch user data
        function fetchUsers() {
            $.ajax({
                url: 'fetch.php',
                method: 'GET',
                success: function(data) {
                    $('#userTable').html(data);
                }
            });
        }

        // Initial fetch
        fetchUsers();

        // Handle form submit
        $('#userForm').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: 'add.php',
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    $('#userForm')[0].reset();
                    fetchUsers();
                }
            });
        });

        // Handle delete
        $(document).on('click', '.deleteBtn', function() {
            if (confirm("Are you sure?")) {
                let id = $(this).data('id');
                $.post('delete.php', { id: id }, function() {
                    fetchUsers();
                });
            }
        });
    </script>

</body>
</html>
//fetch
<?php
include 'db.php';

$result = $mysqli->query("SELECT * FROM users");
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td><button class='deleteBtn' data-id='{$row['id']}'>Delete</button></td>
    </tr>";
}
echo "</table>";
?>


//add
<?php
include 'db.php';
$name = $_POST['name'];
$email = $_POST['email'];
$mysqli->query("INSERT INTO users (name, email) VALUES ('$name', '$email')");
?>



//delete
<?php
include 'db.php';
$id = $_POST['id'];
$mysqli->query("DELETE FROM users WHERE id = $id");
?>


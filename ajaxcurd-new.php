<!DOCTYPE html>
<html>
<head>
    <title>CRUD with PHP & JS (AJAX)</title>
</head>
<body>
    <h2>Add User</h2>
    <input type="text" id="name" placeholder="Name">
    <input type="email" id="email" placeholder="Email">
    <button onclick="addUser()">Add</button>

    <h2>User List</h2>
    <table border="1" id="userTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

<script>
// Load users
function loadUsers() {
    fetch('crud.php?action=get')
        .then(res => res.json())
        .then(data => {
            const tbody = document.querySelector("#userTable tbody");
            tbody.innerHTML = "";
            data.forEach(user => {
                tbody.innerHTML += `
                    <tr>
                        <td>${user.id}</td>
                        <td>${user.name}</td>
                        <td>${user.email}</td>
                        <td><button onclick="deleteUser(${user.id})">Delete</button></td>
                    </tr>
                `;
            });
        });
}

// Add user
function addUser() {
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;

    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('name', name);
    formData.append('email', email);

    fetch('crud.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                loadUsers();
                document.getElementById('name').value = "";
                document.getElementById('email').value = "";
            }
        });
}

// Delete user
function deleteUser(id) {
    const formData = new FormData();
    formData.append('action', 'delete');
    formData.append('id', id);

    fetch('crud.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                loadUsers();
            }
        });
}

// Initial Load
loadUsers();
</script>
</body>
</html>
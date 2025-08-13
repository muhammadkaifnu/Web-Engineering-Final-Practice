<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = htmlspecialchars($_POST['username']);
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (firstname, lastname, username, email, password) VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);  // ✅ Corrected variable name
    if ($stmt === false) {
        echo "Prepare failed: " . $conn->error;
        exit;
    }

    $stmt->bind_param("sssss", $firstname, $lastname, $username, $email, $password);
    
    if ($stmt->execute()) {
        echo "User registered successfully.";
    } else {
        echo "Execution failed: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

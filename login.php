<?php
session_start();

$host = "localhost";
$username = "root";
$password = "";
$db = "user_registration";

$conn = new mysqli($host, $username, $password, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password_input = $_POST['password'];

    // Check if email exists in the database
    $sql = "SELECT id, email, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch user details
        $user = $result->fetch_assoc();
        if ($password_input === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['message'] = "Login successful!";
            header("Location: profile.php"); 
            exit();
        } else {
            $_SESSION['message'] = "Invalid password. Please try again.";
        }
    } else {
        $_SESSION['message'] = "No user found with that email.";
    }

    header("Location: loginPage.php");
    exit();
}

$conn->close();
?>

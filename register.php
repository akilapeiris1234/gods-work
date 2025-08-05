
<?php
session_start(); 

$username = "root";
$password = "";
$db = "user_registration";
$host = "localhost";

$conn = new mysqli($host, $username, $password, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$errors = [];
if (!empty($_POST["first_name"]) && !empty($_POST["last_name"]) && !empty($_POST["gender"]) && !empty($_POST["address"]) && !empty($_POST["city"]) && !empty($_POST["state"])&& !empty($_POST["zip"])&& !empty($_POST["country"])&& !empty($_POST["phone"])&& !empty($_POST["email"])&& !empty($_POST["password"])&& !empty($_POST["confirm_password"])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $zip = $_POST['zip'];
    $country = $_POST['country'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password_input = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

     // Form validation
    if (empty($phone)) $errors[] = "Phone number is required.";
    if (strlen($phone) < 10) $errors[] = "Phone number should be at least 10 digits.";
    if (!preg_match('/^[0-9]+$/', $phone)) $errors[] = "Phone number should only contain digits."; 
    if (strlen($password_input) < 8) $errors[] = "Password must be at least 8 characters long.";
    if ($password_input !== $confirm_password) $errors[] = "Passwords do not match.";
    if (empty($errors)) {
        $sql = "INSERT INTO users (first_name, last_name, gender, address, city, state, zip, country, phone, email, password) 
        VALUES ('$first_name', '$last_name', '$gender', '$address', '$city', '$state', '$zip', '$country', '$phone', '$email', '$password_input')";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['message'] = "Registration successful! Please log in.";
            header("Location: loginPage.php");  
            exit(); 
        } else {
            $_SESSION['message'] = "Registration failed. Please try again.";
            error_log("Database error: " . $conn->error);
        }
        
    } else {
        foreach ($errors as $error) {
            echo $error . "<br>";
        }
    }
} else {
    echo "Please fill in all fields.";
}

$conn->close();
?>
















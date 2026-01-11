<?php
session_start();
include "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

// Query to fetch user email to validate login.
$sql = "SELECT * FROM users WHERE email = '$email'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    if ($password === $user['password']) {
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        
        header("Location: data.php");
        exit;
    } else {
        
        header("Location: index.html?msg=Wrong+Password");
        exit;
    }
} else {
    
    header("Location: index.html?msg=User+Not+Found");
    exit;
}
?>


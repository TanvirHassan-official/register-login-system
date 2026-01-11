<?php
include "db.php";

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

// Query to insert user data in the database
$sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";

if ($conn->query($sql) === TRUE) {

    header("Location: index.html");
    exit;
} else {

    header("Location: register.html");
    exit;
}
?>

<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit;
}

include "db.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Page</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h2>Welcome, <?php echo $_SESSION['user_name']; ?></h2>
    

    <?php
    //Query to fetch all user data
    $sql = "SELECT id, name, email, password FROM users";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Password</th></tr>";
        while($row = $result->fetch_assoc()){
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['email']."</td>";
            echo "<td>".$row['password']."</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No users found</p>";
    }
    ?>
    <p>Want to logout? <a href="logout.php">Logout</a></p>
    
</div>

</body>
</html>

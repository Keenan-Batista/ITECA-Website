<?php
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-AdminDetails'>";

session_start();
unset($_SESSION["userID"]);
unset($_SESSION["firstName"]);
unset($_SESSION["lastName"]);
unset($_SESSION["username"]);
unset($_SESSION["phoneNum"]);
unset($_SESSION["email"]);
unset($_SESSION["address"]);
unset($_SESSION["userType"]);
unset($_SESSION["cartID"]);
session_destroy();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $connection = new mysqli("localhost", "root", "", "c2c_admin_db");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    } else {
        $username = $_POST["username"];
        $password = $_POST["password"];
        $errors = [];

        if (empty($username)) {
            $errors[] = "Username is required";
        }
        if (empty($password)) {
            $errors[] = "Password is required";
        }

        if (!empty($username) && !empty($password)) {
            $findUsernameSQL = "SELECT username FROM admin WHERE username = '$username'";
            $findPasswordSQL = "SELECT password FROM admin WHERE password = '$password'";
            $sqlUsername = mysqli_query($connection, $findUsernameSQL);
            $sqlPassword = mysqli_query($connection, $findPasswordSQL);
            
            if (mysqli_num_rows($sqlUsername) <= 0 || mysqli_num_rows($sqlPassword) <= 0) {
                $errors[] = "Username or password is incorrect";
            }
        }

        if (empty($errors)) {
            echo "<h1>Admin logged in successfully</h1>";
            echo "<h3><a href='listingDatabase.php'>Load listingDatabase</a></h3>";
        } else {
            echo "<h1>Admin login error</h1>";
            echo "<h3>Admin couldn't be logged into due to the following error(s):</h3>";
            echo "<div class='form-errorBoard error'>";
            foreach ($errors as $error) {
                echo "<h4>*$error</h4>";
            }
            echo "</div>";
        }
    }
    $connection->close();
} else {
    echo "<h1>Access is denied</h1>";
    echo "<h3>You must first complete the login form</h3>";
}

echo "</div>";
?>
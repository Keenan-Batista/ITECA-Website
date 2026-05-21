<?php
echo "<link rel='stylesheet' href='style.css'>";
echo "<div class='form-accountDetails'>";
$success = false;
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userType = $_POST["userType"];
    $connection = null;

    if ($userType != "admin"){
            $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");
        }
        else{
            $connection = new mysqli("localhost", "root", "", "c2c_admin_db");
        }

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    } else {
        $userID = $_POST["userID"];
        $password = $_POST["password"];
        $newPassword = $_POST["newPassword"];
        $conPassword = $_POST["conPassword"];
        $errors = [];

        if (empty($password)) {
            $errors[] = "Password is required";
        }
        if (empty($newPassword)) {
            $errors[] = "Password is required";
        }
        else if (strlen($newPassword) < 8){
            $errors[] = "New password must be at least 8 characters or more in length";
        }

        if (empty($conPassword)) {
            $errors[] = "Password is required";
        }
        else if ($conPassword !== $newPassword){
            $errors[] = "New password and confirmation password don't match";
        }

        $user = "SELECT * FROM $userType WHERE ". $userType ."ID = '$userID'";
        $userDetails = null;
        $userDetails = mysqli_fetch_array(mysqli_query($connection, $user));
        if ($password !== $userDetails["password"]){
            $errors[] = "The password is incorrect";
        }

        if (empty($errors)) {
            $update = "Update $userType SET password = '$newPassword' WHERE ". $userType ."ID = '$userID'";
            if ($connection -> query($update) === true){
                $_SESSION["message"] = "Password changed successfully";
                $success = true;
            }
        } else {
            echo "<h1>Account login error</h1>";
            echo "<h3>Password couldn't be changed due to the following error(s):</h3>";
            echo "<div class='form-errorBoard error'>";
            foreach ($errors as $error) {
                echo "<h4>*$error</h4>";
            }
            echo "</div>";

            if ($userType != "admin"){
                echo "<a href='mainWebsite/accountCenter(PassAndSec).php' class='form-returnLink'>Return to account center</a>";
            }
            else{
                echo "<a href='adminWebsite/adminDatabase.php' class='form-returnLink'>Return to admin database</a>";
            }
        }
    }
    $connection->close();
} else {
    echo "<h1>Access is denied</h1>";
    echo "<h3>You must first complete the password form</h3>";
}

echo "</div>";

if ($success == true){
    if ($userType != "admin"){
        header('Location:mainWebsite/accountCenter(PassAndSec).php');
    }
    else{
        header('Location:adminWebsite/adminDatabase.php');
    }
}
?>
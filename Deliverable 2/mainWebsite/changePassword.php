<?php
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";
$success = false;
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    } else {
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

        $user = "SELECT * FROM ". $_SESSION["userType"] ." WHERE ". $_SESSION["userType"] ."ID = '". $_SESSION["userID"] ."'";
        $userDetails = mysqli_fetch_array(mysqli_query($connection, $user));
        if ($password !== $userDetails["password"]){
            $errors[] = "The password is incorrect";
        }

        if (empty($errors)) {
            $update = "Update ". $_SESSION["userType"] ." SET password = '$newPassword' WHERE ". $_SESSION["userType"] ."ID = '". $_SESSION["userID"] ."'";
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
            echo "<a href='accountCenter(PassAndSec).php' class='form-returnLink'>Return to account center</a>";
        }
    }
    $connection->close();
} else {
    echo "<h1>Access is denied</h1>";
    echo "<h3>You must first complete the password form</h3>";
}

echo "</div>";

if ($success == true){
    header('Location:accountCenter(PassAndSec).php');
}
?>
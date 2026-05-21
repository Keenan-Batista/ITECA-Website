<?php
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $connection = new mysqli("localhost", "root", "", "c2c_admin_db");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        $username = $_POST["username"];
        $password = $_POST["password"];
        $conPassword = $_POST["conPassword"];
        $errors = [];

        if (empty($username)) {
            $errors[] = "Username is required";
        }
        else{
            $findUsernameSQL = "SELECT username FROM admin WHERE username = '$username'";
            $sqlUsername = mysqli_query($connection, $findUsernameSQL);
            if (mysqli_num_rows($sqlUsername) > 0){
                $errors[] = "Username already exists";
            }
        }

        if (empty($password)) {
            $errors[] = "Password is required";
        } else if (strlen($password) < 8) {
            $errors[] = "Password must be at least 8 or more characters in length";
        }

        if (empty($conPassword)) {
            $errors[] = "Password must be repeated for confirmation";
        } else if ($password != $conPassword) {
            $errors[] = "Password and confirmation password don't match";
        }

        if (empty($errors)) {
            $insert = $connection -> prepare("INSERT INTO admin (username, password) VALUES (?,?)");
            $insert -> bind_param("ss", $username, $password);

            if ($insert -> execute()){
                session_start();
                $success = true;
                $_SESSION["message"] = "Account registered successfully";
            }
            else{
                echo "<h1>Admin creation error</h1>";
                echo "<h3>Account couldn't be registered due to the following errors:</h3>";
                echo "<div class='form-errorBoard error'>";
                    echo "<h4>". $insert -> error ."</h4>";
                echo "</div>";
                echo "<a href='adminCreation.html' class='form-returnLink'>Return to account creation page</a>";
            }   
            $insert -> close();         
        } else {
            echo "<h1>Admin creation error</h1>";
                echo "<h3>Account couldn't be registered due to the following errors:</h3>";
            echo "<div class='form-errorBoard error'>";
                foreach ($errors as $error) {
                    echo "<h4>$error</h4>";
                }
            echo "</div>";
            echo "<a href='adminCreation.html' class='form-returnLink'>Return to account creation page</a>";
        }
    }
    $connection -> close();
} else {
    echo "<h1>Access is denied</h1>";
    echo "<h3>You must first complete the account creation form</h3>";
}

echo "</div>";

if ($success == true){
    header('Location:adminDatabase.php');
}
?>
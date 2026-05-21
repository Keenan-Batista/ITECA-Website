<?php
echo "<link rel='stylesheet' href='style.css'>";
echo "<div class='form-accountDetails'>";
$userType = null;
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");
    $adminConnection = new mysqli("localhost", "root", "", "c2c_admin_db");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else if ($adminConnection->connect_error){
        die("Connection has failed:" . $adminConnection->connect_error);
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
            $findUsernameSQL = "SELECT * FROM buyer WHERE username = '$username'";
            $sqlUsernameB = mysqli_query($connection, $findUsernameSQL);
            
            if (mysqli_num_rows($sqlUsernameB) <= 0) {
                $findUsernameSQL = "SELECT * FROM vendor WHERE username = '$username'";
                $sqlUsernameV = mysqli_query($connection, $findUsernameSQL);
                
                if (mysqli_num_rows($sqlUsernameV) <= 0) {
                    $findUsernameSQL = "SELECT * FROM admin WHERE username = '$username'";
                    $sqlUsernameA = mysqli_query($adminConnection, $findUsernameSQL);
                    
                    if (mysqli_num_rows($sqlUsernameA) <= 0) {
                        $errors[] = "Username or password is incorrect";
                    }
                    else{
                        $userDetails = mysqli_fetch_array($sqlUsernameA);
                        if ($userDetails["password"] === $password){
                            $userType = "admin";
                        }
                        else{
                            $errors[] = "Username or password is incorrect";
                        }    
                    }
                }
                else{
                    $userDetails = mysqli_fetch_array($sqlUsernameV);
                    if ($userDetails["password"] === $password){
                        $userType = "vendor";
                    }
                    else{
                        $errors[] = "Username or password is incorrect";
                    }                   
                }
            }
            else{
                $userDetails = mysqli_fetch_array($sqlUsernameB);
                if ($userDetails["password"] === $password){
                    $userType = "buyer";
                }
                else{
                    $errors[] = "Username or password is incorrect";
                }    
            }
        }

        if (empty($errors)) {
            session_start();
            $user = "SELECT * FROM $userType WHERE username = '$username'";
            $userDetails = null;

            unset($_SESSION["userID"]);
            unset($_SESSION["firstName"]);
            unset($_SESSION["lastName"]);
            unset($_SESSION["username"]);
            unset($_SESSION["phoneNum"]);
            unset($_SESSION["email"]);
            unset($_SESSION["address"]);
            unset($_SESSION["cartID"]);
            unset($_SESSION["userType"]);

            if ($userType != "admin"){
                $userDetails = mysqli_fetch_array(mysqli_query($connection, $user));
                $_SESSION["firstName"] = $userDetails["firstName"];
                $_SESSION["lastName"] = $userDetails["lastName"];
                $_SESSION["phoneNum"] = $userDetails["phoneNum"];
                $_SESSION["email"] = $userDetails["email"];
                $_SESSION["address"] = $userDetails["address"];

                $findCartSQL = "SELECT cartID FROM cart WHERE userID = '". $userDetails[$userType."ID"] ."'";
                $sqlCart = mysqli_fetch_array(mysqli_query($connection, $findCartSQL));
                $_SESSION["cartID"] = $sqlCart["cartID"];
            }
            else{
                $userDetails = mysqli_fetch_array(mysqli_query($adminConnection, $user));
            }

            $_SESSION["userID"] = $userDetails[$userType."ID"];
            $_SESSION["username"] = $userDetails["username"];
            $_SESSION["userType"] = $userType;
            $_SESSION["message"] = "Account logged in successfully";
            $success = true;
        } else {
            echo "<h1>Account login error</h1>";
            echo "<h3>Account couldn't be logged into due to the following error(s):</h3>";
            echo "<div class='form-errorBoard error'>";
            foreach ($errors as $error) {
                echo "<h4>*$error</h4>";
            }
            echo "</div>";
            echo "<a href='accountLogin.html' class='form-returnLink'>Return to login page</a>";
        }
    }
    $connection->close();
} else {
    echo "<h1>Access is denied</h1>";
    echo "<h3>You must first complete the login form</h3>";
}

echo "</div>";

if ($success == true){
    if ($userType != "admin"){
        header('Location:mainWebsite/mainPage.php');
    }
    else{
        header('Location:adminWebsite/adminDatabase.php');
    }
}
?>
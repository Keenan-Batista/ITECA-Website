<?php
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";
$userType = null;
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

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
            $findUsernameSQL = "SELECT username FROM buyer WHERE username = '$username'";
            $findPasswordSQL = "SELECT password FROM buyer WHERE password = '$password'";
            $sqlUsernameB = mysqli_query($connection, $findUsernameSQL);
            $sqlPasswordB = mysqli_query($connection, $findPasswordSQL);
            
            if (mysqli_num_rows($sqlUsernameB) <= 0 || mysqli_num_rows($sqlPasswordB) <= 0) {
                $findUsernameSQL = "SELECT username FROM vendor WHERE username = '$username'";
                $findPasswordSQL = "SELECT password FROM vendor WHERE password = '$password'";
                $sqlUsernameV = mysqli_query($connection, $findUsernameSQL);
                $sqlPasswordV = mysqli_query($connection, $findPasswordSQL);
                
                if (mysqli_num_rows($sqlUsernameV) <= 0 || mysqli_num_rows($sqlPasswordV) <= 0) {
                    $errors[] = "Username or password is incorrect";
                }
                else{
                    $userType = "vendor";
                }
            }
            else{
                $userType = "buyer";
            }
        }

        if (empty($errors)) {
            session_start();
            $user = "SELECT * FROM $userType WHERE username = '$username'";
            $userDetails = mysqli_fetch_array(mysqli_query($connection, $user));

            $_SESSION["userID"] = $userDetails[$userType."ID"];
            $_SESSION["firstName"] = $userDetails["firstName"];
            $_SESSION["lastName"] = $userDetails["lastName"];
            $_SESSION["username"] = $userDetails["username"];
            $_SESSION["phoneNum"] = $userDetails["phoneNum"];
            $_SESSION["email"] = $userDetails["email"];
            $_SESSION["address"] = $userDetails["address"];
            $_SESSION["userType"] = $userType;

            $findCartSQL = "SELECT cartID FROM cart WHERE userID = '". $_SESSION["userID"] ."'";
            $sqlCart = mysqli_fetch_array(mysqli_query($connection, $findCartSQL));
            $_SESSION["cartID"] = $sqlCart["cartID"];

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
    header('Location:mainPage.php');
}
?>
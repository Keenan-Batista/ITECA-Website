<?php
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        $firstName = $_POST["fName"];
        $lastName = $_POST["lName"];
        $username = $_POST["username"];
        $phoneNum = $_POST["phoneNum"];
        $email = $_POST["email"];
        $address = $_POST["address"];
        $password = $_POST["password"];
        $conPassword = $_POST["conPassword"];
        $notify = isset($_POST["notify"]);
        $userAgreement = isset($_POST["userAgreement"]);

        $errors = [];

        if (empty($firstName)) {
            $errors[] = "First name is required";
        }
        if (empty($lastName)) {
            $errors[] = "Last name is required";
        }
        if (empty($username)) {
            $errors[] = "Username is required";
        }
        else{
            $findUsernameBSQL = "SELECT username FROM buyer WHERE username = '$username'";
            $sqlUsernameB = mysqli_query($connection, $findUsernameBSQL);
            if (mysqli_num_rows($sqlUsernameB) > 0){
                $errors[] = "Username already exists";
            }
            else{
                $findUsernameVSQL = "SELECT username FROM vendor WHERE username = '$username'";
                $sqlUsernameV = mysqli_query($connection, $findUsernameVSQL);
                if (mysqli_num_rows($sqlUsernameV) > 0){
                    $errors[] = "Username already exists";
                }
            }
        }

        if (empty($phoneNum)) {
            $errors[] = "Phone number is required";
        }

        if (empty($email)) {
            $errors[] = "Email is required";
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Invalid email";
        }

        if (empty($address)) {
            $errors[] = "Address is required";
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

        if (empty($userAgreement)) {
            $errors[] = "You must agree to the user agreement and privacy policy if you wish to use the marketplace";
        }

        if (empty($errors)) {
            $insert = $connection -> prepare("INSERT INTO buyer (firstName, lastName, username, phoneNum, email, address, password, buyerRating, eWalletAmount, notify) VALUES (?,?,?,?,?,?,?,0.00,0.00,?)");
            $insert -> bind_param("sssssssb", $firstName, $lastName, $username, $phoneNum, $email, $address, $password, $notify);

            if ($insert -> execute()){
                session_start();
                $user = "SELECT buyerID FROM buyer WHERE username = '$username'";
                $userDetails = mysqli_fetch_array(mysqli_query($connection, $user));

                $_SESSION["userID"] = $userDetails["buyerID"];
                $_SESSION["firstName"] = $firstName;
                $_SESSION["lastName"] = $lastName;
                $_SESSION["username"] = $username;
                $_SESSION["phoneNum"] = $phoneNum;
                $_SESSION["email"] = $email;
                $_SESSION["address"] = $address;
                $_SESSION["userType"] = "buyer";
                
                $cartInsert = $connection -> prepare("INSERT INTO cart (totalPrice, userID) VALUES (0.00,?)");
                $cartInsert -> bind_param("s", $_SESSION["userID"]);
                if ($cartInsert -> execute()){
                    $findCartSQL = "SELECT cartID FROM cart WHERE userID = '". $_SESSION["userID"] ."'";
                    $sqlCart = mysqli_fetch_array(mysqli_query($connection, $findCartSQL));
                    $_SESSION["cartID"] = $sqlCart["cartID"];
                    $success = true;
                    $_SESSION["message"] = "Account registered successfully";
                }
                else{
                    echo "<h1>Account registration error</h1>";
                    echo "<h3>Account couldn't be registered due to the following errors:</h3>";
                    echo "<div class='form-errorBoard error'>";
                        echo "<h4>". $cartInsert -> error ."</h4>";
                    echo "</div>";
                    echo "<a href='accountRegistration.html' class='form-returnLink'>Return to registration page</a>";
                }
            }
            else{
                echo "<h1>Account registration error</h1>";
                echo "<h3>Account couldn't be registered due to the following errors:</h3>";
                echo "<div class='form-errorBoard error'>";
                    echo "<h4>". $insert -> error ."</h4>";
                echo "</div>";
                echo "<a href='accountRegistration.html' class='form-returnLink'>Return to registration page</a>";
            }   
            $insert -> close();         
        } else {
            echo "<h1>Account registration error</h1>";
            echo "<h3>Account couldn't be registered due to the following error(s):</h3>";
            echo "<div class='form-errorBoard error'>";
                foreach ($errors as $error) {
                    echo "<h4>$error</h4>";
                }
            echo "</div>";
            echo "<a href='accountRegistration.html' class='form-returnLink'>Return to registration page</a>";
        }
    }
    $connection -> close();
} else {
    echo "<h1>Access is denied</h1>";
    echo "<h3>You must first complete the registration form</h3>";
}

echo "</div>";

if ($success == true){
    header('Location:mainPage.php');
}
?>
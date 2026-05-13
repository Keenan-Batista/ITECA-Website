<?php
session_start();
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        $user = "SELECT * FROM buyer WHERE buyerID = '". $_SESSION["userID"] ."'";
        $deleteUser = "Delete FROM buyer WHERE buyerID = '". $_SESSION["userID"] ."'";
        $userDetails = mysqli_fetch_array(mysqli_query($connection, $user));
        $insert = $connection -> prepare("INSERT INTO vendor (firstName, lastName, username, phoneNum, email, address, password, buyerRating, eWalletAmount, vendorRating, notify) VALUES (?,?,?,?,?,?,?,?,?,0.00,?)");
        $insert -> bind_param("sssssssddb", $userDetails["firstName"], $userDetails["lastName"], $userDetails["username"], $userDetails["phoneNum"], $userDetails["email"], $userDetails["address"], $userDetails["password"], $userDetails["buyerRating"], $userDetails["eWalletAmount"], $userDetails["notify"]);

        if ($insert -> execute()){
            $vendor = "SELECT vendorID FROM vendor WHERE username = '". $_SESSION["username"] ."'";
            $vendorDetails = mysqli_fetch_array(mysqli_query($connection, $vendor));

            $update = "Update cart SET userID = '". $vendorDetails["vendorID"] ."' WHERE userID = '". $_SESSION["userID"] ."'";
            if ($connection -> query($update) === true){
                $_SESSION["userID"] = $vendorDetails["vendorID"];
                $_SESSION["userType"] = "vendor";
                mysqli_query($connection, $deleteUser);

                $_SESSION["message"] = "Account registered as a vendor successfully";
                $success = true;
            }
            else{
                echo "<h1>Vendor registration error</h1>";
                echo "<h3>Account couldn't be registered as a vendor due to the following errors:</h3>";
                echo "<div class='form-errorBoard error'>";
                    echo "<h4>*". $connection -> error ."</h4>";
                echo "</div>";
                echo "<a href='accountCenter(ProfileDetails).php' class='form-returnLink'>Return to registration page</a>";
            }
        }
        else{
            echo "<h1>Vendor registration error</h1>";
            echo "<h3>Account couldn't be registered as a vendor due to the following errors:</h3>";
            echo "<div class='form-errorBoard error'>";
                echo "<h4>*". $insert -> error ."</h4>";
            echo "</div>";
            echo "<div class='form-returnLink'>";
            echo "<a href='accountCenter(ProfileDetails).php' class='form-returnLink'>Return to registration page</a>";
        }   
        $insert -> close();         
    }
    $connection -> close();

    echo "</div>";
}

if ($success == true){
    header('Location:mainPage.php');
}
?>
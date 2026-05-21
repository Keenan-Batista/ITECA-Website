<?php
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $listingID = $_POST["productBtn"];
    $vendorID = $_POST["vendorID"];
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        if ($listingID >= 0){
            mysqli_autocommit($connection, false);
            mysqli_begin_transaction($connection);

            try{
                $deliveryID = 0;
                $deliveryExists = mysqli_query($connection, "SELECT * FROM delivery WHERE userType = '". $_SESSION["userType"] ."' AND userID = '". $_SESSION["userID"] ."' AND vendorID = '$vendorID'");

                if (mysqli_num_rows($deliveryExists) > 0){
                    $deliveryID = mysqli_fetch_array($deliveryExists)["deliveryID"];
                }
                else{
                    mysqli_query($connection, "INSERT INTO delivery (totalCost, deliveryAddress, spenderApproval, vendorApproval, userType, userID, vendorID) VALUES (0,'',0,0,'". $_SESSION["userType"] ."','". $_SESSION["userID"] ."','$vendorID')");

                    $deliveryDetails = mysqli_query($connection, "SELECT * FROM delivery WHERE userType = '". $_SESSION["userType"] ."' AND userID = '". $_SESSION["userID"] ."' AND vendorID = '$vendorID'");
                    $deliveryID = mysqli_fetch_array($deliveryDetails)["deliveryID"];
                }

                $deliveryID = mysqli_fetch_array(mysqli_query($connection, "SELECT * FROM delivery WHERE userType = '". $_SESSION["userType"] ."' AND userID = '". $_SESSION["userID"] ."' AND vendorID = '$vendorID'"))["deliveryID"];
                mysqli_query($connection, "INSERT INTO cartItem (quantity, listingID, deliveryID) VALUES (1,$listingID,$deliveryID)");
                $_SESSION["message"] = "Product added to cart successfully";

                mysqli_commit($connection);
            }
            catch(Exception $error){
                $_SESSION["message"] = "Error: ". $error->getMessage();
                mysqli_rollback($connection);
            }
        }
    }

    $connection -> close();
} else {
    $_SESSION["message"] = "Error: POST error occured";
}
echo "</div>";

if ($listingID == -1){
    header('Location:cart.php');
}
else if ($listingID == -2){
    header('Location:accountCenter(ProfileDetails).php');
}
else{
    header('Location:mainPage.php');
}
?>
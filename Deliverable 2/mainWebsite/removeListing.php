<?php
$success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $listingID = $_POST["removeBtn"];
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        if (empty($errors)) {
            $listing = "SELECT * FROM listing WHERE vendorID = '$listingID'";
            $listingDetails = mysqli_fetch_array(mysqli_query($connection, $listing));
            unlink($listingDetails["image"]);

            $deleteListings = "Delete FROM listing WHERE listingID = '$listingID'";
            $deleteCartItems = "Delete FROM cartItem WHERE listingID = '$listingID'";
            mysqli_query($connection, $deleteListings);
            mysqli_query($connection, $deleteCartItems);
            $_SESSION["message"] = "Listing has been deleted";
            $success = true;
        } else {
            echo "<h1>Listing error<h1>";
            echo "<h3>Listing wasn't removed from the cart due to the following errors:</h3>";
            echo "<div class='form-errorBoard error'>";
            foreach ($errors as $error) {
                echo "<h4>*$error</h4>";
            }
            echo "</div>";
            echo "<a href='accountCenter(ProfileDetails).php' class='form-returnLink'>Return to account center</a>";
        }
    }
    $connection -> close();
} else {
    echo "<h1>An error occurred</h1>";
}
echo "</div>";

if ($success == true){
    header('Location:accountCenter(ProfileDetails).php');
}
?>
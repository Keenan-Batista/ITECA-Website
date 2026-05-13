<?php
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");
    
    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        $userType = $_POST["userType"];
        $userID = $_POST["formBtn"];
        $cart = "SELECT cartID FROM cart WHERE userID = '$userID'";
        $cartID = mysqli_fetch_array(mysqli_query($connection, $cart));

        $deleteUser = "Delete FROM $userType WHERE ". $userType ."ID = '$userID'";
        $deleteCart = "Delete FROM cart WHERE userID = '$userID'";
        $deleteCartItems = "Delete FROM cart WHERE cartID = '". $cartID["cartID"] ."'";    
        mysqli_query($connection, $deleteUser);
        mysqli_query($connection, $deleteCart);
        mysqli_query($connection, $deleteCartItems);

        if ($userType == 'vendor'){
            $listing = "SELECT * FROM listing WHERE vendorID = '$userID'";
            $listingDetails = mysqli_fetch_array(mysqli_query($connection, $listing));
            unlink($listingDetails["image"]);

            $deleteListings = "Delete FROM listing WHERE vendorID = '$userID'";
            $deleteCartItems = "Delete FROM cartItem WHERE listingID = '". $listingDetails["listingID"] ."'";
            mysqli_query($connection, $deleteListings);
            mysqli_query($connection, $deleteCartItems);
        }
        $_SESSION["message"] = "User deleted successfully";
    }
    $connection -> close();

    echo "</div>";
}

header('Location:buyerDatabase.php');
?>
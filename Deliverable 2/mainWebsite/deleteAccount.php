<?php
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");
    
    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        session_start();
        $userType = $_SESSION["userType"];
        $userID = $_SESSION["userID"];
        $cart = "SELECT cartID FROM cart WHERE userID = '$userID'";
        $cartID = mysqli_fetch_array(mysqli_query($connection, $cart));

        $deleteUser = "Delete FROM $userType WHERE ". $userType ."ID = '$userID'";
        $deleteCart = "Delete FROM cart WHERE userID = '$userID'";
        $deleteCartItems = "Delete FROM cart WHERE cartID = '". $cartID["cartID"] ."'";      
        mysqli_query($connection, $deleteUser);
        mysqli_query($connection, $deleteCart);
        mysqli_query($connection, $deleteCartItems);

        if ($userType == 'vendor'){
            $listing = "SELECT image FROM listing WHERE vendorID = '$userID'";
            $listingImg = mysqli_fetch_array(mysqli_query($connection, $listing));
            unlink($listingImg["image"]);
            
            $deleteListings = "Delete FROM listing WHERE vendorID = '$userID'";
            mysqli_query($connection, $deleteListings);
        }

        unset($_SESSION["userID"]);
        unset($_SESSION["firstName"]);
        unset($_SESSION["lastName"]);
        unset($_SESSION["username"]);
        unset($_SESSION["phoneNum"]);
        unset($_SESSION["email"]);
        unset($_SESSION["address"]);
        unset($_SESSION["userType"]);
        unset($_SESSION["cartID"]);
        session_destroy();
    }
    $connection -> close();
    echo "</div>";
}
header('Location:mainPage.php');
?>
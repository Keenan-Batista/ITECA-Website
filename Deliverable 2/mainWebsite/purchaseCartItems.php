<?php
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $errors = [];
    $total = $_POST["total"];
    $currentAmount = $_POST["currentAmount"];
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        if ($total > $currentAmount){
            $errors = ["You don't have enough funds"];
        }

        if (empty($errors)) {
            $user = "SELECT * FROM ". $_SESSION["userType"] ." WHERE ". $_SESSION["userType"] ."ID = '". $_SESSION["userID"] ."'";
            $userDetails = mysqli_fetch_array(mysqli_query($connection, $user));
            $newWallet = $userDetails["eWalletAmount"] - $total;
            $updateWallet = "UPDATE ". $_SESSION["userType"] ." SET eWalletAmount = $newWallet WHERE ". $_SESSION["userType"] ."ID = '". $_SESSION["userID"] ."'";
            
            if ($connection -> query($updateWallet) === true){
                $cart = "SELECT cartID FROM cart WHERE userID = '". $_SESSION["userID"] ."'";
                $cartID = mysqli_fetch_array(mysqli_query($connection, $cart));
                $cartItems = "SELECT * FROM cartItem WHERE cartID = '". $cartID["cartID"] ."'";
                if ($cartItemRecords = mysqli_query($connection, $cartItems)){
                    if(mysqli_num_rows($cartItemRecords) > 0){
                        while($recordDetails = mysqli_fetch_array($cartItemRecords)){
                            $listing = "SELECT * FROM listing WHERE listingID = '". $recordDetails["listingID"] ."'";
                            $listingDetails = mysqli_fetch_array(mysqli_query($connection, $listing));
                            $newStock = $listingDetails["inStock"] - $recordDetails["quantity"];

                            $vendor = "SELECT * FROM vendor WHERE vendorID = '". $listingDetails["vendorID"] ."'";
                            $vendorDetails = mysqli_fetch_array(mysqli_query($connection, $vendor));
                            $newVendorWallet = $vendorDetails["eWalletAmount"] + ($listingDetails["price"] * $recordDetails["quantity"]);

                            $updateListing = "UPDATE listing SET inStock = $newStock WHERE listingID = '". $recordDetails["listingID"] ."'";
                            $updateVendorWallet = "UPDATE vendor SET eWalletAmount = $newVendorWallet WHERE vendorID = '". $vendorDetails["vendorID"] ."'";
                            mysqli_query($connection, $updateListing);
                            mysqli_query($connection, $updateVendorWallet);
                        }
                    }
                }
                $deleteCartItems = "Delete FROM cartItem WHERE cartID = '". $cartID["cartID"] ."'";
                mysqli_query($connection, $deleteCartItems);
                $success = true;
                $_SESSION["message"] = "Purchase was successful";
            }
            else{
                echo "<h3>Purchase couldn't be performed due to the following errors:</h3>";
                echo "<div class='form-errorBoard error'>";
                    echo "<h4>*". $connection -> error ."</h4>";
                echo "</div>";
                echo "<a href='cart.php' class='form-returnLink'>Return to cart</a>";
            }   
        }
        else{
            echo "<h3>Purchase couldn't be performed due to the following errors:</h3>";
                echo "<div class='form-errorBoard error'>";
                foreach ($errors as $error) {
                    echo "<h4>$error</h4>";
                }
            echo "</div>";
            echo "<a href='cart.php' class='form-returnLink'>Return to cart</a>";
        }
    }
    $connection -> close();
} else {
    echo "<h1>An error occurred</h1>";
}
echo "</div>";

if ($success == true){
    header('Location:cart.php');
}
?>
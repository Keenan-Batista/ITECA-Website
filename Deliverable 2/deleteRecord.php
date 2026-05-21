<?php
echo "<link rel='stylesheet' href='style.css'>";
echo "<div class='form-accountDetails'>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $recordID = $_POST["formBtn"];
    $recordType = $_POST["recordType"];
    $userType = $_SESSION["userType"];

    if ($recordType != "admin"){
        $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");
    }
    else{
        $connection = new mysqli("localhost", "root", "", "c2c_admin_db");
    }
    
    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        $_SESSION["message"] = "Account has been deleted";
        $deleteRecord = "Delete FROM $recordType WHERE ". $recordType ."ID = '$recordID'";
        if ($recordType != "listing"){
            if ($recordType != "admin"){
                $cart = "SELECT cartID FROM cart WHERE userID = '$recordID'";
                $cartID = mysqli_fetch_array(mysqli_query($connection, $cart));
                $deleteCart = "Delete FROM cart WHERE userID = '$recordID'";
                $deleteCartItems = "Delete FROM cartItem WHERE cartID = '". $cartID["cartID"] ."'";      
                mysqli_query($connection, $deleteCart);
                mysqli_query($connection, $deleteCartItems);

                if ($recordType == 'vendor'){
                    $listing = "SELECT * FROM listing WHERE vendorID = '$recordID'";
                    if ($listingDetails = mysqli_query($connection, $listing)){
                        if(mysqli_num_rows($listingDetails) > 0){
                            while($recordDetails = mysqli_fetch_array($listingDetails)){
                                unlink(substr($recordDetails["image"], 3));
                                $deleteListings = "Delete FROM listing WHERE listingID = '". $recordDetails["listingID"] ."'";
                                mysqli_query($connection, $deleteListings);
                                $deleteCartListings = "Delete FROM cartItem WHERE listingID = '". $recordDetails["listingID"] ."'";
                                mysqli_query($connection, $deleteCartListings);
                            }
                        }
                    }
                }

                if ($userType != "admin"){
                    unset($_SESSION["userID"]);
                    unset($_SESSION["firstName"]);
                    unset($_SESSION["lastName"]);
                    unset($_SESSION["username"]);
                    unset($_SESSION["phoneNum"]);
                    unset($_SESSION["email"]);
                    unset($_SESSION["address"]);
                    unset($_SESSION["userType"]);
                    unset($_SESSION["cartID"]);
                }
                $_SESSION["message"] = "Account has been deleted";
            }
        }
        else {
            $listing = "SELECT * FROM listing WHERE listingID = '$recordID'";
            $listingDetails = mysqli_fetch_array(mysqli_query($connection, $listing));
            unlink(substr($listingDetails["image"], 3));
            $_SESSION["message"] = "Listing has been deleted";

            $deleteCartItems = "Delete FROM cartItem WHERE listingID = '$recordID'";      
            mysqli_query($connection, $deleteCartItems);
        }
        mysqli_query($connection, $deleteRecord); 
    }
    $connection -> close();
}
else{
    echo "<h1>An error occurred</h1>";
}
echo "</div>";

if ($userType != "admin"){
    if ($recordType != "listing"){
        header('Location:mainWebsite/mainPage.php');
    }
    else{
        header('Location:mainWebsite/accountCenter(ProfileDetails).php');
    }
}
else{
    header('Location:adminWebsite/'. $recordType .'Database.php');
}
?>
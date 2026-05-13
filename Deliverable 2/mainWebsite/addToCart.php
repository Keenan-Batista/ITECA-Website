<?php
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $listingID = $_POST["productBtn"];
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        if ($listingID != -1){
            $insert = $connection -> prepare("INSERT INTO cartItem (quantity, listingID, cartID) VALUES (1,?,?)");
            $insert -> bind_param("ss", $listingID, $_SESSION["cartID"]);
            if ($insert -> execute()){
                $success = true;
                $_SESSION["message"] = "Product added to cart successfully";
            }
            else{
                echo "<h3>Product couldn't be added to the cart due to the following errors:</h3>";
                echo "<div class='form-errorBoard error'>";
                    echo "<h4>*". $insert -> error ."</h4>";
                echo "</div>";
                echo "<a href='mainPage.php' class='form-returnLink'>Return to the main page</a>";
            }   
            $insert -> close();
        }
    }
    $connection -> close();
} else {
    echo "<h1>An error occurred</h1>";
}
echo "</div>";

if ($listingID != -1){
    if ($success == true){
        header('Location:mainPage.php');
    }
}
else{
    header('Location:cart.php');
}
?>
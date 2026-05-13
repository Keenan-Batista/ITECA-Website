<?php
$success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $cartItemID = $_POST["removeBtn"];
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        if (empty($errors)) {            
            $deleteItems = "Delete FROM cartItem WHERE cartItemID = '$cartItemID'";
            mysqli_query($connection, $deleteItems);
            $_SESSION["message"] = "Product removed from cart";
            $success = true;
        } else {
            echo "<h1>Product error</h1>";
            echo "<h3>Product wasn't removed from the cart due to the following errors:</h3>";
            echo "<div class='form-errorBoard error'>";
            foreach ($errors as $error) {
                echo "<h4>*$error</h4>";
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
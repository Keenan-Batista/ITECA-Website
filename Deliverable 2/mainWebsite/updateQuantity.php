<?php
$success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $cartItemID = $_POST["updateBtn"];
    $quantity = $_POST["quantity"];
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        if ($quantity != null){
            $cart = "SELECT listingID FROM cartItem WHERE cartItemID = '$cartItemID'";
            $cartItem = mysqli_fetch_array(mysqli_query($connection, $cart));
            $listing = "SELECT inStock FROM listing WHERE listingID = '". $cartItem["listingID"] ."'";
            $listingItem = mysqli_fetch_array(mysqli_query($connection, $listing));
            if ($quantity <= 0 || $quantity > $listingItem["inStock"]){
                $errors = ["Invalid quantity"];
            }
        }
        else{
            $errors = ["Quantity is required"];
        }

        if (empty($errors)) {   
                $update = "Update cartItem SET quantity = $quantity WHERE cartItemID = '$cartItemID'";
                if ($connection -> query($update) === true){
                    $_SESSION["message"] = "Product's quantity has been updated";
                    $success = true;
                }
                else{
                    echo "<h1>Product quantity error</h1>";
                    echo "<h3>Product's quantity couldn't be updated due to the following errors:</h3>";
                    echo "<div class='form-errorBoard error'>";
                        echo "<h4>*". $connection -> error ."</h4>";
                    echo "</div>";
                    echo "<a href='cart.php' class='form-returnLink'>Return to cart</a>";
                }
            } else {
                echo "<h1>Product quantity error</h1>";
                echo "<h3>Product's quantity couldn't be updated due to the following errors:</h3>";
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
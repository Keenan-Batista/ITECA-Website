<?php
session_start();
$totalCost = 0;
$totalItems = 0;
$cartItems = null;

echo "<html lang='en'>";
echo "<head>";
    echo "<meta charset='UTF-8>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>Cart</title>";
    echo "<link rel='stylesheet' href='../style.css'>";
echo "</head>";

if (isset($_SESSION["message"]) && !empty($_SESSION["message"])){
    echo "<div id='message' name='message' class='msg'>";
        echo "<p>". $_SESSION["message"] ."</p>";
        echo "<button onclick='closeMessage()'>&times</button>";
    echo "</div>";
    unset($_SESSION["message"]);
    echo "<script src='../script.js'></script>";
}

echo "<header>";
    echo "<h1><a href='mainPage.php'>Marketplace</a></h1>";
    echo "<div class='form-mainHeading'>";
        echo "<div class='form-account'>";
            echo "<a href='mainPage.php'>Return to the store front</a>";
        echo "</div>";
    echo "</div>";
echo "</header>";

echo "<body>";
    echo "<div class='form-accountDetails'>";
        echo "<h1>Cart</h1>";

        $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");
        $user = "SELECT * FROM ". $_SESSION["userType"] ." WHERE ". $_SESSION["userType"] ."ID = '". $_SESSION["userID"] ."'";
        $userDetails = mysqli_fetch_array(mysqli_query($connection, $user));
        if ($connection->connect_error) {
            die("Connection has failed:" . $connection->connect_error);
        } else {
            echo "<div class='form-cartFlex'>";
                echo "<div class='form-cartFlexItemLeft'>";
                    $cart = "SELECT * FROM cartItem WHERE deliveryID = '". $_SESSION["cartID"] ."'";
                    if ($cartItems = mysqli_query($connection, $cart)){
                        if(mysqli_num_rows($cartItems) > 0){
                            while($recordDetails = mysqli_fetch_array($cartItems)){
                                $product = "SELECT * FROM listing WHERE listingID = '". $recordDetails["listingID"] ."'";
                                $productItem = mysqli_fetch_array(mysqli_query($connection, $product));
                                $totalItems += $recordDetails["quantity"];
                                $totalCost += $productItem["price"] * $recordDetails["quantity"];
                                echo "<div class='form-cart'>";
                                    echo "<div class='form-cartLeftItem'>";
                                        echo "<h3>". $productItem["title"] ."</h3>";
                                        echo "<img src='". $productItem["image"] ."' alt='Product.png'>";
                                    echo "</div>";

                                    echo "<div class='form-cartRightItem'>";
                                        echo "<h3>Price: R ". $productItem["price"] * $recordDetails["quantity"] ."</h3>";
                                        echo "<form action='updateQuantity.php' method='POST'>";
                                            echo "<h4>Quantity: <input type='number' name='quantity' id='quantity' value='". $recordDetails["quantity"] ."' min=1 max=". $productItem["inStock"] ."></h4>";
                                            echo "<button type='submit' name='updateBtn' id='updateBtn' value='". $recordDetails["cartItemID"] ."'>Update quantity</button>";
                                        echo "</form>";

                                        echo "<form action='removeFromCart.php' method='POST'>";
                                            echo "<button type='submit' name='removeBtn' id='removeBtn' value='". $recordDetails["cartItemID"] ."'>Remove product</button>";
                                        echo "</form>";
                                    echo "</div>";
                                echo "</div>";
                            }
                        }
                    }
                echo "</div>";

                if(mysqli_num_rows($cartItems) > 0){
                    echo "<div class='form-cartFlexItemRight'>";
                        echo "<div class='form-checkout'>";
                            echo "<form action='redeemVoucher.php' method='POST' enctype='multipart/form-data' onsubmit='return validateVoucher()'>";
                                echo "<h3>Current funds: R ". $userDetails["eWalletAmount"] ."</h3>";
                                echo "<label for='fundInc'>Voucher amount (in Rands):</input>";
                                echo "<div class='form-error'>";
                                    echo "<input type='number' id='fundInc' name='fundInc' min=25 max=10000>";
                                    echo "<small class='error' id='fundError'></small>";
                                echo "</div>";
                                echo "<button type='submit' name='fundBtn' id='fundBtn'>Redeem voucher</button>";
                            echo "</form>";
                        echo "</div>";

                        echo "<form action='purchaseCartItems.php' method='POST'>";
                            echo "<div class='form-checkout'>";
                                echo "<h3>Cart Summary</h3>";
                                echo "<p>Total ($totalItems item(s)): R $totalCost</p>";
                                echo "<input type='hidden' id='total' name='total' value=$totalCost>";
                                echo "<input type='hidden' id='currentAmount' name='currentAmount' value=". $userDetails["eWalletAmount"] .">";
                                echo "<button type='submit' name='paymentBtn' id='paymentBtn'>Complete payment</button>";
                            echo "</div>";
                        echo "</form>";
                    echo "</div>";
                }
            echo "</div>";
        }
        $connection->close();
        echo "<script src='../script.js'></script>";
    echo "</div>";
echo "</body>";
echo "</html>";
?>
<?php
session_start();
if (!isset($_SESSION["userID"]) && empty($_SESSION["userID"])){
    header('Location:../index.php');
}
$totalCost = 0;
$totalItems = 0;
$cartitems = null;
$connectionActive = false;

echo "<html lang='en'>";
echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>Cart</title>";
    echo "<link rel='stylesheet' href='../style.css'>";
echo "</head>";

if (isset($_SESSION["message"]) && !empty($_SESSION["message"])){
    echo "<div id='message' name='message' class='msg'>";
        echo "<p>". $_SESSION["message"] ."</p>";
        echo "<button onclick='closeMessage()'>X</button>";
    echo "</div>";
    unset($_SESSION["message"]);
    echo "<script src='../script.js'></script>";
}

echo "<header>";
    echo "<h1><a href='../index.php'>Marketplace</a></h1>";
    echo "<div class='form-mainHeading'>";
        echo "<div class='form-account'>";
            echo "<a href='../index.php'>Return to the store front</a>";
        echo "</div>";
    echo "</div>";
echo "</header>";

echo "<body>";
    echo "<div class='form-accountDetails'>";
        echo "<h1>Cart</h1>";
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $connection = null;
        
        try{
            $connection = new mysqli("sql108.infinityfree.com", "if0_43564464", "C1eB0WnUdOhr", "if0_43564464_c2cmarketplacedb");
            $connectionActive = true;

            echo "<div class='form-cartFlex'>";
                echo "<div class='form-cartFlexItemLeft'>";
                    $userDetails = mysqli_fetch_array(mysqli_execute_query($connection, "SELECT * FROM ". $_SESSION["userType"] ." WHERE ". $_SESSION["userType"] ."ID = ?", [$_SESSION["userID"]]));
                    $deliveries = mysqli_execute_query($connection, "SELECT * FROM delivery WHERE userType = ? AND userID = ?", [$_SESSION["userType"], $_SESSION["userID"]]);
                    
                    if(mysqli_num_rows($deliveries) > 0){
                        while($deliveryDetails = mysqli_fetch_array($deliveries)){
                            $vendorDetails = mysqli_fetch_array(mysqli_execute_query($connection, "SELECT * FROM vendor WHERE vendorID = ?", [$deliveryDetails["vendorID"]]));
                            $cartitems = mysqli_execute_query($connection, "SELECT * FROM cartitem WHERE deliveryID = ?", [$deliveryDetails["deliveryID"]]);
                            echo "<div class='form-deliveryForms'>";
                                echo "<h2>". $vendorDetails["username"] ."</h2>";
                                echo "<h3 class='form-cost'>Total cost: R". $deliveryDetails["totalCost"] ."</h3>";
                                
                                echo "<div class='form-deliveryFormsAddress'>";             
                                    echo "<form action='updateDeliveryLocation.php' method='POST'>";
                                        echo "<label for='address'>Delivery address: </label><br>";
                                        echo "<input type='hidden' id='userType' name='userType' value='user'>";
                                        echo "<div class='form-deliveryFormsAddressFlex'>";
                                            echo "<input type='text' name='address' id='address' value='". $deliveryDetails["deliveryAddress"] ."'>";
                                            echo "<button type='submit' name='formBtn' id='formBtn' value='". $deliveryDetails["deliveryID"] ."'>Update address</button>";
                                        echo "</div>";
                                    echo "</form>";
                                    
                                    echo "<div class='form-deliveryFormsAddressFlex'>";
                                        echo "<label for='userApproval'>Your approval: </label><br>";
                                        if ($deliveryDetails["userApproval"] == 0){
                                            echo "<input type='checkbox' name='userApproval' id='userApproval' disabled>";
                                        }
                                        else{
                                            echo "<input type='checkbox' name='userApproval' id='userApproval' checked disabled>";
                                        }

                                        echo "<label for='vendorApproval'>Vendor approval: </label><br>";
                                        if ($deliveryDetails["vendorApproval"] == 0){
                                            echo "<input type='checkbox' name='vendorApproval' id='vendorApproval' disabled>";
                                        }
                                        else{
                                            echo "<input type='checkbox' name='vendorApproval' id='vendorApproval' checked disabled>";
                                        }
                                    echo "</div><br>";

                                    echo "<form action='approveDeliveryLocation.php' method='POST'>";
                                        echo "<input type='hidden' id='userType' name='userType' value='user'>";
                                        echo "<input type='hidden' id='currentApproval' name='currentApproval' value='". $deliveryDetails["userApproval"] ."'>";
                                        if ($deliveryDetails["userApproval"] == 0){
                                            echo "<button type='submit' name='formBtn' id='formBtn' value='". $deliveryDetails["deliveryID"] ."'>Approve address</button>";
                                        }
                                        else{
                                            echo "<button type='submit' name='formBtn' id='formBtn' value='". $deliveryDetails["deliveryID"] ."'>Reject address</button>";
                                        }
                                    echo "</form>";
                                echo "</div>";

                                echo "<div class='form-settingOptionsSideItems'>";
                                    echo "<form action='deliveryMessages.php' method='POST'>";
                                        echo "<input type='hidden' id='deliveryID' name='deliveryID' value='". $deliveryDetails["deliveryID"] ."'>";
                                        echo "<input type='hidden' id='otherUserID' name='otherUserID' value='". $deliveryDetails["vendorID"] ."'>";
                                        echo "<button type='submit' name='formBtn' id='formBtn' value='user'>Chat with vendor</button>";
                                    echo "</form>";

                                    echo "<form action='../deleteRecord.php' method='POST'>";
                                        echo "<input type='hidden' id='userType' name='userType' value='user'>";
                                        echo "<input type='hidden' id='recordType' name='recordType' value='delivery'>";
                                        echo "<button type='submit' name='formBtn' id='formBtn' value='". $deliveryDetails["deliveryID"] ."'>Cancel order delivery</button>";
                                    echo "</form>";
                                echo "</div>";

                                echo "<form action='purchaseCartItems.php' method='POST'>";
                                    if ($deliveryDetails["userApproval"] == 1 && $deliveryDetails["vendorApproval"] == 1){
                                        echo "<input type='hidden' id='total' name='total' value='". $deliveryDetails["totalCost"] ."'>";
                                        echo "<input type='hidden' id='currentAmount' name='currentAmount' value='". $userDetails["eWalletAmount"] ."'>";
                                        echo "<button type='submit' name='paymentBtn' id='paymentBtn' value='". $deliveryDetails["deliveryID"] ."'>Complete payment and delivery</button>";
                                    }
                                    else{
                                        echo "<button disabled>Complete payment and delivery</button>";
                                    }
                                echo "</form>";

                                while($cartitem = mysqli_fetch_array($cartitems)){
                                    $productItems = mysqli_fetch_array(mysqli_execute_query($connection, "SELECT * FROM listing WHERE listingID = ?", [$cartitem["listingID"]]));
                                    
                                    echo "<div class='form-listingList'>";
                                        echo "<div class='form-cartLeftItem'>";
                                            echo "<h3>". $productItems["title"] ."</h3>";
                                            echo "<img src='". $productItems["image"] ."' alt='Product.png'>";
                                        echo "</div>";

                                        echo "<div class='form-cartRightItem'>";
                                            echo "<h3 class='form-cost'>Price: R ". $productItems["price"] * $cartitem["quantity"] ."</h3>";

                                            echo "<div class='form-quantityBtn'>";
                                                echo "<form action='updateQuantity.php' method='POST'>";
                                                    echo "<input type='hidden' id='deliveryID' name='deliveryID' value=". $deliveryDetails["deliveryID"] ."";
                                                    echo "<h4>Quantity: </h4><input type='number' name='quantity' id='quantity' value='". $cartitem["quantity"] ."' min=1 max=". $productItems["inStock"] .">";
                                                    echo "<button type='submit' name='updateBtn' id='updateBtn' value='". $cartitem["cartitemID"] ."'>Update quantity</button>";
                                                echo "</form>";
                                            echo "</div>";

                                            echo "<form action='removeFromCart.php' method='POST'>";
                                                echo "<input type='hidden' id='deliveryID' name='deliveryID' value='". $cartitem["deliveryID"] ."'>";
                                                echo "<button type='submit' class='form-redBtn' name='removeBtn' id='removeBtn' value='". $cartitem["cartitemID"] ."'>Remove</button>";
                                            echo "</form>";
                                        echo "</div>";
                                    echo "</div>";
                                }
                            echo "</div>";
                        }
                    }
                echo "</div>";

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
                echo "</div>";
            echo "</div>";
        }
        catch(Exception $error){
            echo "<h2>". $error->getMessage() ."</h2>";
        }

        if ($connection != null){
            $connection->close();
        }
        echo "<script src='../script.js'></script>";
    echo "</div>";
echo "</body>";
echo "</html>";
?>
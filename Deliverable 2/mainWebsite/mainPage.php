<?php
session_start();
$accountLink = "accountRegistration.html";
$sqlStatement = "SELECT * FROM listing";

if (isset($_SESSION["userID"]) && !empty($_SESSION["userID"])){
    $accountLink = "accountCenter(ProfileDetails).php";
}

echo "<html lang='en'>";
echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>Marketplace</title>";
    echo "<link rel='stylesheet' href='../style.css'>";
echo "</head>";

if (isset($_SESSION["searchStatement"]) && !empty($_SESSION["searchStatement"])){
    $sqlStatement = $_SESSION["searchStatement"];
    unset($_SESSION["searchStatement"]);
}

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
        if (isset($_SESSION["userType"])) {
            if ($_SESSION["userType"] == "vendor") {
                echo "<div class='form-account'>";
                    echo "<a href='createListing.html'>Create a listing</a>";
                echo "</div>";
            }
        }
        echo "<div class='form-account'>";
            echo "<a href=' $accountLink '>My Account</a>";
        echo "</div>";

        if (isset($_SESSION["userID"])){
            echo "<a href='cart.php'><button>Cart</button></a>";
        }
        else{
            echo "<a href='cart.php'><button disabled>Cart</button></a>";
        }
        
    echo "</div>";
echo "</header>";

echo "<body>";
    echo "<form action='../searchDatabase.php' method='POST'>";
        echo "<div class='form-searchBar'>";
            echo "<div class='form-searchBarItem'>";
                echo "<input type='hidden' id='isAdmin' name='isAdmin' value='false'>";
                echo "<label for='infoPriority'>Search by: </label>";
                echo "<select id='infoPriority' name='infoPriority'>";
                    echo "<option value='title'>Title</option>";
                    echo "<option value='price'>Price</option>";
                    echo "<option value='category'>Category</option>";
                echo "</select>";

                echo "<label for='orderItem'>Order by: </label>";
                echo "<select id='orderItem' name='orderItem'>";
                    echo "<option value='title'>Title</option>";
                    echo "<option value='price'>Price</option>";
                    echo "<option value='category'>Category</option>";
                echo "</select>";

                echo "<label for='adPriority'>Asc/Desc: </label>";
                echo "<select id='adPriority' name='adPriority'>";
                    echo "<option value='None'>None</option>";
                    echo "<option value='ASC'>Ascending</option>";
                    echo "<option value='DESC'>Descending</option>";
                echo "</select>";
            echo "</div>";

            echo "<input type='search' id='searchBar' name='searchBar'>";
            echo "<button type='submit' name='tableBtn' id='tableBtn' value='listing'>Search for listing</button>";
        echo "</div>";
    echo "</form>";

    echo "<div class='form-productsGridContainer'>";
        $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

        if ($connection->connect_error) {
            die("Connection has failed:" . $connection->connect_error);
        } else {
            if ($listingRecords = mysqli_query($connection, $sqlStatement)){
                if(mysqli_num_rows($listingRecords) > 0){
                    while($recordDetails = mysqli_fetch_array($listingRecords)){
                        echo "<div class='form-productsGridItem'>";
                            echo "<form action='productPage.php' method='POST'>";
                                echo "<button type='submit' id='formBtn' name='formBtn' value='". $recordDetails["listingID"] ."'><img src='". $recordDetails["image"] ."' alt='Product.png'></button>";
                            echo "</form>";
                            echo "<h3>". $recordDetails["title"] ."</h3>";
                            echo "<h4>R ". $recordDetails["price"] ."</h4>";

                            echo "<form action='addToCart.php' method='POST'>";
                                if (isset($_SESSION["userID"])){
                                    $deliveryDetails = mysqli_fetch_array(mysqli_query($connection, "SELECT * FROM delivery WHERE userType = '". $_SESSION["userType"] ."' AND userID = '". $_SESSION["userID"] ."' AND vendorID = '". $recordDetails["vendorID"] ."'"));
                                    if ($recordDetails["vendorID"] == $_SESSION["userID"] && $_SESSION["userType"] == 'vendor'){
                                        echo "<button name='productBtn' id='productBtn' value='-2'>Your listing</button>";
                                    }
                                    else{
                                        if (!isset($deliveryDetails["deliveryID"])){
                                            echo "<input type='hidden' name='vendorID' id='vendorID' value='". $recordDetails["vendorID"] ."'>";
                                            echo "<button type='submit' name='productBtn' id='productBtn' value='". $recordDetails["listingID"] ."'>Add to cart</button>";
                                        }
                                        else{
                                            $cartItem = "SELECT * FROM cartItem WHERE deliveryID = '". $deliveryDetails["deliveryID"] ."' AND listingID = '". $recordDetails["listingID"] ."'";
                                            if ($cartItems = mysqli_query($connection, $cartItem)){
                                                if(mysqli_num_rows($cartItems) <= 0){
                                                    echo "<input type='hidden' name='vendorID' id='vendorID' value='". $recordDetails["vendorID"] ."'>";
                                                    echo "<button type='submit' name='productBtn' id='productBtn' value='". $recordDetails["listingID"] ."'>Add to cart</button>";
                                                }
                                                else{
                                                    echo "<button type='submit' name='productBtn' id='productBtn' value='-1'>In cart</button>";
                                                }
                                            }
                                        }
                                    }
                                }
                                else{
                                    echo "<button disabled>Add to cart</button>";
                                }
                            echo "</div>";
                        echo "</form>";
                    }
                }
            }
        }
        $connection->close();
    echo "</div>";
echo "</body>";
echo "</html>";
?>


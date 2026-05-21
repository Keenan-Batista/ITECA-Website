<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $listingID = $_POST["formBtn"];
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        echo "<html lang='en'>";
        echo "<head>";
            echo "<meta charset='UTF-8'>";
            echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
            echo "<title>Marketplace</title>";
            echo "<link rel='stylesheet' href='../style.css'>";
        echo "</head>";

        echo "<header>";
            echo "<h1><a href='mainPage.php'>Marketplace</a></h1>";
            echo "<div class='form-mainHeading'>";
                echo "<div class='form-account'>";
                    echo "<a href='mainPage.php'>Return to the store front</a>";
                echo "</div>";
            echo "</div>";
        echo "</header>";

        echo "<body>";
            $listingCategory = null;
            echo "<div class='form-productPage'>";
                $listing = "SELECT * FROM listing WHERE listingID = '$listingID'";
                if ($listingDetails = mysqli_fetch_array(mysqli_query($connection, $listing))){
                    $listingCategory = $listingDetails["category"];
                    $vendor = "SELECT username FROM vendor WHERE vendorID = '". $listingDetails["vendorID"] ."'";
                    $vendorUsername = mysqli_fetch_array(mysqli_query($connection, $vendor));

                    echo "<div class='form-productPageUp'>";
                        echo "<img src='". $listingDetails["image"] ."' alt='Product.png'>";
                    echo "</div>";

                    echo "<div class='form-productPageDown'>";
                        echo "<h2>". $listingDetails["title"] ."</h2>";
                        echo "<h4>". $vendorUsername["username"] ."</h4>";
                        echo "<h3>Price: R". $listingDetails["price"] ."</h3>";
                        echo "<h3>". $listingDetails["inStock"] ." left in stock</h3><br>";
                        echo "<h3>Description</h3>";
                        echo "<p>". $listingDetails["description"] ."</p><br>";

                        echo "<form action='addToCart.php' method='POST'>";
                            if (isset($_SESSION["cartID"])){
                                if ($listingDetails["vendorID"] == $_SESSION["userID"] && $_SESSION["userType"] == 'vendor'){
                                    echo "<button name='productBtn' id='productBtn' value='-2'>Your listing</button>";
                                }
                                else{
                                    $cartItem = "SELECT * FROM cartItem WHERE cartID = '". $_SESSION["cartID"] ."' AND listingID = '". $listingDetails["listingID"] ."'";
                                    if ($cartItems = mysqli_query($connection, $cartItem)){
                                        if(mysqli_num_rows($cartItems) <= 0){
                                            echo "<button type='submit' name='productBtn' id='productBtn' value='". $listingDetails["listingID"] ."'>Add to cart</button>";
                                        }
                                        else{
                                            echo "<button type='submit' name='productBtn' id='productBtn' value='-1'>In cart</button>";
                                        }
                                    }
                                }
                            }
                            else{
                                echo "<button disabled>Add to cart</button>";
                            }
                        echo "</form>";
                    echo "</div>";
                }
            echo "</div>";

            $relatedListings = "SELECT * FROM listing WHERE category = '$listingCategory' AND NOT listingID = '$listingID'";
            if ($relatedRecords = mysqli_query($connection, $relatedListings)){
                if(mysqli_num_rows($relatedRecords) > 0){
                    echo "<h1>Products in the same category</h1>";
                    echo "<div class='form-productsGridContainer'>";
                        while($recordDetails = mysqli_fetch_array($relatedRecords)){
                            echo "<div class='form-productsGridItem'>";
                                echo "<form action='productPage.php' method='POST'>";
                                    echo "<button type='submit' id='formBtn' name='formBtn' value='". $recordDetails["listingID"] ."'><img src='". $recordDetails["image"] ."' alt='Product.png'></button>";
                                echo "</form>";
                                echo "<h3>". $recordDetails["title"] ."</h3>";
                                echo "<h4>R ". $recordDetails["price"] ."</h4>";

                                echo "<form action='addToCart.php' method='POST'>";
                                    if (isset($_SESSION["cartID"])){
                                        if ($recordDetails["vendorID"] == $_SESSION["userID"] && $_SESSION["userType"] == 'vendor'){
                                            echo "<button name='productBtn' id='productBtn' value='-2'>Your listing</button>";
                                        }
                                        else{
                                            $cartItem = "SELECT * FROM cartItem WHERE cartID = '". $_SESSION["cartID"] ."' AND listingID = '". $recordDetails["listingID"] ."'";
                                            if ($cartItems = mysqli_query($connection, $cartItem)){
                                                if(mysqli_num_rows($cartItems) <= 0){
                                                    echo "<button type='submit' name='productBtn' id='productBtn' value='". $recordDetails["listingID"] ."'>Add to cart</button>";
                                                }
                                                else{
                                                    echo "<button type='submit' name='productBtn' id='productBtn' value='-1'>In cart</button>";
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
                    echo "</div>";
                }
            }
        echo "</body>";
        echo "</html>";
    }
}
else{
    echo "<h1>An error occurred</h1>";
}
?>
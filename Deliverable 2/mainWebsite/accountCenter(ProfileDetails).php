<?php
session_start();
if (!isset($_SESSION["userID"]) && empty($_SESSION["userID"])){
    header('Location:mainPage.php');
}
$username = $_SESSION["username"];

echo "<html lang='en'>";
echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>My Account</title>";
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
        echo "<h1>Account center</h1>";
        echo "<hr>";
        echo "<div class='form-accountCenter'>";
            echo "<div class='vr'>";
                echo "<div class='form-accountCenterOptions form-accCenterOptionPicked'>";
                    echo "<a href='accountCenter(ProfileDetails).php'>Profile details</a>";
                echo "</div>";
                echo "<div class='form-accountCenterOptions'>";
                    echo "<a href='accountCenter(PersonalDetails).php'>Personal details</a>";
                echo "</div>";
                echo "<div class='form-accountCenterOptions'>";
                    echo "<a href='accountCenter(PassAndSec).php'>Password and security</a>";
                echo "</div>";
            echo "</div>";

            echo "<div class='form-settingOptions'>";
                echo "<div class='form-settingOptionsItem'>";
                    echo "<div class='form-inputDetails'>";
                        echo "<label for='profilePic'>Profile pic: </label><br>";
                        echo "<img src='any-thoughts-about-sam-v0-2qjsw8jwkm6f1.webp' alt='pic.png'>";
                    echo "</div>";

                    echo "<div class='form-inputDetails'>";
                        echo "<label for='username'>Current username:</label><br>";
                        echo "<input type='text' name='username' id='username' value='$username' readonly>";
                    echo "</div>";
                echo "</div>";

                if ($_SESSION["userType"] == "buyer"){
                    echo "<div class='form-settingOptionsItem'>";
                        echo "<div class='form-inputDetails'>";
                            echo "<form action='vendorRegistration.php' method='POST'>";
                                echo "<button>Become a vendor</button>";
                            echo "</form>";
                        echo "</div>";
                    echo "</div>";
                }
            echo "</div>";
        echo "</div>";

        $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

        if ($connection->connect_error) {
            die("Connection has failed:" . $connection->connect_error);
        } else {
            $listing = "SELECT * FROM listing WHERE vendorID = '". $_SESSION["userID"] ."'";
            if ($listingItems = mysqli_query($connection, $listing)){
                if(mysqli_num_rows($listingItems) > 0){
                    echo "<h1>Current listings</h1>";
                    while($recordDetails = mysqli_fetch_array($listingItems)){
                        echo "<div class='form-cart'>";
                            echo "<div class='form-cartLeftItem'>";
                                echo "<h3>". $recordDetails["title"] ."</h3>";
                                echo "<img src='". $recordDetails["image"] ."' alt='Product.png'>";
                            echo "</div>";

                            echo "<div class='form-cartRightItem'>";
                                echo "<h3>Price: R ". $recordDetails["price"] ."</h3>";
                                echo "<form action='updateStock.php' method='POST'>";
                                    echo "<h4>Stock: <input type='number' name='stock' id='stock' value='". $recordDetails["inStock"] ."' min=0></h4>";
                                    echo "<button type='submit' name='updateBtn' id='updateBtn' value='". $recordDetails["listingID"] ."'>Update stock</button>";
                                echo "</form>";

                                echo "<form action='../deleteRecord.php' method='POST'>";
                                    echo "<input type='hidden' value='listing' name='recordType' id='recordType'>";
                                    echo "<button type='submit' name='formBtn' id='formBtn' value='". $recordDetails["listingID"] ."'>Remove listing</button>";
                                echo "</form>";
                            echo "</div>";
                        echo "</div>";
                    }
                }
            }
        }
        $connection->close();

        echo "<div class='form-settingOptionsItem'>";
            echo "<div class='form-inputDetails'>";
                echo "<form action='../accountLogOut.php' method='POST'>";
                    echo "<button>Log out</button>";
                echo "</form>";
            echo "</div>";
        echo "</div>";
    echo "</div>";
echo "</body>";
echo "</html>";
?>
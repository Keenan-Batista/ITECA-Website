<?php
session_start();
$sqlStatement = "SELECT * FROM listing";

echo "<html lang='en'>";
echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>Dashboard</title>";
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

echo "<body>";
    echo "<div class='form-accountCenter'>";
        echo "<div class='vr'>";
            echo "<div class='form-accountCenterOptions'>";
                echo "<a href='adminDatabase.php'>Admin database</a>";
            echo "</div>";
            echo "<div class='form-accountCenterOptions'>";
                echo "<a href='buyerDatabase.php'>User database</a>";
            echo "</div>";
            echo "<div class='form-accountCenterOptions'>";
                echo "<a href='vendorDatabase.php'>Vendor database</a>";
            echo "</div>";
            echo "<div class='form-accountCenterOptions form-accCenterOptionPicked'>";
                echo "<a href='listingDatabase.php'>Listing database</a>";
            echo "</div>";
        echo "</div>";

        $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

        if ($connection->connect_error) {
            die("Connection has failed:" . $connection->connect_error);
        } else {
            echo "<div class='form-table'>";
                echo "<div class='form-settingOptionsItem'>";
                    echo "<h2>Welcome ". $_SESSION["username"] ."</h2>";
                    if ($_SESSION["userID"] == 1){
                        echo "<a href='adminCreation.html'><button>Create a new user account</button></a>";
                    }

                    echo "<div class='form-settingOptionsItem'>";
                        echo "<div class='form-inputDetails'>";
                            echo "<form action='../accountLogOut.php' method='POST'>";
                                echo "<button>Log out</button>";
                            echo "</form>";
                        echo "</div>";
                    echo "</div>";
                echo "</div>";

                echo "<form action='../searchDatabase.php' method='POST'>";
                    echo "<div class='form-searchBar'>";
                        echo "<div class='form-searchBarItem'>";
                            echo "<input type='hidden' id='isAdmin' name='isAdmin' value='true'>";
                            echo "<label for='infoPriority'>Search by: </label>";
                            echo "<select id='infoPriority' name='infoPriority'>";
                                echo "<option value='listingID'>Listing ID</option>";
                                echo "<option value='title'>Title</option>";
                                echo "<option value='price'>Price</option>";
                                echo "<option value='inStock'>Stock</option>";
                                echo "<option value='category'>Category</option>";
                                echo "<option value='vendorID'>Vendor ID</option>";
                                echo "<option value='username'>Vendor username</option>";
                            echo "</select>";

                            echo "<label for='orderItem'>Order by: </label>";
                            echo "<select id='orderItem' name='orderItem'>";
                                echo "<option value='listingID'>Listing ID</option>";
                                echo "<option value='title'>Title</option>";
                                echo "<option value='price'>Price</option>";
                                echo "<option value='inStock'>Stock</option>";
                                echo "<option value='category'>Category</option>";
                                echo "<option value='vendorID'>Vendor ID</option>";
                                echo "<option value='username'>Vendor username</option>";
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

                echo "<div class='form-settingOptionsItem form-description'>";
                    if ($listings = mysqli_query($connection, $sqlStatement)){
                        if (mysqli_num_rows($listings) > 0){
                            echo "<table>";
                                echo "<tr>";
                                    echo "<th>Listing ID</th>";
                                    echo "<th>Title</th>";
                                    echo "<th>Price</th>";
                                    echo "<th>Description</th>";
                                    echo "<th>Stock</th>";
                                    echo "<th>Image</th>";
                                    echo "<th>Vendor ID</th>";
                                    echo "<th>Vendor username</th>";
                                    echo "<th></th>";
                                echo "</tr>";

                                
                                while($listingDetails = mysqli_fetch_array($listings)){
                                    $vendor = "SELECT * FROM vendor WHERE vendorID ='". $listingDetails["vendorID"] ."'";
                                    $vendorDetails = mysqli_fetch_array(mysqli_query($connection, $vendor));
                                    echo "<tr>";
                                        echo "<td>". $listingDetails["listingID"] ."</td>";
                                        echo "<td>". $listingDetails["title"] ."</td>";
                                        echo "<td>". $listingDetails["price"] ."</td>";
                                        echo "<td>". $listingDetails["description"] ."</td>";
                                        echo "<td>". $listingDetails["inStock"] ."</td>";
                                        echo "<td><img src='". $listingDetails["image"] ."' alt='Product.png'></td>";
                                        echo "<td>". $vendorDetails["vendorID"] ."</td>";
                                        echo "<td>". $vendorDetails["username"] ."</td>";

                                        echo "<form action='../deleteRecord.php' method='POST'>";
                                            echo "<input type='hidden' value='listing' name='recordType' id='recordType'>";
                                            echo "<td><button type='submit' value='". $listingDetails["listingID"] ."' name='formBtn' id='formBtn' class='form-redBtn'>Delete</button></td>";
                                        echo "</form>";
                                    echo "</tr>";
                                }
                            echo "</table>";
                        }
                    }
                echo "</div>";
            echo "</div>";
        }
    echo "</div>";
echo "</body>";
echo "</html>";
?>
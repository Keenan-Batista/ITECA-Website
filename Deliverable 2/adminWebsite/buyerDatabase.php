<?php
session_start();
$sqlStatement = "SELECT * FROM buyer";

echo "<html lang='en'>";
echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>Users</title>";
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
            echo "<div class='form-accountCenterOptions form-accCenterOptionPicked'>";
                echo "<a href='buyerDatabase.php'>User database</a>";
            echo "</div>";
            echo "<div class='form-accountCenterOptions'>";
                echo "<a href='vendorDatabase.php'>Vendor database</a>";
            echo "</div>";
            echo "<div class='form-accountCenterOptions'>";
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
                                echo "<option value='buyerID'>Buyer ID</option>";
                                echo "<option value='username'>Username</option>";
                                echo "<option value='email'>Email</option>";
                                echo "<option value='address'>Address</option>";
                                echo "<option value='buyerRating'>Buyer Rating</option>";
                            echo "</select>";

                            echo "<label for='orderItem'>Order by: </label>";
                            echo "<select id='orderItem' name='orderItem'>";
                                echo "<option value='buyerID'>Buyer ID</option>";
                                echo "<option value='username'>Username</option>";
                                echo "<option value='email'>Email</option>";
                                echo "<option value='address'>Address</option>";
                                echo "<option value='buyerRating'>Buyer Rating</option>";
                            echo "</select>";

                            echo "<label for='adPriority'>Asc/Desc: </label>";
                            echo "<select id='adPriority' name='adPriority'>";
                                echo "<option value='None'>None</option>";
                                echo "<option value='ASC'>Ascending</option>";
                                echo "<option value='DESC'>Descending</option>";
                            echo "</select>";
                        echo "</div>";

                        echo "<input type='search' id='searchBar' name='searchBar'>";
                        echo "<button type='submit' name='tableBtn' id='tableBtn' value='buyer'>Search for user</button>";
                    echo "</div>";
                echo "</form>";

                echo "<div class='form-settingOptionsItem'>";
                    if ($buyers = mysqli_query($connection, $sqlStatement)){
                        if (mysqli_num_rows($buyers) > 0){
                            echo "<table>";
                                echo "<tr>";
                                    echo "<th>Buyer ID</th>";
                                    echo "<th>Username</th>";
                                    echo "<th>First name</th>";
                                    echo "<th>Last name</th>";
                                    echo "<th>Phone number</th>";
                                    echo "<th>Email</th>";
                                    echo "<th>Address</th>";
                                    echo "<th>Buyer rating</th>";
                                    echo "<th></th>";
                                    echo "<th></th>";
                                echo "</tr>";

                                
                                while($buyerDetails = mysqli_fetch_array($buyers)){
                                    echo "<tr>";
                                        echo "<td>". $buyerDetails["buyerID"] ."</td>";
                                        echo "<td>". $buyerDetails["username"] ."</td>";
                                        echo "<td>". $buyerDetails["firstName"] ."</td>";
                                        echo "<td>". $buyerDetails["lastName"] ."</td>";
                                        echo "<td>". $buyerDetails["phoneNum"] ."</td>";
                                        echo "<td>". $buyerDetails["email"] ."</td>";
                                        echo "<td>". $buyerDetails["address"] ."</td>";
                                        echo "<td>". $buyerDetails["buyerRating"] ."</td>";

                                        echo "<form action='changeUserType.php' method='POST'>";
                                            echo "<input type='hidden' value='buyer' name='userType' id='userType'>";
                                            echo "<td><button type='submit' value='". $buyerDetails["buyerID"] ."' name='formBtn' id='formBtn'>Transition to vendor</button></td>";
                                        echo "</form>";
                                        echo "<form action='../deleteRecord.php' method='POST'>";
                                            echo "<input type='hidden' value='buyer' name='recordType' id='recordType'>";
                                            echo "<td><button type='submit' value='". $buyerDetails["buyerID"] ."' name='formBtn' id='formBtn' class='form-redBtn'>Delete</button></td>";
                                        echo "</form>";
                                    echo "</tr>";
                                }
                            echo "</table>";
                        }
                    }
                echo "</div>";
            echo "</div>";
        }
        $connection->close();
    echo "</div>";
echo "</body>";
echo "</html>";
?>
<?php
session_start();
$sqlStatement = "SELECT * FROM admin";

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
            echo "<div class='form-accountCenterOptions form-accCenterOptionPicked'>";
                echo "<a href='adminDatabase.php'>Admin database</a>";
            echo "</div>";
            echo "<div class='form-accountCenterOptions'>";
                echo "<a href='buyerDatabase.php'>User database</a>";
            echo "</div>";
            echo "<div class='form-accountCenterOptions'>";
                echo "<a href='vendorDatabase.php'>Vendor database</a>";
            echo "</div>";
            echo "<div class='form-accountCenterOptions'>";
                echo "<a href='listingDatabase.php'>Listing database</a>";
            echo "</div>";
        echo "</div>";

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

            $connection = new mysqli("localhost", "root", "", "c2c_admin_db");
            if ($connection->connect_error) {
                die("Connection has failed:" . $connection->connect_error);
            } else {
                echo "<form action='../searchDatabase.php' method='POST'>";
                    echo "<div class='form-searchBar'>";
                        echo "<div class='form-searchBarItem'>";
                            echo "<input type='hidden' id='isAdmin' name='isAdmin' value='true'>";
                            echo "<label for='infoPriority'>Search by: </label>";
                            echo "<select id='infoPriority' name='infoPriority'>";
                                echo "<option value='adminID'>Admin ID</option>";
                                echo "<option value='username'>Username</option>";
                            echo "</select>";

                            echo "<label for='orderItem'>Order by: </label>";
                            echo "<select id='orderItem' name='orderItem'>";
                                echo "<option value='adminID'>Admin ID</option>";
                                echo "<option value='username'>Username</option>";
                            echo "</select>";
                            
                            echo "<label for='adPriority'>Asc/Desc: </label>";
                            echo "<select id='adPriority' name='adPriority'>";
                                echo "<option value='None'>None</option>";
                                echo "<option value='ASC'>Ascending</option>";
                                echo "<option value='DESC'>Descending</option>";
                            echo "</select>";
                        echo "</div>";

                        echo "<input type='search' id='searchBar' name='searchBar'>";
                        echo "<button type='submit' name='tableBtn' id='tableBtn' value='admin'>Search for admin</button>";
                    echo "</div>";
                echo "</form>";

                echo "<div class='form-settingOptionsItem'>";
                    if ($admins = mysqli_query($connection, $sqlStatement)){
                        if (mysqli_num_rows($admins) > 0){
                            echo "<table>";
                                echo "<tr>";
                                    echo "<th>Admin ID</th>";
                                    echo "<th>Username</th>";
                                    if ($_SESSION["userID"] == 1){
                                        echo "<th></th>";
                                        echo "<th></th>";
                                    }
                                echo "</tr>";
                                
                                while($adminDetails = mysqli_fetch_array($admins)){
                                    echo "<tr>";
                                        echo "<td>". $adminDetails["adminID"] ."</td>";
                                        echo "<td>". $adminDetails["username"] ."</td>";

                                        if ($_SESSION["userID"] == 1){
                                            echo "<form action='../changePasswordForm.php' method='POST'>";
                                                echo "<input type='hidden' value='admin' name='userType' id='userType'>";
                                                echo "<td><button type='submit' value='". $adminDetails["adminID"] ."' name='formBtn' id='formBtn'>Change password</button></td>";
                                            echo "</form>";

                                            if ($adminDetails["adminID"] != 1){
                                                echo "<form action='../deleteRecord.php' method='POST'>";
                                                    echo "<input type='hidden' value='admin' name='recordType' id='recordType'>";
                                                    echo "<td><button type='submit' value='". $adminDetails["adminID"] ."' name='formBtn' id='formBtn' class='form-redBtn'>Delete</button></td>";
                                                echo "</form>";
                                            }
                                        }
                                    echo "</tr>";
                                }
                            echo "</table>";
                        }
                    }
                echo "</div>";
            }
            $connection->close();
        echo "</div>";
    echo "</div>";
echo "</body>";
echo "</html>";
?>
<?php
echo "<html lang='en'>";
echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>Vendor database</title>";
    echo "<link rel='stylesheet' href='../style.css'>";
echo "</head>";

echo "<body>";
    echo "<div class='form-accountCenter'>";
        echo "<div class='vr'>";
            echo "<div class='form-accountCenterOptions'>";
                echo "<a href='listingDatabase.php'>Dashboard</a>";
            echo "</div>";
            echo "<div class='form-accountCenterOptions'>";
                echo "<a href='buyerDatabase.php'>Users</a>";
            echo "</div>";
            echo "<div class='form-accountCenterOptions form-accCenterOptionPicked'>";
                echo "<a href='vendorDatabase.php'>Vendor database</a>";
            echo "</div>";
        echo "</div>";

        $connection = new mysqli("localhost", "root", "", "c2c_admin_db");

        if ($connection->connect_error) {
            die("Connection has failed:" . $connection->connect_error);
        } else {
            echo "<div class='form-settingOptions'>";
                echo "<h2>Buyer</h2>";
                echo "<div class='form-permissionTable'>";
                    $permission = "SELECT * FROM vendorDatabase WHERE userType = 'buyer'";
                    if ($vendorDatabase = mysqli_query($connection, $permission)){
                        if (mysqli_num_rows($vendorDatabase) > 0){  
                            while($permDetails = mysqli_fetch_array($vendorDatabase)){
                                echo "<div class='form-permissionTableItem'>";
                                    echo "<label for='perm". $permDetails["permID"] ."'>". $permDetails["name"] ."</label>";
                                    echo "<input type='checkbox' name='perm". $permDetails["permID"] ." id='perm". $permDetails["permID"] ."' ' checked='". $permDetails["allowed"] ."'>";
                                echo "</div>";
                            }
                        }
                    }
                echo "</div>";

                echo "<h2>Vendor</h2>";
                echo "<div class='form-permissionTable'>";
                    $permission = "SELECT * FROM vendorDatabase WHERE userType = 'vendor'";
                    if ($vendorDatabase = mysqli_query($connection, $permission)){
                        if (mysqli_num_rows($vendorDatabase) > 0){  
                            while($permDetails = mysqli_fetch_array($vendorDatabase)){
                                echo "<div class='form-permissionTableItem'>";
                                    echo "<label for='perm". $permDetails["permID"] ."'>". $permDetails["name"] ."</label>";
                                    echo "<input type='checkbox' name='perm". $permDetails["permID"] ." id='perm". $permDetails["permID"] ."' ' checked='". $permDetails["allowed"] ."'>";
                                echo "</div>";
                            }
                        }
                    }
                echo "</div>";
            echo "</div>";
        }
    echo "</div>";
echo "</body>";
echo "</html>";
?>
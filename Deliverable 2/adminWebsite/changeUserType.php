<?php
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");
    
    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        $userType = $_POST["userType"];
        $userID = $_POST["formBtn"];
        $otherUserType = null;

        if ($userType == "buyer"){
            $otherUserType = "vendor";
        }
        else{
            $otherUserType = "buyer";
        }

        $user = "SELECT * FROM $userType WHERE ". $userType ."ID = '$userID'";
        $userDetails = mysqli_fetch_array(mysqli_query($connection, $user));
        $deleteUser = "Delete FROM $userType WHERE ". $userType ."ID = '$userID'";

        $insert = null;
        if ($otherUserType == "buyer"){
            $insert = $connection -> prepare("INSERT INTO buyer (firstName, lastName, username, phoneNum, email, address, password, buyerRating, eWalletAmount, notify) VALUES (?,?,?,?,?,?,?,?,?,?)");
        }
        else{
            $insert = $connection -> prepare("INSERT INTO vendor (firstName, lastName, username, phoneNum, email, address, password, buyerRating, eWalletAmount, vendorRating, notify) VALUES (?,?,?,?,?,?,?,?,?,0.00,?)");
        }
        $insert -> bind_param("sssssssddb", $userDetails["firstName"], $userDetails["lastName"], $userDetails["username"], $userDetails["phoneNum"], $userDetails["email"], $userDetails["address"], $userDetails["password"], $userDetails["buyerRating"], $userDetails["eWalletAmount"], $userDetails["notify"]);

        if ($insert -> execute()){
            $newUser = "SELECT * FROM $otherUserType WHERE username = '". $userDetails["username"] ."'";
            $newUserDetails = mysqli_fetch_array(mysqli_query($connection, $newUser));
            $update = "UPDATE cart SET userID = '". $newUserDetails[$otherUserType. "ID"] ."' WHERE userID = '". $userDetails[$userType ."ID"] ."'";
            if ($connection -> query($update) === true){
                mysqli_query($connection, $deleteUser);

                if ($userType == 'vendor'){
                    $listing = "SELECT * FROM listing WHERE vendorID = '". $userDetails["vendorID"] ."'";
                    if ($listingDetails = mysqli_query($connection, $listing)){
                        if(mysqli_num_rows($listingDetails) > 0){
                            while($recordDetails = mysqli_fetch_array($listingDetails)){
                                unlink(substr($recordDetails["image"], 3));
                                $deleteListings = "Delete FROM listing WHERE listingID = '". $recordDetails["listingID"] ."'";
                                mysqli_query($connection, $deleteListings);
                                $deleteCartListings = "Delete FROM cartItem WHERE listingID = '". $recordDetails["listingID"] ."'";
                                mysqli_query($connection, $deleteCartListings);
                            }
                        }
                    }
                }
                $_SESSION["message"] = "Account transitioned successfully";
                $success = true;
            }
            else{
                echo "<h1>Cart error</h1>";
                echo "<h3>Cart couldn't be updated due to the following errors:</h3>";
                echo "<div class='form-errorBoard error'>";
                    echo "<h4>*". $connection -> error ."</h4>";
                echo "</div>";
                echo "<a href='buyerDatabase.php' class='form-returnLink'>Return to user database</a>";
            }
        }
        else{
            echo "<h1>User transition error</h1>";
            echo "<h3>Account couldn't be transitioned due to the following errors:</h3>";
            echo "<div class='form-errorBoard error'>";
                echo "<h4>*". $insert -> error ."</h4>";
            echo "</div>";
            echo "<a href='buyerDatabase.php' class='form-returnLink'>Return to user database</a>";
        }   
        $insert -> close();         
    }
    $connection -> close();

    echo "</div>";
}

if ($success == true){
    header('Location:'. $userType .'Database.php');
}
?>
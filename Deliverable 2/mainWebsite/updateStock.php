<?php
$success = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $listingID = $_POST["updateBtn"];
    $stock = $_POST["stock"];
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        if ($stock != null){
            $listing = "SELECT inStock FROM listing WHERE listingID = '$listingID'";
            $listingItem = mysqli_fetch_array(mysqli_query($connection, $listing));
            if ($stock < 1){
                $errors = ["Invalid stock"];
            }
        }
        else{
            $errors = ["stock is required"];
        }

        if (empty($errors)) {   
                $update = "Update listing SET inStock = $stock WHERE listingID = '$listingID'";
                if ($connection -> query($update) === true){
                    $_SESSION["message"] = "Listing's stock has been updated";
                    $success = true;
                }
                else{
                echo "<h1>Listing stock error</h1>";    
                echo "<h3>Listing's stock couldn't be updated due to the following errors:</h3>";
                    echo "<div class='form-errorBoard error'>";
                        echo "<h4>*". $connection -> error ."</h4>";
                echo "</div>";
                echo "<a href='accountCenter(ProfileDetails).php' class='form-returnLink'>Return to account center</a>";
                }
            } else {
                echo "<h3>Listing's stock couldn't be updated due to the following errors:</h3>";
                echo "<div class='form-errorBoard error'>";
                foreach ($errors as $error) {
                    echo "<h4>*$error</h4>";
                }
                echo "</div>";
                echo "<a href='accountCenter(ProfileDetails).php' class='form-returnLink'>Return to account center</a>";
            }
        }
        $connection -> close();
} else {
    echo "<h1>An error occurred</h1>";
}
echo "</div>";

if ($success == true){
    header('Location:accountCenter(ProfileDetails).php');
}
?>
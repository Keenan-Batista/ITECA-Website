<?php
session_start();
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    } else {
        $title = $_POST["title"];
        $price = $_POST["price"];
        $inStock = $_POST["inStock"];
        $description = $_POST["description"];
        $picDir = "../images/";
        $picName = basename($_FILES["productVisual"]["name"]);
        $picFilePath = $picDir . $picName;
        $errors = [];

        if (empty($title)) {
            $errors[] = "Username is required";
        }
        if (empty($price)) {
            $errors[] = "Price is required";
        }
        else if ($price < 0){
            $errors[] = "Price can't be negative";
        }

        if (empty($inStock)) {
            $errors[] = "Stock is required";
        }
        else if ($inStock < 1){
            $errors[] = "Stock can't be negative or zero";
        }

        if (empty($errors)) {
            $insert = $connection -> prepare("INSERT INTO listing (title, price, description, inStock, image, vendorID) VALUES (?,?,?,?,?,?)");
            $insert -> bind_param("sdsiss", $title, $price, $description, $inStock, $picFilePath, $_SESSION["userID"]);

            if ($insert -> execute()){
                move_uploaded_file($_FILES["productVisual"]["tmp_name"], $picFilePath);
                $_SESSION["message"] = "Listing hosted successfully";
                $success = true;
            }
            else{
                echo "<h1>Listing error</h1>";
                echo "<h3>Listing couldn't be registered due to the following errors:</h3>";
                echo "<div class='form-errorBoard error'>";
                    echo "<h4>*". $insert -> error ."</h4>";
                echo "</div>";
                echo "<a href='createListing.html' class='form-returnLink'>Return to listing</a>";
            }   
            $insert -> close(); 
        } else {
            echo "<h1>Listing error</h1>";
            echo "<h3>Listing couldn't be registered due to the following error(s):</h3>";
            echo "<div class='form-errorBoard error'>";
            foreach ($errors as $error) {
                echo "<h4>*$error</h4>";
            }
            echo "</div>";
            echo "<a href='createListing.html' class='form-returnLink'>Return to listing</a>";
        }
    }
    $connection->close();
} else {
    echo "<h1>Access is denied</h1>";
    echo "<h3>You must first complete the registration form</h3>";
}

echo "</div>";
if ($success == true){
    header('Location:mainPage.php');
}
?>
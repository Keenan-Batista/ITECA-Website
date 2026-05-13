<?php
echo "<link rel='stylesheet' href='../style.css'>";
echo "<div class='form-accountDetails'>";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $errors = [];
    $fundInc = $_POST["fundInc"];
    $connection = new mysqli("localhost", "root", "", "c2cMarketplacedb");

    if ($connection->connect_error) {
        die("Connection has failed:" . $connection->connect_error);
    }
    else {
        if (empty($fundInc)){
            $errors = ["Voucher amount is required"];
        }
        else if ($fundInc < 25 || $fundInc > 10000){
            $errors = ["Invalid voucher amount! The voucher amount can only be between R25 and R10000"];
        }

        if (empty($errors)) {
            $user = "SELECT * FROM ". $_SESSION["userType"] ." WHERE ". $_SESSION["userType"] ."ID = '". $_SESSION["userID"] ."'";
            $userDetails = mysqli_fetch_array(mysqli_query($connection, $user));
            $totalMoney = $userDetails["eWalletAmount"] + $fundInc;
            $update = "UPDATE ". $_SESSION["userType"] ." SET eWalletAmount = $totalMoney WHERE ". $_SESSION["userType"] ."ID = '". $_SESSION["userID"] ."'";
            
            if ($connection -> query($update) === true){
                $success = true;
                $_SESSION["message"] = "Voucher redeemed successfully";
            }
            else{
                echo "<h3>Voucher couldn't be redeemed due to the following errors:</h3>";
                echo "<div class='form-errorBoard error'>";
                    echo "<h4>*". $connection -> error ."</h4>";
                echo "</div>";
                echo "<a href='cart.php' class='form-returnLink'>Return to cart</a>";
            }   
        }
        else{
            echo "<h3>Voucher couldn't be redeemed due to the following errors:</h3>";
                echo "<div class='form-errorBoard error'>";
                foreach ($errors as $error) {
                    echo "<h4>$error</h4>";
                }
            echo "</div>";
            echo "<a href='cart.php' class='form-returnLink'>Return to cart</a>";
        }
    }
    $connection -> close();
} else {
    echo "<h1>An error occurred</h1>";
}
echo "</div>";

if ($success == true){
    header('Location:cart.php');
}
?>
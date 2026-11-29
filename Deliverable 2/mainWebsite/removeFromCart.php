<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cartitemID = $_POST["removeBtn"];
    $deliveryID = $_POST["deliveryID"];
    $connectionActive = false;
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connection = null;
    
    try {
        $connection = new mysqli("sql108.infinityfree.com", "if0_43564464", "C1eB0WnUdOhr", "if0_43564464_c2cmarketplacedb");
        mysqli_autocommit($connection, false);
        mysqli_begin_transaction($connection);
        $connectionActive = true;

        $cartitem = mysqli_fetch_array(mysqli_execute_query($connection, "SELECT * FROM cartitem WHERE cartitemID = ?", [$cartitemID]));       
        mysqli_execute_query($connection, "Delete FROM cartitem WHERE cartitemID = ?", [$cartitemID]);

        $deliveryCartItems = mysqli_execute_query($connection, "SELECT * FROM cartitem WHERE deliveryID = ?", [$deliveryID]);
        if (mysqli_num_rows($deliveryCartItems) <= 0){
            mysqli_execute_query($connection, "DELETE FROM delivery WHERE deliveryID = ?", [$deliveryID]);
            mysqli_execute_query($connection, "DELETE FROM deliverymessage WHERE deliveryID = ?", [$deliveryID]);
        }
        else{
            $deliveryDetails = mysqli_fetch_array(mysqli_execute_query($connection, "SELECT * FROM delivery WHERE deliveryID = ?", [$deliveryID]));
            $listingDetails = mysqli_fetch_array(mysqli_execute_query($connection, "SELECT * FROM listing WHERE listingID = ?", [$cartitem["listingID"]]));
            mysqli_execute_query($connection, "UPDATE delivery SET totalCost = ? WHERE deliveryID = ?", [($deliveryDetails["totalCost"] - ($listingDetails["price"] * $cartitem["quantity"])), $deliveryID]);
            mysqli_execute_query($connection, "UPDATE delivery SET userApproval = 0 WHERE deliveryID = ?", [$deliveryID]);
            mysqli_execute_query($connection, "UPDATE delivery SET vendorApproval = 0 WHERE deliveryID = ?", [$deliveryID]);
        }

        $_SESSION["message"] = "Product removed from cart successfully";
        mysqli_commit($connection);
    } 
    catch(Exception $error) {
        $_SESSION["message"] = "Error: ". $error->getMessage();
        if ($connectionActive == true){
            mysqli_rollback($connection);
        }
    }

    if ($connection != null){
        $connection->close();
    }
} else {
    $_SESSION["message"] = "Error: POST error occured";
}

header('Location:cart.php');
?>
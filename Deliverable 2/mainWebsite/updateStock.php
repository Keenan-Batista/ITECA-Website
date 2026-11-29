<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $success = true;
    $listingID = $_POST["updateBtn"];
    $stock = $_POST["stock"];
    $connectionActive = false;
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connection = null;

    try{
        $connection = new mysqli("sql108.infinityfree.com", "if0_43564464", "C1eB0WnUdOhr", "if0_43564464_c2cmarketplacedb");
        mysqli_autocommit($connection, false);
        mysqli_begin_transaction($connection);
        $connectionActive = true;

        if ($stock != null){
            if ($stock < 1){
                $_SESSION["message"] = "Error: Invalid stock";
                $success = false;
            }
        }
        else{
            $_SESSION["message"] = "Error: stock is required";
            $success = false;
        }

        if ($success == true) {
            mysqli_execute_query($connection, "Update listing SET inStock = $stock WHERE listingID = ?", [$listingID]);

            $listingItem = mysqli_fetch_array(mysqli_execute_query($connection, "SELECT * FROM listing WHERE listingID = ?", [$listingID]));
            $cartitems = mysqli_execute_query($connection, "SELECT * FROM cartitem WHERE listingID = ?", [$listingID]);
            while($cartitem = mysqli_fetch_array($cartitems)){
                if ($cartitem["quantity"] > $listingItem["inStock"]){
                    $quantityReduction = $cartitem["quantity"] - $listingItem["inStock"];
                    $totalCost = mysqli_fetch_array(mysqli_execute_query($connection, "SELECT totalCost FROM delivery WHERE deliveryID = ?", [$cartitem["deliveryID"]]));
                    $newCost = $totalCost["totalCost"] - ($listingItem["price"] * $quantityReduction);

                    mysqli_execute_query($connection, "UPDATE cartitem SET quantity = ? WHERE cartitemID = ?", [($cartitem["quantity"] - $quantityReduction), $cartitem["cartitemID"]]);
                    mysqli_execute_query($connection, "UPDATE delivery SET totalCost = ? WHERE deliveryID = ?", [$newCost, $cartitem["deliveryID"]]);
                    mysqli_execute_query($connection, "UPDATE delivery SET userApproval = 0 WHERE deliveryID = ?", [$cartitem["deliveryID"]]);
                    mysqli_execute_query($connection, "UPDATE delivery SET vendorApproval = 0 WHERE deliveryID = ?", [$cartitem["deliveryID"]]);
                }
            }

            $_SESSION["message"] = "Listing's stock has been updated successfully";
            mysqli_commit($connection);
        }
    }
    catch(Exception $error){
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

header('Location:accountCenter(ProfileDetails).php');
?>
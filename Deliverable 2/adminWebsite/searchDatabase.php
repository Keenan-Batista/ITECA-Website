<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    session_start();
    $infoPriority = $_POST["infoPriority"];
    $adPriority = $_POST["adPriority"];
    $orderItem = $_POST["orderItem"];
    $searchBar = strtolower($_POST["searchBar"]);
    $databaseTbl = $_POST["tableBtn"];

    if (trim($searchBar) == ""){
        if ($adPriority == "None"){
            $sqlStatement = "SELECT * FROM ". $databaseTbl ."";
        }
        else{
            $sqlStatement = "SELECT * FROM ". $databaseTbl ." ORDER BY $orderItem $adPriority";
        }
    }
    else{
        if ($adPriority == "None"){
            $sqlStatement = "SELECT * FROM ". $databaseTbl ." WHERE $infoPriority LIKE '%$searchBar%'";
        }
        else{
            $sqlStatement = "SELECT * FROM ". $databaseTbl ." WHERE $infoPriority LIKE '%$searchBar%' ORDER BY $orderItem $adPriority";
        }
    }

    $_SESSION["searchStatement"] = $sqlStatement;
    header("Location:". $databaseTbl ."Database.php");
}
?>
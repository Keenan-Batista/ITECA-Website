<?php
session_start();
if (!isset($_SESSION["userID"]) && empty($_SESSION["userID"])){
    header('Location:mainPage.php');
}

$firstName = $_SESSION["firstName"];
$lastName = $_SESSION["lastName"];
$phoneNum = $_SESSION["phoneNum"];
$email = $_SESSION["email"];
$address = $_SESSION["address"];

echo "<html lang='en'>";

echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>My Account</title>";
    echo "<link rel='stylesheet' href='../style.css'>";
echo "</head>";

echo "<header>";
    echo "<h1><a href='mainPage.php'>Marketplace</a></h1>";
    echo "<div class='form-mainHeading'>";
        echo "<div class='form-account'>";
            echo "<a href='mainPage.php'>Return to the store front</a>";
        echo "</div>";
    echo "</div>";
echo "</header>";

echo "<body>";
    echo "<div class='form-accountDetails'>";
        echo "<h1>Account center</h1>";
        echo "<hr>";
        echo "<div class='form-accountCenter'>";
            echo "<div class='vr'>";
                echo "<div class='form-accountCenterOptions'>";
                    echo "<a href='accountCenter(ProfileDetails).php'>Profile details</a>";
                echo "</div>";
                echo "<div class='form-accountCenterOptions form-accCenterOptionPicked'>";
                    echo "<a href='accountCenter(PersonalDetails).php'>Personal details</a>";
                echo "</div>";
                echo "<div class='form-accountCenterOptions'>";
                    echo "<a href='accountCenter(PassAndSec).php'>Password and security</a>";
                echo "</div>";
            echo "</div>";

            echo "<div class='form-settingOptions'>";
                echo "<div class='form-settingOptionsItem'>";
                    echo "<div class='form-inputDetails'>";
                        echo "<label for='fName'>First name: </label><br>";
                        echo "<input type='text' name='fName' id='fName' value='$firstName' readonly>";
                    echo "</div>";
                    echo "<div class='form-inputDetails'>";
                        echo "<label for='lName'>Last name: </label><br>";
                        echo "<input type='text' name='lName' id='lName' value='$lastName' readonly>";
                    echo "</div>";
                echo "</div>";

                echo "<div class='form-settingOptionsItem'>";
                    echo "<div class='form-inputDetails'>";
                        echo "<label for='phoneNum'>Phone number: </label><br>";
                        echo "<input type='tel' name='phoneNum' id='phoneNum' value='$phoneNum' readonly>";
                    echo "</div>";

                    echo "<div class='form-inputDetails'>";
                        echo "<label for='email'>Email: </label><br>";
                        echo "<input type='email' name='email' id='email' value='$email' readonly>";
                    echo "</div>";
                echo "</div>";

                echo "<div class='form-settingOptionsItem'>";
                    echo "<div class='form-longInputDetails'>";
                        echo "<label for='address'>Address: </label><br>";
                        echo "<input type='text' name='address' id='address' value='$address' readonly>";
                    echo "</div>";
                echo "</div>";
            echo "</div>";
        echo "</div>";
echo "</body>";
echo "</html>";
?>

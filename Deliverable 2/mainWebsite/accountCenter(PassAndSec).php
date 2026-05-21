<?php
session_start();
if (!isset($_SESSION["userID"]) && empty($_SESSION["userID"])){
    header('Location:mainPage.php');
}
echo "<html lang='en'>";

echo "<head>";
    echo "<meta charset='UTF-8'>";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
    echo "<title>My Account</title>";
    echo "<link rel='stylesheet' href='../style.css'>";
echo "</head>";

if (isset($_SESSION["message"]) && !empty($_SESSION["message"])){
    echo "<div id='message' name='message' class='msg'>";
        echo "<p>". $_SESSION["message"] ."</p>";
        echo "<button onclick='closeMessage()'>&times</button>";
    echo "</div>";
    unset($_SESSION["message"]);
    echo "<script src='../script.js'></script>";
}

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
                echo "<div class='form-accountCenterOptions'>";
                    echo "<a href='accountCenter(PersonalDetails).php'>Personal details</a>";
                echo "</div>";
                echo "<div class='form-accountCenterOptions form-accCenterOptionPicked'>";
                    echo "<a href='accountCenter(PassAndSec).php'>Password and security</a>";
                echo "</div>";
            echo "</div>";

            echo "<div class='form-settingOptions'>";
                echo "<div class='form-settingOptionsItem'>";
                    echo "<div class='form-inputDetails'>";
                        echo "<label for='password'>Password: </label><br>";
                        echo "<input type='password' name='password' id='password'>";
                    echo "</div>";
                echo "</div>";

                echo "<div class='form-settingOptionsItem'>";
                    echo "<form action='../changePasswordForm.php' method='POST'>";
                        echo "<input type='hidden' value='". $_SESSION["userType"] ."' name='userType' id='userType'>";
                        echo "<button type='submit' value='". $_SESSION["userID"] ."' id='formBtn' name='formBtn'>Change password</button>";
                    echo "</form>";
                echo "</div>";

                echo "<div class='form-settingOptionsItem'>";
                    echo "<div class='form-inputDetails'>";
                        echo "<form action='../deleteRecord.php' method='POST'>";
                            echo "<input type='hidden' value='". $_SESSION["userType"] ."' name='recordType' id='recordType'>";
                            echo "<button type='submit' value='". $_SESSION["userID"] ."' id='formBtn' name='formBtn'>Delete account</button>";
                        echo "</form>";
                    echo "</div>";
                echo "</div>";
            echo "</div>";
        echo "</div>";
    echo "</div>";
echo "</body>";

echo "</html>";
?>
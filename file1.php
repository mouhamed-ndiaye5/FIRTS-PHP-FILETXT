<?php
include "file.php";
error_reporting (E_ALL);
ini_set('display_errors',1);
   $connect = mysqli_connect("localhost", "mouhamed", "wampserver!", "bd_name");
if (!$connect){
    echo "La connection ne marche pas";
}
$file = fopen("file.txt", "a");
if (!empty($_POST['nom']) && !empty($_POST['email']) &&!empty($_POST['phone']) &&!empty($_POST['message'])){
    $req = "INSERT INTO TP2(NOM, EMAIL, TELEPHONE, MESSAGE) VALUES ('$_POST[nom]','$_POST[email]','$_POST[phone]','$_POST[message]')";
    mysqli_query($connect, $req);
    $texte ="$_POST[nom] $_POST[email] $_POST[phone] $_POST[message]\n";
   fwrite($file, $texte);
    
    fclose($file);
}
  header("Location: file.php");
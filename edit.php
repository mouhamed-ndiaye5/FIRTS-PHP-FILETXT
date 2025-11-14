<?php
if (isset ($_GET['modifier'])):
 $connect = mysqli_connect("localhost", "mouhamed", "wampserver!", "bd_name");
 $id = (int)$_GET["modifier"];
 if ($id > 0){
 $sql= "SELECT * FROM TP3 WHERE ID = '$id'";
 $result = mysqli_query($connect, $sql);
if (isset($_POST['modifier'])){
$req = "UPDATE TP3 SET NOM = '$_POST[nom]', PRENOM = '$_POST[prenom]', EMAIL = '$_POST[email]', FILIERE = '$_POST[filiere]', PHOTO = '$_POST[photo]' WHERE ID = $id ";
mysqli_query($connect, $req);
header("Location: afficher.php");
}



while ($row = mysqli_fetch_array($result)) :
 ?>
 <br><br><br><br><br> <center>
<h1>VOUS POUVEZ MODIFIER CET  ETUDIANT</h1>
<form action="" method="post">
  NOM : <input type="text" name ="nom"  style ="width: 280px; height: 30px; " value ="<?=$row["NOM"]?>" required> <br><br>
   PRENOM : <input type="text" name ="prenom" style ="width: 280px; height: 30px; " value ="<?=$row["PRENOM"]?>" required> <br><br>
    EMAIL : <input type="email" name ="email" style ="width: 280px; height: 30px; " value ="<?=$row["EMAIL"]?>" required> <br><br>
     FILIERE : <input type="text" name ="filiere" style ="width: 280px; height: 30px; " value ="<?=$row["FILIERE"]?>" required> <br><br>
      PHOTO : <input type="file" name ="photo" value ="<?=$row["PHOTO"]?>" required> <br><br>
     <input type="submit" value ="MODIFIER" name = "modifier">
</form>


</center>
  <?php
  endwhile;
 }
  endif;
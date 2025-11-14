<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enregistrement </title>
</head>
<body> <br><br><br><br><br><br> <center>
    <h1>VOICI LE FORMULAIRE D ENREGISTREMENT </h1>
    <form action="file1.php" method="post">
 NOM :       <input type="text" name="nom"  required><br><br>
 EMAIL :     <input type="email" name="email"  required><br><br>
 TELEPHONE : <input type="number" name="phone" required><br><br>
 MESSAGE :  <textarea name="message" id="" type = "text" style =" height: 70px; width: 200px;" required></textarea> <br><br>
             <input type="submit" value = "Enregistrement" style =" padding : 10px">
    </form> </center>
 
</body>
</html>
<?php
session_start();
session_destroy();
?>

<!DOCTYPE html>

<html lang="en">

<head>

   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=">
   <title>
      SIRH
   </title>
   <link href="https://fonts.googleapis.com/css/family=Roboto" rel="stylesheet">
   <link rel="stylesheet" href="css/style.css">
   <!--
   <link rel="preconnect" href="https://fonts.googleapis.com">
   <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
   <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100&display=swap" rel="stylesheet">
-->

   <h1>
      <p>Consulta de Información de Recursos Xumanos</p>
   </h1>

</head>

<body>

   <?php
   //      require 'partials/header.php'
   ?>

   <!--   <h2> Por favor fírmese o regístrese </h1> -->

   <!--       <h2> Por favor fírmese </h1> -->

   <!--      <h2><a href="login.php"> Login</a> or</h2> -->
   <!--      <h2><a href="login.php"> Login</a></h2> -->
   <!--      <a href="signup.php"> Singup</a> -->
   <form action="login.php" method="POST">
      <input type="submit" value="Hit Any Key">
   </form>


</body>

</html>
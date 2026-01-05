<?php
   require 'include/database.php';
// -------------------------
   $my_host       = '10.43.48.21';
   $my_dbname   = 'sirh';
   $my_user       = 'consic';
   $my_password = 'C@p@.22';
   $my_conn       = '';
// -------------------------
   echo "1------------------------<br>";

   // ================================================
   echo "00------------------------<br>";
   echo "---(" .$my_host. ")---<br>";
   echo "---(" .$my_user. ")---<br>";
   echo "---(" .$my_password. ")--<br>";
   echo "---(" .$my_dbname. ")---<br>";
   // ================================================

   // Crear conexion
   $my_conn = new mysqli($my_host, $my_user, $my_password, $my_dbname);
   //$my_conn = mysqli_connect($my_host, $my_user, $my_password, $my_dbname);
   echo "2------------------------<br>";
   // Checar conexion
   if ($my_conn->connect_error) {
      die("Connection failed: " . $my_conn->connect_error);
   }
   echo "3------------------------<br>";
   // ================================================
   $sirh = new ConnDB();
   echo "4------------------------<br>";

?>


<!DOCTYPE html>

<html lang="en">
<head>

	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=">
	<title>
		Login
<!-- login.php -->
	</title>

<!--   <link href="https://fonts.googleapis.com/css/family=Roboto"rel="stylesheet"> -->
   <link rel="stylesheet" href="css/style.css">
</head>

<body>

   <form action="login.php" method="POST">
      <input type="email" name="email" size=70 placeholder="Enter your email">
      <input type="password" name="password" placeholder="Enter your password">
      <input type="submit" value="Send">
   </form>

</body>
</html>

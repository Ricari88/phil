<?php
   $servername = "127.0.0.1";
   $username = "accesosql";
   $password = "personal";
   $dbname = "login_database";

   // Crear conexion
   $conn = new mysqli($servername, $username, $password, $dbname);
   // Checar conexion
   if ($conn->connect_error) {
      die("Connection failed: " . $conn->connect_error);
   }
?>

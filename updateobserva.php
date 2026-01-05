<?php
   // Start the session
   session_start();
?>

<?php if ($_SESSION['Authenticated']=="yes"): ?>

   <html>
   <body oncontextmenu="return false">
   <br><br>Confirmacion de la actualizacion del registro<br><br>

   <?php
      $servername = "10.43.48.21";
      $username = "consic";
      $password = "C@p@.22";
      $dbname = "sirh";

      $ws_id=$_POST["id"];
      $id = $_SESSION["wsw_id"];
      $rpe = $_SESSION["rpe"];
      $ws_observa=$_POST["ws_observa"];
      //echo "=======(".$rpe.")=======";
      //echo "<br>";

      // Create connection
      $conn = new mysqli($servername, $username, $password, $dbname);
      // Check connection
                //<br><br> <a href="listregistro.php">Regresar al Registro</a>';
      if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
      }

      $sql = "UPDATE personal.registro
               SET observa='$ws_observa'
               WHERE id='$id';";

      if ($conn->query($sql) === TRUE) {
         echo '
               <br> Transacción exitosa
               <br><br> <a method="GET" href="listregistro.php?rpe='.$rpe.'">Regresar al Registro</a>';
      }
      else {
         echo "Error: " . $sql . "<br>" . $conn->error;
      }

      $conn->close();
   ?>

   </body>
   </html>

<?php else:
   echo "Sesion no valida.<br>";
?>

<?php endif ?>

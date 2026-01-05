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

      $rpe=$_GET["rpe"];
      $rpe=$_SESSION['wsw_rpe'];
      $newrpe=$_GET["newrpe"];
      $ws_rpe=$_GET["ws_rpe"];
      $ws_nomina=$_GET["ws_nomina"];
      $ws_area=$_GET["ws_area"];
      $ws_tc=$_GET["ws_tc"];
      $ws_cve_emp=$_GET["ws_cve_emp"];
      $ws_rtt=$_GET["ws_rtt"];
      $ws_turno=$_GET["ws_turno"];
      $ws_secc=$_GET["ws_secc"];
      echo "<br>";
      echo "[". $rpe . "]";
      echo "<br>";
      echo "[". $newrpe . "]";
      echo "<br>";

            // Create connection
      $conn = new mysqli($servername, $username, $password, $dbname);
      // Check connection
      if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
      }
/*
      $sql = "UPDATE
                  personal.tbl_personal_rgcp
               SET
                  tf_nomina='$ws_nomina',
                  tf_area='$ws_area',
                  tf_tc='$ws_tc',
                  tf_cve_emp='$ws_cve_emp',
                  tf_rtt='$ws_rtt',
                  tf_turno='$ws_turno',
                  tf_secc='$ws_secc'
               WHERE
                  tf_rpe='$ws_rpe';";
*/
      $sql = "DELETE FROM
                  personal.tbl_personal_rgcp
               WHERE
                  tf_rpe='$rpe';";
      if ($conn->query($sql) === TRUE) {
          echo "<br> Transacción exitosa";
          echo '<br><br> <a href="listpersonalnom.php">Regresar a Lista de Personal</a>';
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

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

      $ws_rpe=$_POST["ws_rpe"];
      $newrpe=$_POST['newrpe'];
      $ws_nomina=$_POST["ws_nomina"];
      $ws_area=$_POST["ws_area"];
      $ws_tc=$_POST["ws_tc"];
      $ws_cve_emp=$_POST["ws_cve_emp"];
      $ws_rtt=$_POST["ws_rtt"];
      $ws_turno=$_POST["ws_turno"];
      $ws_secc=$_POST["ws_secc"];
      echo "<br>";
      echo "[". $newrpe . "]";
      echo "<br>";

      // Create connection
      $conn = new mysqli($servername, $username, $password, $dbname);
      // Check connection
      if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
      }

      echo "==========(".$newrpe.")========";
      echo "<br>";
      if ($newrpe == "Solo si no Existe") {
         echo "<br>";
         echo "UPDATE";
         echo "<br>";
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
      }
      else {
         echo "<br>";
         echo "INSERT";
         echo "<br>";
         $sql = "INSERT INTO
                     personal.tbl_personal_rgcp
                  (tf_rpe,
                  tf_nomina,
                  tf_area,
                  tf_tc,
                  tf_cve_emp,
                  tf_rtt,
                  tf_turno,
                  tf_secc)
               VALUES
                  ('$newrpe',
                  '$ws_nomina',
                  '$ws_area',
                  '$ws_tc',
                  '$ws_cve_emp',
                  '$ws_rtt',
                  '$ws_turno',
                  '$ws_secc');";
      }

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

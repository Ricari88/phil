<?php
   // Start the session
   session_start();
   require 'include/database.php';
   $sirh = new ConnDB();
?>

<?php if ($_SESSION['Authenticated']=="yes"): ?>

   <html>
   <head>
      <title> Editar IP</title>
      <style>
         table, th, td {
           border: 0px solid green;
           border-collapse: collapse;
         }
         th, td {
           padding: 7px;
         }
         table#t01 tr:nth-child(even) {
            background-color: #eee;
         }
         table#t01 tr:nth-child(odd) {
            background-color:#fff;
         }
         table#t01 th {
          background-color: black;
          color: white;
         }
         #t01 tr th {
            font-family: Arial, Helvetica, sans-serif;
         }
         table#t02 td {
            background-color: white;
            border: 0px solid white;
         }
         #t01 tr td {
            font-family: Arial, Helvetica, sans-serif;
         }
      </style>
   </head>

   <body oncontextmenu="return false">

      <?php
         $id=$_GET["id"];
         $rpe=$_GET["rpe"];
         $_SESSION["rpe"] = $rpe;;
         //echo "-------(".$rpe.")-------";
         //echo "<br>";
      //<h4 align="right"><a href='listregistro.php'>Regresar al Registro</a></h4>

         echo '
            <br>
            <h4 align="right"><a href="menu.php"> Regresar al Menú</a></h4>
            <h4 align="right"><a href="listregistro.php?rpe='.$rpe.'">Regresar al Registro</a></h4>
         ';
      ?>

      <form action="updateobserva.php" method="POST">
         <?php
            $servername = "10.43.48.21";
            $username = "consic";
            $password = "C@p@.22";
            $dbname = "sirh";
            //$id=$_GET["id"];

            // Crear conexion
            $conn = new mysqli($servername, $username, $password, $dbname);
            // Checar conexion
            if ($conn->connect_error) {
              die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT * FROM personal.registro WHERE id='" . $id . "';";
            $result = $conn->query($sql);

            if ($result->num_rows == 1) {
               echo '
                  <table id="t01" align="center">
                  <tr>
                     <!--<th>Observa</th>-->
                  </tr>';
               $row = $result->fetch_assoc();
               echo '
                  <tr>
                     <!--<td>' . $row["observa"]. '</td>-->
                     </td>
                  </tr>';
                  $_SESSION["wsw_id"]=$id;
                  $_SESSION["wsw_observa"]=$row["observa"];
                 echo "</table>";
            }
            else {
              echo "0 results";
            }
            $conn->close();
         ?>

         <input type="hidden" name="id" value="<?php echo $id;?>"><br>
<!-- -->
         <table id="t01" align="center" width="776" border="0">
            <tr>
               <th width="477" scope="col">Edición de Registro</th>
            </tr>
         </table>
         <br>
<!-- -->
         <table id="t01" align="center" width="776" border="0">
            <tr>
               <th colspan="3"></th>
            </tr>
<!-- -->
            <tr>
               <td>Observaciones:</td>
               <td><input type="text" name="ws_observa" value="<?php echo $_SESSION['wsw_observa'];?>"></td>
            </tr>
<!-- -->
         </table>
         <br>
         <p align="center"><input type="submit" value="Guardar"></p>
      </form>

   </body>
   </html>

<?php else:
   echo "Sesion no valida.<br>";
?>

<?php endif ?>

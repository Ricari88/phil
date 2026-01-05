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
         $rpe=$_GET["rpe"];
      ?>

      <br>
      <h4 align="right"><a href="menu.php"> Regresar al Menú</a></h4>
      <h4 align="right"><a href='listpersonalnom.php'>Regresar a Lista de Personal</a></h4>

      <form action="updaterpe.php" method="POST">
         <?php
            $servername = "10.43.48.21";
            $username = "consic";
            $password = "C@p@.22";
            $dbname = "sirh";
            $rpe=$_GET["rpe"];

            // Crear conexion
            $conn = new mysqli($servername, $username, $password, $dbname);
            // Checar conexion
            if ($conn->connect_error) {
              die("Connection failed: " . $conn->connect_error);
            }

            $sql = "SELECT * FROM personal.tbl_personal_rgcp WHERE tf_rpe='" . $rpe . "';";
            $result = $conn->query($sql);

            if ($result->num_rows == 1) {
               echo '
                  <table id="t01" align="center">
                  <tr>
                     <!--<th>RPE</th>
                     <th>Nomina</th>
                     <th>Area</th>
                     <th>TpoCont</th>
                     <th>CveEmp</th>
                     <th>rtt</th>
                     <th>Turno</th>
                     <th>Secc</th>-->
                  </tr>';
               $row = $result->fetch_assoc();
               echo '
                  <tr>
                     <!--<td>' . $row["tf_rpe"]. '</td>
                     <td>' . $row["tf_nomina"]. '</td>
                     <td>' . $row["tf_area"] . '</td>
                     <td>' . $row["tf_tc"] . '</td>
                     <td>' . $row["tf_cve-emp"] . '</td>
                     <td>' . $row["tf_rtt"] . '</td>
                     <td>' . $row["tf_turno"] . '</td>
                     <td>' . $row["tf_secc"] . '</td>-->
                     </td>
                  </tr>';
                  $_SESSION["wsw_rpe"]=$rpe;
                  $_SESSION["wsw_nomina"]=$row["tf_nomina"];
                  $_SESSION["wsw_area"]=$row["tf_area"];
                  $_SESSION["wsw_tc"]=$row["tf_tc"];
                  $_SESSION["wsw_cve_emp"]=$row["tf_cve_emp"];
                  $_SESSION["wsw_rtt"]=$row["tf_rtt"];
                  $_SESSION["wsw_turno"]=$row["tf_turno"];
                  $_SESSION["wsw_secc"]=$row["tf_secc"];
                 echo "</table>";
            }
            else {
              echo "0 results";
            }
            $conn->close();
         ?>

         <input type="hidden" name="ws_rpe" value="<?php echo $_SESSION['wsw_rpe'];?>"><br>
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
               <td width="173" rowspan="10">
                  <div align="center">RPE:
                     <p align="center"><b><?php echo $_SESSION['wsw_rpe'];?></b></p>
                     <a href="deleterpe.php?rpe=<?php echo $_SESSION['wsw_rpe'];?>">Borrar RPE</a>
<!--                     <form action="deleterpe.php" method="post"> -->
<!--                        <p>  -->
<!--                           <input type="text" name="newrpe" size="10" minlenght="5" maxlenght="5" placeholder="Nuevo RPE">  -->
<!--                        </p>  -->
<!--                         <input type="submit" value="Integra Checadas"> -->
<!--                     </form> -->
                  </div>
               </td>
            </tr>
            <tr>
               <td width="159">Nuevo RPE:</td>
               <td width="426"><input type="text" name="newrpe" value="Solo si no Existe"></td>
            </tr>
            <tr>
               <td width="159">Nomina:</td>
               <td width="426"><input type="text" name="ws_nomina" value="<?php echo $_SESSION['wsw_nomina'];?>"></td>
            </tr>
<!-- -->
            <tr>
               <td>Area:</td>
               <td><input type="text" name="ws_area" value="<?php echo $_SESSION['wsw_area'];?>"></td>
            </tr>
<!-- -->
            <tr>
               <td>TpoCont:</td>
               <td><input type="text" name="ws_tc" value="<?php echo $_SESSION['wsw_tc'];?>"></td>
            </tr>
<!-- -->
            <tr>
               <td>CveEmp:</td>
               <td><input type="text" name="ws_cve_emp" value="<?php echo $_SESSION['wsw_cve_emp'];?>"></td>
            </tr>
<!-- -->
            <tr>
               <td>rtt:</td>
               <td><input type="text" name="ws_rtt" value="<?php echo $_SESSION['wsw_rtt'];?>"></td>
            </tr>
<!-- -->
            <tr>
               <td>Turno:</td>
               <td><input type="text" name="ws_turno" value="<?php echo $_SESSION['wsw_turno'];?>"></td>
            </tr>
<!-- -->
            <tr>
               <td>Secc:</td>
               <td><input type="text" name="ws_secc" value="<?php echo $_SESSION['wsw_secc'];?>"></td>
            </tr>
<!-- -->
         </table>
         <br>
         <p align="center"><input type="submit" value="Guardar o Dar de Alta otro RPE"></p>
      </form>

   </body>
   </html>

<?php else:
   echo "Sesion no valida.<br>";
?>

<?php endif ?>

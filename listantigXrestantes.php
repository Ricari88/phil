<?php
   session_start();
   require 'include/database.php';
   $sirh = new ConnDB();
   $desp=@$_GET["desp"];
?>
<!DOCTYPE html>

<html lang="en">
<head>

   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=">
   <title>
      lstprsnlXtiemporemanted
   </title>
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <link rel="stylesheet" type="text/css" href="css/listpersonal.css">

</head>

<!-- <body oncontextmenu="return false"> -->
<body>

   <div class="heading">
      <h1 aling="center">
         Lista del personal y su tiempo remanente para derecho a jubilación
      </h1>
   </div>

   <?php
      //$subred=@$_GET["VariableX"];
      //echo @$variablex;
   ?>

   <h4 align="left">
      <a href="menu.php"> Back</a>
   </h4>

   <?php
      $result = $sirh->get_listxantiq($desp);

      if ($result->num_rows > 0) {
         echo '
            <div class="outter-wrapper">
               <div class="tlabe-wrapper">
                  <table border="1">
                     <thead>
                        <tr>
                           <th>RPE</th>
                           <th>Nombre</th>
                           <th>ApPat</th>
                           <th>ApMat</th>
                           <th>FchNac</th>
                           <th>fig</th>
                           <th>MesN</th>
                           <th>Día</th>
                           <th>EdadY</th>
                           <th>EdadM</th>
                           <th>FchIng</th>
                           <th>FchAntig</th>
                           <th>AntigY</th>
                           <th>AntigM</th>
                           <th>TMenos</th>
                           <th>Años</th>
                           <th>Meses</th>
                        </tr>
                     </thead>
         ';
         while($row = $result->fetch_assoc()) {
            echo '
               <tbody>
                  <tr>
                     <td>' . $row["tf_rpe"] . '</td>
                     <td>' . $row["tf_Nom"] . '</td>
                     <td>' . $row["tf_ApPat"] . '</td>
                     <td>' . $row["tf_ApMat"] . '</td>
                     <td>' . $row["FchNac"] . '</td>
                     <td>' . $row["tf_zs"] . '</td>
                     <td>' . $row["MonthN"] . '</td>
                     <td>' . $row["Day"] . '</td>
                     <td>' . $row["tf_AgeY"] . '</td>
                     <td>' . $row["tf_AgeM"] . '</td>
                     <td>' . $row["FchIng"] . '</td>
                     <td>' . $row["FchAntig"] . '</td>
                     <td>' . $row["tf_AntiqY"] . '</td>
                     <td>' . $row["tf_AntiqM"] . '</td>
                     <td>' . $row["tf_Depart"] . '</td>
                     <td>' . $row["tf_DepartY"] . '</td>
                     <td>' . $row["tf_DepartM"] . '</td>
                  </tr>
               </tbody>
            ';
         }
         echo "</table>";
      }
      else {
         echo "0 results";
      }

   ?>  

</body>
</html>

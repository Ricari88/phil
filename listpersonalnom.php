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
         Lista Plantilla de Personal 
      </h1>
   </div>

   <?php
      //$subred=@$_post["VariableX"];
      //echo @$variablex;
   ?>

   <h4 align="left">
      <a href="menu.php"> Back</a>
   </h4>

   <?php
      $result = $sirh->get_my_listpersonalnom($desp);

      if ($result->num_rows > 0) {
         echo '
            <div class="outter-wrapper">
               <div class="tlabe-wrapper">
                  <table border="1">
                     <thead>
                        <tr>
                           <th>RPE</th>
                           <th>Nombre</th>
                           <th>Nomina</th>
                           <th>Area</th>
                           <th>TpoCont</th>
                           <th>CveEmp</th>
                           <th>rtt</th>
                           <th>Turno</th>
                           <th>Secc</th>
                        </tr>
                     </thead>
         ';
         while($row = $result->fetch_assoc()) {
            echo '
               <tbody>
                  <tr>
                     <td><a href="edrpe.php?rpe=' . $row['tf_rpe'] . '">' . $row['tf_rpe'] . '</a</td>
                     <td>' . $row["tf_Nombrec"] . '</td>
                     <td>' . $row["tf_nomina"] . '</td>
                     <td>' . $row["tf_area"] . '</td>
                     <td>' . $row["tf_tc"] . '</td>
                     <td>' . $row["tf_cve_emp"] . '</td>
                     <td>' . $row["tf_rtt"] . '</td>
                     <td>' . $row["tf_turno"] . '</td>
                     <td>' . $row["tf_secc"] . '</td>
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

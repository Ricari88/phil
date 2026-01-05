<?php
   session_start();
//   require 'include/database.php';
   include 'include/database.php';
   $sirh = new ConnDB();
   $desp=$_GET["desp"];
   $ws_dayofweek = array("<u><b><i>DOMINGO</i></b></u>", "lunes", "martes", "miércoles", "jueves", "viernes", "<u><b><i>SÁBADO</i></b></u>");
//   echo "<br>";
//   echo "(". $desp . ")";
//   echo "<br>";
//   echo "(". $_GET["desp"] . ")";
//   echo "<br>";

?>
<!DOCTYPE html>

<html lang="en">
<head>

   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=">
   <title>
      listchecks
   </title>
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <link rel="stylesheet" type="text/css" href="css/listpersonal.css">

</head>

<!-- <body oncontextmenu="return false"> -->
<body>

   <div class="heading">
      <h1 aling="center">
         Listaxxxxxx Relación de Checada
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
      $desp = 'a';
      $result = $sirh->get_trans_checks($desp);
      //////$result = $sirh->get_trans_checks();

      if ($result->num_rows > 0) {
         echo '
            <div class="outter-wrapper">
               <div class="tlabe-wrapper">
                  <table border="1">
                     <thead>
                        <tr>
                           <th>RPEx</th>
                           <th>CveEmp</th>
                           <th>Nombre</th>
                           <th>Fecha</th>
                           <th>Hora</th>
                           <th>Día</th>
                           <th>Observe</th>
                           <th>Origen</th>
                           <th>Area</th>
                           <th>Turno</th>
                           <th>TpoCont</th>
                           <th>Secc</th>
                           <th>rtt</th>
                           <th>ID</th>
                        </tr>
                     </thead>
         ';
         while($row = $result->fetch_assoc()) {
            $ws_dia =  $ws_dayofweek[date('w', strtotime($row["fecha"]))];
            echo '
               <tbody>
                  <tr>
                     <td>' . $row["rpe"] . '</td>
                     <td>' . $row["tf_cve_emp"] . '</td>
                     <td>' . $row["tf_Nombrec"] . '</td>
                     <td>' . $row["fecha"] . '</td>
                     <td>' . $row["hora"] . '</td>
                     <td>' . $ws_dia . '</td>
                     <td>' . $row["observa"] . '</td>
                     <td>' . $row["turno"] . '</td>
                     <td>' . $row["tf_area"] . '</td>
                     <td>' . $row["tf_turno"] . '</td>
                     <td>' . $row["tf_tc"] . '</td>
                     <td>' . $row["tf_secc"] . '</td>
                     <td>' . $row["tf_rtt"] . '</td>
                     <td>' . $row["ndx"] . '</td>
<!--                 <td><a href="edchk.php?idchk=' . $row['ndx'] . '">' . $row['ndx'] . '</a</td>  -->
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

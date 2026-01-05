<?php
   session_start();
//   require 'include/database.php';
   include 'include/database.php';
   $sirh = new ConnDB();
   $desp=@$_POST["desp"];
   $fchdsd=@$_POST["fchdsd"];
   $fchhst=@$_POST["fchhst"];
   $ws_dayofweek = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");

   $ws_currdesde = new DateTime($fchdsd);
   $ws_currhasta = new DateTime($fchhst);
   $ws_convdesde = $ws_currdesde->sub(new DateInterval('P1D'));
   $ws_convhasta = $ws_currhasta->add(new DateInterval('P1D'));
   $ws_desde = $ws_convdesde->format('Y-m-d');
   $ws_hasta = $ws_convhasta->format('Y-m-d');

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
         Lista el archivo registro de checada de personal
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
//      $result = $sirh->get_registro($desp, $fchdsd, $ws_desde);
      $result = $sirh->get_registro($desp, $ws_desde, $ws_hasta);

      if ($result->num_rows > 0) {
         echo '
            <div class="outter-wrapper">
               <div class="tlabe-wrapper">
                  <table border="1">
                     <thead>
                        <tr>
                           <th>RPE</th>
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
            $ws_t =  $ws_dayofweek[date('w', strtotime($row["fecha"]))];
            if (($ws_t == "sábado") or ($ws_t == "domingo")) {
               $ws_dia = "<u><b><i>" . strtoupper($ws_t) . "</i></b></u>";
            }
            else {
               $ws_dia = $ws_t;
            }

            echo '
               <tbody>
                  <tr>
                     <td>' . $row["rpe"] . '</td>
                     <td>' . $row["tf_Nombrec"] . '</td>
                     <td>' . $row["fecha"] . '</td>
                     <td>' . $row["hora"] . '</td>
                     <td>' . $ws_dia . '</td>
                     <td>' . $row["observa"] . '</td>
                     <td>' . $row["origen"] . '</td>
                     <td>' . $row["tf_area"] . '</td>
                     <td>' . $row["tf_turno"] . '</td>
                     <td>' . $row["tf_tc"] . '</td>
                     <td>' . $row["tf_secc"] . '</td>
                     <td>' . $row["tf_rtt"] . '</td>
                     <td>' . $row["id"] . '</td>
                  </tr>
               </tbody>
            ';
         }
         @$_GET["fchdsd"];
         @$_GET["fchhst"];
         $_SESSION['fchdsd'] = $fchdsd;
         $_SESSION['fchhst'] = $fchhst;
      }
      else {
         echo "0 results";
      //   $fecha=@$_GET["fchdsd"];
      //   $fecha=@$_GET["fchhst"];
      }

   ?>

</body>
</html>

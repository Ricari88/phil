<?php
   session_start();
   require 'include/database.php';
   $ws_sirh = new ConnDB();
//   $ws_rpe=$_POST["rpe"];
   $ws_rpe=@$_GET["rpe"];
   $ws_catorcena = $_SESSION['trns_catorcena'];
   $ws_dayofweek = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");

?>

<html lang="en">
<head>

   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=">
   <title>
      Personal
   </title>
   <link rel="stylesheet" type="text/css" href="css/listpersonal.css">

</head>

<!-- ---------------------- BODY ------------------ -->
<body>
   <div class="contenedorx" />
      <div class="fijo_derecha">

      <?php
         $ws_sirh->get_catorcena($ws_catorcena);
         $ws_result = $ws_sirh->get_name($ws_rpe);
         $ws_row = $ws_result->fetch_assoc();
         $ws_desde = $_SESSION['trns_desde'];
         $ws_hasta = $_SESSION['trns_hasta'];
         $ws_currdesde = new DateTime($ws_desde);
         $ws_currhasta = new DateTime($ws_hasta);
         $ws_convdesde = $ws_currdesde->sub(new DateInterval('P1D'));
         $ws_convhasta = $ws_currhasta->add(new DateInterval('P1D'));
         $ws_desde1less = $ws_convdesde->format('Y-m-d');
         $ws_hasta1plus = $ws_convhasta->format('Y-m-d');
//            $this->ws_desde = date($this->my_desde, strtotime("-1 days"));
//            $this->ws_hasta = date($this->my_hasta, strtotime("+1 days"));
         $ws_catorcena = $_SESSION['trns_catorcena'];
         echo '<h4 align="left"><a href="listpersonal.php">Back</a></h4>';
         echo "<br>";
         echo 'RPE:&#x00A0;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $ws_rpe;
         echo "<br>";
         echo 'Nombre:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $ws_row["nombre"];
         echo "<br>";
         echo 'Catorcena:&nbsp;&nbsp;&nbsp;&nbsp;' . $ws_catorcena;
         echo "<br>";
         echo 'Desde:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $ws_desde;
         echo "<br>";
         echo 'Hasta:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $ws_hasta;
         echo "<br>";
//         echo "(get_set_checks)";
//         echo "<br>";
         $ws_sirh->get_set_checks($ws_rpe, $ws_desde1less, $ws_hasta1plus);
//         echo "(set_check_table)";
//         echo "<br>";
         $ws_sirh->set_check_table($ws_rpe, $ws_desde1less, $ws_hasta1plus);
//         echo "(set_registro)";
//         echo "<br>";
         $ws_result = $ws_sirh->set_registro($ws_rpe, $ws_desde1less, $ws_hasta1plus);
//         echo "(set_incidencia)";
//         echo "<br>";
         $ws_result = $ws_sirh->set_incidencia($ws_rpe, $ws_desde1less, $ws_hasta1plus);
//         echo "<br>   " . $ws_result->num_rows  . "<br>";
         echo '
            <div class="contenedory" />
               <table id="t01" align="center">
                  <thead class="headpersonal">
                     <tr>
                        <th>dia</th>
                        <th>fecha</th>
                        <th>hora</th>
                        <th>observa</th>
                        <th>turno</th>
                        <th>cl_incid</th>
                        <th>dscr_incid</th>
                        <th>id</th>
                     </tr>
                  </thead>
         ';
//         for ($i = 0; $i <= 29; $i++) {
         $i = 0;
         do {
            echo '
               <tbody>
                  <tr>
                     <td>' . $ws_sirh->get_dia($i) . '</td>
                     <td>' . $ws_sirh->get_fecha($i) . '</td>
                     <td>' . $ws_sirh->get_hora($i) . '</td>
                     <td>' . $ws_sirh->get_observa($i) . '</td>
                     <td>' . $ws_sirh->get_turno($i) . '</td>
                     <td>' . $ws_sirh->get_clave($i) . '</td>
                     <td>' . $ws_sirh->get_dscr($i) . '</td>
                     <td>' . $ws_sirh->get_id($i) . '</td>
                  </tr>
               </tbody>
            ';
            $i++;
         } while (
            ($ws_sirh->get_fecha($i) <> null)
         );
         echo "</table>";
         echo "</div>";
      ?>  
   </div>
</body>
</html>

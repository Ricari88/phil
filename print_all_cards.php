<?php
   require 'include/database.php';
   require 'include/printcards.php';
   //include "listpersonal.php";
   $ws_sirh = new ConnDB();
   //$ws_rpe=@$_GET["rpe"];
   //////$ws_rpe=@$_GET["rpe"];
   $ws_rpe  =  "9GR6N";
   //////$rpe=@$_GET["rpe"];
   $rpe="9GR6N";
   $personal = $_SESSION['personal'];
   $ws_catorcena = $_SESSION['trns_catorcena'];
   $ws_dayofweek = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
   $xx = count($personal);
   for ($yy=0;$yy<$xx;$yy++) {
      if ($rpe == $personal[$yy][0]) {
         break;
      }
   }
   if ($porn == "n")
      if (($yy+1)  == $xx)
         $rpe = $personal[$yy][0];
      else
         $rpe = $personal[$yy+1][0];
   else
      if ($porn == "p")
         if ($yy  <> 0)
            $rpe = $personal[$yy-1][0];
         else
            $rpe = $personal[$yy][0];
      else
         $rpe = $personal[$yy][0];
   $ws_rpe = $rpe;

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
   $ws_catorcena = $_SESSION['trns_catorcena'];

   echo "RPE:\t" .$ws_rpe;
   echo "\n";
   echo "Nombre:\t" .$ws_row["nombre"];
   echo "\n";
   echo "Catorcena:\t" .$ws_catorcena;
   echo "Desde:\t"  .$ws_desde;
   echo "Hasta:\t" .$ws_hasta;

   $ws_sirh->get_set_checks($ws_rpe, $ws_desde1less, $ws_hasta1plus);
   $ws_sirh->set_check_table($ws_rpe, $ws_desde1less, $ws_hasta1plus);
   $ws_result = $ws_sirh->set_registro($ws_rpe, $ws_desde1less, $ws_hasta1plus);
   $ws_sirh->ws_desde = $ws_desde;
   $ws_sirh->ws_hasta = $ws_hasta;
   //exit();
   $ws_result = $ws_sirh->set_incidencia($ws_rpe, $ws_desde, $ws_hasta);

                        //th>dia</th>
                        //th>fecha</th>
                        //th>hora</th>
                        //th>observa</th>
                        //th>origen</th>
                        //th>cl_incid</th>
                        //th>dscr_incid</th>
                        //th>id</th>
                  
//         for ($i = 0; $i <= 29; $i++) {
   //////$i = 0;
   //////do {
      //////echo '
         //////tbody>
            //////tr>
               //////td>' . $ws_sirh->get_dia($i) . '</td>
               //////td>' . $ws_sirh->get_fecha($i) . '</td>
               //////td>' . $ws_sirh->get_hora($i) . '</td>
               //////td>' . $ws_sirh->get_observa($i) . '</td>
               //////td>' . $ws_sirh->get_origen($i) . '</td>
               //////td>' . $ws_sirh->get_clave($i) . '</td>
               //////td>' . $ws_sirh->get_dscr($i) . '</td>
               //////td><a href="edobserva.php?id='. $ws_sirh->get_id($i) .'&rpe='. $rpe . '">'. $ws_sirh->get_id($i) . '</a</td>
            ////// /tr>
         ////// /tbody>
      //////';
      //////$i++;
   //////} while (
      //////($ws_sirh->get_fecha($i) <> null)
   //////);
   //////echo "/table>";
   //////echo "/div>";
?>  

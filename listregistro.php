<?php
   session_start();
   require 'include/database.php';
   $ws_rpe=@$_GET["rpe"];
   $ws_sirh = new ConnDB();
   if (isset($_GET['y'])) {
      header('Location: listregistro.php?porn=y');
   }
   $porn=@$_GET["porn"];
   //$rpe=@$_GET["rpe"];
   $personal = $_SESSION['personal'];    // obtener la lista de RPE 
   $ws_catorcena = $_SESSION['trns_catorcena'];
   $ws_dayofweek = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
   $ws_sirh->ws_catorcena = $ws_catorcena;
   $text_value = "";
   //echo "ws_rpe(" .$ws_rpe. ")";
   //echo "<br>";
   //echo "porn(" .$porn. ")";
   //echo "<br>";
   //echo "personal(" .$personal. ")";
   //echo "<br>";
   //echo "ws_catorcena(" .$ws_catorcena. ")";
   //echo "<br>";

   //==============================================================
   //==============================================================
   //$ws_result = $ws_sirh->get_personal("a");
   //$i = 0;
   //$ws_sirh->personal = array();
   //while($ws_row = $ws_result->fetch_assoc()) {
      //$ws_sirh->personal[$i][0] = $ws_row["rpe"];
      //$ws_sirh->personal[$i][1] = $ws_row["nombre"];
      //$ws_sirh->personal[$i][2] = $ws_row["turno"];
      //$i++;
   //}
   //$ws_rpe="9AC9H";
   //////$ws_rpe="9AC9B";
   //////$rpe="9AC9B";
   //$porn = "p";
   //$personal = array();
   //$personal = $ws_sirh->personal;
   //$ws_catorcena = "2506";
   //==============================================================
   //==============================================================
   $ws_sirh->personal = $personal;
   $hwmany_rpe = count($personal);

   //.  --------------------   controlar en avance y retoceso de RPE   --------------

   for ($i=0;$i<$hwmany_rpe;$i++) {
      if ($ws_rpe == $personal[$i][0]) {
         break;
      }
   }

   if ($porn == "n")
      if (($i+1)  == 0)
         $ws_rpe = $personal[$i][0];
      else
         $ws_rpe = $personal[$i+1][0];
   else
      if ($porn == "p")
         if ($i  <> 0)
            $ws_rpe = $personal[$i-1][0];
         else
            $ws_rpe = $personal[$i][0];
      else
         $ws_rpe = $personal[$i][0];
   
   //$ws_rpe = $rpe;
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
   <style>
      h5
        text-align: center;
   </style>
</head>

<!-- ---------------------- BODY----------------- -->
<body>
   <div class="contenedorx" />
      <div class="fijo_derecha">

      <?php
         $ws_res = $ws_sirh->get_catorcena($ws_catorcena);
         $ws_row = $ws_res->fetch_assoc();
         $ws_catorcena = $ws_row['cat_cve'];
         $ws_desde = $ws_row['cat_ini'];
         $ws_hasta = $ws_row['cat_ter'];
         $ws_currdesde = new DateTime($ws_desde);
         $ws_currhasta = new DateTime($ws_hasta);
         $ws_convdesde = $ws_currdesde->sub(new DateInterval('P1D'));
         $ws_convhasta = $ws_currhasta->add(new DateInterval('P1D'));
         $ws_desde1less = $ws_convdesde->format('Y-m-d');
         $ws_hasta1plus = $ws_convhasta->format('Y-m-d');

         $ws_result = $ws_sirh->get_name($ws_rpe);
         $ws_row = $ws_result->fetch_assoc();
         $ws_nombre = $ws_row["nombre"];

         echo '
            <h4 align="left"><a method="GET" href="listpersonal.php?desp=' .$_SESSION['ss_$desp']. '">Back</a></h4>
            <br>
            <h4 align="center"><a method="GET" href="listregistro.php?porn=n&rpe='.$ws_rpe.'">Nxt</a></h4>
            <h4 align="center"><a method="GET" href="listregistro.php?porn=p&rpe='.$ws_rpe.'">Prv/</a></h4>
            <br>
            RPE:&#x0000A0;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $ws_rpe.'
            <br>
            Nombre:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' .$ws_nombre.'
            <br>
            Catorcena:&nbsp;&nbsp;&nbsp;&nbsp;' . $ws_catorcena.'
            <br>
            Desde:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $ws_desde.'
            <br>
            Hasta:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' . $ws_hasta.'
            <br>';

         // -----------------get_set_checks---(cuantos más de 2 checks)----------- //

         $ws_res = $ws_sirh->get_set_checks($ws_rpe, $ws_desde1less, $ws_hasta1plus);
         if ($ws_res->num_rows > 0) {
            $ws_sirh->over_checks = array();
            $ws_sirh->over_checks_cnt = 0;
            for ($i = 0; $i < $ws_res->num_rows; $i++) {

               $ws_row = $ws_res->fetch_assoc();

               $ws_sirh->over_checks[$i][0] = $ws_row["fecha"];
               $ws_sirh->over_checks[$i][1] = ($ws_row["hmchks"] - 2);
               $ws_sirh->over_checks_cnt += ($ws_row["hmchks"] - 2);
            }
         }
         else {
            $ws_sirh->over_checks[0][0] = null;
            $ws_sirh->over_checks[0][1] = null;
         }

         // ------------------   (over_checks_cnt) from listregistro calling (get_set_checks)  ------------
         $ws_hwmnycells = 29 + $ws_sirh->over_checks_cnt + 2;

         $ws_sirh->in_n_out[0][1] =  $ws_desde1less;
         $ws_sirh->in_n_out[1][1] =  $ws_desde1less;
         for ($x = 2; $x < $ws_hwmnycells; $x += 2) {
            for ($y = 0; $y < count($ws_sirh->over_checks); $y++) {
               if ($ws_sirh->in_n_out[$x-1][1] == $ws_sirh->over_checks[$y][0]) {
                  for ($z = 0; $z < $ws_sirh->over_checks[$y][1]; $z++) {
                     $ws_sirh->in_n_out[$x][1] = $ws_sirh->over_checks[$y][0];
                     $x++;
                  }
               }
               else {
               }
            }
            $ws_sirh->ws_currdesde = new DateTime($ws_sirh->in_n_out[$x-1][1]);
            $ws_sirh->ws_convdesde = $ws_sirh->ws_currdesde->add(new DateInterval('P1D'));
            $ws_sirh->ws_desde = $ws_sirh->ws_convdesde->format('Y-m-d');
            $ws_sirh->in_n_out[$x][1] = $ws_sirh->ws_desde;
            $ws_sirh->in_n_out[$x+1][1] = $ws_sirh->ws_desde;
         }
         $ws_sirh->in_n_out[$x+1][1] = $ws_hasta1plus;
         $ws_sirh->in_n_out[$x+2][1] = $ws_hasta1plus;
         $ws_sirh->in_n_out[$x+4][0] = "";
         $ws_sirh->in_n_out[$x+4][1] = "";

         // ------------   puts the names of days_of_week in each date ----------------
         for ($x = 0; $x <= $ws_hwmnycells; $x++) {
            $ws_sirh->in_n_out[$x][0] =  $ws_sirh->ws_dayofweek[date('w', strtotime($ws_sirh->in_n_out[$x][1]))];
         }

         // ------------   Distribuye las checadas ------------------------------------
         $ws_res = $ws_sirh->set_registro($ws_rpe, $ws_desde1less, $ws_hasta1plus);

         if ($ws_sirh->ws_res->num_rows > 0) {
            while ($ws_sirh->ws_row = $ws_sirh->ws_res->fetch_assoc()) {
               $i = 0;
               while($ws_sirh->in_n_out[$i][0] <> null) {    // --- dayoftheweek ---
                  if (strcmp($ws_sirh->ws_row["fecha"], $ws_sirh->in_n_out[$i][1]) == 0) {
                     if ($ws_sirh->in_n_out[$i][2] == null) {   //  --- hora ---
                        $ws_sirh->in_n_out[$i][2] = $ws_sirh->ws_row["hora"];
                        $ws_sirh->in_n_out[$i][3] = $ws_sirh->ws_row["observa"];
                        $ws_sirh->in_n_out[$i][4] = $ws_sirh->ws_row["turno"];
                        $ws_sirh->in_n_out[$i][7] = $ws_sirh->ws_row["ndx"];
                        break;
                     }
                  }
                  $i++;
               }
            }
         }

         // --------------------   Incidencias   -----------------------------------//
         $backdate = date_create($ws_desde);
         date_sub($backdate, date_interval_create_from_date_string("31 days"));
         $date31less = date_format($backdate, "Y-m_d");
         $ws_sirh->ws_desde = $ws_desde;
         $ws_sirh->ws_hasta = $ws_hasta;

         $ws_res = $ws_sirh->set_incidencia($ws_rpe, $date31less, $ws_hasta1plus);
         $no_incidencia = $ws_sirh->ws_res->num_rows;
         //--echo '--- incidencias registro ---';
         //--echo '<br>';
         //--echo '-no rows-(' .$ws_sirh->ws_res->num_rows. ')';
         //--echo '<br>';

         if ($no_incidencia > 0) {
            while ($ws_sirh->ws_row = $ws_sirh->ws_res->fetch_assoc()) {
               $dsd = $ws_sirh->ws_row["fe_ininc"];
               $hst = $ws_sirh->ws_row["fe_teinc"];
               $cl_incid = $ws_sirh->ws_row["cl_incid"];
               $refincid = $ws_sirh->ws_row["refincid"];
               $incidenc = $ws_sirh->ws_row["incidenc"];
               $ndays    = $ws_sirh->ws_row["hmdays"];
               $i = 0;
               while($ws_sirh->in_n_out[$i][0] <> null) {    // --- dayoftheweek ---
                  if (strcmp($dsd, $ws_sirh->in_n_out[$i][1]) == 0) {   // --- fecha ---
                     $ndaysX2 = $ndays*2;
                     for ($j=0; $j<($ndaysX2); $j++) {
                        if (($ws_sirh->in_n_out[$i][0] <> "xlunes") ||
                           ($ws_sirh->in_n_out[$i][0] <> "xmartes") ||
                            ($ws_sirh->in_n_out[$i][0] <> "xmiércoles") ||
                            ($ws_sirh->in_n_out[$i][0] <> "xjueves") ||
                            ($ws_sirh->in_n_out[$i][0] <> "xviernes")) {
                           //if ($ws_sirh->in_n_out[$i][1] == $dsd) {
                              $ws_sirh->in_n_out[$i][3] .= $refincid. " <b>||</b> " .$incidenc;
                              $ws_sirh->in_n_out[$i][4] = $ndays;
                              $ws_sirh->in_n_out[$i][5] = $cl_incid;
                              if ($cl_incid == "020" or $cl_incid == "021" or $cl_incid == "050")
                                 $ws_sirh->in_n_out[$i][6] = $refincid;
                              else
                                 $ws_sirh->in_n_out[$i][6] = $incidenc;
                           //}

                           //$currdsd = new DateTime($dsd);
                           //$convdsd = $currdsd->add(new DateInterval('P1D'));
                           //$dsd = $convdsd->format('Y-m-d');
                        }
                        else {
                           $ndaysX2+=1;
                        }
                        $i++;
                        if ($ws_sirh->in_n_out[$i][0] == null)    // --- dayoftheweek ---
                           break;
                     }
                     //break;
                  }
                  $i++;
               }
            }
         }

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

         //echo "( 1 )";
         //echo "<br>";
         //$fileout = "/Users/artxp/Sites/personal/" .$ws_rpe. ".txt";
         //$fileout = "/var/www/html/personal/" .$ws_rpe. ".txt";
         //$fileout = "/tmp/" .$ws_rpe. ".txt";
         $fileout = "/home/sirh/data/pdf/impresionc/pdf/tarjetas/" .$ws_rpe. ".txt";
         //echo "fileout(" .$fileout. ")";
         //echo "<br>";
         // --------------------------------------
         $fp = fopen($fileout, "w");
         if (!$fp) {
            echo '
            <br>
            Failed:&nbsp;&nbsp;&nbsp;&nbsp;
            <br>';
            die("failed open fileout\n");
         }
         // --------------------------------------

         //echo "( 2 )";
         //echo "<br>";
         $i = 0;
         do {
            echo '
               <tbody>
                  <tr style="height: 20px">
                     <td>' .$ws_sirh->get_dia($i). '</td>
                     <td>' .$ws_sirh->get_fecha($i). '</td>
                     <td>' .$ws_sirh->get_hora($i). '</td>
                     <td>' .$ws_sirh->get_observa($i). '</td>
                     <td>' .$ws_sirh->get_turno($i). '</td>
                     <td>' .$ws_sirh->get_clave($i). '</td>
                     <td>' .$ws_sirh->get_dscr($i). '</td>
                     <td><a href="edobserva.php?id=' .$ws_sirh->get_id($i). '&rpe='. $ws_rpe . '">'. $ws_sirh->get_id($i) . '</a</td>
                  </tr>
               </tbody>
            ';
            $ws_weekendday = $ws_sirh->get_dia($i);
            if (substr_count($ws_weekendday, 'SÁBADO') > 0)
               $ws_weekendday = 'SÁBADO';
            if (substr_count($ws_weekendday, 'DOMINGO') > 0)
               $ws_weekendday = 'DOMINGO';

            if ($i == 0) {
               $ws_sirh->ws_rpe = $ws_rpe;
               $text_value = '';
               $text_value .= $ws_rpe. ";"
                           .$ws_nombre. ";"
                           .$ws_catorcena. ";"
                           .$ws_desde. ";"
                           .$ws_hasta. ";"
                           ."hello, world". ";"
                           ."hello, world". ";"
                           ."hello, world". "\n"
               ;
               // --------------------------------------
               //echo "( 3 )";
               //echo "<br>";
               //echo "text_value(" .$text_value. ")";
               //echo "<br>";
               fwrite($fp, $text_value);
               //echo "( 4 )";
               //echo "<br>";
               $text_value = '';
            }

            $text_value = $ws_weekendday. ";"
                           .$ws_sirh->get_fecha($i). ";"
                           .$ws_sirh->get_hora($i). ";"
                           .$ws_sirh->get_observa($i). ";"
                           .$ws_sirh->get_turno($i). ";"
                           .$ws_sirh->get_clave($i).  ";"
                           .$ws_sirh->get_dscr($i). ";"
                           .$ws_sirh->get_id($i). "\n"
            ;
         fwrite($fp, $text_value);
         //--echo "text_value(" .$text_value. ")";
         //--echo "<br>";
            $i++;
         } while (
            ($ws_sirh->get_fecha($i) <> null)
         );
         //echo "( 5 )";
         //echo "<br>";
         fclose($fp);

         // --------------------------------------
         //if ($fp) {
            //fclose($fp);
            //echo "( 6 )";
            //echo "<br>";
            //$this->fileout = "/Users/artxp/Sites/pers0nal/rpe.txt";
            //$txt = "mv /Users/artxp/Sites/pers0nal/rpe.txt /Users/artxp/Sites/pers0nal/" .$this->ws_rpe. ".txt";
            //$this->fileout = "/Users/artxp/Sites/pers0nal/" .$this->ws_rpe. ".txt";
            //shell_exec('mv  /Users/artxp/Sites/pers0nal/rpe.txt /home/sirh/data/tmp/tbl_'.$tname. '.txt');
            //shell_exec($txt);
            //$txt = "php /Users/artxp/Sites/pers0nal/php_pdf_fpdf.php " .$this->ws_rpe. ".txt >  /Users/artxp/Sites/pers0nal/" .$this->ws_rpe. ".pdf";
            //$txt = "php /var/www/html/personal/php_pdf_fpdf.php " .$ws_rpe. " >  /var/www/html/personal/" .$ws_rpe. ".pdf";
            $txt = "php /var/www/html/personal/php_pdf_fpdf.php " .$ws_rpe. " 1 >  /home/sirh/data/pdf/impresionc/pdf/tarjetas/" .$ws_rpe. ".pdf";
            //echo "( 7 )";
            //echo "<br>";
            //echo "text(" .$txt. ")";
            //echo "<br>";
            shell_exec($txt);
            //echo "( 8 )";
            //echo "<br>";
         //}
         //echo "( 9 )";
         //echo "<br>";
         // --------------------------------------

         $ws_weekendday = '';
         echo "</table>";
         echo "</div>";
      ?>  
   </div>
</body>
</html>

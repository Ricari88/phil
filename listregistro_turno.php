<?php
   //echo "-------------------------------------------";
   //echo "<br>";
   session_start();
   //echo "-------1-----------------------------------";
   //echo "<br>";
   require 'include/database.php';
   //echo "-------2-----------------------------------";
   //echo "<br>";
   //$ws_rpe=@$_GET["rpe"];
   //$ws_desp=@$_GET["desp"];
   //$ws_rpe=$argv[1];
   //$ws_cnt=$argv[2];
   $ws_sirh = new ConnDB();
   //echo "-------3-----------------------------------";
   //echo "<br>";
   //////if (isset($_GET['y'])) {
   //////   header('Location: listregistro.php?porn=y');
   //////}
   //$porn=@$_GET["porn"];
   //$rpe=@$_GET["rpe"];
   $ws_sirh->personal = array();
   $ws_sirh->personal = $_SESSION['personal'];    // obtener la lista de RPE 
   //print_r($personal);
   //echo "-------4-----------------------------------";
   //echo "<br>";
   $ws_catorcena = $_SESSION['trns_catorcena'];
   //echo "-------5-----------------------------------";
   //echo "<br>";
   //echo "-- catorcena --(" .$ws_catorcena. ")";
   //echo "<br>";
   $ws_dayofweek = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
   //echo "-------6-----------------------------------";
   //echo "<br>";
   //echo "<br>";
   //$ws_sirh->ws_catorcena = $ws_catorcena;
   //////echo "-- catorcena --(" .$ws_catorcena. ")";
   //////echo "<br>";
   $text_value = "";
// =================================================
   //print_r($ws_sirh->personal);
   //echo "------------------------------------------------";
   //echo "<br>";
   //echo "------------------------------------------------";
   //echo "<br>";
   //echo "------------------------------------------------";
   //echo "<br>";
   $ws_hwmany = count($ws_sirh->personal);
   //echo "111-(" .count($ws_sirh->personal). ")-";
   //echo "<br>";
   //////for ($ii = 0; $ii < $ws_hwmany; $ii++) {
      //////echo "(" .$ii .")";
      //////echo "(" .$ws_sirh->personal[$ii][0]. ")";
      //////echo "(" .$ws_sirh->personal[$ii][1]. ")";
      //////echo "(" .$ws_sirh->personal[$ii][2]. ")";
      //////echo "<br>";
   //////}

   //==============================================================
   //==============================================================
   //$ws_sirh->personal = $personal;
   //echo "-------7-----------------------------------";
   //echo "<br>";
   //$hwmany_rpe = count($personal);
   //echo "-------8-----------------------------------";
   //echo "<br>";

   //.  --------------------   controlar en avance y retoceso de RPE   --------------

//   for ($i=0;$i<$hwmany_rpe;$i++) {
//      if ($ws_rpe == $personal[$i][0]) {
//         break;
//      }
//   }
   //echo "-------9-----------------------------------";
   //echo "<br>";
   

// ---------------------- BODY-----------------
   //print_r($personal);
   //echo "-------99-----------------------------------";
   //echo "<br>";
   //for ($nn = 0; $sirh->personal[$nn][0] <> NULL; $nn++) {
   for ($nn = 0; $nn < $ws_hwmany; $nn++) {
      //echo "-------10-----------------------------------";
      //echo "<br>";
      $ws_rpe = $ws_sirh->personal[$nn][0];
      $ws_cnt = $nn+1;
      //echo "-- rpe --(" .$ws_rpe. ")";
      //echo "<br>";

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

//exit();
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
         echo '--- incidencias registro turno ---';
         echo '<br>';
         echo '-no rows-(' .$ws_sirh->ws_res->num_rows. ')';
         echo '<br>';

      $ws_res = $ws_sirh->set_incidencia($ws_rpe, $date31less, $ws_hasta1plus);
      $no_incidencia = $ws_sirh->ws_res->num_rows;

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
                           //$ws_sirh->in_n_out[$i][3] .= $refincid. " <b>||</b> " .$incidenc;
                           $ws_sirh->in_n_out[$i][3] .= $refincid;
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

      $fileout = "/home/sirh/data/pdf/impresionc/pdf/tarjetas/" .$ws_rpe. ".txt";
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

         echo "rpe(" .$ws_rpe. ")";
         echo "<br>";
      $i = 0;
      do {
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
            fwrite($fp, $text_value);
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
      //if ($ws_rpe == "9ACH2") {
         echo "text_value(" .$text_value. ")";
         echo "<br>";
      //}
         $i++;
      } while (
         ($ws_sirh->get_fecha($i) <> null)
      );
      fclose($fp);

      // --------------------------------------
         //$txt = "php /var/www/html/personal/php_pdf_fpdf.php " .$ws_rpe. " 1 >  /home/sirh/data/pdf/impresionc/pdf/tarjetas/" .$ws_rpe. ".pdf";
         $txt = "php /var/www/html/personal/php_pdf_fpdf.php " .$ws_rpe. " " .$ws_cnt. " >  /home/sirh/data/pdf/impresionc/pdf/tarjetas/" .$ws_rpe. ".pdf";
         //$txt = "php /var/www/html/personal/php_pdf_fpdf.php " ."9ACBV". " 1 >  /home/sirh/data/pdf/impresionc/pdf/tarjetas/" ."9ACBV". ".pdf";
         shell_exec($txt);
//exit();
      // --------------------------------------

      $ws_weekendday = '';
      //echo "</table>";
      //echo "</div>";
   }
         //$txt = "rm /home/sirh/data/pdf/impresionc/pdf/tarjetas/*.txt";
         //shell_exec($txt);
?>  

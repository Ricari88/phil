<?php
   session_start();
   require 'include/database.php';
   $ws_sirh = new ConnDB();
   echo "( 1 ) \n";
   echo "<br>";
   printf ("( 1 ) \n");
   echo "<br>";
   //$ws_catorcena = $_SESSION['trns_catorcena'];
   $ws_dayofweek = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
   //$ws_sirh->ws_catorcena = $ws_catorcena;
   $text_value = "";
   $ws_personal = $_SESSION['personal'];
   $ws_catorcena = $_SESSION['trns_catorcena'];
   //$ws_catorcena = "2512";;
   //for ($i=0; $i < count($_SESSION['personal']); $i++) {
   for ($i=0; $i < count($ws_personal); $i++) {
      //echo "personal (" .$_SESSION['personal[$i][0]']. ")\n";
      echo "personal (" .$ws_personal[$i][0]. ")\n";
      echo "<br>";
      $ws_rpe = $ws_personal[$i][0];
      $ws_pageno = $i + 1;
      //$txt = "php /var/www/html/personal/php_pdf_fpdf.php " .$ws_rpe. " " .$ws_pageno." >  /home/sirh/data/pdf/impresionc/pdf/tarjetas/" .$ws_rpe. ".pdf";
      $txt = "php /var/www/html/personal/printregistro.php " .$ws_rpe. " " .$ws_pageno. " " .$ws_catorcena. " >  /home/sirh/data/pdf/impresionc/pdf/tarjetas/" .$ws_rpe. ".pdf&";
      echo "txt(" .$txt . ")"; 
      echo "<br>";
      exec($txt);
   }
   echo "catorcena(" .$_SESSION['trns_catorcena']. ")"; 
   echo "<br>";
   exit();

   //srpe="9AC9H";
   //$personal = array();
   //$ws_catorcena = "2506";
   //==============================================================
   //==============================================================
   echo "argc (" .$argc. ")\n";
   echo "argv[1] (" .$argv[1]. ")\n";
   echo "argv[2] (" .$argv[2]. ")\n";
   echo "argv[3] (" .$argv[3]. ")\n";

   if ($argc == 4) {
      $ws_rpe = $argv[1];
      $ws_pageno = $argv[2];
      $ws_catorcena = $argv[3];
   }
   else {
      echo '(-------   Non Parameter   -------)';
      exit();
   }

   //$ws_sirh->personal = $personal;
   //$hwmany_rpe = count($personal);

   //.  --------------------   controlar en avance y retoceso de RPE   --------------

   //for ($i=0;$i<$hwmany_rpe;$i++) {
      //if ($ws_rpe == $personal[$i][0]) {
         //break;
      //}
   //}

   // ($porn == "n")
      // (($i+1)  == 0)
         //s_rpe = $personal[$i][0];
      //se
         //s_rpe = $personal[$i+1][0];
   //se
      // ($porn == "p")
         // ($i  <> 0)
            //s_rpe = $personal[$i-1][0];
         //se
            //s_rpe = $personal[$i][0];
      //se
         //s_rpe = $personal[$i][0];
   
   //$ws_rpe = $rpe;

// - ---------------------- BODY----------------- -->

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

   echo "ws_rpe(".$ws_rpe.")\n";
   echo "ws_nombre(".$ws_nombre.")\n";
   echo "ws_catorcena(".$ws_catorcena.")\n";
   echo "ws_desde(".$ws_desde.")\n";
   echo "ws_hasta(".$ws_hasta.")\n";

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
                  $ws_sirh->in_n_out[$i][4] = $ws_sirh->ws_row["origen"];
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
      echo "( Failed )\n";
      die("failed open fileout\n");
   }
   // --------------------------------------

   //echo "( 2 )";
   //echo "<br>";
   $i = 0;
   do {
      echo"|" .$ws_sirh->get_dia($i). "";
      echo"|" .$ws_sirh->get_fecha($i). "";
      echo"|" .$ws_sirh->get_hora($i). "";
      echo"|" .$ws_sirh->get_observa($i). "";
      echo"|" .$ws_sirh->get_origen($i). "";
      echo"|" .$ws_sirh->get_clave($i). "";
      echo"|" .$ws_sirh->get_dscr($i). "";
      echo "|" .$ws_sirh->get_id($i). "\n";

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
                     .$ws_sirh->get_origen($i). ";"
                     .$ws_sirh->get_clave($i).  ";"
                     .$ws_sirh->get_dscr($i). ";"
                     .$ws_sirh->get_id($i). "\n"
      ;
   fwrite($fp, $text_value);
   //echo "text_value(" .$text_value. ")";
   //echo "<br>";
      $i++;
   } while (
      ($ws_sirh->get_fecha($i) <> null)
   );
   //echo "( 5 )";
   //echo "<br>";
   fclose($fp);

      echo "( 20 )\n";
   $fileout = "/home/sirh/data/pdf/impresionc/pdf/tarjetas/printregistro";
   //echo "fileout(" .$fileout. ")";
   //echo "<br>";
   // --------------------------------------
   $fp = fopen($fileout, "w");
      echo "( 21 )\n";
   if (!$fp) {
      echo "( Failed create printregistro)\n";
      die("failed open write fileout\n");
   }
      echo "( 22 )\n";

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
      $txt = "php /var/www/html/personal/php_pdf_fpdf.php " .$ws_rpe. " " .$ws_pageno." >  /home/sirh/data/pdf/impresionc/pdf/tarjetas/" .$ws_rpe. ".pdf";
      //$txt = "/usr/bin/php /var/www/html/personal/php_pdf_fpdf.php " .$ws_rpe. " " .$ws_pageno;
      fwrite($fp, $txt);
      fclose($fp);
      //$txt = "/usr/local/sbin/printregistro";
      echo "( 7 )\n";
      echo "text(" .$txt. ")\n";
      //shell_exec($txt);
      exec("chown apache:apache /home/sirh/data/pdf/impresionc/pdf/tarjetas/printregistro");
      exec("chmod 755 /home/sirh/data/pdf/impresionc/pdf/tarjetas/printregistro");
      exec("sh /home/sirh/data/pdf/impresionc/pdf/tarjetas/printregistro");
      echo "( 8 )\n";
   //}
   //echo "( 9 )";
   // --------------------------------------

   $ws_weekendday = '';
?>  

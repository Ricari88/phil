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

   //==============================================================
   //==============================================================
   $ws_sirh->personal = $personal;
   $hwmany_rpe = count($personal);

   //  -----------------------------------------------------------------------------

   //print_r($personal);
   for ($x = 0; $ws_sirh->personal[$x][0] <> NULL; $x++) {
      echo '(' .$ws_sirh->personal[$x][0]. ')---(' .$personal[$x][2]. ')';
      echo '<br>';
      //$txt = "php /var/www/html/personal/php_pdf_fpdf.php " .$ws_sirh->personal[$x][0]. " " .$x. " >  /home/sirh/data/pdf/impresionc/pdf/tarjetas/" .$ws_sirh->personal[$x][0]. ".pdf";
      $txt = "php /var/www/html/personal/listregistro_turno.php " .$ws_sirh->personal[$x][0]. " " .$x;
      echo '(' .$txt. ')';
      echo '<br>';
      shell_exec($txt);
      sleep(12);
   }
   //exit();
   //$_SESSION['personal'] = $ws_sirh->personal;

?>  

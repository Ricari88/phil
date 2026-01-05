<?php
/* ------------------------------------------------------------ */
   require 'include/database.php';
   //$sirh = new ConnDB();
   $file = "xxx";
   if ($_POST) {
         echo "post\n";
         $fnamel=strlen($_POST['fname']);
         //echo "<br>";
         $fname=$_POST['fname'];
         echo "<br>";
         echo 'Integra Checadores a Registro  en Temporal';
         echo "<br>";
         echo "File name (" .$fname. ")";
         $shell='/usr/local/sbin/chk.sh  /home/sirh/data/checadas/' .$fname;
         shell_exec($shell);
         echo "<br>";
         echo "1st shell (" .$shell. ")";
         echo "<br>";
         echo 'Actualiza DayOfThe Week y Origen o Sección en Temporal';
         echo "<br>";
         $shell='/usr/local/sbin/call_upd_registro_tmp_dat.sh';
         shell_exec($shell);
         echo "2nd shell (" .$shell. ")";
         echo "<br>";
         echo 'Store Track Data in Temporal';
         $shell='php /var/www/html/personal/upd_tracks_in_registro_tmp.php ' .substr($fname, -18, 14);
         shell_exec($shell);
         //$result = $sirh->call_upd_tbl_registro_tmp_dat();
         echo "<br>";
         echo "3rd shell (" .$shell. ")";
         echo "<br>";
         echo 'Find Bad Checks in Temporal';
         //sleep(30);
         $shell='php /var/www/html/personal/find_badchecks.php';
         shell_exec($shell);
         echo "<br>";
         echo "4th shell (" .$shell. ")";
         echo "<br>";
         //$ws_sql = "CALL  personal.upd_tbl_registro_tmp_dat();";

         //echo "<br>";
         //echo 'a update registro tmp';
         //echo "<br>";
         //$ws_res = $this->ws_conn->query($ws_sql);
         ////$ws_res = mysqli_query($this->ws_conn. $ws_sql);
         //echo "<br>";
         //echo 'b update registro tmp';
         //echo "<br>";
         //=================================================
   }
   else {
      echo "No post\n";
   }

   //shell_exec($shell);
/*
   $connection = ssh2_connect('10.43.48.21', 22);
   if (ssh2_auth_password($connection, 'root', '@inf0t3l@')) {
      echo "(" . "ok" . ")";
      echo "<br>";
      ssh2_exec($connection, '/usr/local/sbin/chk.sh  /home/sirh/data/checadas.txt');
      ssh2_exec($connection, '/usr/local/sbin/chk.sh  ' . $file);
      echo "<br>";
   }
   else {
      echo "(" . "Nook" . ")";
       die('Authentication Failed...');
   }
*/
?>
<html>
<body oncontextmenu="return false">
   <h4 align="left"><a href="menu.php"> Regresar al Menu</a> </h4>
</body>
</html>

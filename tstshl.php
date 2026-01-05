<?php
//   echo phpinfo();
//   exit;
   $my_host	    = '10.43.48.21';
   $my_dbname   = 'sirh';
   $my_user	    = 'consic';
   $my_password = 'C@p@.22';
   $my_conn = '';

   $ws_sql = '';
   $ws_conn = '';
   $ws_res = '';
   $ws_row = '';

   $Nothing = "";
// -------------------------
                            
   if ($Nothing === false)
      echo 'false\n';
   else
      echo 'non false\n';

   exit();

   echo "00------------------------\n";
   echo "---(" .$my_host. ")---\n";
   // // echo "---(" .$my_user. ")---\n";
   echo "---(" .$my_password. ")--\n>";
   echo "---(" .$my_dbname. ")---\n";
   // ----------------------------------------------------------------------------
   if (!function_exists('mysqli_init') && !extension_loaded('mysqli')) {
      echo "We dont\'t have mysqli!!!\n";
   }
   else {
      echo "Phew we have it!\n";
   }
   // ----------------------------------------------------------------------------
   // ================================================
   // Crear conexion
   $ws_sql = "SELECT * FROM personal.registro;";
   $my_conn = new mysqli($my_host, $my_user, $my_password, $my_dbname);
   echo "01------------------------\n";
   // Checar conexion
   if ($my_conn->connect_error) {
      die("Connection failed: " . $my_conn->connect_error);
   }
   echo "02------------------------\n";
   $ws_res = $my_conn->query($ws_sql);
   echo "03------------------------\n";
   $ws_row = $ws_res->fetch_assoc();
   echo "---(" .$ws_row["rpe"]. "---" .$ws_row["fecha"]. "---" .$ws_row["hora"]. ")---\n";
   echo "04------------------------\n";
   // ================================================

?>

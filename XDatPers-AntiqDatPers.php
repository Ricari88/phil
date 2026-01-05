<?php

include 'include/database.php';

$ws_sirh = new ConnDB();

$ws_res = $ws_sirh->get_ListBasicDataPers();
//$ws_row = $ws_res->fetch_assoc();

while($ws_row = $ws_res->fetch_assoc()) {
   if ($ws_result->num_rows > 0) {
      printf("(%s)(%s)(%s)(%s)(%s)\n", $ws_row["rpe"],
                                       $ws_row["nom"],
                                       $ws_row["appat"],
                                       $ws_row["apmat"],
                                       $ws_row["sexo"]);
   }
   else {
      printf("No Records\n");
   }
}
// ------------------CLEAN MYSQL TABLE---------------------------
//   $date_dsd = $Trans->cln_MySQLTable($current_tbl);

?>

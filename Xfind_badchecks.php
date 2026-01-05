<?php

require 'include/database.php';

$sirh = new ConnDB();

$ws_res = $sirh->get_registro_for_oddchecks();
if ($ws_res->num_rows > 0) {
   // while($ws_row = $sirh->ws_res->fetch_assoc()) {
   $ws_row = $sirh->ws_res->fetch_assoc();
   $ws_rpe     = "";
   $ws_fecha   = "";
   $ws_hora    = "";
   $ws_horadec = 0.0;
   $ws_origen  = "";
   $ws_id      = 0;
   $ok        = "";
   do {
      if ($ws_id  <> 0) {
         if ($ws_rpe == $ws_row["rpe"]) {
            $ws_currdesde = new DateTime($ws_fecha);
            $ws_convhasta = $ws_currdesde->add(new DateInterval('P1D'));
            $ws_hasta = $ws_convhasta->format('Y-m-d');
            if (($ws_fecha == $ws_row["fecha"]) or ($ws_hasta == $ws_row["fecha"])) {
               if ($ws_horadec <> $ws_row["horadec"]) {
                  if ($ws_horadec < $ws_row["horadec"]) {
                     $ws_tiempo = (($ws_row["horadec"]) - $ws_horadec);
                     if (($ws_tiempo < 9.10) and
                        ($ws_tiempo > 7.92)) {
                       // $ws_origen = "- ok 8 hrs ". round(strval($ws_tiempo), 4);
                        $ws_origen = "";
                        $sirh->upd_registro($ws_origen, $ws_id);
                        $sirh->upd_registro($ws_origen, $ws_row["id"]);
                        $ws_row["id"] = 0;
                        $ok = "y";
                     }
                     else {
                        $ws_origen = ">nook 2nd check " . round(strval($ws_tiempo), 4);
                        $sirh->upd_registro($ws_origen, $ws_id);
                        $ws_origen = "";
                        $ok = "y";
                     }
                  }
                  else {
                     $ws_tiempo = (($ws_row["horadec"]) + (24 - $ws_horadec));
                     if ($ws_tiempo < 9) {
                        $ws_origen = "";
                        $sirh->upd_registro($ws_origen, $ws_id);
                        $ws_row["id"] = 0;
                        $ok = "y";
                     }
                     else {
                        $ws_origen = "%nook " . round(strval($ws_tiempo), 4);
                        $sirh->upd_registro($ws_origen, $ws_id);
                        $ws_origen = "";
                        $ws_row["id"] = 0;
                        $ok = "y";
                     }
                  }
               }
               else {
                  $ws_origen = "nook doble chk???";
                  $sirh->upd_registro($ws_origen, $ws_row["id"]);
                  $ws_origen = "";
                  $ok = "y";
               }
            }
            else {
               $ws_origen = "<nook 2do check";
               $sirh->upd_registro($ws_origen, $ws_id);
               $ws_origen = "";
               $ok = "y";
            }
         }
         else {
            $ws_origen = "nook 2do check";
            $sirh->upd_registro($ws_origen, $ws_id);
            $ws_origen = "";
            $ok = "y";
         }
      }
      else {
         $ok = "y";
      }

      if ($ws_id == 0) {
        printf("%d|%d|%s|%s|%s|%f|%s|\n", $ws_id, $ws_row["id"], $ws_row["rpe"], $ws_row["fecha"], $ws_row["hora"], $ws_row["horadec"], $ws_origen);
      }
      else {
         printf("%d|%s|%s|%s|%f|%s|\n", $ws_id, $ws_rpe, $ws_fecha, $ws_hora, $ws_horadec, $ws_origen);
         printf("%d|%s|%s|%s|%f|%s|\n", $ws_row["id"], $ws_row["rpe"], $ws_row["fecha"], $ws_row["hora"], $ws_row["horadec"], $ws_origen);
      }

      $ws_id     = $ws_row["id"];
      $ws_rpe     = $ws_row["rpe"];
      $ws_fecha   = $ws_row["fecha"];
      $ws_hora    = $ws_row["hora"];
      $ws_horadec = $ws_row["horadec"];
      $ws_origen  = $ws_row["origen"];

      if ($ok <> "y") {
         continue;
      }
      $ok = "n";


   } while (
      ($ws_row = $sirh->ws_res->fetch_assoc())
   );

}
else {
   printf("No Records\n");
}
?>

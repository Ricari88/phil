<?php

// -------------------------------------------------------------- //
// ---------------------- main ---------- ----------------------- //
// ---------------------- DATA ---------- ----------------------- //

require 'include/database.php';

class MyClass {

   public $turnoEntrada = 0;
   public $turnoSalida = 0;

}
$sirh = new ConnDB();
$clss = new MyClass();

$ws_row = "";
$rpe = array();
$turno_in = 0;
$turno_out = 0;
$ws_res = 0;

//////$ws_res = $sirh->get_group_rpe_registro();
//////while($ws_row = $ws_res->fetch_assoc()) {
   //////$rpe[$ws_row['rpe']] = $ws_row['rpe'];
//////}

//////reset($rpe);
//////reset($sirh->checks);

//////$j    = 0;
//////$eof  = "n";

$hour = date("H")-8;
$track = date("Ynd"). "-" .$hour.date("i");

// -------------------------------------------------------------- //
// ---------------------- main ---------- ----------------------- //
// ---------------------program---------------------------------- //

//////$sirh->update_record($track);
   if (strpos($argv[1], ' ') !== false) {
      $argw = explode(" ", $argv[1]);
      $argv = $argw;
   }

$track = $argv[1];
echo "(" .$track. ")";
$ws_res = $sirh->update_record_on_tracks($track);

exit();
/*
foreach($rpe as $ws_rpe) {
   $ws_res = $sirh->get_registro_for_badchecks($ws_rpe);

   $sirh->checks = array();
   reset($sirh->checks);
   $i = 0;
   $sirh->cl_trony = 0;
   while ($ws_row = $sirh->ws_res->fetch_assoc()) {
      $sirh->checks[$i][0] = $ws_row["fecha"];
      $sirh->checks[$i][1] = $ws_row["horadec"];
      $sirh->checks[$i][2] = $ws_row["ndx"];
      ///$sirh->checks[$i][3] = $ws_row["tf_condition"];
      $sirh->checks[$i][3] = NULL;
      $i++;
   }
   reset($sirh->checks);

   $sirh->block = array();
   $cnt = count($sirh->checks)-2;

   $entradasSinSalida = verificarRegistros($sirh->checks);
   foreach ($entradasSinSalida as $indice => $record) {
      $sirh->update_record($record);
   }
   $a = NULL;

//   exit();

}
// ------------------------------------------------------------------------//
// -----------------------------  update_record -----------------------//
// ------------------------------------------------------------------------//
   function update_record($track) {
      $texto = "Entrada sin salida";
      $ws_sql = "UPDATE
                     personal.registro_tmp
                  SET
                     personal.registro_tmp.observa = '$track[3]';

      $this->ws_sql = $ws_sql;
      $this->ws_res = $this->ws_conn->query($this->ws_sql);
      if ($this->ws_conn->connect_error) {
         die("MySQL UPDATE _registro_tmp: " . $this->conn->connect_error) . "<br><br>";
      }
      else {
         return $this->ws_res;
      }
   }
*/

?>

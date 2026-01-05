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
$ws_rpe = "";
$rpe = array();
$turno_in = 0;
$turno_out = 0;

$ws_res = $sirh->get_group_rpe_registro_full();
while($ws_row = $ws_res->fetch_assoc()) {
   $rpe[$ws_row['rpe']] = $ws_row['rpe'];
}

reset($rpe);
reset($sirh->checks);

$j    = 0;
$eof  = "n";

// -------------------------------------------------------------- //
// ---------------------- main ---------- ----------------------- //
// ---------------------program---------------------------------- //

foreach($rpe as $ws_rpe) {
   $ws_res = $sirh->get_registro_for_oddchecks_full($ws_rpe);

   $sirh->checks = array();
   reset($sirh->checks);
   $i = 0;
   $sirh->cl_trony = 0;
   while ($ws_row = $sirh->ws_res->fetch_assoc()) {
      $sirh->checks[$i][0] = $ws_row["fecha"];
      $sirh->checks[$i][1] = $ws_row["horadec"];
      $sirh->checks[$i][2] = $ws_row["ndx"];
      ///$sirh->checks[$i][3] = $ws_row["tf_condition"];
      //////$sirh->checks[$i][3] = NULL;
      $sirh->checks[$i][3] = 0;
      $i++;
   }
   reset($sirh->checks);

   $sirh->block = array();
   $cnt = count($sirh->checks)-2;

   $entradasSinSalida = verificarRegistros($sirh->checks);
   foreach ($entradasSinSalida as $indice => $record) {
      $sirh->update_record_full($record);
   }
   $a = NULL;

//   exit();

}
// -------------------------------------------------------------- //
// ---------------------- verify_records ----------------------- //
// -------------------------------------------------------------- //
function verificarRegistros($registros) {
    // Definir los turnos
   $msg = NULL;
   $turnos = [
     ['inicio' => 06.83, 'fin' => 15.25],
     ['inicio' => 14.83, 'fin' => 23.25],
     ['inicio' => 22.83, 'fin' => 07.25]
   ];
   $chkbfore = [
     ['inicio' => 06.83, 'fin' => 15.00],
     ['inicio' => 14.83, 'fin' => 23.00],
     ['inicio' => 22.83, 'fin' => 07.00]
   ];

    // Inicializar un array para almacenar las entradas sin salida
   $entradasSinSalida = [];

   // Recorrer los registros
   for ($i = 0; $i < count($registros); $i += 2) {
      $entrada = $registros[$i];
      $salida = $registros[$i + 1] ?? null;

      // Verificar si hay una salida correspondiente
      if ($salida === null) {
         $msg = "No registra salida";
         $entrada[3] = $msg;
         $entradasSinSalida[] = $entrada;
         continue;
      }

      // Obtener la hora de entrada y salida
      $horaEntrada = $entrada;
      $horaSalida =  $salida;

      // Verificar si la entrada y salida están en el mismo turno o en turnos continuos
      // -----------------------------------------------------------------
      $msg = check_shift($horaEntrada, $horaSalida, $turnos);
      // -----------------------------------------------------------------

      // Devolver las entradas sin salida correspondiente
      if ($msg != NULL) {
         $entrada[3] .= $msg;
         $entradasSinSalida[] = $entrada;
         $i--;
      }
   }

   return $entradasSinSalida;
}
// -------------------------------------------------------------- //
// ----------------------   check_shift   ---------------------- //
// -------------------------------------------------------------- //
function check_shift($hora_in, $hora_out, $turnos) {
   // Manejar el caso del turno nocturno que cruza la medianoche

   $chkafter = [
     ['inicio' => 07.00, 'fin' => 15.00],
     ['inicio' => 15.00, 'fin' => 23.00],
     ['inicio' => 23.00, 'fin' => 07.00]
   ];
   $currdesde = 0;
   $currhasta = 0;

   $msg = NULL;
   $fch_dsd = $hora_in[0];
   $fch_hst = $hora_out[0];
   $hr_dsd_dec = $hora_in[1];
   $hr_hst_dec = $hora_out[1];
   $hr_dsd_int = floor($hora_in[1]);
   $hr_hst_int = floor($hora_out[1]);

   $currdesde_org = new DateTime($fch_dsd);
   $currdesde_add = new DateTime($fch_dsd);
   $currhasta = new DateTime($fch_hst);
   $convhasta = $currdesde_add->add(new DateInterval('P1D'));
   $fch_hasta = $convhasta->format('Y-m-d');
   $diff_dsd_hst = date_diff($currdesde_org, $currdesde_add);
   $days = $diff_dsd_hst->days;

   $time_in = floor($hora_in[1]);
   $time_out = floor($hora_out[1]);

   // -------------------------------   in   ----------------------------------
   /////$horario_d_turno = $hr_dsd_int == 22 ? 15 : $hr_dsd_int + 9;

   $horario_dsd =  (floor($turnos[0]['inicio']));
   if (($horario_dsd == $hr_dsd_int) && ($fch_dsd == $fch_hst) && (($hr_dsd_int + 8) == $hr_hst_int)) {
      //echo "Hora: " .$hora_in[1]. " dentro del Turno 0 ----\n";
      $turno_in = 0;
   }
   else {
      $horario_dsd =  (floor($turnos[1]['inicio']));
      if (($horario_dsd == $hr_dsd_int) && ($fch_dsd == $fch_hst) && (($hr_dsd_int + 8) == $hr_hst_int)) {
         //echo "Hora: " .$hora_in[1]. " dentro del Turno 1 ----\n";
         $turno_in = 1;
      }
      else {
         $horario_dsd =  (floor($turnos[2]['inicio']));
         if (($horario_dsd == $hr_dsd_int) && ($fch_dsd != $fch_hst) && ($hr_hst_int == 6) && ($days == 1)) {
            //echo "Hora: " .$hora_in[1]. " dentro del Turno 2 ----\n";
            $turno_in = 2;
         }
         else {
            $turno_in = 91;
            $msg  .= "/Entrada incorrecta";
            return $msg;
         }
      }
   }

   // -------------------------------   out   ----------------------------------
   ////$horario_d_turno = $time_out == 6 ? 22 : $hr_hst_int - 8;

   $horario_hst = (floor($turnos[0]['fin']));
   if (($horario_hst == ($hr_hst_int + 1)) && ($fch_dsd == $fch_hst) && (($hr_dsd_int + 8) == $hr_hst_int)) {
      //echo "Hora: " .$hora_out[1]. " dentro del Turno 0 ----\n";
      $turno_out = 0;
   }
   else {
      $horario_hst = (floor($turnos[1]['fin']));
      if (($horario_hst == ($hr_hst_int + 1)) && ($fch_dsd == $fch_hst) && (($hr_dsd_int + 8) == $hr_hst_int)) {
         //echo "Hora: " .$hora_out[1]. " dentro del Turno 1 ----\n";
         $turno_out = 1;
      }
      else {
         $horario_hst = (floor($turnos[2]['fin']));
         if (($horario_hst == ($hr_hst_int + 1)) && ($fch_dsd != $fch_hst) && ($hr_hst_int == 6) && ($days == 1)) {
            //echo "Hora: " .$hora_out[1]. " dentro del Turno 2 ----\n";
            $turno_out = 2;
         }
         else {
            $turno_out = 92;
            //echo "Hora: " .$hora_out[1]. " dentro del Turno 92 ----\n";
            $msg .= "/Salida incorrecta";
            return $msg;
         }
      }
   }

   $a = NULL;

//   exit();

   $chk_in = $turnos[$turno_in]['inicio'];
   $chk_out = $turnos[$turno_out]['fin'];

   if ($turno_in == $turno_out) {
      $msg = check_at_time($chk_in, $chk_out, $chkafter, $turno_in);
      if ($msg == NULL) {
         return NULL;
      }
      else {
         return $msg;
      }
   }
   else {
      //return (($turno_in * 10) + $turno_out + 900);
      return "/Entrada sin salida";
   }
}
// -------------------------------------------------------------- //
// ----------------------   check_at_time   --------------------- //
// -------------------------------------------------------------- //
function check_at_time($hora_in, $hora_out, $turnos, $turno) {

   $msg = NULL;
   $horario_dsd = $turnos[$turno]['inicio'];
   $horario_hst = $turnos[$turno]['fin'];

   if ($hora_in > $horario_dsd) {
      //echo $hora_in. "/Checó tarde";
      $msg = "Checó tarden";
   }

   if ($hora_out < $horario_hst) {
      //echo $hora_out. "/Checó temprano";
      $msg .= "/Checó temprano";
   }

   return NULL;
}

?>

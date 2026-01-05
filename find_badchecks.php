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

$argv[1] = 6;
if (strpos($argv[1], ' ') !== false) {
   $argw = explode(" ", $argv[1]);
   $argv = $argw;
}
$turno = $argv[1];

$ws_res = $sirh->get_group_rpe_registro($turno);
while($ws_row = $ws_res->fetch_assoc()) {
   $rpe[$ws_row['rpe']] = $ws_row['rpe'];
}

reset($rpe);
reset($sirh->checks);

$j    = 0;
$eof  = "n";

$turno73_in   = ['in_b' => 6.75, 'in_a' => 6.0];
$turno73_out = ['out-b' => 14.91, 'out_a' => 15.25];
$turno84_in   = ['in_b' => 7.75, 'in_a' => 8.0];
$turno84_out = ['out-b' => 15.91, 'out_a' => 15.25];
];

// -------------------------------------------------------------- //
// ---------------------- main ---------- ----------------------- //
// ---------------------program---------------------------------- //

foreach($rpe as $ws_rpe) {
   $ws_res = $sirh->get_registro_for_badchecks($ws_rpe);

   $sirh->checks = array();
   reset($sirh->checks);
   $i = 0;
   while ($ws_row = $sirh->ws_res->fetch_assoc()) {
      $sirh->checks[$i][0] = $ws_row["rpe"];
      $sirh->checks[$i][1] = $ws_row["fecha"];
      $sirh->checks[$i][2] = $ws_row["hora"];
      $sirh->checks[$i][3] = $ws_row["hora_s"];
      $sirh->checks[$i][4] = $ws_row["turno"];
      $sirh->checks[$i][5] = $ws_row["horadec"];
      $sirh->checks[$i][6] = $ws_row["dotw"];
      $sirh->checks[$i][7] = $ws_row["observa"];
      $sirh->checks[$i][8] = $ws_row["ndx"];
      ///$sirh->checks[$i][3] = $ws_row["tf_condition"];
      $i++;
   }
   reset($sirh->checks);

   //$sirh->block = array();
   //$cnt = count($sirh->checks)-2;

   $entradasSinSalida = verificarRegistros($sirh->checks, $$ws_row["horadec"]);
   foreach ($entradasSinSalida as $indice => $record) {
      $sirh->update_record($record);
   }
   $a = NULL;

   exit();

}
// -------------------------------------------------------------- //
// ---------------------- verify_records xxxx ------------------ //
// -------------------------------------------------------------- //
function verificarRegistros($registros, $turno) {
    // Definir los turnos
   $msg = NULL;
   if (($turno == 6) || ($turno == 1)) { 
      $turnos = ['inicio' => 06.83, 'fin' => 15.25];
   } else {
      $turnos = ['inicio' => 07.83, 'fin' => 16.25];
   }
   $chkbfore = [
     ['inicio' => 06.83, 'fin' => 15.00],
     ['inicio' => 07.83, 'fin' => 16.00]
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
      echo "Hora: " .$hora_in[1]. " dentro del Turno 0 ----\n";
      $turno_in = 0;
   }
   else {
      $horario_dsd =  (floor($turnos[1]['inicio']));
      if (($horario_dsd == $hr_dsd_int) && ($fch_dsd == $fch_hst) && (($hr_dsd_int + 8) == $hr_hst_int)) {
         echo "Hora: " .$hora_in[1]. " dentro del Turno 1 ----\n";
         $turno_in = 1;
      }
      else {
         $horario_dsd =  (floor($turnos[2]['inicio']));
         if (($horario_dsd == $hr_dsd_int) && ($fch_dsd != $fch_hst) && ($hr_hst_int == 6) && ($days == 1)) {
            echo "Hora: " .$hora_in[1]. " dentro del Turno 2 ----\n";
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
      echo "Hora: " .$hora_out[1]. " dentro del Turno 0 ----\n";
      $turno_out = 0;
   }
   else {
      $horario_hst = (floor($turnos[1]['fin']));
      if (($horario_hst == ($hr_hst_int + 1)) && ($fch_dsd == $fch_hst) && (($hr_dsd_int + 8) == $hr_hst_int)) {
         echo "Hora: " .$hora_out[1]. " dentro del Turno 1 ----\n";
         $turno_out = 1;
      }
      else {
         $horario_hst = (floor($turnos[2]['fin']));
         if (($horario_hst == ($hr_hst_int + 1)) && ($fch_dsd != $fch_hst) && ($hr_hst_int == 6) && ($days == 1)) {
            echo "Hora: " .$hora_out[1]. " dentro del Turno 2 ----\n";
            $turno_out = 2;
         }
         else {
            $turno_out = 92;
            echo "Hora: " .$hora_out[1]. " dentro del Turno 92 ----\n";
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
      echo $hora_in. "/Checó tarde";
      $msg = "Checó tarden";
   }

   if ($hora_out < $horario_hst) {
      echo $hora_out. "/Checó temprano";
      $msg .= "/Checó temprano";
   }

   return NULL;
}

// -------------------------------------------------------------- //
// ---------------------- From FoxPro Code ----------------------- //
// -------------------------------------------------------------- //

$today = date('Y-m-d');

//$sql = "SELECT * FROM Tarjetas";
//$stmt = $pdo->query($sql);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $observa = $row['Observa1'] ?? '';
    $fecha   = $row['Fecha'];

    // Day of week: 0=Sunday, 6=Saturday
    $dow = date('w', strtotime($fecha));

    // ===== RPE1 =====

    // RT (Retardo Entrada)
    if ($dow != 0 && $dow != 6 &&
        !empty($row['Entra1'])) {

        $h = (int) substr($row['Entra1'], 0, 2);
        $m = (int) substr($row['Entra1'], 3, 2);

        if ($h > 7 || ($h == 7 && $m > 10)) {

            $lnHor = $h - 7;
            $lnMin = $m;

            $observa = sprintf(
                "RT. %02d:%02d-",
                $lnHor,
                $lnMin
            );
        }
    }
 (int) substr($row['Sale1'], 3, 2);

        if ($h > 15 || ($h == 15 && $m > 10)) {

            $lnHor = $h - 15;
            $lnMin = $m - 1;

            if ($lnMin < 0) {
                $lnMin = 59;
                $lnHor--;
            }

            $observa = trim($observa) .
                sprintf("TE. %02d:%02d", $lnHor, $lnMin);
        }
}

    // UPDATE
//////    $upd = $pdo->prepare(
//////        "UPDATE Tarjetas SET Observa1 = :obs WHERE id = :id"
//////    );
//////    $upd->execute([
//////        ':obs' => $observa,
//////        ':id'  => $row['id']
//////    ]);
//////}

// -------------------------------------------------------------- //
// -------------------------------------------------------------- //
// -------------------------------------------------------------- //
?>

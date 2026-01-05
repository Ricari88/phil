<?php

function verificarRegistros($registros) {
   // Definir los turnos
   $turnos = [
/*
      ['inicio' => '07:00', 'fin' => '15:00'],
      ['inicio' => '15:00', 'fin' => '23:00'],
      ['inicio' => '23:00', 'fin' => '07:00']
*/
      ['inicio' => '06:50', 'fin' => '15:50'],
      ['inicio' => '14:50', 'fin' => '23:50'],
      ['inicio' => '22:50', 'fin' => '07:50']
   ];

   // Inicializar un array para almacenar las entradas sin salida
   $entradasSinSalida = [];

   // Recorrer los registros
   for ($i = 0; $i < count($registros); $i += 2) {
      $entrada = $registros[$i];
      $salida = $registros[$i + 1] ?? null;

      // Verificar si hay una salida correspondiente
      if ($salida === null) {
         $entradasSinSalida[] = $entrada;
         continue;
      }

      // Obtener la hora de entrada y salida
      //////$horaEntrada = date('H:i', strtotime($entrada));
      //////$horaSalida = date('H:i', strtotime($salida));

      // Verificar si la entrada y salida están en el mismo turno o en turnos continuos
      $turnoEntrada = obtenerTurno($horaEntrada, $turnos);
      $turnoSalida = obtenerTurno($horaSalida, $turnos);

      if ($turnoEntrada === false || $turnoSalida === false) {
         $entradasSinSalida[] = $entrada;
         continue;
      }

      // Verificar si la salida es válida (mismo turno o siguiente turno)
      if ($turnoSalida != $turnoEntrada && $turnoSalida != ($turnoEntrada + 1) % 3) {
         $entradasSinSalida[] = $entrada;
      }
   }

    // Devolver las entradas sin salida correspondiente
    return $entradasSinSalida;
}

function obtenerTurno($hora, $turnos) {
   foreach ($turnos as $indice => $turno) {
      if ($hora >= $turno['inicio'] && $hora <= $turno['fin']) {
         return $indice;
      }
   }
   for ($x=0; $x < 3; $x++) {
   }
   // Manejar el caso del turno nocturno que cruza la medianoche
   //////if ($hora >= '23:00' || $hora < '07:00') {
     //////return 2;
   //////}
   //////return false;
}

// Ejemplo de uso
$registros = [
    '2025-02-05 07:00', // Entrada
    '2025-02-05 15:00', // Salida
    '2025-02-05 15:00', // Entrada
    '2025-02-05 23:00', // Salida
    '2025-02-05 23:00', // Entrada
    '2025-02-06 07:00', // Salida
    '2025-02-06 07:00', // Entrada (sin salida)
];

$errores = verificarRegistros($registros);

if (empty($errores)) {
    echo "Todos los registros están correctos.";
} else {
    echo "Entradas sin salida correspondiente:\n";
    foreach ($errores as $error) {
        echo $error . "\n";
    }
}
?>

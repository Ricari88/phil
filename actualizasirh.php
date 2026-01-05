<?php
   session_start();
   require 'include/database.php';
   $sirh = new ConnDB();
   $desp=@$_GET["desp"];
?>
<!DOCTYPE html>

<html lang="en">
<head>

   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=">
   <title>
      lstprsnlXtiemporemanted
   </title>
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <link rel="stylesheet" type="text/css" href="css/listpersonal.css">

</head>

<!-- <body oncontextmenu="return false"> -->
<body>

   <div class="heading">
      <h1 aling="center">
         Actualiza Incidencias
      </h1>
   </div>

   <?php
      //$subred=@$_post["VariableX"];
      //echo @$variablex;
   ?>

   <h4 align="left">
      <a href="menu.php"> Back</a>
   </h4>
   <br>
   <br>
   <br>
   <br>
   <br>
   <h1 align="center">
      Tomará 10 minutos o menos para extraer e integrar las nueva incidencias
   </h1>

   <?php
      switch ($desp) {
         case "a":
            shell_exec('/usr/local/sbin/truncate_incides.sh');
            shell_exec('touch /home/sirh/data/tmp/ask_c_incide');
            shell_exec('touch /home/sirh/data/tmp/ask_incide');
            //shell_exec('/var/www/html/personal/bin/ask_incide');
            //exec('/var/www/html/personal/bin/ask_incide');
            //exec('touch /home/sirh/data/tmp/ask_incide');
         break;
         case "b":
            shell_exec('/usr/local/sbin/truncate_resanu.sh');
            shell_exec('touch /home/sirh/data/tmp/ask_resanu');
         break;
         case "c":
            shell_exec('/usr/local/sbin/truncate_parame.sh');
            shell_exec('touch /home/sirh/data/tmp/ask_parame');
         break;
      };

   /*
      $result = $sirh->get_incidencias($desp);

      if ($result->num_rows > 0) {
         echo '
            <div class="outter-wrapper">
               <div class="tlabe-wrapper">
                  <table border="1">
                     <thead>
                        <tr>
                           <th>RPE</th>
                           <th>numplaza</th>
                           <th>cl_incid</th>
                           <th>fe_ininc</th>
                           <th>fe_teinc</th>
                           <th>refincid</th>
                           <th>incidencia</th>
                           <th>hmdays</th>
                        </tr>
                     </thead>
         ';
         while($row = $result->fetch_assoc()) {
            echo '
               <tbody>
                  <tr>
                     <td>' . $row["rpe"] . '</td>
                     <td>' . $row["numplaza"] . '</td>
                     <td>' . $row["cl_incide"] . '</td>
                     <td>' . $row["fe_ininc"] . '</td>
                     <td>' . $row["fe_teinc"] . '</td>
                     <td>' . $row["refincid"] . '</td>
                     <td>' . $row["incidenc"] . '</td>
                     <td>' . $row["hmdays"] . '</td>
                  </tr>
               </tbody>
            ';
         }
         echo "</table>";
      }
      else {
         echo "0 results";
      }
    */

   ?>  

</body>
</html>

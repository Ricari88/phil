<?php
   session_start();
   require 'include/database.php';
   $sirh = new ConnDB();
?>

<html>
<head>

   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=">
   <title>
      Incidencias
   </title>
   <link rel="stylesheet" type="text/css" href="css/listpersonal.css">
<!--
   <style>
      table, th, td {
        border: 2px solid green;
        border-collapse: collapse;
      }
      th, td {
         padding: 10px;
      }
      table#t01 tr:nth-child(even) {
         background-color: #eee;
      }
      table#t01 tr:nth-child(odd) {
         background-color:#fff;
      }
      table#t01 th {
         background-color: black;
         color: white;
      }
   </style>
-->
</head>

<body>

   <h4 align="left">
      <a href="menu.php"> Back</a>
   </h4>

   <?php

      //echo "1(" .$sirh->ws_aniocale. ")(" .$sirh->ws_numperio. ")(" .$sirh->ws_nu_panio. ")\n";
      //$result = $sirh->get_parame();
      $result = $sirh->get_parame();
      if ($result->num_rows > 0) {
         echo '
            <table id="t01" align="center">
               <thead class="headpersonal">
                  <p><?= $rpe ?></p>
                  <tr>
                     <th>aniocale</th>
                     <th>numperio</th>
                     <th>nu_panio</th>
                     <th>dscperio</th>
                  </tr>
               </thead>
         ';
         $i = 1;
         while($row = $result->fetch_assoc()) {
            $i++;
            if ($i == 100)
               break;
            echo '
               <tbody>
                  <tr>
                     <td>' . $row["aniocale"] . '</td>
                     <td>' . $row["numperio"] . '</td>
                     <td>' . $row["nu_panio"] . '</td>
                     <td>' . $row["dscperio"] . '</td>
                  </tr>
               </tbody>
            ';
         }
         echo "</table>";
      }
      else {
         echo "0 results";
      }
   ?>  

</body>
</html>

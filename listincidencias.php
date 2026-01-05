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

      $result = $sirh->get_incidencias();
      if ($result->num_rows > 0) {
         echo '
            <table id="t01" align="center">
               <thead class="headpersonal">
                  <p><?= $rpe ?></p>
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
         $i = 1;
         while($row = $result->fetch_assoc()) {
            $i++;
            if ($i == 100)
               break;
            echo '
               <tbody>
                  <tr>
                     <td>' . $row["rpe"] . '</td>
                     <td>' . $row["numplaza"] . '</td>
                     <td>' . $row["cl_incid"] . '</td>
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
   ?>  

</body>
</html>

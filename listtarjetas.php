<?php
   session_start();
   require 'include/database.php';
   $sirh = new ConnDB();
?>

<html lang="en">
<head>

   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=">
   <title>
      Personal
   </title>
   <link rel="stylesheet" type="text/css" href="css/listpersonal.css">

<!--
<html>
<head>

   <title>
      Tarjetas
   </title>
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

<body oncontextmenu="return false">

   <h2 align="center">
      <?php $rpe=@$_GET["rpe"];
         echo "-----------<br>";
         echo $rpe . "<br>";
         echo "-----------<br>";
      ?>
   </h2>
   <h4 align="left">
      <a href="listpersonal.php"> Back</a>
   </h4>
      <?php
         $result = $sirh->get_my_tarjetas($rpe);
         if ($result->num_rows > 0) {
            echo '
               <table id="t01" align="center">
                  <thead class="headpersonal">
                     <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                     </tr>
                  </thead>
            ';
            while($row = $result->fetch_assoc()) {
               echo '
                  <tbody>
                     <tr>
                        <td>' . $row["fecha"] . '</td>
                        <td>' . $row["hora"] . '</td>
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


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

      $result = $sirh->get_estame();
      if ($result->num_rows > 0) {
         echo '
            <table id="t01" align="center">
               <thead class="headpersonal">
                  <p><?= $rpe ?></p>
                  <tr>
                     <th>RPE</th>
                     <th>NombreC</th>
                     <th>ApPat</th>
                     <th>ApMat</th>
                     <th>Nombre</th>
                     <th>RFC</th>
                     <th>CURP</th>
                     <th>IMSS</th>
                     <th>ECivil</th>
                     <th>Sexo</th>
                     <th>NDepend</th>
                     <th>CveEscol</th>
                     <th>CveIdioma</th>
                     <th>CveTpoContr</th>
                     <th>FchIngre</th>
                     <th>FchAntig</th>
                     <th>DiasNoComp</th>
                     <th>DiasPJub</th>
                     <th>CvePstoTit</th>
                     <th>DescrPstoTit</th>
                     <th>SalDiario</th>
                     <th>CompDesemp</th>
                     <th>TmpoExtConst</th>
                     <th>JorNoct</th>
                     <th>SalTot</th>
                     <th>CveJorParam</th>
                     <th>OpOtrasComp</th>
                     <th>CompSeIntegra</th>
                     <th>CveRamaAct</th>
                     <th>FchOcupPzaTit</th>
                     <th>AreaResp</th>
                     <th>CveSitLab</th>
                     <th>FchSitLab</th>
                     <th>FchJub</th>
                     <th>FchFid</th>
                     <th>CvePlzaTit</th>
                     <th>CveUbic</th>
                     <th>ObligaDeclPat</th>
                     <th>FchAltaPadron</th>
                     <th>FchActualReg</th>
                     <th>Mochila</th>
                  </tr>
               </thead>
         ';
         while($row = $result->fetch_assoc()) {
            echo '
               <tbody>
                  <tr>
                     <td>' .$row["RPE"]. '</td>
                     <td>' .$row["NombreC"]. '</td>
                     <td>' .$row["ApPat"]. '</td>
                     <td>' .$row["ApMat"]. '</td>
                     <td>' .$row["Nombre"]. '</td>
                     <td>' .$row["RFC"]. '</td>
                     <td>' .$row["CURP"]. '</td>
                     <td>' .$row["IMSS"]. '</td>
                     <td>' .$row["ECivil"]. '</td>
                     <td>' .$row["Sexo"]. '</td>
                     <td>' .$row["NDepend"]. '</td>
                     <td>' .$row["CveEscol"]. '</td>
                     <td>' .$row["CveIdioma"]. '</td>
                     <td>' .$row["CveTpoContr"]. '</td>
                     <td>' .$row["FchIngre"]. '</td>
                     <td>' .$row["FchAntig"]. '</td>
                     <td>' .$row["DiasNoComp"]. '</td>
                     <td>' .$row["DiasPJub"]. '</td>
                     <td>' .$row["CvePstoTit"]. '</td>
                     <td>' .$row["DescrPstoTit"]. '</td>
                     <td>' .$row["SalDiario"]. '</td>
                     <td>' .$row["CompDesemp"]. '</td>
                     <td>' .$row["TmpoExtConst"]. '</td>
                     <td>' .$row["JorNoct"]. '</td>
                     <td>' .$row["SalTot"]. '</td>
                     <td>' .$row["CveJorParam"]. '</td>
                     <td>' .$row["OpOtrasComp"]. '</td>
                     <td>' .$row["CompSeIntegra"]. '</td>
                     <td>' .$row["CveRamaAct"]. '</td>
                     <td>' .$row["FchOcupPzaTit"]. '</td>
                     <td>' .$row["AreaResp"]. '</td>
                     <td>' .$row["CveSitLab"]. '</td>
                     <td>' .$row["FchSitLab"]. '</td>
                     <td>' .$row["FchJub"]. '</td>
                     <td>' .$row["FchFid"]. '</td>
                     <td>' .$row["CvePlzaTit"]. '</td>
                     <td>' .$row["CveUbic"]. '</td>
                     <td>' .$row["ObligaDeclPat"]. '</td>
                     <td>' .$row["FchAltaPadron"]. '</td>
                     <td>' .$row["FchActualReg"]. '</td>
                     <td>' .$row["Mochila"]. '</td>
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

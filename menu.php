<?php
   session_start();
   require 'include/database.php';
   $sirh = new ConnDB();
   $fecha = date('Y-m-d');
//   $_SESSION['trns_catorcena'] = null;

//   echo 'XXXXX  '. $fecha . " XXXXX"; 
   //if (!empty($_post['sel_catorcena'])) {
         //$ws_catorcena=@$_post["sel_catorcena"];
//      echo '       '. $ws_catorcena . "   1- <br>";
      //}

//   if (!empty($_post['fecha'])) {
      //$fecha=@$_post["fecha"];
//   }

//   $_SESSION['fecha'] = $_post['fecha'];
//   $rpe = "";
//   if (!empty($_post['rpe'])) {
//      $rpe=$_post["resp"];
//   }
?>

<html>
   <head>
      <style>
      .mycontainer {
        display: flex;
      }
      .mycontainer > div {
        width:33%;
      }
      <meta http-equiv="content-type" content="text/html;charset=utf-8" />
      <title>
         Menu
      </title>
      <style>
         table, th, td {
            border: 2px solid green;
            border-collapse: collapse;
     <!--       float:top; -->
         }
         th, td {
            padding: 10px;
             font-size: 24px;
         }
         table#t01 tr:nth-child(even) {
            background-color: #eee;
         }
         table#t01 tr:nth-child(odd) {
            background-color:#fff;
         }
         table#t01 th {$_SESSION['trns_catorcena'] = $this->ws_row['cat_cve'];
            background-color: black;
            color: white;
            font-size: 25px;
         }
      </style>
   </head>

   <body>
<!--      <h2 align="center"> </h2> -->
      <h4 align="top"><a href="index.php"> Back</a> </h4>

      <table id="t01" align="center">
        <div style="background-color:#FFF4A3;">
         <tr>
            <th>
               Control de Personal
            </th>
         </tr>
<!-- ---------------------------- Desplegar Antiguedad ------------------------- -->
         <tr>
            <td align="center" method="post">
               <form action="listantigXrestantes.php">
<!--                   <h7 align="center"> Antiguedad del Personal </h5> -->
                  <select name="desp">
                     <option value="a">Por días p/derecho a jubilación</option>
                     <option value="b">Por cumpleaños</option>
                     <option value="c">Por antiguedad y edad</option>
                     <option value="d">Por edad y antiguedad</option>
                     <option value="e">Por nombre</option>
                     <option value="f">Por edad y nombre</option>
                  </select>
                  <input type="submit" value="Desplegar antiguedad">
               </form>
            </td>
         </tr>
<!-- vvvvvvvvvvvvvvvvvvvvvv Desplegar Personal Nomina vvvvvvvvvvvvvvvvvvv -->
         <tr>
            <td align="center" method="post">
               <form action="listpersonalnom.php">
                  <select name="desp">
                     <option value="a">Por RPE</option>
                     <option value="b">Por Nombre</option>
                     <option value="c">Por CveEmp</option>
                     <option value="d">Por Tpo Contrato y Nombre</option>
                     <option value="e">Por Turno y Nombre</option>
                     <option value="f">Por Sección y Nombre</option>
                     <option value="g">Por Area y Nombre</option>
                  </select>
                  <input type="submit" value="Desplegar Personal">
               </form>
            </td>
         </tr>
<!-- ****************** Choose File e Integra a Tabla Registro ****************** -->
         <tr>
            <td align="center">
               <form action="integra_registro.php" method="post">
                  <input type="file" name="fname" size="40">
                  <input type="submit" value="Integra Checadas">
<!--
                  <input type="submit" value="Integra" method="post">
-->
               </form>
            </td>
         </tr>
<!-- vvvvvvvvvvvvvvvvvvvvvvvvvvvv Despliega Checadas vvvvvvvvvvvvvvvvvvvvvvvvv -->
         <tr>
            <td align="center" method="post">
               <form action="listchecks.php">
                  <select name="desp">
                     <option value="a">Sección 177</option>
                     <option value="b">Delegación</option>
                     <option value="c">sin filtrar</option>
                     <option value="d">SI rpe NO name</option>
                  </select>
                  <input type="submit" value="Desplegar checadas">
               </form>
            </td>
         </tr>
<!-- vvvvvvvvvvvvvvvvvvvvvvvvvvvv Desplegar Checadas vvvvvvvvvvvvvvvvvvvvvvvvv -->
         <tr>
            <td align="center">
               <form action="listregistropers.php" method="post">
                  Indique dia:
                  <br>
                  <input type="date" name="fchdsd" value="<?php echo isset($_post['fchdsd']) ? htmlspecialchars($_post['fchdsd'], ENT_QUOTES) : date('Y-m-d'); ?>">
                  <input type="date" name="fchhst" value="<?php echo isset($_post['fchhst']) ? htmlspecialchars($_post['fchhst'], ENT_QUOTES) : date('Y-m-d'); ?>">
                  <br>
                  <select name="desp">
                     <option value="a">X RPE</option>
                     <option value="b">X RPE filtrado</option>
                     <option value="c">X Nombre</option>
                  </select>
                  <input type="submit" value="Desplegar checadas">
               </form>
            </td>
         </tr>
<!-- ---------------------------- Desplegar Personal ------------------------- -->
         <tr>
<!--             <td align="center"><a href="listpersonal.php">Mostrar Personal</a></td> -->
            <td align="center" method="post">
               <form action="listpersonal.php">
                  <select name="desp">
                     <option value="a">Sección</option>
                     <option value="b">Delegación</option>
                     <option value="c">Turnos Del</option>
                     <option value="d">Confianza</option>
                     <option value="e">Confianza Turno</option>
                     <option value="f">Nombre</option>
                     <option value="g">Xxxx</option>
                  </select>
                  <input type="submit" value="Mostrar Tarjetas">
               </form>
            </td>
            <br>
            <td align="center"><a href="pdf_tuto5.php">Imprime Tarjetas</a></td>
         </tr>
<!-- ---------------------------- Actualiza SIRH to Local ------------------------- -->
         <tr>
            <td align="center" method="post">
               <form action="actualizasirh.php">
                  <select name="desp">
                     <option value="a">Incidencias</option>
                     <option value="b">Resumen Anual</option>
                     <option value="c">Parame</option>
                  </select>
                  <input type="submit" value="Actualiza SIRH">
               </form>
            </td>
            <br>
            <td align="center"><a href="listincidencias.php">Lista Incidencias</a></td>
            <br>
            <td align="center"><a href="listresanu.php">Lista Resumen Anual</a></td>
            <br>
            <td align="center"><a href="listparame.php">Lista Parame</a></td>
         </tr>
<!-- ---------------------------- Refrescar Estame ------------------------- -->
         <tr>
<!--
            <td align="center">
               <h5>Asegurarse dejar el archivo estame como ifile.txt en: sirh(\\10.43.48.21) (Z:)</h5>
            </td>
-->
            <td align="center"><a href="integra_estame.php">Integra Estame</a></td>
            <br>
            <td align="center"><a href="listestame.php">Lista Estame</a></td>
         </tr>
<!-- ---------------------------- Imprime PDF ------------------------- -->
         <tr>
            <td align="center"><a href="sirhpdf">Print PDF</a></td>
<!--
            <td align="center"><a href="sirhpdf/prtpdf.html">Print PDF</a></td>
            <meta http-equiv=Refresh" content="0; url='http://10.43.48.21/sirhpdf'" />
-->
         </tr>
<!-- vvvvvvvvvvvvvvvvvvvvvvvvvvvv Imprime PDF vvvvvvvvvvvvvvvvvvvvvvvvv -->
         <!-- 
      >?php
         echo '
            <tr>
               <td align="center" method="GET"  target="_blank">
                  <form action="sirhpdf/prtpdf.php?fname='.$fname.'&desp='.$desp.'" method="GET">
                     Imprime PDF
                     <br>
                     <input type="file" name="fname" size="40">
                     <br>
                     <select name="desp">
                        <option value="a">80 Columnas</option>
                        <option value="b">132 Columnas</option>
                     </select>
                     <input type="submit" value="Imprime PDF">
                  </form>
               </td>
            </tr>
         ';
      ?<
            -->
         <tr>
            <td align="center"><a href="listchecks.php">Checadas Cargadas</a></td>
         </tr>

      </table>
   </div>
   </body>
</html>

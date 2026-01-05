<?php
   session_start();
   require 'include/database.php';
   $sirh = new ConnDB();
   $_SESSION['trns_catorcena'] = null;
//   $rpe = "";
//   if (!empty($_POST['rpe'])) {
//      $rpe=$_GET["resp"];
//   }
?>

<html>
   <head>
      <meta http-equiv="content-type" content="text/html;charset=utf-8" />
      <title>
         Menu
      </title>
      <style>
         table, th, td {
            border: 2px solid green;
            border-collapse: collapse;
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
         table#t01 th {
            background-color: black;
            color: white;
            font-size: 25px;
         }
      </style>
   </head>
   <body>
      <h2 align="center"> 
      </h2>
      <h4 align="left"><a href="index.php"> Back</a> </h4>

      <table id="t01" align="center">
         <tr>
         <th>Control de Personal</th>
         </tr>
         <tr>
 
         <td align="center">
         <form action="listantigXrestantes.php">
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
 
         <tr>
         </tr>
         <tr>
            <td align="center"><a href="listpersonal.php">Mostrar Personal</a></td>
         </tr>
         <tr>
            <td align="center"><a href="renew_estame.php">Integra Estame</a></td>
         </tr>
         <tr>
            <td align="center"><a href="../sirhpdf">Print PDF</a></td>
         </tr>
         <tr>
            <td align="center"><a href="listchecks.php">Checadas Cargadas</a></td>
         </tr>
   </table>

   </body>
</html>

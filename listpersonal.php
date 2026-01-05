<?php
   session_start();
   require 'include/database.php';
   $ws_sirh = new ConnDB();
   $desp=$_GET["desp"];
   $_SESSION['ss_$desp'] = $desp;
   $ws_xxx = "hello, world";
   echo "(".$ww_xxx. ")";
   echo "<br>";
   $turno = array("", "Delegación", "Turnos Delegación", "", "", "", "Sección");
   $personal = array(
      array("", "", "")
   );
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

</head>

<!-- ˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜ BODY ˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜ -->
<body>
   <?php
      if (!empty($_POST['sel_catorcena'])) {
         $ws_catorcena=@$_POST["sel_catorcena"];
         //      echo '       '. $ws_catorcena . "   1- <br>"; 
      }
      else {
         if ($_SESSION['trns_catorcena'] == null) {
            $ws_catorcena = $ws_sirh->get_now_catorcena();
            $_SESSION['trns_catorcena'] = $ws_catorcena;
            //      echo '       '. $ws_catorcena . "   2- <br>"; 
         }
         else {
            $ws_catorcena = $_SESSION['trns_catorcena'];
            //      echo '       '. $ws_catorcena . "   3- <br>"; 
         }
      }
      //      echo $ws_catorcena . "4- <br>"; 
      $ws_sirh->ws_catorcena = $ws_catorcena;
   ?>

   <div class="contenedor1" />
      <div class="fijo_derecha">
         <a class="backmenu" href="menu.php">Back</a>
         <form class=catorcenas method="post">
            <?php
               $ws_res = $ws_sirh->get_catorcenas();
               $ws_row = $ws_res->fetch_assoc();
            ?>
            <select name="sel_catorcena">
               <?php
                  while($ws_row = $ws_res->fetch_assoc()) {
                     if ($ws_row["cat_cve"] == $ws_catorcena) {
                        $_SESSION['trns_catorcena'] = $ws_catorcena;
                        echo '<option selected value="' . $ws_row["cat_cve"] . '">'
                           . '||| <b>'
                           . $ws_row["cat_cve"]
                           . '</b> ||| ' . $ws_row["cat_ini"]
                           . ' ||| '
                           . $ws_row["cat_ter"]
                           . ' ||| </option>';
                     }
                     else {
                        echo '<option value="' . $ws_row["cat_cve"] . '">'
                           . '||| '
                           . $ws_row["cat_cve"]
                           . ' ||| ' . $ws_row["cat_ini"]
                           . ' ||| '
                           . $ws_row["cat_ter"]
                           . ' ||| </option>';
                     }
                  }
               ?>
            </select>
            <input type="submit" value="Catorcenas">
         </form>

         <br>

<!-- ----------------------------  Ask for Cards ------------------------- -->
         <tr>
            <td align="center" method="post">
                <form action="listregistro_turno.php">
                  <?php
                     $ws_result = $ws_sirh->get_personal($desp);
                     $ws_sirh->personal = array();
                     while($ws_row = $ws_result->fetch_assoc()) {
                        $ws_sirh->personal[$i][0] = $ws_row["rpe"];
                        $ws_sirh->personal[$i][1] = $ws_row["nombre"];
                        $ws_sirh->personal[$i][2] = $ws_row["turno"];
                     }
                     $_SESSION['trns_catorcena'] = $ws_catorcena;
                     $_SESSION['personal'] = $ws_sirh->personal;
                     $ws_hwmany = count($ws_sirh->personal);
                     echo "000-(" .count($ws_sirh->personal). ")-";
                     echo "<br>";
                     for ($ii = 0; $ii < $ws_hwmany; $ii++) {
                        echo "(" .$ii .")";
                        echo "(" .$ws_sirh->personal[$ii][0]. ")";
                        echo "(" .$ws_sirh->personal[$ii][1]. ")";
                        echo "(" .$ws_sirh->personal[$ii][2]. ")";
                        echo "<br>";
                     }
                  ?>
<!--               <form action="print_cards.php">  -->
<!--
                  <select name="desp">
                     <option value="a">Sección</option>
                     <option value="b">Delegación</option>
                     <option value="c">Turnos Deleación</option>
                     <option value="d">Todas</option>
                  </select>
                  <select name="rpe">
                     <option value="a">Sección</option>
                  </select>
-->
                  <input type="submit" value="Imprime Tarjetas">
               </form>
            </td>
            <br>
         </tr>
      </div>

      <?php
         $ws_result = $ws_sirh->get_personal($desp);
         //////$ws_result = $ws_sirh->get_personal($_SESSION['$desp']);
         //////$ws_result = $ws_sirh->get_personal($_SESSION['ss_$desp']);
         //////$ws_result = $ws_sirh->get_personal("a");
///         <td style="background-color: #fff">' .$turno[$ws_row["turno"]]. '/td 
         if ($ws_result->num_rows > 0) {
            echo '
            <div class="contenedor2" />
               <table id="t01" align="center">
                  <thead class="headpersonal">
                     <tr>
                        <th>RPE</th>
                        <th>Nombre</th>
                        <th>Turno</th>
                     </tr>
                  </thead>

            ';
            $i = 0;
            $ws_sirh->personal = array();
            while($ws_row = $ws_result->fetch_assoc()) {
               $ws_sirh->personal[$i][0] = $ws_row["rpe"];
               $ws_sirh->personal[$i][1] = $ws_row["nombre"];
               $ws_sirh->personal[$i][2] = $ws_row["turno"];
               $i++;
               echo '
                  <tbody>
                     <tr>
                        <td style="background-color: #fff"><a method="post" href="listregistro.php?rpe='.$ws_row['rpe'].'">'.$ws_row["rpe"].'</a></td>
                        <td style="background-color: #fff">' . $ws_row["nombre"] . '</td>
                        <td style="background-color: #fff">' . $ws_sirh->ws_turno[$ws_row["turno"]] . '</td>
                     </tr>
                  </tbody>
               ';
            }
            $_SESSION['personal'] = $ws_sirh->personal;
            //print_r($ws_sirh->personal);
            echo "</table>";
            echo "</div>";

         }
         else {
            echo "0 results";
         }
      ?>  
   </div>
     
</body>
</html>

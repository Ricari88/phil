<?php

require 'include/database.php';

$sirh = new ConnDB();

$ws_row = "";
//$rpe = array(700);
$rpe = array();
$checks = array (array("","",0,"",0,0,0));
$block = array (array("","",0,"",0,0,0));

$ws_res = $sirh->get_group_rpe_registro();
while($ws_row = $ws_res->fetch_assoc()) {
   $rpe[$ws_row['rpe']] = $ws_row['rpe'];
}
echo "(". count($rpe).")\n";

//print_r($rpe);
//print_r($checks);
reset($rpe);
reset($checks);

$i    = 0;
$j    = 0;
$eof  = "n";

// -------------------------------------------------------------- //
// ---------------------- same_next_day ----------------------- //
// -------------------------------------------------------------- //
function same_next_day($sirh, $blocks) {
}
// -------------------------------------------------------------- //
// -------------------------------------------------------------- //
// ---------------------- work_with_hours ----------------------- //
   $ws_currdesde = new DateTime($blocks[0][0]);
   $ws_convhasta = $ws_currdesde->add(new DateInterval('P1D'));
   $ws_hasta = $ws_convhasta->format('Y-m-d');

// -------------------------------------------------------------- //
function work_with_hours($sirh, $blocks) {
   echo "ty-------(".++$sirh->cl_trony.")-------\n";
   $frw = 0;
   $i = 0;
   $origen  = "";
   $id      = 0;

   echo "vvvvvvvvvvvvvvvvvv\n";
   echo "(" . sizeof($blocks) . ")\n";
   $cnt = sizeof($blocks);

   for ($i == 0;$i < $cnt;$i++) {
      echo "(".$i.")\t(".$blocks[$i][0].")\t(".$blocks[$i][1].")\t(".$blocks[$i][2].")\t(".$blocks[$i][3].")\t(".$blocks[$i][4].")\t(".$blocks[$i][5].")\n";
   }

   echo "|/-\|\n";
   if ($cnt == 2) {
      if ((($blocks[0][5] == 22) or ($blocks[0][5] == 23)) and
         (($blocks[1][5] == 6) or ($blocks[1][5] == 7))) {
         $wrkhrs = (24 - $blocks[0][2]) + $blocks[1][2];
         if ($blocks[0][2] <= 22.75)
            $blocks[0][3] = $blocks[0][3] . "entró temprano/";
         else
            $blocks[0][3] = "";

         if ($wrkhrs < 8)
            $blocks[0][3] = $blocks[0][3] . "hrs= ".$wrkhrs."/";

         $origen  = $blocks[0][3];
         $id      = $blocks[0][4];
         $sirh->upd_registro($origen, $id);
         //$frw++;

         if ($blocks[1][2] <= 6.75)
            $blocks[1][3] = $blocks[0][3] . "salió temprano/";
         else
            $blocks[1][3] = $blocks[0][3] . "";

         $origen  = $blocks[1][3];
         $id      = $blocks[1][4];
         $sirh->upd_registro($origen, $id);
         //$frw++;
      }
   }
   echo "("."0".")\t(".$blocks[0][0].")\t(".$blocks[0][1].")\t(".$blocks[0][2].")\t(".$blocks[0][3].")\t(".$blocks[0][4].")\t(".$blocks[0][5].")\n";
   echo "("."1".")\t(".$blocks[1][0].")\t(".$blocks[1][1].")\t(".$blocks[1][2].")\t(".$blocks[1][3].")\t(".$blocks[1][4].")\t(".$blocks[1][5].")\n";

   //if (($blocks[1][0] <> $ws_hasta) or 
      //(!((($blocks[0][5] == 22) or ($blocks[0][5] == 23)) and
         //(($blocks[1][5] == 6) or ($blocks[1][5] == 7)))))
         //$blocks[0][3] = $blocks[0][3] . "faltó 2da blocks/";

   /*
   if ($cnt == 3) {
      if ((($blocks[0][5] == 6) or ($blocks[0][5] == 7)) and
         (($blocks[1][5] == 14) or ($blocks[1][5] == 15))) {
         if ($blocks[0][2] <= 6.75)
            $blocks[0][3] = "entró temprano/";
         else
            $blocks[0][3] = "";

         if ($blocks[1][2] <= 14.75)
            $blocks[1][3] = "salió temprano/";
         else
            $blocks[1][3] = "";
      }
      else {
         if ((($blocks[0][5] == 14) or ($blocks[0][5] == 15)) and
            (($blocks[1][5] == 22) or ($blocks[1][5] == 23))) {
            if ($blocks[0][2] <= 14.75)
               $blocks[0][3] = "entró temprano/";
            else
               $blocks[0][3] = "";

            if ($blocks[1][2] <= 22.75)
               $blocks[1][3] = "salió temprano/";
            else
               $blocks[1][3] = "";
         }
         else {
            if ((($blocks[0][5] == 22) or ($blocks[0][5] == 23)) and
               (($blocks[1][5] == 6) or ($blocks[1][5] == 7))) {
               if ($blocks[0][2] <= 22.75)
                  $blocks[0][3] = "entró temprano/";
               else
                  $blocks[0][3] = "";
               
               if ($blocks[1][2] <= 6.75)
                  $blocks[1][3] = "salió temprano/";
               else
                  $blocks[1][3] = "";
            }
            else {
            }
         }
      }
   }
    */

   //echo "("."0".")\t(".$blocks[0][0].")\t(".$blocks[0][1].")\t(".$blocks[0][2].")\t(".$blocks[0][3].")\t(".$blocks[0][4].")\t(".$blocks[0][5].")\n";
   //echo "("."1".")\t(".$blocks[1][0].")\t(".$blocks[1][1].")\t(".$blocks[1][2].")\t(".$blocks[1][3].")\t(".$blocks[1][4].")\t(".$blocks[1][5].")\n";
   echo "^^^^^^^^^^^^^^^^^^\n";

   //$blocks = array();

   return $frw;
}
// -------------------------------------------------------------- //
// ---------------------- checks_to_block ----------------------- //
// -------------------------------------------------------------- //
function checks_to_block($blocks, $checks, $x, $y) {
   $blocks[$y][0] = $checks[$x][0] ;
   $blocks[$y][1] = $checks[$x][1] ;
   $blocks[$y][2] = $checks[$x][2] ;
   $blocks[$y][3] = $checks[$x][3] ;
   $blocks[$y][4] = $checks[$x][4] ;
   $blocks[$y][5] = $checks[$x][5] ;  #int of horadec
   $blocks[$y][6] = $checks[$x][6] ; #dec of horadec
   echo "tzzz-------------\n";
   print_r($blocks);
}
// -------------------------------------------------------------- //

foreach($rpe as $ws_rpe) {
   echo "tx-------(".++$sirh->cl_tronx.")-------\n";
   echo "***** (" . $ws_rpe . ") *****\n";
   $ws_res = $sirh->get_registro_for_oddchecks($ws_rpe);

   $checks = array();
   reset($checks);
   $i = 0;
   $sirh->cl_trony = 0;
   while ($ws_row = $sirh->ws_res->fetch_assoc()) {
      $checks[$i][0] = $ws_row["fecha"];
      $checks[$i][1] = $ws_row["hora"];
      $checks[$i][2] = $ws_row["horadec"];
      $checks[$i][3] = $ws_row["origen"];
      $checks[$i][4] = $ws_row["id"];
      $checks[$i][5] = floor($ws_row["horadec"]);  #int of horadec
      $checks[$i][6] = $ws_row["horadec"] - $checks[$i][5]; #dec of horadec
      $i++;
   }
   reset($checks);

   $fecha = $checks[0][0];
   $i = 0;
   for ($sirh->i = 0; $sirh->i < count($checks);$sirh->i++) {

      //reset($blocks);
      $blocks = array();
      do {
         //checks_to_block($blocks, $checks, $sirh->i, $i);
         //echo "\n";
         //echo $i;
         //echo "\n";
         //echo $sirh->i;
         //echo "\n";
         $blocks[$i][0] = $checks[$sirh->i][0];
         $blocks[$i][1] = $checks[$sirh->i][1];
         $blocks[$i][2] = $checks[$sirh->i][2];
         $blocks[$i][3] = $checks[$sirh->i][3];
         $blocks[$i][4] = $checks[$sirh->i][4];
         $blocks[$i][5] = $checks[$sirh->i][5];  #int of horadec
         $blocks[$i][6] = $checks[$sirh->i][6]; #dec of horadec
         $i++;
         $sirh->i++;
      } while ($fecha == $checks[$sirh->i][0]);
      //checks_to_block($blocks, $checks, $sirh->i, $i);
      //echo "\n";
      //echo $i;
      //echo "\n";
      //echo $sirh->i;
      //echo "\n";
      $blocks[$i][0] = $checks[$sirh->i][0];
      $blocks[$i][1] = $checks[$sirh->i][1];
      $blocks[$i][2] = $checks[$sirh->i][2];
      $blocks[$i][3] = $checks[$sirh->i][3];
      $blocks[$i][4] = $checks[$sirh->i][4];
      $blocks[$i][5] = $checks[$sirh->i][5];  #int of horadec
      $blocks[$i][6] = $checks[$sirh->i][6]; #dec of horadec

      //for ($y = 0; $y < count($blocks);$y++) {
         //echo "(".$y.")\t(".$blocks[$y][0].")\t(".$blocks[$y][1].")\t(".$blocks[$y][4].")\n";
      //}
      echo "< ˜˜˜˜˜˜˜ work_with_hours ˜˜˜˜˜˜˜>\n";
      $frw = work_with_hours($sirh, $blocks);

      reset($blocks);
      $blocks = array();
      $fecha = $checks[$sirh->i][0];
      $i = 0;
      $sirh->i--;

   }
}
      //echo "-------(".$sirh->i.")(".$i.")\n";

      //echo "(".$sirh->i.")\t(".$checks[$sirh->i][0].")\t(".$checks[$sirh->i][1].")\t(".$checks[$sirh->i][4].")\n";
      //echo "(".($sirh->i+1).")\t(".$checks[$sirh->i+1][0].")\t(".$checks[$sirh->i][1].")\t(".$checks[$sirh->i+1][2].")\n";

            //echo "(".$sirh->i.")\t(".$checks[$sirh->i][0].")\t(".$checks[$sirh->i][1].")\t(".$checks[$sirh->i][4].")\n";
            //echo "(".$sirh->i.")\t(".$checks[$sirh->i][0].")\t(".$blocks[$i][0].")\n";
//
      //echo "(".$sirh->i.")\t(".$checks[$sirh->i][0].")\n";

      /*
      if ($ws_id == 0) {
        printf("%d|%d|%s|%s|%s|%f|%s|\n", $ws_id, $ws_row["id"], $ws_row["rpe"], $ws_row["fecha"], $ws_row["hora"], $ws_row["horadec"], $ws_origen);
      }
      else {
         printf("%d|%s|%s|%s|%f|%s|\n", $ws_id, $ws_rpe, $ws_fecha, $ws_hora, $ws_horadec, $ws_origen);
         printf("%d|%s|%s|%s|%f|%s|\n", $ws_row["id"], $ws_row["rpe"], $ws_row["fecha"], $ws_row["hora"], $ws_row["horadec"], $ws_origen);
      }
       */
?>

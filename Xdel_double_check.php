<?php

require 'include/database.php';

$sirh = new ConnDB();

$ws_row = "";
//$rpe = array(700);
$rpe = array();

$ws_res = $sirh->get_group_rpe_registro();
while($ws_row = $ws_res->fetch_assoc()) {
   $rpe[$ws_row['rpe']] = $ws_row['rpe'];
}
echo "(". count($rpe).")\n";

//print_r($rpe);
//print_r($sirh->checks);
reset($rpe);
reset($sirh->checks);

$i    = 0;
$j    = 0;
$eof  = "n";

// -------------------------------------------------------------- //
// ---------------------- blocks_to_blocks ----------------------- //
// -------------------------------------------------------------- //
//function blocks_to_blocks($this->blocks, $sirh->checks, $x, $y) {
function blocks_to_blocks($sirh) {
   $sirh->blocks[0][0] = $sirh->blocks[1][0] ;
   $sirh->blocks[0][1] = $sirh->blocks[1][1] ;
   $sirh->blocks[0][2] = $sirh->blocks[1][2] ;
   $sirh->blocks[0][3] = $sirh->blocks[1][3] ;
   $sirh->blocks[0][4] = $sirh->blocks[1][4] ;
   $sirh->blocks[0][5] = $sirh->blocks[1][5] ;  #int of horadec
   $sirh->blocks[0][6] = $sirh->blocks[1][6] ; #dec of horadec
}
// -------------------------------------------------------------- //

// -------------------------------------------------------------- //
// ---------------------- in_n_out ----------------------- //
// -------------------------------------------------------------- //
function in_n_out() {

   $cht = 99;
   if ($cnt == 2) {
      if ((($sirh->blocks[0][5] == 22) or ($sirh->blocks[0][5] == 23)) and
         (($sirh->blocks[1][5] == 6) or ($sirh->blocks[1][5] == 7))) {
         $wrkhrs = (24 - $sirh->blocks[0][2]) + $sirh->blocks[1][2];
         if ($sirh->blocks[0][2] <= 22.75)
            $sirh->blocks[0][3] = $sirh->blocks[0][3] . "entró temprano/";
         else
            $sirh->blocks[0][3] = "";

         if ($wrkhrs < 8)
            $sirh->blocks[0][3] = $sirh->blocks[0][3] . "hrs= ".$wrkhrs."/";

         $origen  = $sirh->blocks[0][3];
         $id      = $sirh->blocks[0][4];
         $sirh->upd_registro($origen, $id);
         //$frw++;

         if ($sirh->blocks[1][2] <= 6.75)
            $sirh->blocks[1][3] = $sirh->blocks[0][3] . "salió temprano/";
         else
            $sirh->blocks[1][3] = $sirh->blocks[0][3] . "";

         $origen  = $sirh->blocks[1][3];
         $id      = $sirh->blocks[1][4];
         $sirh->upd_registro($origen, $id);
         //$frw++;
      }
   }
}
// -------------------------------------------------------------- //
// ---------------------- same_or_next_day_ii ------------------- //
// -------------------------------------------------------------- //
function same_or_next_day_ii($sirh) {
   $in_n_out = "";

   $ws_currdesde = new DateTime($sirh->checks[$sirh->i][0]);
   $ws_convhasta = $ws_currdesde->add(new DateInterval('P1D'));
   $ws_hasta = $ws_convhasta->format('Y-m-d');

   if (($sirh->checks[$sirh->i][0] == $sirh->checks[$sirh->i+1][0]) or ($sirh->checks[$sirh->i+1][0] == $ws_hasta)) {
      if ((($sirh->checks[$sirh->i][5] == 22) or ($sirh->checks[$sirh->i][5] == 23)) and
         (($sirh->checks[$sirh->i+1][5] == 6) or ($sirh->checks[$sirh->i+1][5] == 7))) {
         $in_n_out = "no";
      }
      else {
         if ((($sirh->checks[$sirh->i][5] == 6) or ($sirh->checks[$sirh->i][5] == 7)) and
            (($sirh->checks[$sirh->i+1][5] == 14) or ($sirh->checks[$sirh->i+1][5] == 15))) {
            $in_n_out = "ma";
         }
         else {
            if ((($sirh->checks[$sirh->i][5] == 14) or ($sirh->checks[$sirh->i][5] == 15)) and
               (($sirh->checks[$sirh->i+1][5] == 22) or ($sirh->checks[$sirh->i+1][5] == 23))) {
               $in_n_out = "ve";
            }
            else {
               //$sirh->checks[$sirh->i][3] = $sirh->checks[$sirh->i][3] . "No 2nd check/";
               $in_n_out = "n2";
            }
         }
      }
   }
   return $in_n_out;
}
// -------------------------------------------------------------- //
// ---------------------- same_or_next_day ---------------------- //
// -------------------------------------------------------------- //
function same_or_next_day($sirh) {
   $in_n_out = "";

   $ws_currdesde = new DateTime($sirh->blocks[0][0]);
   $ws_convhasta = $ws_currdesde->add(new DateInterval('P1D'));
   $ws_hasta = $ws_convhasta->format('Y-m-d');

   $minute_more = round((((($sirh->blocks[0][6] * 60) + 1) / 60) + $sirh->blocks[0][5]), 3);
   $double_check = round($sirh->blocks[1][2], 3);

   if ((($sirh->blocks[0][0]) == ($sirh->blocks[1][0])) and
      (($sirh->blocks[0][1]) == ($sirh->blocks[1][1]))) {
      $id      = $sirh->blocks[1][4];
      //////$sirh->del_registro($id);
      $sirh->blocks[1][3] = "borrar";
      $sirh->cl_trony++;
      echo "_____________________________________________________________________________\n";
      echo "((("."0".")))\t(".$sirh->blocks[0][0].")\t(".$sirh->blocks[0][1].")\t(".$sirh->blocks[0][2].")\t(".$sirh->blocks[0][3].")\t(".$sirh->blocks[0][4].")\n";
      echo "((("."1".")))\t(".$sirh->blocks[1][0].")\t(".$sirh->blocks[1][1].")\t(".$sirh->blocks[1][2].")\t(".$sirh->blocks[1][3].")\t(".$sirh->blocks[1][4].")\n";
      $in_n_out = "dc";
   }
   if ((($sirh->blocks[0][0]) == ($sirh->blocks[1][0])) and
      ($double_check == $minute_more)) {
      $id      = $sirh->blocks[1][4];
      //////$sirh->del_registro($id);
      $sirh->blocks[1][3] = "borrar";
      $sirh->cl_trony++;
      echo "=============================================================================\n";
      echo "((("."0".")))\t(".$sirh->blocks[0][0].")\t(".$sirh->blocks[0][1].")\t(".$sirh->blocks[0][2].")\t(".$sirh->blocks[0][3].")\t(".$sirh->blocks[0][4].")\n";
      echo "((("."1".")))\t(".$sirh->blocks[1][0].")\t(".$sirh->blocks[1][1].")\t(".$sirh->blocks[1][2].")\t(".$sirh->blocks[1][3].")\t(".$sirh->blocks[1][4].")\n";
      $in_n_out = "dc";
   }
   //echo "-(-".$minute_more."-)-\n";
   //echo "-(-".$double_check."-)-\n";
   //echo "-----------------------\n";
   //if ($sirh->blocks[0][1] == "22:55") {
      //echo "+++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++\n";
      //echo "((("."0".")))\t(".$sirh->blocks[0][0].")\t(".$sirh->blocks[0][1].")\t(".$sirh->blocks[0][2].")\t(".$sirh->blocks[0][4].")\n";
      //echo "((("."1".")))\t(".$sirh->blocks[1][0].")\t(".$sirh->blocks[1][1].")\t(".$sirh->blocks[1][2].")\t(".$sirh->blocks[1][4].")\n";
   //}
   return $in_n_out;
}
// -------------------------------------------------------------- //
// ---------------------- work_with_hours ----------------------- //
// -------------------------------------------------------------- //
function work_with_hours($sirh) {
   $frw = 0;
   $i = 0;
   $origen  = "";
   $id      = 0;

   $cnt = sizeof($sirh->blocks);

   $in_n_out = same_or_next_day($sirh);
   if ($in_n_out = "n2") {
      $origen  = $sirh->blocks[0][3];
      $id      = $sirh->blocks[0][4];
      //$sirh->upd_registro($origen, $id);
      //blocks_to_blocks($sirh);
      $in_n_out = same_or_next_day_ii($sirh, 0, 1);
      if ($in_n_out == "n2") {
         $sirh->cl_closedday = 'y';
      }
   }
   else {
      //in_n_out();
   }

}

foreach($rpe as $ws_rpe) {
   $ws_res = $sirh->get_registro_for_oddchecks($ws_rpe);

   $sirh->checks = array();
   reset($sirh->checks);
   $i = 0;
   while ($ws_row = $sirh->ws_res->fetch_assoc()) {
      $sirh->checks[$i][0] = $ws_row["fecha"];
      $sirh->checks[$i][1] = $ws_row["hora"];
      $sirh->checks[$i][2] = $ws_row["horadec"];
      $sirh->checks[$i][3] = "";    #$ws_row["origen"]
      $sirh->checks[$i][4] = $ws_row["id"];
      $sirh->checks[$i][5] = floor($ws_row["horadec"]);  #int of horadec
      $sirh->checks[$i][6] = $ws_row["horadec"] - $sirh->checks[$i][5]; #dec of horadec
      $i++;
   }
   reset($sirh->checks);

   $sirh->block = array();
   $i = 0;
   for ($sirh->i = 0; (!($sirh->i > count($sirh->checks)));$sirh->i++) {

      if ($sirh->i == 0 ) {
         $sirh->cl_closedday = 'n';
         $sirh->blocks[0][0] = $sirh->checks[$sirh->i][0];
         $sirh->blocks[0][1] = $sirh->checks[$sirh->i][1];
         $sirh->blocks[0][2] = $sirh->checks[$sirh->i][2];
         $sirh->blocks[0][3] = $sirh->checks[$sirh->i][3];
         $sirh->blocks[0][4] = $sirh->checks[$sirh->i][4];
         $sirh->blocks[0][5] = $sirh->checks[$sirh->i][5];  #int of horadec
         $sirh->blocks[0][6] = $sirh->checks[$sirh->i][6]; #dec of horadec
         $sirh->i++;
      }
      else {
         blocks_to_blocks($sirh);
      }

      $sirh->blocks[1][0] = $sirh->checks[$sirh->i][0];
      $sirh->blocks[1][1] = $sirh->checks[$sirh->i][1];
      $sirh->blocks[1][2] = $sirh->checks[$sirh->i][2];
      $sirh->blocks[1][3] = $sirh->checks[$sirh->i][3];
      $sirh->blocks[1][4] = $sirh->checks[$sirh->i][4];
      $sirh->blocks[1][5] = $sirh->checks[$sirh->i][5];  #int of horadec
      $sirh->blocks[1][6] = $sirh->checks[$sirh->i][6]; #dec of horadec

      work_with_hours($sirh);

      reset($sirh->blocks);

   }
}
echo "borrados (".$sirh->cl_trony.") \n";

?>

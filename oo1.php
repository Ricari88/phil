<?php

ini_set('memory_limit','-1'); // enabled the full memory available.
//include('Net/SSH2.php');
include 'inc_connDBsINFORMIX-SIRH.php';
//$informix_tables = array("l_idioma", "c_ubica", "b_traba1", "b_traba2", "b_traba3", "b_parame", "b_contra", "b_incide", "b_resanu");
//$informix_tables = array("b_contra");
//$informix_tables = array("b_resanu");
//$informix_tables = array("b_incide");
$informix_tables = array("c_puesto", "b_parame", "l_idioma", "c_ubica", "b_traba1", "b_traba2", "b_traba3");

$Trans = new ConnDB($informix_tables);

// ------------------INFORMIX TABLES LOOP-------------------------
for ($iTable = 0; $iTable < $Trans->ntables; $iTable++)
{
   $current_tbl = $informix_tables[$iTable];
   $errcnt = 0;
   $okcnt = 0;
   $cntr = 0;
// ------------------CLEAN MYSQL TABLE---------------------------
   $date_dsd = $Trans->cln_MySQLTable($current_tbl);
////    printf("date_dsdi: (%s)\n", $date_dsd);		    // To tron
// ------------------YYYY/MM/DD -> DD/MM/YYYY--------------------
   $y = substr($date_dsd, 1, 4);
   $m = substr($date_dsd, 6, 2);
   $d = substr($date_dsd, 9, 2);
   $dsd = "'" . $d . "/" . $m . "/" . $y . "'";

   echo date("r") . "---";
   printf("Informix_table desde %s/%s = (%s)(%s)\n", $iTable+1, $Trans->ntables, $current_tbl, $dsd);

   $fldn = array();
   $fldv = array();
   $fldt = array();
   $okcnt = 0;
   $errcnt = 0;

//    break;
// ------------------INFORMIX TABLE FIELDS LOOP-------------------
   $Trans->get_ix($current_tbl, $dsd);
   while ($row = $Trans->fetch_ix())
   {
      $cntr++;
//////	print_r($row);    //   To tron
      $nf = $Trans->get_ix_hwmany_flds();
      $mysql_into = "";
      $mysql_value = "";
      for ($j = 1; $j <= $nf; $j++)
      {
         $fldn[$j] = $Trans->get_ix_fldname($j);
         $fldt[$j] = $Trans->get_ix_fldtype($j);
         $fldv[$j] = $Trans->get_ix_result($j);
//      echo "--------------------------------------\n";
//      printf("(%s)(%s)(%s)\n", $fldn[$j], $fldt[$j], $fldv[$j]);
//      print_r($fldn[$j]);
//      echo "\n";
//      print_r($fldt[$j]);
//      echo "\n";
//      print_r($fldv[$j]);
//      echo "\n";
         $tmpj = $j;
         if ($fldt[$j] == 'DECIMAL')
         {
            if ($fldv[$j] == '')
            {
               $fldv[$j] = '0.0';
            }
         }
//		if ($fldt[$j] == 'DATETIME HOUR TO MINUTE'){
         if (substr($fldt[$j], 0, 8) == 'DATETIME')
         {
//         echo "(". substr($fldt[$j], 0, 8) . ")";
            if (count(trim($fldv[$j])) == 5)
            {
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               echo "--------------------------------------\n";
               $fldv[$j] .= ':00'; 
            }
         }

//////	    printf("(%s)(%s)(%s)\n", $fldn[$j], $fldt[$j], $fldv[$j]);
//      printf("(%s)(%s)(%s)\n", $fldn[$j], $fldt[$j], $fldv[$j]);
//      echo "--------------------------------------\n";
         $mysql_into .= $fldn[$j];
         if ($j != $nf)
         {
//	    $xxx .= ",";
            $mysql_into .= ",";
         }
         if ($fldv[$j] == null)
            $mysql_value .= 'null';
         else
            $mysql_value .= "'" . rtrim($fldv[$j]) . "'";
         if ($j != $nf)
         {
            $mysql_value .= ",";
         }
      }
//	$tmp = 0;
//	while ($Trans->fetch_ix()) {
//	    $tmp++;
//	}
//	printf("counter: (%s)\n", $tmp);

//	printf("MySQL = (%s)\n\n", $my_sql_tmp);

// ------------------INSERT INTO MYSQL----------------------------
      $my_res = $Trans->insert_my_sql($mysql_into, $mysql_value, $current_tbl);

      $okcnt++;
      if (!$my_res)
      {
         $okcnt--;
         $errcnt++;
         echo "(" . $errcnt . "/" . $okcnt . ")(" . (($errcnt/$okcnt) * 100) . "%)\n";
         echo "Error, sql: " . $Trans->my_sql . "\n";       //   To tron
         echo "Error Msg: (" . $Trans->get_my_error() . ")\n";	    //	To tron
//	    echo "Fields Properties: (" . $fldn[$j] . ")(" . $fldt[$j] . ")(" . $fldv[$j] . ")\n";
         print_r($nf);
         printf("Fields Properties: (%s)(%s)(%s)\n", $fldn[$tmpj], $fldt[$tmpj], $fldv[$tmpj]);
//	    echo "\n-------date('Y-m-d', strtotime($Date. ' - 7 days'))-----------------------------\n";			    //	To tron
      }
   }

   echo "  Records: " . $okcnt . "\n";

   odbc_free_result($Trans->ix_res);
}
echo "\n" . date("r") . "\n";
$Trans->fill_incidencias_for_rh();

?>

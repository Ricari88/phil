<?php

//include 'include\inc_connDBs-MySQLSIRH.php';
require 'include/database.php';


$personal = array(
				"rpe"=>"",
				"nomc"=>"",
				"nom"=>"",
				"appat"=>"",
				"apmat"=>"",
				"sexo"=>"",
				"fchnac"=>"",
				"zs"=>"",
				"fching"=>"",
				"fchantig"=>"",
				"antiq"=>"",
				"antiqY"=>"",
				"antiqM"=>"",
				"age"=>"",
				"ageY"=>"",
				"ageM"=>"",
				"depart"=>"",
				"departY"=>"",
				"departM"=>""
				);

$sirh = new ConnDB();

//$sirh->cln_tbl_personal_antiq();
$ws_res = $sirh->get_registro_for_oddchecks();
//$ws_res = $sirh->my_res;
//$ws_now = date_create(date("Y-m-d"));
//var_dump($ws_res);
//printf("(%s)\n", $ws_res->num_rows);
if ($ws_res->num_rows > 0) {
   // while($ws_row = $sirh->ws_res->fetch_assoc()) {
   $ws_row = $sirh->ws_res->fetch_assoc())
   $ws_rpe      = $ws_row["rpe"];
   $ws_fecha    = $ws_row["fecha"];
   $ws_hora     = $ws_row["hora"];
   $ws_horadec  = $ws_row["horadec"];
   $ws_observa  = $ws_row["observa"];
   $ws_origen   = $ws_row["origen"];
   do {
      $ws_rpe      = $ws_row["rpe"];
      $ws_fecha    = $ws_row["fecha"];
      $ws_hora     = $ws_row["hora"];
      $ws_horadec  = $ws_row["horadec"];
      $ws_observa  = $ws_row["observa"];
      $ws_origen   = $ws_row["origen"];

      printf("%s|%s|%s|%f|%s|%s|\n", $ws_rpe, $ws_fecha, $ws_hora, $ws_horadec, $ws_observa, $ws_origen);
   } while (
      ($ws_row = $sirh->ws_res->fetch_assoc())
   );

//		$sirh->insert_tbl_personal($personal);
}
else {
   printf("No Records\n");
}
/* +++++++++++++++++++++++++++++++++++++++++++++++++ */
/*
                  do {
      //               echo "(--- iteration ---)(" . $this->i . ")";
      //               echo "<br>";
      //               echo "(   --- match? ---)(tbl: " . $this->arr_fecha[$this->i] . ")";
      //               echo "<br>";
      //               echo "(   --- match? ---)(sql: " . $this->ws_row["fecha"]  . ")";
      //               echo "<br>";
                     if (strcmp($this->ws_row["fecha"], $this->arr_fecha[$this->i]) == 0) {
      //                  echo '(MATCH)';
      //                  echo '<br> ';
                        if ($this->arr_hora[$this->i] == null) {
      //                     echo '(NULL)';
      //                     echo '<br> ';
                           $this->arr_hora[$this->i] = $this->ws_row["hora"];
                           $this->i++;
      //                     echo "(--- iteration plus brk---)(" . $this->i . ")";
      //                     echo '<br> ';
                           break;
                        }
                        else {
      //                     echo '(NO NULL)';
      //                     echo '<br> ';
                        }
                     }
                     else {
      //                  echo '(NO MATCH)';
      //                  echo '<br> ';
                     }
                     $this->i++;
      //               echo "(--- iteration plus end dow---)(" . $this->i . ")";
      //               echo '<br> ';
                  } while (
                     ($this->arr_fecha[$this->i] <> null)
                  );
*/
/* +++++++++++++++++++++++++++++++++++++++++++++++++ */
?>

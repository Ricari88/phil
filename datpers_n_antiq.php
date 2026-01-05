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

$sirh->cln_tbl_personal_antiq();
$sirh->get_ListBasicDatPers();
//$ws_res = $sirh->ws_resI;
$ws_now = date_create(date("Y-m-d"));
//var_dump($ws_res);
//printf("(%s)\n", $ws_res->num_rows);
if ($sirh->ws_resI->num_rows > 0) {
	$cnt = 0;
   while($ws_row = $sirh->ws_resI->fetch_assoc()) {
		$personal["rpe"] = $ws_row["rpe"];
		$personal["nomc"] = $ws_row["nomc"];
		$personal["nom"] = $ws_row["nom"];
		$personal["appat"] = $ws_row["appat"];
		$personal["apmat"] = $ws_row["apmat"];
		$personal["sexo"] = $ws_row["sexo"];
		$personal["fchnac"] = $ws_row["fchnac"];
		$personal["zs"] = $sirh->get_zs($personal["fchnac"]);
//		break;
		$personal["fching"] = $ws_row["fching"];
		$personal["fchantig"] = $ws_row["fchantig"];
		$origin = date_create($ws_row["fchantig"]);
		$interval = date_diff($origin, $ws_now);
		$personal["antiq"] = ($interval->format('%a')/365);
		$origin = date_create($ws_row["fchnac"]);
		$interval = date_diff($origin, $ws_now);
		$personal["age"] = ($interval->format('%a')/365);
		$origin = date_create($ws_row["fching"]);
		$interval = date_diff($origin, $ws_now);
		$sexo = $personal["sexo"];
		$antiq = $personal["antiq"];
		$antiqY = floor($antiq);
		$antiqM = (($antiq - floor($antiq)) * 12);
		$personal["antiqY"] = $antiqY;
		$personal["antiqM"] = $antiqM;
		$age = $personal["age"];
		$ageY = floor($age);
		$ageM = (($age - floor($age)) * 12);
		$personal["ageY"] = $ageY;
		$personal["ageM"] = $ageM;
		$depart = 99;
		// ----------------------------------- //
		$age55 = 55 - $age;
		$antiq25 = 25 - $antiq;
		$antiq30 = 30 - $antiq;

//		printf("<%s>---age(%s) - age55(%s) - antiq(%s) - antiq25(%s) - Antiq30(%s)\n", $cnt++, $age, $age55, $antiq, $antiq25, $antiq30);

		if ($sexo == 'F') {
			if ($antiq >= 25) {
				$depart = 0;
			} else {
				if ($antiq <= 25) {
					$depart = $antiq25;
				} else {
					if ($age <= 55) {
						$depart = $age55;
					} else {
						$depart = $antiq30;
					}
				}
			}
		} else {
			if ($sexo == 'M') {
				if (($antiq >= 30) || (($antiq >= 25) && ($age >= 55))) {
					$depart = 0;
				}
            else {
               $depart = calculateRetirement($age, $antiq);
				}
			} else {
				$depart = 999;
			}
		}
		// ----------------------------------- //
		$departY = floor($depart);
		$departM = (($depart - floor($depart)) * 12);
		$personal["depart"] = $depart;
		$personal["departY"] = $departY;
		$personal["departM"] = $departM;

		$sirh->insert_tbl_personal($personal);
   }
}
else {
   printf("No Records\n");
}

// ------------------------------------------------------------------------//
// -----------------------------  calculateRetiremente   ----------------------//
// ------------------------------------------------------------------------//
function calculateRetirement($age, $antiq) {
   // Condición 1: 30 años de servicio sin importar la edad
   $antiqPara30 = 30 - $antiq;
   
   // Condición 2: 25 años de servicio y 55 años de edad
   $antiqPara25 = 25 - $antiq;
   $antiqPara55 = 55 - $age;
    
   // Determinar cuál condición se cumple primero
   if ($antiqPara30 <= 0) {
       //////return "Ya puedes jubilarte por los 30 años de servicio.";
       return $antiqPara30;
   }
   else
      if ($antiqPara25 <= 0 && $antiqPara55 <= 0) {
         //////return "Ya puedes jubilarte por los 25 años de servicio y 55 años de edad.";
         return 0;
      }
      else {
         // Calcular cuánto tiempo falta para cada condición
         $tiempoPara30 = max($antiqPara30, 0);
         $tiempoPara25y55 = max($antiqPara25, $antiqPara55, 0);
        
         if ($tiempoPara30 < $tiempoPara25y55) {
            //////return "Puedes jubilarte en $tiempoPara30 años por los 30 años de servicio.";
            return $tiempoPara30;
         }
         else {
            //////return "Puedes jubilarte en $tiempoPara25y55 años por los 25 años de servicio y 55 años de edad.";
            return $tiempoPara25y55;
         }
      }
   }

?>

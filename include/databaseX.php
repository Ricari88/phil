<?php

class ConnDB {

   //                      MySQL Properties
   //                      MySQL Properties
   //                      MySQL Properties
   //                      MySQL Properties
   //                      MySQL Properties
   //                      MySQL Properties
   //                      MySQL Properties
   
//   public $my_host	  = '10.43.48.21';
//   public $my_dbname   = 'personal';
//   public $my_user	  = 'accesosql';
//   public $my_password = 'personal';
// -------------------------
   public $my_host	    = '10.43.48.21';
   public $my_dbname   = 'sirh';
   public $my_user	    = 'consic';
   public $my_password = 'C@p@.22';
// -------------------------
//   public $my_host	    = '127.0.0.1';
//   public $my_dbname   = 'accesosql';
//   public $my_user	    = 'personal';
//   public $my_password = 'login-database';
// -------------------------
//   public $my_host	    = '10.43.48.21';
//   public $my_user	    = 'artxp';
//   public $my_password = '@rtxp6238';
//   public $my_dbname   = 'sirh';
// -------------------------
//   $servername = "127.0.0.1";
//   $username = "accesosql";
//   $password = "personal";
//   $dbname = "login_database";
// -------------------------
   public $my_dsn	    = "";
   public $my_conn	    = '';
   public $my_sql	    = '';
   public $ws_res	    = '';
   public $ny_nrecs	    = "";
   public $ny_row	    = "";

   public $my_cnt	    = 0;

   public $ws_dayofweek = array(
                              "domingo",
                              "lunes",
                              "martes",
                              "miércoles",
                              "jueves",
                              "viernes",
                              "sábado"
   );

   public $arr_nchecks = array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
   public $arr_checks = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
   public $arr_day = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
   public $arr_fecha = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
   public $arr_hora = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
   public $arr_cl_incid = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
   public $arr_dscr_incid = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");

   public $my_catorcena = "";
   public $my_desde = "";
   public $my_hasta = "";
   public $ws_currdesde = "";
   public $ws_currhasta = "";
   public $ws_convdesde = "";
   public $ws_convhasta = "";
   public $ws_desde = "";
   public $ws_hasta = "";
   public $ws_desde1less = "";
   public $ws_hasta1plus = "";
   public $ws_hmchecks = 0;

   //                      General Properties
   //                      General Properties
   //                      General Properties
   //                      General Properties
   //                      General Properties
   //                      General Properties
   //                      General Properties
   
//   public $informix_tables = array();
   public $ntables = 0;
   public $i = 0;
   public $field_name = array();
   public $field_value = array();
   public $desde = "";
   public $hasta = "";
   public $tmp = "";
   public $year = "";
   public $period = "";
   public $command = "";
   public $escaped_command = "";

   public $ws_row = "";
   public $ws_rpe = "";
   public $ws_fe_cont = "";
   public $ws_fe_inicio = "";

   public $RegIncidObs = array(
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
      array("", "", "", "", "", ""),
   );

   //                         Constructor
   //                         Constructor
   //                         Constructor
   //                         Constructor
   //                         Constructor
   //                         Constructor
   //                         Constructor
                            
   public function __construct() {
      // ================================================
      // Crear conexion
      $this->my_conn = new mysqli($this->my_host, $this->my_user, $this->my_password, $this->my_dbname);
//      $conn = new mysqli($servername, $username, $password, $dbname);
      // Checar conexion
      if ($this->my_conn->connect_error) {
         die("Connection failed: " . $my_conn->connect_error);
      }
      // ================================================

      //
      //      // Create MySQL connection (object oriented)
//      $this->my_conn = new mysqli($this->my_host, $this->my_user, $this->my_password, $this->my_dbname);
      // Check connection
//      if ($this->my_conn->connect_error) {
//         die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
//      }
   }

   //                         Destructor
   //                         Destructor
   //                         Destructor
   //                         Destructor
   //                         Destructor
   //                         Destructor
   //                         Destructor
   
   public function __destruct() {
      $this->my_conn->close();  // object oriented
   }

   //                            Methods
   //                            Methods
   //                            Methods
   //                            Methods
   //                            Methods
   //                            Methods
   //                            Methods
// ------------------------------------------------------------------------//
// ----------------------------  get_ListBasicDatPers-- -----------------------//
// ------------------------------------------------------------------------//
   public function get_ListBasicDatPers() {
      $this->my_sql = "SELECT tf_rpe AS rpe,
                           tf_Nom AS nom,
                           tf_ApPat AS appat,
                           tf_ApMat AS apmat,
                           tf_Sexo AS sexo,
                     FROM tbl_personal_basicdat";

      $this->ws_res = $this->my_conn->query($this->my_sql);
      if ($this->my_conn->connect_error) {
         die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
      }
      else {
         return $this->ws_res;
      }
   }
// ------------------------------------------------------------------------//
// ----------------------------  get_my_lisXantiq-- -----------------------//
// ------------------------------------------------------------------------//
   public function get_my_listxantiq($desp) {
            $this->ws_sql = "SELECT pb.tf_rpe,
                           pb.tf_Nom,
                           pb.tf_ApPat,
                           pb.tf_ApMat,
                           pb.tf_Sexo,
                           date(pb.tf_FchNac) AS FchNac,
									Monthname(pb.tf_FchNac) AS MonthN,
									Month(pb.tf_FchNac) AS Month,
									day(pb.tf_FchNac) AS Day,
                           date(pb.tf_FchIng) AS FchIng,
                           date(pb.tf_FchAntig) AS FchAntig,
                           pb.tf_FchNac,
                           pb.tf_FchIng,
                           pb.tf_FchAntig,
                           pa.tf_zs,
                           pa.tf_Antiq,
                           pa.tf_AntiqY,
                           pa.tf_AntiqM,
                           pa.tf_Age,
                           pa.tf_AgeY,
                           pa.tf_AgeM,
                           pa.tf_Depart,
                           pa.tf_DepartY,
                           pa.tf_DepartM
                     FROM sirh.tbl_personal_antiq AS pa
                     INNER JOIN sirh.tbl_personal_basicdat AS pb
                     ON         pa.tf_rpe = pb.tf_rpe";
//            $this->ws_sql = "SELECT tf_rpe,
//                           tf_Nom,
//                           tf_ApPat,
//                           tf_ApMat,
//                           tf_Sexo,
//                           date(tf_FchNac) as FchNac,
//									Monthname(tf_FchNac) AS MonthN,
//									Month(tf_FchNac) AS Month,
//									day(tf_FchNac) AS Day,
//                           date(tf_FchIng) as FchIng,
//                           date(tf_FchAntig) as FchAntig,
//                           tf_FchNac,
//                           tf_zs,
//                           tf_FchIng,
//                           tf_FchAntig,
//                           tf_Antiq,
//                           tf_AntiqY,
//                           tf_AntiqM,
//                           tf_Age,
//                           tf_AgeY,
//                           tf_AgeM,
//                           tf_Depart,
//                           tf_DepartY,
//                           tf_DepartM
//                     FROM sirh.tbl_personal_antiq";
      switch ($desp) {
         case "a":
            $this->ws_sql = $this->ws_sql . " ORDER BY pb.tf_Sexo asc, pa.tf_Depart asc";
         break;
         case "b":
            $this->ws_sql = $this->ws_sql . " ORDER BY pb.tf_Sexo asc, Month asc, Day asc";
         break;
         case "c":
            $this->ws_sql = $this->ws_sql . " ORDER BY pb.tf_Sexo asc, pa.tf_Antiq asc, pa.tf_Age asc";
         break;
         case "d":
            $this->ws_sql = $this->ws_sql . " ORDER BY pb.tf_Sexo asc, pa.tf_Age asc, pa.tf_Antiq asc";
         break;
         case "e":
            $this->ws_sql = $this->ws_sql . " ORDER BY pb.tf_Sexo asc, pb.tf_Nom asc, pb.tf_ApPat asc, pb.tf_ApMat asc";
         break;
         case "f":
            $this->ws_sql = $this->ws_sql . " ORDER BY pb.tf_Sexo asc, pa.tf_Age asc, pb.tf_Nom asc, pb.tf_ApPat asc, pb.tf_ApMat asc";
         break;
      };

      $this->ws_res = $this->my_conn->query($this->ws_sql);
      if (!$this->ws_res) {
         die("MySQL GetData Failed: " . $this->ws_res . "<br><br>");
      }
      else {
         return $this->ws_res;
      }
   }
// ------------------------------------------------------------------------//
// -----------------------------  get_now_catorcena -----------------------//
// ------------------------------------------------------------------------//
   public function get_now_catorcena() {
      $this->my_sql = "SELECT cat_cve, cat_ini, cat_ter FROM personal.catorcenas where now() >= cat_ini and now() <= cat_ter;";
      $this->ws_res = $this->my_conn->query($this->my_sql);
      if ($this->my_conn->connect_error) {
         die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
      }
      else {
         if ($this->ws_res->num_rows == 1) {
            $this->ws_row = $this->ws_res->fetch_assoc();
            $_SESSION['trns_catorcena'] = $this->ws_row['cat_cve'];
            $_SESSION['trns_desde'] = $this->ws_row['cat_ini'];
            $_SESSION['trns_hasta'] = $this->ws_row['cat_ter'];
            $this->my_catorcena = $this->ws_row['cat_cve'];
            $this->my_desde = $this->ws_row['cat_ini'];
            $this->my_hasta = $this->ws_row['cat_ter'];
            return $this->ws_row['cat_cve'];
         }
         else {
            die("Neural-Error, Code: 713-1 (None or more than one record found)<br><br>");
         }
      }
   }
// ------------------------------------------------------------------------//
// -----------------------------  get_catorcena -----------------------//
// ------------------------------------------------------------------------//
   public function get_catorcena($ws_catorcena) {
      $this->my_sql = "SELECT cat_cve, cat_ini, cat_ter FROM personal.catorcenas where cat_cve = '$ws_catorcena'";
      $this->ws_res = $this->my_conn->query($this->my_sql);
      if ($this->my_conn->connect_error) {
         die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
      }
      else {
         if ($this->ws_res->num_rows == 1) {
            $this->ws_row = $this->ws_res->fetch_assoc();
            $_SESSION['trns_catorcena'] = $this->ws_row['cat_cve'];
            $_SESSION['trns_desde'] = $this->ws_row['cat_ini'];
            $_SESSION['trns_hasta'] = $this->ws_row['cat_ter'];
            $this->my_catorcena = $this->ws_row['cat_cve'];
            $this->my_desde = $this->ws_row['cat_ini'];
            $this->my_hasta = $this->ws_row['cat_ter'];
            return $this->ws_res;
         }
         else {
            die("Neural-Error, Code: 713-2 (None or more than one record found)<br><br>");
         }
      }
   }
// ------------------------------------------------------------------------//
// -----------------------------  get_day -----------------------//
// ------------------------------------------------------------------------//
   public function get_dia($i) {
      return $this->arr_day[$i];
   }
// ------------------------------------------------------------------------//
// -----------------------------  get_fecha -----------------------//
// ------------------------------------------------------------------------//
   public function get_fecha($i) {
      return $this->arr_fecha[$i];
   }
// ------------------------------------------------------------------------//
// -----------------------------  get_hora -----------------------//
// ------------------------------------------------------------------------//
   public function get_hora($i) {
      return $this->arr_hora[$i];
   }
// ------------------------------------------------------------------------//
// -----------------------------  get_clave -----------------------//
// ------------------------------------------------------------------------//
   public function get_clave($i) {
      return $this->arr_cl_incid[$i];
   }
// ------------------------------------------------------------------------//
// -----------------------------  get_dscr -----------------------//
// ------------------------------------------------------------------------//
   public function get_dscr($i) {
      return $this->arr_dscr_incid[$i];
   }
// ------------------------------------------------------------------------//
// -----------------------------  get_desde -----------------------//
// ------------------------------------------------------------------------//
   public function get_desde() {
      return $this->my_desde;
   }
// ------------------------------------------------------------------------//
// -----------------------------  get_hasta -----------------------//
// ------------------------------------------------------------------------//
   public function get_hasta() {
      return $this->my_hasta;
   }
// ------------------------------------------------------------------------//
// -----------------------------  get_name -----------------------//
// ------------------------------------------------------------------------//
   public function get_name($rpe) {
      $this->my_sql = "SELECT nombre FROM personal.empleados where rpe='$rpe';";
      $this->ws_res = $this->my_conn->query($this->my_sql);
      if ($this->my_conn->connect_error) {
         die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
      }
      else {
         return $this->ws_res;
      }
   }
// ------------------------------------------------------------------------//
// -----------------------------  get_catorcenas -----------------------//
// ------------------------------------------------------------------------//
   public function get_catorcenas() {
      $this->my_sql = "SELECT cat_cve, cat_ini, cat_ter FROM personal.catorcenas;";
      $this->ws_res = $this->my_conn->query($this->my_sql);
      if ($this->my_conn->connect_error) {
         die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
      }
      else {
         return $this->ws_res;
      }
   }         
// ------------------------------------------------------------------------//
// ----------------------------  get_set_checks -----------------------//
// ------------------------------------------------------------------------//
   public function get_set_checks($rpe, $desde, $hasta) {
      echo "<br>";
      $this->my_sql = "
            SELECT r.fecha, r.hmchks
            FROM (
               SELECT a.fecha, count(*) hmchks
               FROM personal.registro a
               WHERE ((a.rpe = '$rpe') AND ((a.fecha >= '$desde') AND (a.fecha <= '$hasta')))
               GROUP BY a.fecha
               HAVING count(hmchks) > 2
               ORDER BY a.fecha
           ) AS r
           GROUP BY r.fecha;
      ";
      $this->ws_res = $this->my_conn->query($this->my_sql);
      if ($this->my_conn->connect_error) {
         die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
      }
      else {
//         echo "<br>";
//         echo "(--- range of dates ---)(" . $desde . ")(" . $hasta . ")";
//         echo "<br>";
         if ($this->ws_res->num_rows > 0) {
//            echo "(--- extra time ---)(" . $this->ws_res->num_rows . ")";
//            echo "<br>";
            for ($i = 1; $i <= $this->ws_res->num_rows; $i++) {
//               echo "(--- iteration ---)(" . $i . ")";
//               echo "<br>";
               $this->ws_row = $this->ws_res->fetch_assoc();
               $this->arr_checks[$i] = $this->ws_row["fecha"];
               $this->arr_nchecks[$i] = ($this->ws_row["hmchks"] - 2);
               $this->arr_nchecks[0] += ($this->ws_row["hmchks"] - 2);
//               echo "(   --- checks ---)(" . $this->arr_checks[$i] . ")";
//               echo "<br>";
//               echo "(   --- nchecks ---)(" . $this->arr_nchecks[$i] . ")";
//               echo "<br>";
//               echo "(   --- nchecks[0] ---)(" . $this->arr_nchecks[0] . ")";
//               echo "<br>";
            }
//            echo "(--- end iteration ---)(" . $i . ")";
//            echo "<br>";
            $this->arr_checks[$i] = null;
         }
         else {
//            echo "(--- NO extra time ---)(" . $this->ws_res->num_rows . ")";
//            echo "<br>";
            $this->arr_checks[0] = null;
         }
      }
//      echo "--- checks array ---";
//      echo "<br>";
//      print_r($this->arr_checks);
//      echo "<br>";
//      echo "--- nchecks array ---";
//      echo "<br>";
//      print_r($this->arr_nchecks);
//      echo "<br>";
//      echo "--------------------------";
//      echo "<br>";
      return $this->ws_res->num_rows;
   }
// ------------------------------------------------------------------------//
// ----------------------------  set_check_table -----------------------//
// ------------------------------------------------------------------------//
public function set_check_table($rpe, $desde, $hasta) {
//   echo "<br>";
   $this->ws_desde = $desde;
   $this->ws_hasta = $hasta;
   $this->ws_nchecks = 1;
   $this->ws_howmany = 31 + $this->arr_nchecks[0];
//   echo "(--- range of dates ---)(" . $this->ws_desde . ")(" . $this->ws_hasta . ")";
//   echo "<br>";
//   echo "(--- n elements ---)(" . $this->ws_howmany . ")";
//   echo "<br>";
   for ($i = 0; $i <= $this->ws_howmany; $i++) {
//      echo "(--- iteration ---)(" . $i . ")";
//      echo "<br>";
      $this->arr_fecha[$i] =  $this->ws_desde;
      $this->arr_day[$i] =  $this->ws_dayofweek[date('w', strtotime($this->ws_desde))];
//      echo "   (" . $this->arr_day[$i] . ")(" . $this->arr_fecha[$i] . ")";
//      echo "<br>";
      $i++;
//      echo "(   --- iteration plus)(" . $i . ")";
//      echo "<br>";
      $this->arr_fecha[$i] =  $this->ws_desde;
      $this->arr_day[$i] =  $this->ws_dayofweek[date('w', strtotime($this->ws_desde))];
//      echo "   (" . $this->arr_day[$i] . ")(" . $this->arr_fecha[$i] . ")";
//      echo "<br>";
      $this->arr_hora[$i] = null;
      $this->arr_cl_incid[$i] = null;
      $this->arr_dscr_incid[$i] = null;
      if (!$this->arr_checks[$this->ws_nchecks] == null) {
//         echo "(   --- overtime ---)(" . $this->ws_nchecks . ")";
//         echo "<br>";
//         echo "(   --- match? ---)(tbl: " . $this->ws_desde . ")";
//         echo "<br>";
//         echo "(   --- match? ---)(sql: " . $this->arr_checks[$this->ws_nchecks]  . ")";
//         echo "<br>";
         if (strcmp($this->ws_desde, $this->arr_checks[$this->ws_nchecks]) == 0) {
//            echo "(      --- MATCH ---)";
//            echo "<br>";
            for ($j = 0; $j < $this->arr_nchecks[$this->ws_nchecks]; $j++) {
               $i++;
//               echo "(   --- increment ---)(" . $i . ")";
//               echo "<br>";
//               echo "(   --- insert ---)(" . $j . "/" . $this->arr_nchecks[$this->ws_nchecks] . ")";
//               echo "<br>";
               $this->arr_fecha[$i] =  $this->ws_desde;
               $this->arr_day[$i] =  $this->ws_dayofweek[date('w', strtotime($this->ws_desde))];
//               echo "(   --- insert IN:)(" . $i . ")(" . $this->arr_day[$i] . ")(" . $this->arr_fecha[$i] . ")";
//               echo "<br>";
               $this->ws_nchecks++;
            }
         }
         else {
//            echo "(      --- NO MATCH ---)";
//            echo "<br>";
         }
      }
      else {
//         echo "(      --- NULL ---)";
//         echo "<br>";
      }
//      echo "˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜˜";
//      echo "<br>";
      $this->ws_currdesde = new DateTime($this->ws_desde);
      $this->ws_convdesde = $this->ws_currdesde->add(new DateInterval('P1D'));
      $this->ws_desde = $this->ws_convdesde->format('Y-m-d');
   }
   $this->arr_fecha[$i] = null;
//   echo "+++   arr_day   ++++++++++++";
//   echo "<br>";
//   print_r($this->arr_day);
//   echo "<br>";
//   echo "+++   arr_fecha   ++++++++++++";
//   echo "<br>";
//   print_r($this->arr_fecha);
//   echo "<br>";
}
// ------------------------------------------------------------------------//
// ----------------------------- set_registro -----------------------------//
// ------------------------------------------------------------------------//
public function set_registro($rpe, $desde, $hasta) {
   $this->ws_desde = $desde;
   $this->ws_hasta = $hasta;
//   echo "<br>";
   $this->my_sql = "
         SELECT r.fecha, r.hora
            FROM personal.registro r
            WHERE ((r.rpe = '$rpe') AND ((r.fecha >= '$desde') AND (r.fecha <= '$hasta')))
            GROUP BY r.fecha, r.hora;
         ";
   $this->ws_res = $this->my_conn->query($this->my_sql);
   if ($this->my_conn->connect_error) {
      die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
   }
   else {
//      echo "(--- range of dates ---)(" . $desde . ")(" . $hasta . ")";
//      echo '<br> ';
      if ($this->ws_res->num_rows > 0) {
//         echo '(--- rows: )(' . $this->ws_res->num_rows . ')';
//         echo '<br> ';
         while($this->ws_row = $this->ws_res->fetch_assoc()) {
            $this->i = 0;
//            echo '(   ---   row: )(' . $this->ws_row["fecha"] . ')(' . $this->ws_row['hora'] . ')';
//            echo '<br> ';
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
         }
      }
      else {
//         echo "<br>0 results<br>";
      }
      return $this->ws_res;
   }
}
// ------------------------------------------------------------------------//
// ----------------------------  set_incidencia -----------------------//
// ------------------------------------------------------------------------//
public function set_incidencia($rpe, $desde, $hasta) {
   $this->ws_desde = $desde;
   $this->ws_hasta = $hasta;
   echo "<br>";
   $this->my_sql = "
         SELECT personal.incidencias.rpe,
            personal.incidencias.fe_ininc,
            personal.incidencias.fe_teinc,
            personal.incidencias.cl_incid,
            sirh.tbl_c_incide.incidenc
         FROM personal.incidencias
            INNER JOIN sirh.tbl_c_incide
            ON personal.incidencias.cl_incid = sirh.tbl_c_incide.cl_incid
         WHERE (
            (personal.incidencias.rpe = '$rpe') AND
            ((personal.incidencias.fe_ininc >= '$desde') and (personal.incidencias.fe_ininc <= '$hasta')))
         GROUP BY
            personal.incidencias.rpe,
            personal.incidencias.fe_ininc,
            personal.incidencias.fe_teinc,
            personal.incidencias.cl_incid,
            sirh.tbl_c_incide.incidenc
         ORDER BY
            personal.incidencias.rpe,
            personal.incidencias.fe_ininc,
            personal.incidencias.fe_teinc,
            personal.incidencias.cl_incid;
      ";
   $this->ws_res = $this->my_conn->query($this->my_sql);
   if ($this->my_conn->connect_error) {
      die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
   }
   else {
//      echo "(--- range of dates ---)(" . $desde . ")(" . $hasta . ")";
//      echo '<br> ';
      if ($this->ws_res->num_rows > 0) {
//         echo '(--- rows: )(' . $this->ws_res->num_rows . ')';
//         echo '<br> ';
         while($this->ws_row = $this->ws_res->fetch_assoc()) {
            $fchdsd = new DateTime($this->ws_row["fe_ininc"]);
            $fchhst = new DateTime($this->ws_row["fe_teinc"]);
            $interval = $fchdsd->diff($fchhst);
            $ndays = $interval->days;
            echo '(---   ndays: )(' . $ndays . '   ----- )<br>';
            $this->i = 0;
//            echo '(   ---   row: )(' . $this->ws_row["fe_ininc"] . ')(' . $this->ws_row['cl_incid'] . ')';
//            echo '<br> ';
            do {
//               echo "(--- iteration ---)(" . $this->i . ")";
//               echo "<br>";
//               echo "(   --- match? ---)(tbl: " . $this->arr_fecha[$this->i] . ")";
//               echo "<br>";
//               echo "(   --- match? ---)(sql: " . $this->ws_row["fecha"]  . ")";
//               echo "<br>";
               if (strcmp($this->ws_row["fe_ininc"], $this->arr_fecha[$this->i]) == 0) {
//                  echo '(MATCH)';
//                  echo '<br> ';
                  if ($this->arr_cl_incid[$this->i] == null) {
//                     echo '(NULL)';
//                     echo '<br> ';
                     $this->arr_cl_incid[$this->i] = $this->ws_row["cl_incid"];
                     if ($ndays > 1) {
                        $this->arr_dscr_incid[$this->i] = $this->ws_row["incidenc"] . "&nbsp&nbsp" . $ndays . "&nbsp&nbspdías";
                     } else {
                        $this->arr_dscr_incid[$this->i] = $this->ws_row["incidenc"] . "&nbsp&nbsp" . $ndays . "&nbsp&nbspdía";
                     }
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
         }
      }
      else {
//         echo "<br>0 results<br>";
      }
      return $this->ws_res;
   }
}
// ------------------------------------------------------------------------//
// ----------------------------  get_my_user ------------------------------//
// ------------------------------------------------------------------------//
   public function get_my_user($email) {
      echo "fnc(" . $email . ")<br>";
      $this->my_sql = "SELECT tf_id, tf_email, tf_password FROM tbl_Users WHERE tf_email = '$email'";
      $this->ws_res = $this->my_conn->query($this->my_sql);
      if (!$this->ws_res) {
      echo "live?<br>";
         die("MySQL GetData Failed: " . $this->ws_res . "<br><br>");
      echo "dead<br>";
      }
      else {
      echo "live<br>";
         return $this->ws_res;
      }
   }
// ------------------------------------------------------------------------//
// ----------------------  get_personal ----------------------------//
// ------------------------------------------------------------------------//
   public function get_personal() {
      $this->my_sql = "SELECT rpe, nombre, turno FROM personal.empleados where (turno <> ' ' and turno <> '8') ORDER by turno desc, nombre";
      $this->ws_res = $this->my_conn->query($this->my_sql);
      if ($this->my_conn->connect_error) {
         die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
      }
      else {
         return $this->ws_res;
      }
   }

   public function get_my_error() {
      return $this->my_conn->error;
   }
// ------------------------------------------------------------------------//
// ----------------------  insert_my_User ---------------------------------//
// ------------------------------------------------------------------------//
   public function insert_my_user($email, $password) {
      $this->my_sql = "INSERT INTO sirh.tbl_Users(tf_id, tf_email, tf_password) VALUES (null, '$email', '$password')";

      $this->ws_res = $this->my_conn->query($this->my_sql);
      if ($this->my_conn->connect_error) {
         die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
      }
      else {
         return $this->ws_res;
      }
   }
}
/*
// ------------------------------------------------------------------------//
// ----------------------------- get_registro -----------------------------//
// ------------------------------------------------------------------------//
   public function get_registro($rpe, $desde, $hasta) {
      $this->my_sql = "
               SELECT r.rpe, r.fecha, r.hora
               FROM registro r
               WHERE (r.rpe = '9HFJW') AND
                     (r.fecha >= '2022-08-14' and r.fecha <= '2022-08-29')
               GROUP BY r.rpe, r.fecha, r.hora
               ORDER BY r.fecha asc, r.hora asc;

--               select e.rpe, r.rpe, r.fecha, r.hora
--               from empleados e
--               left join registro r
--               on e.rpe = r.rpe
--               where (e.rpe = '$rpe') and (r.fecha >= '$desde' and r.fecha <= '$hasta')
--               group by r.rpe, r.fecha, r.hora;
--            select e.rpe, r.fecha, r.hora
            -- from empleados as e
            -- left join registro as r
            -- on e.rpe = r.rpe
            -- where (e.rpe = '$rpe') and
                  -- (r.fecha >= '$desde' and r.fecha <= '$hasta')
                  -- order by r.fecha asc, r.hora asc
         ";
      $this->ws_res = $this->my_conn->query($this->my_sql);
      if ($this->my_conn->connect_error) {
         die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
      }
      else {
         return $this->ws_res;
      }
   }
// ------------------------------------------------------------------------//
// -------------------------------  get_my_tarjetas -----------------------//
// ------------------------------------------------------------------------//
//   public function get_my_tarjetas($rpe) {
//      $this->my_sql = "SELECT distinct rpe, fecha, hora FROM personal.registro where rpe = '$rpe' order by fecha, hora asc";
//      $this->ws_res = $this->my_conn->query($this->my_sql);
//      if ($this->my_conn->connect_error) {
//         die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
//      }
//      else {
//         return $this->ws_res;
//      }
//   }
*/
?>

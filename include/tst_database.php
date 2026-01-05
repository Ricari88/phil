<?php

   class ConnDB {

      // -------------------------
      public $ws_host	    = '10.43.48.21';
      public $ws_dbname   = 'sirh';
      public $ws_user	    = 'consic';
      public $ws_password = 'C@p@.22';
      // -------------------------
      public $ws_dsn	    = "";
      public $ws_conn	    = '';
      public $ws_sql	    = '';
      public $ws_res	    = '';
      public $ws_resI	    = '';
      public $ws_resO	    = '';
      public $ny_nrecs	    = "";
      public $ny_row	    = "";

      public $ws_cnt	    = 0;

      public $checks       = array (array("","",0,"",0,0,0));
      public $block        = array (array("","",0,"",0,0,0));
      public $iincide       = array (array("","","",""));
      public $incidencias  = array (array("", "", "", "", "". 0));

      public $ws_dayofweek = array(
                                 "<u><b><i>DOMINGO</i></b></u>",
                                 "lunes",
                                 "martes",
                                 "miércoles",
                                 "jueves",
                                 "viernes",
                                 "<u><b><i>SÁBADO</i></b></u>"
      );

      public $zs = array (
         array("Ar","2001-03-21","2001-04-20"),
         array("Ta","2001-04-21","2001-05-20"),
         array("Gm","2001-05-21","2001-06-20"),
         array("Cn","2001-06-21","2001-07-20"),
         array("Lo","2001-07-21","2001-08-21"),
         array("Vg","2001-08-22","2001-09-20"),
         array("Lb","2001-09-21","2001-10-20"),
         array("Sc","2001-10-21","2001-11-21"),
         array("Sg","2001-11-22","2001-12-21"),
         array("Cp","2001-12-22","2001-12-31"),
         array("Cp","2001-01-01","2001-01-20"),
         array("Aq","2001-01-21","2001-02-19"),
         array("Pi","2001-02-20","2001-03-20")
      );

      //  dia, fecha, hora, observa, origen, cl_incid, dscr_incid, id
      public $personal = array(
                  array("", "", "") 
            );
      public $in_n_out = array(
                  array("", "", "", "", "", "", "", 0) 
            );
      public $over_checks = array(
                  array("", 0) 
            );
      public $over_checks_cnt;
	
      public $arr_nchecks = array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
      public $arr_checks = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_day = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_fecha = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_hora = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_observa = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_origen = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_id = array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
      public $arr_cl_incid = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_dscr_incid = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");

      public $ws_catorcena = "";
      public $ws_currdesde = "";
      public $ws_currhasta = "";
      public $ws_convdesde = "";
      public $ws_convhasta = "";
      public $ws_desde = "";
      public $ws_hasta = "";
      public $ws_desde1less = "";
      public $ws_hasta1plus = "";
      public $ws_hmchecks = 0;
      public $cl_tronx = 0;
      public $cl_trony = 0;
      public $cl_tronz = 0;
      public $cl_closedday = 'n';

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

      public $ws_aniocale = 0;
      public $ws_numperio = 0;
      public $ws_nu_panio = 0;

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
         $this->ws_conn = new mysqli($this->ws_host, $this->ws_user, $this->ws_password, $this->ws_dbname);
         //      $conn = new mysqli($servername, $username, $password, $dbname);
         // Checar conexion
         if ($this->ws_conn->connect_error) {
            die("Connection failed: " . $ws_conn->connect_error);
         }
         //      echo '<br>';
         //      echo 'Connection Successful';
         //      echo '<br>'
         // ================================================

         //
         //       Create MySQL connection (object oriented)
         //      $this->ws_conn = new mysqli($this->ws_host, $this->ws_user, $this->ws_password, $this->ws_dbname);
         // Check connection
         //      if ($this->ws_conn->connect_error) {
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
         $this->ws_conn->close();  // object oriented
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
         $this->ws_sql = "SELECT
                              tf_rpe AS rpe,
                              tf_Nombrec AS nomc,
                              tf_Nom AS nom,
                              tf_ApPat AS appat,
                              tf_ApMat AS apmat,
                              tf_Sexo AS sexo,
                              tf_FchNac AS fchnac,
                              tf_FchIng AS fching,
                              tf_FchAntig AS fchantig
                        FROM
                              tbl_personal_basicdat";

         $this->ws_resI = $this->ws_conn->query($this->ws_sql);
         if (!$this->ws_resI) {
            die("MySQL Request SELECT (tbl_personal_basicdata Failed: (" . $this->ws_resI . ")\n\n");
         }
         else {
            return $this->ws_resI;
         }

         /*
         $this->ws_sql = "SELECT
                              tf_rpe AS rpe,
                              tf_Nom AS nom,
                              tf_ApPat AS appat,
                              tf_ApMat AS apmat,
                              tf_Sexo AS sexo,
                        FROM tbl_personal_basicdat";
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
            return $this->ws_res;
         }
         */
      }
      // ------------------------------------------------------------------------//
      // ----------------------------  get_ws_lisXantiq-- -----------------------//
      // ------------------------------------------------------------------------//
      public function get_listxantiq($desp) {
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

         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if (!$this->ws_res) {
            die("MySQL GetData Failed: " . $this->ws_res . "<br><br>");
         }
         else {
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // ----------------------------  get_ws_lispersonalnom-- -----------------------//
      // ------------------------------------------------------------------------//
      public function get_my_listpersonalnom($desp) {
         $this->ws_sql = "SELECT personal.tbl_personal_rgcp.tf_rpe,
                                 sirh.tbl_personal_basicdat.tf_Nombrec,
                                 personal.tbl_personal_rgcp.tf_nomina,
                                 personal.tbl_personal_rgcp.tf_area,
                                 personal.tbl_personal_rgcp.tf_tc,
                                 personal.tbl_personal_rgcp.tf_cve_emp,
                                 personal.tbl_personal_rgcp.tf_rtt,
                                 personal.tbl_personal_rgcp.tf_turno,
                                 personal.tbl_personal_rgcp.tf_secc
                           FROM personal.tbl_personal_rgcp
                           LEFT JOIN sirh.tbl_personal_basicdat
                           ON personal.tbl_personal_rgcp.tf_rpe = sirh.tbl_personal_basicdat.tf_rpe";
         switch ($desp) {
            case "a":
               $this->ws_sql = $this->ws_sql . " ORDER BY personal.tbl_personal_rgcp.tf_rpe;";
            break;
            case "b":
               $this->ws_sql = $this->ws_sql . " ORDER BY sirh.tbl_personal_basicdat.tf_Nombrec;";
            break;
            case "c":
               $this->ws_sql = $this->ws_sql . " ORDER BY personal.tbl_personal_rgcp.tf_cve_emp;";
            break;
            case "d":
               $this->ws_sql = $this->ws_sql . " ORDER BY personal.tbl_personal_rgcp.tf_tc, sirh.tbl_personal_basicdat.tf_Nombrec;";
            break;
            case "e":
               $this->ws_sql = $this->ws_sql . " ORDER BY personal.tbl_personal_rgcp.tf_turno, sirh.tbl_personal_basicdat.tf_Nombrec;";
            break;
            case "f":
               $this->ws_sql = $this->ws_sql . " ORDER BY personal.tbl_personal_rgcp.tf_secc, sirh.tbl_personal_basicdat.tf_Nombrec;";
            break;
            case "g":
               $this->ws_sql = $this->ws_sql . " ORDER BY personal.tbl_personal_rgcp.tf_area, sirh.tbl_personal_basicdat.tf_Nombrec;";
            break;
         };

         $this->ws_res = $this->ws_conn->query($this->ws_sql);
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
         $this->ws_sql = "SELECT cat_cve, cat_ini, cat_ter FROM personal.catorcenas where now() >= cat_ini and now() <= cat_ter;";
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
            if ($this->ws_res->num_rows == 1) {
               $this->ws_row = $this->ws_res->fetch_assoc();
               $_SESSION['trns_catorcena'] = $this->ws_row['cat_cve'];
               $_SESSION['trns_desde'] = $this->ws_row['cat_ini'];
               $_SESSION['trns_hasta'] = $this->ws_row['cat_ter'];
               $this->ws_catorcena = $this->ws_row['cat_cve'];
               $this->ws_desde = $this->ws_row['cat_ini'];
               $this->ws_hasta = $this->ws_row['cat_ter'];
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
         $this->ws_sql = "SELECT
                           cat_cve,
                           cat_ini,
                           cat_ter
                        FROM
                           personal.catorcenas
                       WHERE cat_cve = '$ws_catorcena'";

         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
            if ($this->ws_res->num_rows == 1) {
               $this->ws_row = $this->ws_res->fetch_assoc();
               $_SESSION['trns_catorcena'] = $this->ws_row['cat_cve'];
               $_SESSION['trns_desde'] = $this->ws_row['cat_ini'];
               $_SESSION['trns_hasta'] = $this->ws_row['cat_ter'];
               $this->ws_catorcena = $this->ws_row['cat_cve'];
               $this->ws_desde = $this->ws_row['cat_ini'];
               $this->ws_hasta = $this->ws_row['cat_ter'];
               return $this->ws_res;
            }
            else {
               die("Neural-Error, Code: 713-2 (None or more than one record found)<br><br>");
            }
         }
      }
   // ------------------------------------------------------------------------//
   // -----------------------------  get_registro -----------------------//
   // ------------------------------------------------------------------------//
      public function get_registro($desp, $fchdsd, $fchhst) {
         $nownow = date('Y-m-d');
         switch ($desp) {
            case "a":
               $ws_sql = "SELECT
                              personal.registro.id,
                              personal.registro.rpe,
                              personal.tbl_personal_rgcp.tf_cve_emp,
                              sirh.tbl_personal_basicdat.tf_Nombrec,
                              personal.registro.fecha,
                              personal.registro.hora,
                              personal.registro.observa,
                              personal.registro.origen,
                              personal.tbl_personal_rgcp.tf_area,
                              personal.tbl_personal_rgcp.tf_nomina,
                              personal.tbl_personal_rgcp.tf_turno,
                              personal.tbl_personal_rgcp.tf_tc,
                              personal.tbl_personal_rgcp.tf_secc,
                              personal.tbl_personal_rgcp.tf_rtt
                           FROM
                              personal.registro
                           LEFT JOIN
                              personal.tbl_personal_rgcp
                           ON
                              personal.registro.rpe = personal.tbl_personal_rgcp.tf_rpe
                           LEFT JOIN
                              sirh.tbl_personal_basicdat
                           ON
                              personal.registro.rpe = sirh.tbl_personal_basicdat.tf_rpe
                           WHERE
                              (((personal.registro.fecha >= '$fchdsd')
                           AND
                              (personal.registro.fecha <= '$fchhst'))
                           AND
                              ((sirh.tbl_personal_basicdat.tf_Nombrec is not NULL) and
                              (LOCATE('Secc_177', personal.tbl_personal_rgcp.tf_secc, 1) > 0)))
                           ORDER BY
                              personal.registro.rpe asc,
                              personal.registro.fecha asc,
                              personal.registro.horadec asc;";
            break;
            case "b":
               $ws_sql = "SELECT
                              personal.registro.id,
                              personal.registro.rpe,
                              personal.tbl_personal_rgcp.tf_cve_emp,
                              sirh.tbl_personal_basicdat.tf_Nombrec,
                              personal.registro.fecha,
                              personal.registro.hora,
                              personal.registro.observa,
                              personal.registro.origen,
                              personal.tbl_personal_rgcp.tf_area,
                              personal.tbl_personal_rgcp.tf_nomina,
                              personal.tbl_personal_rgcp.tf_turno,
                              personal.tbl_personal_rgcp.tf_tc,
                              personal.tbl_personal_rgcp.tf_secc,
                              personal.tbl_personal_rgcp.tf_rtt
                           FROM
                              personal.registro
                           LEFT JOIN
                              personal.tbl_personal_rgcp
                           ON
                              personal.registro.rpe = personal.tbl_personal_rgcp.tf_rpe
                           LEFT JOIN
                              sirh.tbl_personal_basicdat
                           ON
                              personal.registro.rpe = sirh.tbl_personal_basicdat.tf_rpe
                           WHERE
                              ((((personal.registro.fecha >= '$fchdsd')
                           AND
                              (personal.registro.fecha <= '$fchhst'))
                           AND
                              (personal.registro.origen <> ''))
						   AND
							  ((sirh.tbl_personal_basicdat.tf_Nombrec is not NULL) and
                               (LOCATE('Secc_177', personal.tbl_personal_rgcp.tf_secc, 1) > 0)))
                           ORDER BY
                              personal.registro.rpe asc,
                              personal.registro.fecha asc,
                              personal.registro.horadec asc;";
            break;
            case "c":
               $ws_sql = "SELECT
                              personal.registro.id,
                              personal.registro.rpe,
                              personal.tbl_personal_rgcp.tf_cve_emp,
                              sirh.tbl_personal_basicdat.tf_Nombrec,
                              personal.registro.fecha,
                              personal.registro.hora,
                              personal.registro.observa,
                              personal.registro.origen,
                              personal.tbl_personal_rgcp.tf_area,
                              personal.tbl_personal_rgcp.tf_nomina,
                              personal.tbl_personal_rgcp.tf_turno,
                              personal.tbl_personal_rgcp.tf_tc,
                              personal.tbl_personal_rgcp.tf_secc,
                              personal.tbl_personal_rgcp.tf_rtt
                           FROM
                              personal.registro
                           LEFT JOIN
                              personal.tbl_personal_rgcp
                           ON
                              personal.registro.rpe = personal.tbl_personal_rgcp.tf_rpe
                           LEFT JOIN
                              sirh.tbl_personal_basicdat
                           ON
                              personal.registro.rpe = sirh.tbl_personal_basicdat.tf_rpe
                           WHERE
                              (((personal.registro.fecha >= '$fchdsd')
                           AND
                              (personal.registro.fecha <= '$fchhst'))
                           AND
                              ((sirh.tbl_personal_basicdat.tf_Nombrec is not NULL) and
                              (LOCATE('Secc_177', personal.tbl_personal_rgcp.tf_secc, 1) > 0)))
                           ORDER BY
                              sirh.tbl_personal_basicdat.tf_Nombrec asc,
                              personal.registro.fecha asc,
                              personal.registro.horadec asc;";
            break;
         };

         $this->ws_sql = $ws_sql;
//         echo "<br>";
//         echo "(". $this->ws_sql . ")";
//         echo "<br>";
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_trans_checks -----------------------//
      // ------------------------------------------------------------------------//
      public function get_trans_checks($desp) {
         switch ($desp) {
            case "a":
               $ws_sql = "SELECT
                              personal.registro.id, 
                              personal.registro.rpe, 
                              personal.tbl_personal_rgcp.tf_cve_emp,
                              sirh.tbl_personal_basicdat.tf_Nombrec,
                              personal.registro.fecha,
                              personal.registro.hora,
                              personal.registro.observa, 
                              personal.registro.origen,
                              personal.tbl_personal_rgcp.tf_area,
                              personal.tbl_personal_rgcp.tf_nomina,
                              personal.tbl_personal_rgcp.tf_turno,
                              personal.tbl_personal_rgcp.tf_tc,
                              personal.tbl_personal_rgcp.tf_secc,
                              personal.tbl_personal_rgcp.tf_rtt
                           FROM
                              (personal.registro
                           LEFT JOIN
                              personal.tbl_personal_rgcp
                           ON
                              personal.registro.rpe = personal.tbl_personal_rgcp.tf_rpe)
                           LEFT JOIN
                              sirh.tbl_personal_basicdat
                           ON
                              personal.registro.rpe = sirh.tbl_personal_basicdat.tf_rpe
                           WHERE
                              ((sirh.tbl_personal_basicdat.tf_Nombrec is not NULL) and
                               (LOCATE('Secc_177', personal.tbl_personal_rgcp.tf_secc, 1) > 0))
                           ORDER BY
                              personal.tbl_personal_rgcp.tf_secc asc,
                              personal.registro.rpe asc,
                              personal.registro.fecha asc,
                              personal.registro.horadec asc;";
            break;
            case "b":
               $ws_sql = "SELECT
                              personal.registro.id, 
                              personal.registro.rpe, 
                              personal.tbl_personal_rgcp.tf_cve_emp,
                              sirh.tbl_personal_basicdat.tf_Nombrec,
                              personal.registro.fecha,
                              personal.registro.hora,
                              personal.registro.observa, 
                              personal.registro.origen,
                              personal.tbl_personal_rgcp.tf_area,
                              personal.tbl_personal_rgcp.tf_nomina,
                              personal.tbl_personal_rgcp.tf_turno,
                              personal.tbl_personal_rgcp.tf_tc,
                              personal.tbl_personal_rgcp.tf_secc,
                              personal.tbl_personal_rgcp.tf_rtt
                           FROM
                              (personal.registro
                           LEFT JOIN
                              personal.tbl_personal_rgcp
                           ON
                              personal.registro.rpe = personal.tbl_personal_rgcp.tf_rpe)
                           LEFT JOIN
                              sirh.tbl_personal_basicdat
                           ON
                              personal.registro.rpe = sirh.tbl_personal_basicdat.tf_rpe
                           WHERE
                              ((sirh.tbl_personal_basicdat.tf_Nombrec is not NULL) and
                               (LOCATE('Delega', personal.tbl_personal_rgcp.tf_secc, 1) > 0))
                           ORDER BY
                              personal.tbl_personal_rgcp.tf_secc asc,
                              personal.registro.rpe asc,
                              personal.registro.fecha asc,
                              personal.registro.horadec asc;";
            break;
            case "c":
               $ws_sql = "SELECT
                              personal.registro.id, 
                              personal.registro.rpe, 
                              personal.tbl_personal_rgcp.tf_cve_emp,
                              sirh.tbl_personal_basicdat.tf_Nombrec,
                              personal.registro.fecha,
                              personal.registro.hora,
                              personal.registro.observa, 
                              personal.registro.origen,
                              personal.tbl_personal_rgcp.tf_area,
                              personal.tbl_personal_rgcp.tf_nomina,
                              personal.tbl_personal_rgcp.tf_turno,
                              personal.tbl_personal_rgcp.tf_tc,
                              personal.tbl_personal_rgcp.tf_secc,
                              personal.tbl_personal_rgcp.tf_rtt 
                           FROM
                              (personal.registro 
                           LEFT JOIN
                              personal.tbl_personal_rgcp 
                           ON
                              personal.registro.rpe = personal.tbl_personal_rgcp.tf_rpe) 
                           LEFT JOIN
                              sirh.tbl_personal_basicdat 
                           ON
                              personal.registro.rpe = sirh.tbl_personal_basicdat.tf_rpe 
                           ORDER BY
                              personal.tbl_personal_rgcp.tf_secc asc,
                              personal.registro.rpe asc,
                              personal.registro.fecha asc,
                              personal.registro.horadec asc;";
            break;
            case "d":
               $ws_sql = "SELECT
                              personal.registro.id, 
                              personal.registro.rpe, 
                              personal.tbl_personal_rgcp.tf_cve_emp,
                              sirh.tbl_personal_basicdat.tf_Nombrec,
                              personal.registro.fecha,
                              personal.registro.hora,
                              personal.registro.observa, 
                              personal.registro.origen,
                              personal.tbl_personal_rgcp.tf_area,
                              personal.tbl_personal_rgcp.tf_nomina,
                              personal.tbl_personal_rgcp.tf_turno,
                              personal.tbl_personal_rgcp.tf_tc,
                              personal.tbl_personal_rgcp.tf_secc,
                              personal.tbl_personal_rgcp.tf_rtt
                           FROM
                              (personal.registro
                           LEFT JOIN
                              personal.tbl_personal_rgcp
                           ON
                              personal.registro.rpe = personal.tbl_personal_rgcp.tf_rpe)
                           LEFT JOIN
                              sirh.tbl_personal_basicdat
                           ON
                              personal.registro.rpe = sirh.tbl_personal_basicdat.tf_rpe
                           WHERE
                              (((personal.tbl_personal_rgcp.tf_cve_emp) is NULL))
                           ORDER BY
                              personal.tbl_personal_rgcp.tf_secc asc,
                              personal.registro.rpe asc,
                              personal.registro.fecha asc,
                              personal.registro.horadec asc;";
            break;
         };

         /*
         echo "<br>";
         echo "(" . $ws_sql . ")";
         echo "<br>";
         $this->ws_sql = $ws_sql;
         echo "(" . $this->ws_sql . ")";
         echo "<br>";
          */
         $this->ws_sql = $ws_sql;
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_full_checks -----------------------//
      // ------------------------------------------------------------------------//
      public function get_full_checks() {
         $ws_sql = "SELECT
                        personal.tbl_personal_tmp.tf_id,
                        personal.tbl_personal_tmp.tf_cve_emp,
                        personal.tbl_personal_rgcp.tf_rpe,
                        sirh.tbl_personal_basicdat.tf_Nombrec,
                        personal.tbl_personal_tmp.tf_fecha,
                        personal.tbl_personal_tmp.tf_hora 
                  FROM
                        (personal.tbl_personal_tmp
                  LEFT JOIN
                        personal.tbl_personal_rgcp
                  ON
                        personal.tbl_personal_tmp.tf_cve_emp = personal.tbl_personal_rgcp.tf_cve_emp)
                  LEFT JOIN
                        sirh.tbl_personal_basicdat
                  ON
                        personal.tbl_personal_rgcp.tf_rpe = sirh.tbl_personal_basicdat.tf_rpe
                  WHERE
                     (((personal.tbl_personal_rgcp.tf_rpe) Is Not Null)
                  AND
                     ((sirh.tbl_personal_basicdat.tf_Nombrec) Is Not Null))
                  ORDER BY
                     personal.tbl_personal_tmp.tf_id;";

         $this->ws_sql = $ws_sql;
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_day -----------------------//
      // ------------------------------------------------------------------------//
      public function get_dia($i) {
         //return $this->arr_day[$i];
         return $this->in_n_out[$i][0];
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_fecha -----------------------//
      // ------------------------------------------------------------------------//
      public function get_fecha($i) {
         //return $this->arr_fecha[$i];
         return $this->in_n_out[$i][1];
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_hora -----------------------//
      // ------------------------------------------------------------------------//
      public function get_hora($i) {
         //return $this->arr_hora[$i];
         return $this->in_n_out[$i][2];
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_observa -----------------------//
      // ------------------------------------------------------------------------//
      public function get_observa($i) {
         //return $this->arr_observa[$i];
         return $this->in_n_out[$i][3];
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_origen -----------------------//
      // ------------------------------------------------------------------------//
      public function get_origen($i) {
         //return $this->arr_origen[$i];
         return $this->in_n_out[$i][4];
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_id -----------------------//
      // ------------------------------------------------------------------------//
      public function get_id($i) {
         //return $this->arr_id[$i];
         return $this->in_n_out[$i][7];
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_clave -----------------------//
      // ------------------------------------------------------------------------//
      public function get_clave($i) {
         //return $this->arr_cl_incid[$i];
         return $this->in_n_out[$i][5];
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_dscr -----------------------//
      // ------------------------------------------------------------------------//
      public function get_dscr($i) {
         //return $this->arr_dscr_incid[$i];
         return $this->in_n_out[$i][6];
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_desde -----------------------//
      // ------------------------------------------------------------------------//
      public function get_desde() {
         return $this->ws_desde;
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_hasta -----------------------//
      // ------------------------------------------------------------------------//
      public function get_hasta() {
         return $this->ws_hasta;
      }
      // ------------------------------------------------------------------------//
      // -----------------------------  get_name -----------------------//
      // ------------------------------------------------------------------------//
      public function get_name($rpe) {
         $this->ws_sql =   "SELECT
                              nombre
                           FROM
                              personal.empleados
                           WHERE
                              rpe='$rpe';";
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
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
         $this->ws_sql = "SELECT
                           cat_cve,
                           cat_ini,
                           cat_ter
                        FROM
                           personal.catorcenas;";
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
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
         //echo "(--- get_set_checks  ---)(" . $rpe . ")";
                  //echo "<br>";
         //echo "(--- get_set_checks  ---)(" . $desde . ")";
                  //echo "<br>";
         //echo "(--- get_set_checks  ---)(" . $hasta . ")";
                  //echo "<br>";
         $this->ws_sql = "
               SELECT
                  r.fecha, r.hmchks
               FROM (
                  SELECT
                     a.fecha, count(*) hmchks
                  FROM
                     personal.registro a
                  WHERE
                     ((a.rpe = '$rpe')
                  AND
                     ((a.fecha >= '$desde')
                  AND
                     (a.fecha <= '$hasta')))
                  GROUP BY
                     a.fecha
                  HAVING
                     count(hmchks) > 2
                  ORDER BY
                     a.fecha
                 )
               AS
                  r
              GROUP BY
                  r.fecha;";
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
      //         echo "<br>";
      //         echo "(--- range of dates ---)(" . $desde . ")(" . $hasta . ")";
      //         echo "<br>";
            if ($this->ws_res->num_rows > 0) {
               $sirh->over_checks = array();
               //////echo "(--- extra time ---)(" . $this->ws_res->num_rows . ")";
               //////echo "<br>";
               $this->over_checks_cnt = 0;
               for ($i = 0; $i < $this->ws_res->num_rows; $i++) {
                     //////echo "(--- iteration ---)(" . $i . ")";
                     //////echo "<br>";
                  $this->ws_row = $this->ws_res->fetch_assoc();
      // ----------------------------------------------------------------- //
                  $this->over_checks[$i][0] = $this->ws_row["fecha"];
                  $this->over_checks[$i][1] = ($this->ws_row["hmchks"] - 2);
                  $this->over_checks_cnt += ($this->ws_row["hmchks"] - 2);
                  //////echo "(--- set to overchecks  fch ---)(" . $this->over_checks[$i][0] . ")";
                     //////echo "<br>";
                  //////echo "(--- set to overchecks  iter ---)(" . $this->over_checks[$i][1] . ")";
                     //////echo "<br>";
                  //////echo "(--- set to overchecks  hmchks---)(" . $this->over_checks_cnt . ")";
                     //////echo "<br>";
      // ----------------------------------------------------------------- //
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
      // ----------------------------------------------------------------- //
               //$this->over_checks[$i][1] = null;
      // ----------------------------------------------------------------- //
               $this->arr_checks[$i] = null;
            }
            else {
                  //echo "(--- NO extra time ---)(" . $this->ws_res->num_rows . ")";
                  //echo "<br>";
      // ----------------------------------------------------------------- //
               //$this->over_checks[0][0] = null;
               //$this->over_checks[0][1] = null;
      // ----------------------------------------------------------------- //
               //$this->arr_checks[0] = null;
            }
         }
         //////echo "count_over_checks(". count($this->over_checks).")";
         //////echo "<br>";
         //echo "over_checks_load(".$this->over_checks[0][0].")(".$this->over_checks[$i][2].")";
         //echo "<br>";
         for ($i = 0; $i < count($this->over_checks); $i++) {
            //////echo "over_checks_load(".$this->over_checks[$i][0].")(".$this->over_checks[$i][1].")";
            //////echo "<br>";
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
         $this->ws_howmany = 31 + $this->over_checks_cnt;
         $howmany = 31 + $this->over_checks_cnt;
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
            $this->arr_observa[$i] = null;
            $this->arr_origen[$i] = null;
            $this->arr_id[$i] = 0;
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
      // ----------------------------------------------------------------- //
         $this->in_n_out[0][1] =  $desde;
         $this->in_n_out[1][1] =  $desde;
         //echo "día (".$this->in_n_out[0][0].")";
         //echo "<br>";
         //echo "fecha ?(".$this->in_n_out[0][1].")";
         //echo "<br>";
         //echo "fecha ?(".$this->in_n_out[1][1].")";
         //echo "<br>";
         //////echo "for x in howmany(".$howmany.")";
         ////////////echo "<br>";
         //////echo "for y in count-overchk(".count($this->over_checks).")";
         //////echo "<br>";
         for ($x = 2; $x < $howmany; $x++) {
            //////echo "vvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvvv";
            //////echo "<br>";
            //////echo "for x in howmany(".$x.")";
            //////echo "<br>";
            for ($y = 0; $y < count($this->over_checks); $y++) {
               //////echo "..........v----------------------------------------";
               //////echo "<br>";
               //////echo "for y in count-overchk(".$y.")";
               //////echo "<br>";
               //////echo "in_n_out == over_checks(".$this->in_n_out[$x-1][1].")(".$this->over_checks[$y][0].")";
               //////echo "<br>";
               if ($this->in_n_out[$x-1][1] == $this->over_checks[$y][0]) {
                  //////echo "yes";
                  //////echo "<br>";
                  for ($z = 0; $z < $this->over_checks[$y][1]; $z++) {
                     //////echo "....................v----------------------------------------";
                     //////echo "<br>";
                     $this->in_n_out[$x][1] = $this->over_checks[$y][0];
                     $x++;
                     //////echo "for z in_n_out = over_checks(".$z.")(".$x.")(".$this->in_n_out[$x][1].")(".$this->over_checks[$y][0].")";
                     //////echo "<br>";
                     //////echo "....................^----------------------------------------";
                     //////echo "<br>";
                  }
               }
               else {
                  //////echo "no";
                  //////echo "<br>";
               }
               //////echo "..........^----------------------------------------";
               //////echo "<br>";
            }
            //////echo "end for y in_n_out (".$y.")(".$x.")(".$this->in_n_out[$x][1].")";
            //////echo "<br>";
            $this->ws_currdesde = new DateTime($this->in_n_out[$x-1][1]);
            $this->ws_convdesde = $this->ws_currdesde->add(new DateInterval('P1D'));
            $this->ws_desde = $this->ws_convdesde->format('Y-m-d');
            $this->in_n_out[$x][1] = $this->ws_desde;
            $this->in_n_out[$x+1][1] = $this->ws_desde;
            //////echo "end for y in_n_out (".$y.")(".$x.")(".$this->in_n_out[$x][1].")";
            //////echo "<br>";
            $x += 1;
            //////echo "^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^^";
            //////echo "<br>";
         }
         //////echo "(".$howmany.")";
         //////echo "<br>";
         for ($x = 0; $x <= $howmany; $x++) {
            $this->in_n_out[$x][0] =  $this->ws_dayofweek[date('w', strtotime($this->in_n_out[$x][1]))];
            //////echo "(".$this->in_n_out[$x][0].")(".$this->in_n_out[$x][1].")(".$this->in_n_out[$x][2].")(".$this->in_n_out[$x][3].")(".$this->in_n_out[$x][4].")(".$this->in_n_out[$x][5].")(".$this->in_n_out[$x][6].")(".$this->in_n_out[$x][7].")";
            //////echo "<br>";
         }
      }
      // ------------------------------------------------------------------------//
      // ----------------------------- set_registro -----------------------------//
      // ------------------------------------------------------------------------//
      public function set_registro($rpe, $desde, $hasta) {
         $this->ws_desde = $desde;
         $this->ws_hasta = $hasta;
      //   echo "<br>";
         $this->ws_sql = "
               SELECT
                  r.fecha, r.hora, r.observa, r.origen, r.id
               FROM
                  personal.registro r
               WHERE
                  ((r.rpe = '$rpe')
               AND
                  ((r.fecha >= '$desde')
               AND
                  (r.fecha <= '$hasta')))
               GROUP BY
                  r.fecha, r.hora, r.observa, r.origen, r.id;";
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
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
                           $this->arr_observa[$this->i] = $this->ws_row["observa"];
                           $this->arr_origen[$this->i] = $this->ws_row["origen"];
                           $this->arr_id[$this->i] = $this->ws_row["id"];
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
                  $howmany = 31 + $this->over_checks_cnt;
                  for ($i = 0; $i <= $howmany; $i++) {
      // ------------------------------------------------------------------------//
                     //////echo "match? (".$i.")(".$this->ws_row["fecha"],")(".$this->in_n_out[$i][1].")";
                     //////echo "<br>";
                     if (strcmp($this->ws_row["fecha"], $this->in_n_out[$i][1]) == 0) {
                        //////echo '(MATCH)';
                        //////echo '<br> ';
                        if ($this->in_n_out[$i][2] == null) {
                           //////echo '(NULL)';
                           //////echo '<br> ';
                           $this->in_n_out[$i][2] = $this->ws_row["hora"];
                           $this->in_n_out[$i][3] = $this->ws_row["observa"];
                           $this->in_n_out[$i][4] = $this->ws_row["origen"];
                           $this->in_n_out[$i][7] = $this->ws_row["id"];
                           //////echo "(--- iteration plus brk---)(" . $i . ")";
                           //////echo '<br> ';
                           break;
                        }
                        else {
                           //////echo '(NO NULL)';
                           //////echo '<br> ';
                        }
                     }
                     else {
                        //////echo '(NO MATCH)';
                        //////echo '<br> ';
                     }
      // ------------------------------------------------------------------------//
                  }
               }
            }
            else {
      //         echo "<br>0 results<br>";
            }
            for ($x = 0; $x <= $howmany; $x++) {
               //////echo "(".$this->in_n_out[$x][0].")(".$this->in_n_out[$x][1].")(".$this->in_n_out[$x][2].")(".$this->in_n_out[$x][3].")(".$this->in_n_out[$x][4].")(".$this->in_n_out[$x][5].")(".$this->in_n_out[$x][6].")(".$this->in_n_out[$x][7].")";
               //////echo "<br>";
            }
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // ----------------------------  get_parame_n_resanu -----------------------//
      // ------------------------------------------------------------------------//
      public function get_parame_n_resanu() {

         $this->ws_sql =	"SELECT
										sirh.tbl_b_parame.aniocale,
										sirh.tbl_b_parame.numperio,
										sirh.tbl_b_parame.nu_panio
									FROM
										sirh.tbl_b_parame
									ORDER BY
										sirh.tbl_b_parame.aniocale DESC,
										sirh.tbl_b_parame.nu_panio DESC;";

			$this->ws_res = $this->ws_conn->query($this->ws_sql);
			if (!$this->ws_res) {
				die("MySQL Query resanu failed\n");
			}

			$this->ws_row = $this->ws_res->fetch_assoc();

			$this->ws_aniocale = $this->ws_row['aniocale'];
			$this->ws_nu_panio = $this->ws_row['nu_panio'];
			$this->ws_numperio = $this->ws_row['numperio']-4;

         echo "2(" .$this->ws_aniocale. ")(" .$this->ws_row['numperio']. ")(" .$this->ws_nu_panio. ")\n ";

         $this->ws_sql = sprintf("
                  SELECT
                     sirh.tbl_b_resanu.rpe,
                     sirh.tbl_b_resanu.cl_afect,
                     sirh.tbl_b_resanu.numperio,
                     sirh.tbl_b_resanu.aniocale,
                     sirh.tbl_b_resanu.importe,
                     sirh.tbl_b_resanu.cl_nomin,
                     sirh.tbl_b_resanu.tiempo,
                     sirh.tbl_b_resanu.parprop,
                     sirh.tbl_b_resanu.tipoafe,
                     sirh.tbl_b_resanu.nu_panio,
                     sirh.tbl_b_resanu.gravatra,
                     sirh.tbl_b_resanu.gravacfe,
                     sirh.tbl_b_resanu.exento
                  FROM
                     sirh.tbl_b_resanu
                  WHERE
                     (((sirh.tbl_b_resanu.aniocale)=%s) AND ((sirh.tbl_b_resanu.numperio)>=%s))
                  ORDER BY
                     sirh.tbl_b_resanu.numperio DESC,
                     sirh.tbl_b_resanu.nu_panio DESC;
                     ", $this->ws_aniocale, $this->ws_numperio);

         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if (!$this->ws_res) {
            die("MySQL Request SELECT (tbl_personal.incidencias Failed: (" . $this->ws_res . ")\n\n");
         }
         else {
            return $this->ws_res;
         }

      }
      // ------------------------------------------------------------------------//
      // ----------------------------  get_estame -----------------------//
      // ------------------------------------------------------------------------//
      public function get_estame() {
         $this->ws_sql = "
               SELECT
                  sirh.tbl_estame.RPE,
                  sirh.tbl_estame.NombreC,
                  sirh.tbl_estame.ApPat,
                  sirh.tbl_estame.ApMat,
                  sirh.tbl_estame.Nombre,
                  sirh.tbl_estame.RFC,
                  sirh.tbl_estame.CURP,
                  sirh.tbl_estame.IMSS,
                  sirh.tbl_estame.ECivil,
                  sirh.tbl_estame.Sexo,
                  sirh.tbl_estame.NDepend,
                  sirh.tbl_estame.CveEscol,
                  sirh.tbl_estame.CveIdioma,
                  sirh.tbl_estame.CveTpoContr,
                  sirh.tbl_estame.FchIngre,
                  sirh.tbl_estame.FchAntig,
                  sirh.tbl_estame.DiasNoComp,
                  sirh.tbl_estame.DiasPJub,
                  sirh.tbl_estame.CvePstoTit,
                  sirh.tbl_estame.DescrPstoTit,
                  sirh.tbl_estame.SalDiario,
                  sirh.tbl_estame.CompDesemp,
                  sirh.tbl_estame.TmpoExtConst,
                  sirh.tbl_estame.JorNoct,
                  sirh.tbl_estame.SalTot,
                  sirh.tbl_estame.CveJorParam,
                  sirh.tbl_estame.OpOtrasComp,
                  sirh.tbl_estame.CompSeIntegra,
                  sirh.tbl_estame.CveRamaAct,
                  sirh.tbl_estame.FchOcupPzaTit,
                  sirh.tbl_estame.AreaResp,
                  sirh.tbl_estame.CveSitLab,
                  sirh.tbl_estame.FchSitLab,
                  sirh.tbl_estame.FchJub,
                  sirh.tbl_estame.FchFid,
                  sirh.tbl_estame.CvePlzaTit,
                  sirh.tbl_estame.CveUbic,
                  sirh.tbl_estame.ObligaDeclPat,
                  sirh.tbl_estame.FchAltaPadron,
                  sirh.tbl_estame.FchActualReg,
                  sirh.tbl_estame.Mochila
               FROM
                  sirh.tbl_estame;
            ";

         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if (!$this->ws_res) {
            die("MySQL Request SELECT (sirh.tbl_estame Failed: (" . $this->ws_res . ")\n\n");
         }
         else {
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // ----------------------------  get_incidencia -----------------------//
      // ------------------------------------------------------------------------//
      public function get_incidencias() {

         //$ws_sql = "SELECT COUNT(*) FROM personal.incidencias;";
         //$ws_res = $this->ws_conn->query($this->ws_sql);
         //$this->ny_nrecs = mysqli_num_rows($ws_res);
         //echo "fgfgfgfgfgfgfgfgfgfgf";

         $this->ws_sql = "
               SELECT personal.incidencias.rpe,
                  personal.incidencias.numplaza,
                  personal.incidencias.cl_incid,
                  personal.incidencias.fe_ininc,
                  personal.incidencias.fe_teinc,
                  personal.incidencias.refincid,
                  sirh.tbl_c_incide.incidenc,
                  @hmdays:=(datediff(personal.incidencias.fe_teinc, personal.incidencias.fe_ininc)+1) as hmdays
               FROM personal.incidencias
                  INNER JOIN sirh.tbl_c_incide
                  ON personal.incidencias.cl_incid = sirh.tbl_c_incide.cl_incid
               ORDER BY
                  personal.incidencias.fe_ininc desc,
                  personal.incidencias.fe_teinc,
                  personal.incidencias.cl_incid,
                  personal.incidencias.rpe;
            ";

         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if (!$this->ws_res) {
            die("MySQL Request SELECT (tbl_personal.incidencias Failed: (" . $this->ws_res . ")\n\n");
         }
         else {
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // ----------------------------  set_incidencia -----------------------//
      // ------------------------------------------------------------------------//
      public function set_incidencia($rpe, $desde, $hasta) {
         echo "0-----------------------";
         echo '<br> ';
         $this->ws_desde = $desde;
         $this->ws_hasta = $hasta;
         $status = "n";
         //while ($status == "n") ===
         $this->ws_sql = "
               SELECT personal.incidencias.rpe,
                  personal.incidencias.fe_ininc,
                  personal.incidencias.fe_teinc,
                  personal.incidencias.cl_incid,
                  personal.incidencias.refincid,
                  sirh.tbl_c_incide.incidenc,
                  @hmdays:=(datediff(personal.incidencias.fe_teinc, personal.incidencias.fe_ininc)+1) as hmdays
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
                  personal.incidencias.refincid,
                  sirh.tbl_c_incide.incidenc
               ORDER BY
                  personal.incidencias.rpe,
                  personal.incidencias.fe_ininc,
                  personal.incidencias.fe_teinc,
                  personal.incidencias.cl_incid;
            ";
      /*
         Array (
            [0] => Array (
               [0] => 2023-08-30
               [1] => 2023-08-30
               [2] => 050
               [3] => FOL.855736
               [4] => PERMISO PARTICULAR /AA
               [5] => 1
            )
            [1] => Array (
               [0] => 2023-09-01
               [1] => 2023-09-01
               [2] => 050
               [3] => FOL.855473
               [4] => PERMISO PARTICULAR /AA
               [5] => 1
            )
            [2] => Array (
               [0] => 2023-09-04
               [1] => 2023-09-04
               [2] => 050
               [3] => FOL.855477
               [4] => PERMISO PARTICULAR /AA
               [5] => 1
            )
         )
      */
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         //echo "1-----------------------";
         //echo '<br> ';
         //echo "---(".$rpe.")---";
         //echo '<br> ';
         //echo "---(".$desde.")---";
         //echo '<br> ';
         //echo "---(".$hasta.")---";
         //echo '<br> ';
         if (!$this->ws_res) {
            die("MySQL Request SELECT (tbl_personal_incidencias Failed: (" . $this->ws_res . ")\n\n");
         }
         else {
            //echo "---(" .$this->ws_sql. ")---";
            //echo '<br> ';
         }

         echo "2-----------------------";
         echo '<br> ';
         echo "---(" .$this->ws_res->num_rows. ")---";
         echo '<br> ';
         //if ($this->ws_res->num_rows > 0) ===
            //$status = "y";
         //===
         //else ===
            //$ws_currhasta = new DateTime($hasta);
            //$ws_convhasta = $ws_currhasta->sub(new DateInterval('P1D'));
            //$hasta = $ws_convhasta->format('Y-m-d');
         //===
         //if ($desde == $hasta) ===
            //$status = "y";
         //===
         //else ===
         //===
         //===

         if ($this->ws_res->num_rows > 0) {
            echo "3-----------------------";
            echo '<br> ';
            $i = 0;
            while($this->ws_row = $this->ws_res->fetch_assoc()) {
               //echo "4-----------------------";
               //echo '<br> ';
               $incidencias[$i][0] = $this->ws_row["fe_ininc"];
               $incidencias[$i][1] = $this->ws_row["fe_teinc"];
               $incidencias[$i][2] = $this->ws_row["cl_incid"];
               $incidencias[$i][3] = $this->ws_row["refincid"];
               $incidencias[$i][4] = $this->ws_row["incidenc"];
               $incidencias[$i][5] = $this->ws_row["hmdays"];
               $dsd = $this->ws_row["fe_ininc"];
               $hst = $this->ws_row["fe_teinc"];
               $cl_incid = $this->ws_row["cl_incid"];
               $refincid = $this->ws_row["refincid"];
               $incidenc = $this->ws_row["incidenc"];
               $fchdsd = new DateTime($this->ws_row["fe_ininc"]);
               $fchhst = new DateTime($this->ws_row["fe_teinc"]);
               //$hmdays = new DateTime($this->ws_row["hmdays"]);
               $interval = $fchdsd->diff($fchhst);
               //$ndays = $interval->days+1;
               //echo "42-----------------------";
               //echo '<br> ';
               $ndays = $this->ws_row["hmdays"];
               //echo "43-----------------------";
               //echo '<br> ';
               echo '---- ndays: ('. $ndays.')-----<br>';
               echo '<br> ';
      // ------------------------------------------------------------------------//
               //$incide = array();
               //echo "a---dsd--(".$dsd.")-------";
               //echo '<br> ';
               //echo "b---hst--(".$hst.")-------";
               //echo '<br> ';
               //echo "5-----------------------";
               //echo '<br> ';
               $i++;
               echo "=== i=== (" .$i. ")";
            echo '<br> ';
            }
         }
            //print_r($incidencias);
            //echo '<br> ';
            echo "--cnt incidencias e incide: (" .count($incidencias). ")(" .count($this->incide). ")" ;
            echo '<br> ';
            for ($i=0; $i <= count($incidencias); $i++) {
               echo "=== incidencia desde y ndays === (" .$dsd. ")(" .$ndays. ")";
               echo '<br> ';
               $dsd = $incidencias[$i][0];
               for ($ff=0; $ff <= ndays; $ff++) {
                  echo "=== ff1 incide e incidencia desde === (" .$ff. ")(".$dsd. ")(" .$incidencias[$ff][0]. ")";
                  echo '<br> ';
                  $incide[$ff][0] = $dsd;
                  $incide[$ff][1] = $incidencias[$ff][cl_incid];
                  $incide[$ff][2] = $incidenc;
                  $incide[$ff][3] = $refincid;
                  $ws_currdesde = new DateTime($dsd);
                  $ws_convdesde = $ws_currdesde->add(new DateInterval('P1D'));
                  $dsd = $ws_convdesde->format('Y-m-d');
                  echo "=== ff2 incide e incidencia desde === (" .$ff. ")(".$dsd. ")(" .$incidencias[$ff][0]. ")";
                  echo '<br> ';
                  //echo "a---dsd--(".$dsd.")-------";
                  //echo '<br> ';
               }
               //echo "6-----------------------";
               //echo '<br> ';
               //$incide[$ff][0] = $dsd;
               //$incide[$ff][1] = $cl_incid;
               //$incide[$ff][2] = $incidenc;
               //$incide[$ff][3] = $refincid;
            }
               print_r($incide);
               echo '<br> ';

               //for ($ff=0; $ff<count($incide); $ff++) {
                  //print "---incide: 0(" .$incide[$ff][0]. ") 1(" .$incide[$ff][1]. ") 2(" .$incide[$ff][2]. ") 3(" .$incide[$ff][3]. ")"; 
                  //echo '<br> ';
               //}
               //echo '<br> ';
               exit();
      // ------------------------------------------------------------------------//
               $this->i = 0;
               do {
                  if (strcmp($this->ws_row["fe_ininc"], $this->arr_fecha[$this->i]) == 0) {
                     if ($this->arr_cl_incid[$this->i] == null) {
                        $this->arr_cl_incid[$this->i] = $this->ws_row["cl_incid"];
                        if ($ndays > 1) {
                           $this->arr_dscr_incid[$this->i] = $this->ws_row["incidenc"] . "&nbsp&nbsp" . $ndays . "&nbsp&nbspdías";
                        } else {
                           $this->arr_dscr_incid[$this->i] = $this->ws_row["incidenc"] . "&nbsp&nbsp" . $ndays . "&nbsp&nbspdía";
                        }
                        $this->i++;
                        break;
                     }
                     else {
                     }
                  }
                  else {
                  }
                  $this->i++;
               } while (
                  ($this->arr_fecha[$this->i] <> null)
               );

               $howmany = 31 + $this->over_checks_cnt;
               //for ($i = 0; $i <= $howmany; $i++) ===
                  //echo "===(".$incide[$i][0],")==="; 
                  //echo '<br>';
               //===
            //////====
               for ($x = 0; $x <= $howmany; $x++) {
               }
         //////===
         //////else ===
         //////===
      // ------------------------------------------------------------------------//
         //if (strcmp($incide[$i][0], $this->in_n_out[$i][1]) == 0) ===
            //$this->in_n_out[$i][5] = $cl_incid;
            //$this->in_n_out[$i][6] = $refincid;
         //===
         //else ===
         //===

         //echo ' -----------------------------------------------------------';
         //echo '<br>';
         //echo "---(". count($this->in_n_out) .")---"; 
         //echo '<br>';
         //echo "___(". count($incide) .")___"; 
         //echo '<br>';
         //echo ' -----------------------------------------------------------';
         //echo '<br>';
         for ($ii = 0; $ii < count($this->in_n_out); $ii++) {
            for ($jj = 0; $jj < count($incide); $jj++) {
               //echo "___(".$this->in_n_out[$ii][1].")(".$incide[$jj][0].")___";
               //echo '<br> ';
               if ($this->in_n_out[$ii][1] == $incide[$jj][0]) {
                  //echo 'ok';
                  //echo '<br> ';
                  $this->in_n_out[$ii][5] = $incide[$jj][1];
                  if ($incide[$jj][1] == "020" or $incide[$jj][1] == "021" or $incide[$jj][1] == "050")
                     $this->in_n_out[$ii][6] = $incide[$jj][2];
                  else
                     $this->in_n_out[$ii][6] = $incide[$jj][3];
               }
               else {
                  //echo 'nook';
                  //echo '<br> ';
               }
            }
         }
         //print_r($this->in_n_out);
         //echo '<br> ';
         for ($ff=0; $ff<count($in_n_out); $ff++) {
               echo "---in_n_out: 0(" .$in_n_out[$ff][0]. ") 1(" .$in_n_out[$ff][1]. ") 2(" .$in_n_out[$ff][2]. ") 3(" .$in_n_out[$ff][3]. ") 4(" .$in_n_out[$ff][4]. ") 5(" .$in_n_out[$ff][5]. ") 6(" .$in_n_out[$ff][6]. ") 7(" .$in_n_out[$ff][7]. ")"; 
               echo '<br> ';
         }
      /*
       * ooooooooooooooooooooooooo
      */

      // ------------------------------------------------------------------------//
         return $this->ws_res;
      }
      // ------------------------------------------------------------------------//
      // ----------------------------  get_ws_user ------------------------------//
      // ------------------------------------------------------------------------//
      public function get_ws_user($email) {
         echo "fnc(" . $email . ")<br>";
         $this->ws_sql = "SELECT tf_id, tf_email, tf_password FROM tbl_Users WHERE tf_email = '$email'";
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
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
      public function get_personal($desp) {
         switch ($desp) {
            case "a":
               $this->ws_sql = "SELECT
                                    rpe,
                                    nombre,
                                    turno
                               FROM
                                    personal.empleados where (turno <> '0' and turno <> '8')
                              ORDER BY
                                    turno desc, rpe asc";
            break;
            case "b":
               $this->ws_sql = "SELECT
                                    rpe,
                                    nombre,
                                    turno
                               FROM
                                    personal.empleados where (turno <> '0' and turno <> '8')
                              ORDER BY
                                    turno desc, nombre";
            break;
         };
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if (!$this->ws_res) {
            die("MySQL Request SELECT (tbl_personal.empleados Failed: (" . $this->ws_res . ")\n\n");
         }
         else {
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // ----------------------  get_ws_error() ---------------------------------//
      // ------------------------------------------------------------------------//
      public function get_ws_error() {
         return $this->ws_conn->error;
      }
      // ------------------------------------------------------------------------//
      // ----------------------  insert_ws_User ---------------------------------//
      // ------------------------------------------------------------------------//
      public function insert_ws_user($email, $password) {
         $this->ws_sql = "INSERT INTO
                              sirh.tbl_Users(tf_id,
                              tf_email,
                              tf_password)
                           VALUES
                              (null,
                              '$email',
                              '$password')";

         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // ------------------------  cln_tbl_personal_antiq-- -----------------------//
      // ------------------------------------------------------------------------//
      public function cln_tbl_personal_antiq() {
         $this->ws_sql = "TRUNCATE TABLE
                              sirh.tbl_personal_antiq";

         $this->ws_resO = $this->ws_conn->query($this->ws_sql);
         if (!$this->ws_resO) {
            die("MySQL Request TRUNCATE Failed: (" . $this->ws_resO . ")\n\n");
         }
         else {
            return $this->ws_resO;
         }
      }
      // ------------------------------------------------------------------------//
      // ------------------------  insert_tbl_personal   ------------------------------//
      // ------------------------------------------------------------------------//
      public function insert_tbl_personal($personal) {
         $this->ws_sql = "INSERT INTO
                              sirh.tbl_personal_antiq
                              (
                                 tf_rpe,
                                 tf_zs,
                                 tf_Antiq,
                                 tf_AntiqY,
                                 tf_AntiqM,
                                 tf_Age,
                                 tf_AgeY,
                                 tf_AgeM,
                                 tf_Depart,
                                 tf_DepartY,
                                 tf_DepartM
                              )
                           VALUES ('";
									$this->ws_sql .= $personal["rpe"];
									$this->ws_sql .= "','";
									$this->ws_sql .= $personal["zs"];
									$this->ws_sql .= "','";
									$this->ws_sql .= $personal["antiq"];
									$this->ws_sql .= "','";
									$this->ws_sql .= $personal["antiqY"];
									$this->ws_sql .= "','";
									$this->ws_sql .= $personal["antiqM"];
									$this->ws_sql .= "','";
									$this->ws_sql .= $personal["age"];
									$this->ws_sql .= "','";
									$this->ws_sql .= $personal["ageY"];
									$this->ws_sql .= "','";
									$this->ws_sql .= $personal["ageM"];
									$this->ws_sql .= "','";
									$this->ws_sql .= $personal["depart"];
									$this->ws_sql .= "','";
									$this->ws_sql .= $personal["departY"];
									$this->ws_sql .= "','";
									$this->ws_sql .= $personal["departM"];
									$this->ws_sql .= "')";

         printf("(%s)-(%s)-(%s)-(%s)-(%s)-(%s)-(%s)-(%s)-(%s)-(%s)-(%s)\n", $personal["rpe"], $personal["zs"], $personal["antiq"], $personal["antiqY"], $personal["antiqM"], $personal["age"], $personal["ageY"], $personal["ageM"], $personal["depart"], $personal["departY"], $personal["departM"]);

         $this->ws_resO = $this->ws_conn->query($this->ws_sql);
         if (!$this->ws_resO) {
            die("MySQL Request INSERT tbl_personal_antiq Failed: (" . $this->ws_resO . ")\n\n");
         }
         else {
            return $this->ws_resO;
         }
      }
      // ------------------------------------------------------------------------//
      // ------------------------  get_zs   -------------------------------------//
      // ------------------------------------------------------------------------//
      public function get_zs($date) {
         $fch1 = "2001-";
         $fch1 = $fch1 . substr($date, 5, 5);
         $fch = new DateTime($fch1);

         $row = 0;
         while ($row < 13) {
            $dsd = new DateTime($this->zs[$row][1]);
            $hst = new DateTime($this->zs[$row][2]);
            if (($fch >= $dsd) && ($fch <= $hst)) {
               return $this->zs[$row][0];
            }
            else {
      //				if (($fch >= $dsd) && ($fch >= $hst)) {
      //					return $this->zs[$row][0];
      //				} else {
                  $row++;
            }
         }
      //		}
      }
   // ------------------------------------------------------------------------//
   // -----------------------------  get_registro -----------------------//
   // ------------------------------------------------------------------------//
      public function get_registro_for_oddchecks($rpe) {
         $ws_sql = "SELECT
                        personal.registro.id,
                        personal.registro.rpe,
                        sirh.tbl_personal_basicdat.tf_Nombrec,
                        personal.registro.fecha,
                        personal.registro.hora,
                        personal.registro.horadec,
                        personal.registro.observa,
                        personal.registro.origen
--                        personal.registro.fecha >= '2023-06-18'
--                        personal.registro.fecha <= '2023-07-03'
                     FROM
                        personal.registro
                     LEFT JOIN
                        sirh.tbl_personal_basicdat
                     ON
                        personal.registro.rpe = sirh.tbl_personal_basicdat.tf_rpe
                     WHERE (
--                        (((personal.registro.fecha >= '2023-01-01')
--                     AND
--                        (personal.registro.fecha <= '2023-12-31'))
--                     AND
                        (personal.registro.rpe = '$rpe'))
                     ORDER BY
                        personal.registro.rpe asc,
                        personal.registro.fecha asc,
                        personal.registro.horadec asc;";

         $this->ws_sql = $ws_sql;
   //      echo "<br>";
   //      echo "(". $this->ws_sql . ")";
   //      echo "<br>";
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // -------------------------------  upd_registro --------------------------//
      // ------------------------------------------------------------------------//
      public function upd_registro($ws_origen, $ws_id) {
//         echo "\n";
//         echo "(". $ws_origen . ")(" . $ws_id . ")\n";
//         echo "\n";
         $ws_sql   = "UPDATE
                        personal.registro
                     SET
                        origen = '$ws_origen'
                     WHERE
                        id = '$ws_id';";
//         echo "\n";
//         echo "(". $ws_sql . ")\n";
//         echo "\n";
         $ws_res = $this->ws_conn->query($ws_sql);
         if (!$ws_res) {
            die("UPDATE personal.registro Failed: (" . $ws_res . ")(" . $ws_sql . ")\n");
         }
         else {
            return $ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // -------------------------------  del_registro --------------------------//
      // ------------------------------------------------------------------------//
      public function del_registro($ws_id) {
         $ws_sql   = "DELETE FROM
                        personal.registro
                     WHERE
                        id = '$ws_id';";
         $ws_res = $this->ws_conn->query($ws_sql);
         if (!$ws_res) {
            die("UPDATE personal.registro Failed: (" . $ws_res . ")(" . $ws_sql . ")\n");
         }
         else {
            return $ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // -------------------------------  get_group_rpe_registro  ---------------//
      // ------------------------------------------------------------------------//
      public function get_group_rpe_registro() {
         $ws_sql   = "SELECT
                        personal.registro.rpe
                     FROM
                        personal.registro
                     GROUP BY
                        personal.registro.rpe
                     ORDER BY
                        personal.registro.rpe
                     LIMIT 1000000;";
         $ws_res = $this->ws_conn->query($ws_sql);
         if (!$ws_res) {
            die("GROUP personal.registro Failed: (" . $ws_res . ")(" . $ws_sql . ")\n");
         }
         else {
            return $ws_res;
         }
      }
   }
?>

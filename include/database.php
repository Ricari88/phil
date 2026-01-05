<?php

   class ConnDB {

      // -------------------------
      public $ws_host	    = '10.43.48.21';
      public $ws_dbname   = 'sirh';
      public $ws_user	    = 'consic';
      public $ws_password = 'C@p@.22';
      public $fp = "";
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

      //////public $checks          = array (array("","","",0,"",0,0,0));
      public $checks          = array (array("","","","",0,0,0,"","",0));
      public $block           = array (array("","","",0,"",0,0,0));
      public $iincide         = array (array("","","",""));
      public $incidencias     = array (array("", "", "", "", "". ""));
      public $incidents       = array (array("", "", "", "", "". ""));
      //////public $arry_cl_incid   = array (array("", ""));
      //////public $arry_refincid   = array (array("", ""));
      //////public $arry_incidenc   = array (array("", ""));
      //////public $arry_hmdays     = array (array("", ""));

      public $ws_chks_data = array(array("", "", 0, "", ""));
      public $ws_filenm = "";

      public $ws_dayofweek = array(
                                 "<u><b><i>DOMINGO</i></b></u>",
                                 "lunes",
                                 "martes",
                                 "miércoles",
                                 "jueves",
                                 "viernes",
                                 "<u><b><i>SÁBADO</i></b></u>"
      );
      public $ws_dayofweek_nonbolt = array(
                                 "DOMINGO",
                                 "lunes",
                                 "martes",
                                 "miércoles",
                                 "jueves",
                                 "viernes",
                                 "SÁBADO"
      );

      public $ws_turno = array(
                                 "",
                                 "Delegación",
                                 "Turnos Delegación",
                                 "Confianza",
                                 "",
                                 "",
                                 "Sección",
                                 "Temporal"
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

      //  dia, fecha, hora, observa, turno, cl_incid, dscr_incid, id
      public $personal = array(
                  array("", "", "") 
            );
      public $in_n_out = array(
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0),
                  array("", "", "", "", "", "", "", 0)
            );
      public $over_checks = array(
                  array("", 0) 
            );
      public $table_for_pdf = array(
                  array("", "", "", "", "", "", "") 
            );
      public $over_checks_cnt = 0;
	
      public $arr_nchecks = array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
      public $arr_checks = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_day = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_fecha = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_hora = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_observa = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_turno = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_id = array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
      public $arr_cl_incid = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");
      public $arr_dscr_incid = array("","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","","");

      public $ws_nombre = "";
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
                               
      public $fileout = "";
      public function __construct() {
         //$fname = "fpdf";
         //$this->fname = $fname;
         //$this->fname = "fpdf";
         //$this->fout = "/home/sirh/data/tmpdata/" .$this->fname. ".txt";
         //////$this->fileout = "/home/sirh/data/tmp/fpdf/tuto/fpdf.txt";
         //////$this->fileout = "/Users/artxp/Sites/pers0nal/fpdf/tuto/rpe.txt";
         //$this->fileout = "/Users/artxp/Sites/pers0nal/rpe.txt";
         //$this->fileout = "/Users/artxp/Sites/pers0nal/" .$this->ws_rpe. ".txt";
         //$this->fileout = "/Users/artxp/Sites/pers0nal/" .$this->ws_filenm. ".pdf";


         //printf("fout: (%s)\n", $this->fout);
         //$this->fp = fopen($this->fileout, "w");
         //if (!$this->fp) {
            //echo '
            //<br>
            //Failed:&nbsp;&nbsp;&nbsp;&nbsp;
            //<br>';
            //die("failed open fileout\n");
         //}
         //else {
            ////echo ' <br> OK:&nbsp;&nbsp;&nbsp;&nbsp; <br>';
         //}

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
         //$this->ws_conn->close();  // object oriented

         //if ($this->fp) {
            //fclose($this->fp);
            //$this->fileout = "/Users/artxp/Sites/pers0nal/rpe.txt";
            //$txt = "mv /Users/artxp/Sites/pers0nal/rpe.txt /Users/artxp/Sites/pers0nal/" .$this->ws_rpe. ".txt";
            //$this->fileout = "/Users/artxp/Sites/pers0nal/" .$this->ws_rpe. ".txt";
            //shell_exec('mv  /Users/artxp/Sites/pers0nal/rpe.txt /home/sirh/data/tmp/tbl_'.$tname. '.txt');
            //shell_exec($txt);
            $txt = "php /Users/artxp/Sites/personal/php_pdf_fpdf.php " .$this->ws_rpe. ".txt >  /Users/artxp/Sites/personal/" .$this->ws_rpe. ".pdf";
            //shell_exec($txt);
         //}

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
            //$xxx = "UPDATE personal.registro SET personal.registro.horadec = Round(Hour(personal.registro.hora)+(Minute(personal.registro.hora)/60),4);";
            $xxx = "CALL horadec";
            $yyy = $this->ws_conn->query($xxx);
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // ----------------------------  get_ws_lispersonalnom-- -----------------------//
      // ------------------------------------------------------------------------//
      public function get_my_listpersonalnom($desp) {
         $this->ws_sql = "
                           SELECT personal.tbl_personal_rgcp.tf_rpe,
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
                           ON personal.tbl_personal_rgcp.tf_rpe = sirh.tbl_personal_basicdat.tf_rpe
                           WHERE ((personal.tbl_personal_rgcp.tf_secc <> NULL) OR (personal.tbl_personal_rgcp.tf_secc <> 'CONFIANZA'))";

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
               //checkcode
               //$this->ws_row = $this->ws_res->fetch_assoc();
               //$_SESSION['trns_catorcena'] = $this->ws_row['cat_cve'];
               //$_SESSION['trns_desde'] = $this->ws_row['cat_ini'];
               //$_SESSION['trns_hasta'] = $this->ws_row['cat_ter'];
               //$this->ws_catorcena = $this->ws_row['cat_cve'];
               //$this->ws_desde = $this->ws_row['cat_ini'];
               //$this->ws_hasta = $this->ws_row['cat_ter'];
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
                              personal.registro.turno,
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
                              personal.registro.turno,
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
                              (personal.registro.turno <> ''))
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
                              personal.registro.turno,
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
      //////public function get_trans_checks() {
         switch ($desp) {
            case "a":
               $ws_sql = "SELECT
                              personal.registro_tmp.ndx, 
                              personal.registro_tmp.rpe, 
                              personal.tbl_personal_rgcp.tf_cve_emp,
                              sirh.tbl_personal_basicdat.tf_Nombrec,
                              personal.registro_tmp.fecha,
                              personal.registro_tmp.hora,
                              personal.registro_tmp.observa, 
                              personal.registro_tmp.turno,
                              personal.tbl_personal_rgcp.tf_area,
                              personal.tbl_personal_rgcp.tf_nomina,
                              personal.tbl_personal_rgcp.tf_turno,
                              personal.tbl_personal_rgcp.tf_tc,
                              personal.tbl_personal_rgcp.tf_secc,
                              personal.tbl_personal_rgcp.tf_rtt
                           FROM
                              (personal.registro_tmp
                           LEFT JOIN
                              personal.tbl_personal_rgcp
                           ON
                              personal.registro_tmp.rpe = personal.tbl_personal_rgcp.tf_rpe)
                           LEFT JOIN
                              sirh.tbl_personal_basicdat
                           ON
                              tbl_personal_rgcp.tf_rpe = sirh.tbl_personal_basicdat.tf_rpe
                           WHERE
                              ((sirh.tbl_personal_basicdat.tf_Nombrec is not NULL) and
                               (LOCATE('Secc_177', personal.tbl_personal_rgcp.tf_secc, 1) > 0))
                           ORDER BY
                              personal.tbl_personal_rgcp.tf_secc asc,
                              personal.registro_tmp.rpe asc,
                              personal.registro_tmp.fecha asc,
                              personal.registro_tmp.horadec asc;";

            break;
            case "b":
               $ws_sql = "SELECT
                              personal.registro.ndx, 
                              personal.registro.rpe, 
                              personal.tbl_personal_rgcp.tf_cve_emp,
                              sirh.tbl_personal_basicdat.tf_Nombrec,
                              personal.registro.fecha,
                              personal.registro.hora,
                              personal.registro.observa, 
                              personal.registro.turno,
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
                              personal.registro.ndx, 
                              personal.registro.rpe, 
                              personal.tbl_personal_rgcp.tf_cve_emp,
                              sirh.tbl_personal_basicdat.tf_Nombrec,
                              personal.registro.fecha,
                              personal.registro.hora,
                              personal.registro.observa, 
                              personal.registro.turno,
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
                              personal.registro.ndx, 
                              personal.registro.rpe, 
                              personal.tbl_personal_rgcp.tf_cve_emp,
                              sirh.tbl_personal_basicdat.tf_Nombrec,
                              personal.registro.fecha,
                              personal.registro.hora,
                              personal.registro.observa, 
                              personal.registro.turno,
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
                        personal.tbl_personal_tmp.ndx,
                        personal.tbl_personal_tmp.cve_emp,
                        personal.tbl_personal_rgcp.rpe,
                        sirh.tbl_personal_basicdat.Nombrec,
                        personal.tbl_personal_tmp.fecha,
                        personal.tbl_personal_tmp.hora 
                  FROM
                        (personal.tbl_personal_tmp
                  LEFT JOIN
                        personal.tbl_personal_rgcp
                  ON
                        personal.tbl_personal_tmp.cve_emp = personal.tbl_personal_rgcp.tf_cve_emp)
                  LEFT JOIN
                        sirh.tbl_personal_basicdat
                  ON
                        personal.tbl_personal_rgcp.tf_rpe = sirh.tbl_personal_basicdat.tf_rpe
                  WHERE
                     (((personal.tbl_personal_rgcp.tf_rpe) Is Not Null)
                  AND
                     ((sirh.tbl_personal_basicdat.tf_Nombrec) Is Not Null))
                  ORDER BY
                     personal.tbl_personal_tmp.ndx;";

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
      // -----------------------------  get_turno -----------------------//
      // ------------------------------------------------------------------------//
      public function get_turno($i) {
         //return $this->arr_turno[$i];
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
         $this->ws_sql = "
                        SELECT
                           personal.registro.fecha, count(*) hmchks
                        FROM
                           personal.registro
                        WHERE
                           (personal.registro.rpe = '$rpe')
                        AND
                           ((personal.registro.fecha >= '$desde')
                        AND
                           (personal.registro.fecha <= '$hasta'))
                        GROUP BY
                           personal.registro.fecha
                        HAVING 
                           hmchks > 2
                        ORDER BY
                           personal.registro.fecha
                        ;";
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // ----------------------------- set_registro -----------------------------//
      // ------------------------------------------------------------------------//
      public function set_registro($rpe, $desde, $hasta) {
         $this->ws_desde = $desde;
         $this->ws_hasta = $hasta;
         $this->ws_sql = "
               SELECT
                  r.fecha, r.hora, r.observa, r.turno, r.ndx
               FROM
                  personal.registro r
               WHERE
                  ((r.rpe = '$rpe')
               AND
                  ((r.fecha >= '$desde')
               AND
                  (r.fecha <= '$hasta')))
               GROUP BY
                  r.fecha, r.hora, r.observa, r.turno, r.ndx;
               ";
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL Connection failed: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
            return $this->ws_res;
         }
      }
      // ------------------------------------------------------------------------//
      // ----------------------------  get_parame -------------------------------//
      // ------------------------------------------------------------------------//
      public function get_parame() {

         $this->ws_sql =	"SELECT
										sirh.tbl_b_parame.aniocale,
										sirh.tbl_b_parame.numperio,
										sirh.tbl_b_parame.nu_panio,
										sirh.tbl_b_parame.dscperio
									FROM
										sirh.tbl_b_parame
									ORDER BY
										sirh.tbl_b_parame.aniocale DESC,
										sirh.tbl_b_parame.nu_panio DESC;";

			$this->ws_res = $this->ws_conn->query($this->ws_sql);
			if (!$this->ws_res) {
				die("MySQL Query resanu failed\n");
			}
         else {
            return $this->ws_res;
         }

      }
      // ------------------------------------------------------------------------//
      // ----------------------------  get_resanu -----------------------//
      // ------------------------------------------------------------------------//
      public function get_resanu() {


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
                  ORDER BY
                     sirh.tbl_b_resanu.numperio DESC,
                     sirh.tbl_b_resanu.nu_panio DESC;");

         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if (!$this->ws_res) {
            die("MySQL Request SELECT (tbl_personal.resanu Failed: (" . $this->ws_res . ")\n\n");
         }
         else {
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
										sirh.tbl_b_parame.nu_panio,
										sirh.tbl_b_parame.dscperio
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
            die("MySQL Request SELECT (tbl_personal.resanu Failed: (" . $this->ws_res . ")\n\n");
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
         $status = "n";
         //while ($status == "n") ===
         $this->ws_sql = "
               SELECT
                  personal.incidencias.rpe,
                  personal.incidencias.fe_ininc,
                  personal.incidencias.fe_teinc,
                  personal.incidencias.cl_incid,
                  personal.incidencias.refincid,
                  sirh.tbl_c_incide.incidenc,
                  @hmdays:=(datediff(personal.incidencias.fe_teinc,
                  personal.incidencias.fe_ininc)+1) as hmdays
               FROM personal.incidencias
               INNER JOIN
                  sirh.tbl_c_incide
               ON
                  personal.incidencias.cl_incid = sirh.tbl_c_incide.cl_incid
               WHERE
                  ((personal.incidencias.rpe = '$rpe') AND
                   ((personal.incidencias.fe_ininc >= '$desde') AND
                    (personal.incidencias.fe_ininc <= '$hasta')))
                  -- (personal.incidencias.rpe = '$rpe')
                  -- (
                  -- (personal.incidencias.rpe = '$rpe') AND
                  -- (('$desde' >= personal.incidencias.fe_ininc) and ('$desde' <= personal.incidencias.fe_teinc))
                  -- )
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

         $this->ws_res = $this->ws_conn->query($this->ws_sql);

         if (!$this->ws_res) {
            die("MySQL Request SELECT (tbl_personal_incidencias Failed: (" . $this->ws_res . ")\n\n");
         }
         else {
            return $this->ws_res;
         }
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
               $this->ws_sql = "
                              SELECT
                                 rpe,
                                 nombre,
                                 turno
                              FROM
                                 personal.empleados where (turno = '6')
                              ORDER BY
                                 turno desc, rpe asc;";
            break;
            case "b":
               $this->ws_sql = "
                              SELECT
                                 rpe,
                                 nombre,
                                 turno
                              FROM
                                 -- personal.empleados where (turno = '1' or turno = '2')
                                 personal.empleados where (turno = '1')
                              ORDER BY
                                 turno desc, rpe asc;";
            break;
            case "c":
               $this->ws_sql = "
                              SELECT
                                 rpe,
                                 nombre,
                                 turno
                              FROM
                                 personal.empleados where (turno = '2')
                              ORDER BY
                                 turno desc, rpe asc;";
            break;
            case "d":
               $this->ws_sql = "
                              SELECT
                                 rpe,
                                 nombre,
                                 turno
                              FROM
                                 personal.empleados where (turno = '3')
                              ORDER BY
                                 turno desc, rpe asc;";
            break;
            case "e":
               $this->ws_sql = "
                              SELECT
                                 rpe,
                                 nombre,
                                 turno
                              FROM
                                 personal.empleados where (turno = '4')
                              ORDER BY
                                 turno desc, rpe asc;";
            break;
            case "f":
               $this->ws_sql = "
                              SELECT
                                 rpe,
                                 nombre,
                                 turno
                              FROM
                                 personal.empleados where (turno <> '0' and turno <> '8' and turno <> '')
                              ORDER BY
                                 turno desc, rpe asc;";
            break;
            case "g":
               $this->ws_sql = "
                              SELECT
                                 rpe,
                                 nombre,
                                 turno
                              FROM
                                 personal.empleados where (turno <> '0' and turno <> '8' and turno <> '')
                              ORDER BY
                                 turno desc, nombre;";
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
      // ----------------------  get_personal_turnos ----------------------------//
      // ------------------------------------------------------------------------//
      public function get_personal_turnos($desp) {
         switch ($desp) {
            case "a":
               $this->ws_sql = "
                              SELECT
                                 rpe,
                                 nombre,
                                 turno
                              FROM
                                 personal.empleados
                              WHERE
                                 (turno = '6')
                              ORDER BY
                                 turno desc, rpe asc;
                              ";
            break;
            case "b":
               $this->ws_sql = "
                              SELECT
                                 rpe,
                                 nombre,
                                 turno
                              FROM
                                 personal.empleados
                              WHERE
                                 (turno = '1')
                              ORDER BY
                                 turno desc, nombre";
            break;
            case "c":
               $this->ws_sql = "
                              SELECT
                                 rpe,
                                 nombre,
                                 turno
                              FROM
                                 personal.empleados
                              WHERE
                                 (turno = '2')
                              ORDER BY
                                 turno desc, rpe asc";
            break;
            case "d":
               $this->ws_sql = "
                              SELECT
                                 rpe,
                                 nombre,
                                 turno
                              FROM
                                 personal.empleados
                              WHERE
                                 (turno <> '0' and turno <> '8' and turno <> '')
                              ORDER BY
                                 turno desc, rpe asc";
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
   // -----------------------------  get_registro_for_oddchecks_full --------------//
   // ------------------------------------------------------------------------//
      public function get_registro_for_oddchecks_full($rpe) {
         $ws_sql = "SELECT
                        personal.registro.rpe,
                        personal.registro.fecha,
                        personal.registro.hora,
                        personal.registro.horadec,
                        personal.registro.observa,
                        personal.registro.ndx
                     FROM
                        personal.registro
                     WHERE
                        personal.registro.rpe = '$rpe'
                     ORDER BY
                        personal.registro.rpe,
                        personal.registro.fecha,
                        personal.registro.horadec;";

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
   // -----------------------------  get_registro_for_badchecks --------------//
   // ------------------------------------------------------------------------//
      public function get_registro_for_badchecks($rpe) {
         $ws_sql = "SELECT
                        personal.registro_tmp.rpe,
                        personal.registro_tmp.fecha,
                        personal.registro_tmp.hora,
                        personal.registro_tmp.hora_s,
                        personal.registro_tmp.turno,
                        personal.registro_tmp.horadec,
                        personal.registro_tmp.dotw,
--                        personal.registro_tmp.secc,
                        personal.registro_tmp.observa,
                        personal.registro_tmp.ndx
                     FROM
                        personal.registro_tmp
                     WHERE
                        (personal.registro_tmp.rpe = '$rpe') 
                     ORDER BY
                        personal.registro_tmp.rpe,
                        personal.registro_tmp.fecha,
                        personal.registro_tmp.horadec;";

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
   // -----------------------------  update_record_full -----------------------//
   // ------------------------------------------------------------------------//
      public function update_record_full($in_n_no_out) {
         $texto = "Entrada sin salida";
         $ws_sql = "UPDATE
                        personal.registro
                     SET
                        personal.registro.observa = '$in_n_no_out[3]'
                     WHERE
                        personal.registro.ndx = '$in_n_no_out[2]';";

         $this->ws_sql = $ws_sql;
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL UPDATE registro_tmp: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
            return $this->ws_res;
         }
      }
   // ------------------------------------------------------------------------//
   // -----------------------------  update_record -----------------------//
   // ------------------------------------------------------------------------//
      public function update_record($in_n_no_out) {
         $texto = "Entrada sin salida";
         $ws_sql = "UPDATE
                        personal.registro_tmp
                     SET
                        personal.registro_tmp.observa = '$in_n_no_out[3]'
                     WHERE
                        personal.registro_tmp.ndx = '$in_n_no_out[2]';";

         $this->ws_sql = $ws_sql;
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         if ($this->ws_conn->connect_error) {
            die("MySQL UPDATE _registro_tmp: " . $this->conn->connect_error) . "<br><br>";
         }
         else {
            return $this->ws_res;
         }
      }
// ------------------------------------------------------------------------//
// -----------------------------  update_record_on_tracks -----------------------//
// ------------------------------------------------------------------------//
   public function update_record_on_tracks($track) {
      $texto = "Entrada sin salida";
      $ws_sql = "UPDATE
                     personal.registro_tmp
                  SET
                     personal.registro_tmp.track = '$track'";

      /////$ws_sql = $ws_sql;
      $this->ws_res = $this->ws_conn->query($ws_sql);
      if ($this->ws_conn->connect_error) {
         die("MySQL UPDATE _registro_tmp: " . $this->conn->connect_error) . "<br><br>";
      }
      else {
         return $this->ws_res;
      }
   }
   // ------------------------------------------------------------------------//
   // ---------------------------------  gen_card ----------------------------//
   // ------------------------------------------------------------------------//
   public function gen_card($rpe) {
      //////echo "001 (" .$rpe. ")========================";
      //////echo "<br>";
      //$ws_sirh = new ConnDB();
      //$ws_rpe=@$_GET["rpe"];
      //////$ws_rpe=@$_GET["rpe"];
      $ws_rpe  =  $rpe;
      //////$rpe=@$_GET["rpe"];
      //////$personal = $_SESSION['personal'];
      //$ws_catorcena = $ws_sirh->ws_catorcena;
      $ws_catorcena = $_SESSION['trns_catorcena'];
      //////echo "002 (" .$ws_catorcena. ")=========================";
      //////echo "<br>";
      $ws_dayofweek = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
      //////for ($yy=0;$yy<$xx;$yy++) {
         //////if ($rpe == $personal[$yy][0]) {
            //////break;
         //////}
      //////}
      //////if ($porn == "n")
         //////if (($yy+1)  == $xx)
            //////$rpe = $personal[$yy][0];
         //////else
            //////$rpe = $personal[$yy+1][0];
      //////else
         //////if ($porn == "p")
            //////if ($yy  <> 0)
               //////$rpe = $personal[$yy-1][0];
            //////else
               //////$rpe = $personal[$yy][0];
         //////else
            //////$rpe = $personal[$yy][0];
      //////$ws_rpe = $rpe;
      //echo "01 (" .$ws_catorcena). "=========================";
      //echo "<br>";


      
      //////echo "01 (" .$ws_rpe. ")=========================";
      //////echo "<br>";
      $ws_result = $this->get_name($ws_rpe);
      //////echo "02 =========================";
      //////echo "<br>";
      $ws_row = $ws_result->fetch_assoc();
      //////echo "03 =========================";
      //////echo "<br>";
      $ws_desde = $_SESSION['trns_desde'];
      $ws_hasta = $_SESSION['trns_hasta'];
      $ws_currdesde = new DateTime($ws_desde);
      $ws_currhasta = new DateTime($ws_hasta);
      $ws_convdesde = $ws_currdesde->sub(new DateInterval('P1D'));
      $ws_convhasta = $ws_currhasta->add(new DateInterval('P1D'));
      $ws_desde1less = $ws_convdesde->format('Y-m-d');
      $ws_hasta1plus = $ws_convhasta->format('Y-m-d');
      $ws_catorcena = $_SESSION['trns_catorcena'];

      //////echo "RPE:\t" .$ws_rpe;
      //////echo "<br>";
      //////echo "Nombre:\t" .$ws_row["nombre"];
      //////echo "<br>";
      //////echo "Catorcena:\t" .$ws_catorcena;
      //////echo "<br>";
      //////echo "Desde:\t"  .$ws_desde;
      //////echo "<br>";
      //////echo "Hasta:\t" .$ws_hasta;
      //////echo "<br>";

      $this->get_set_checks($ws_rpe, $ws_desde1less, $ws_hasta1plus);
      //////echo "04 =========================";
      //////echo "<br>";
      $this->set_check_table($ws_rpe, $ws_desde1less, $ws_hasta1plus);
      //////echo "05 =========================";
      //////echo "<br>";
      $ws_result = $this->set_registro($ws_rpe, $ws_desde1less, $ws_hasta1plus);
      $this->ws_desde = $ws_desde;
      $this->ws_hasta = $ws_hasta;
      //////echo "06 =========================";
      //////echo "<br>";
      $ws_result = $this->set_incidencia($ws_rpe, $ws_desde, $ws_hasta);
      //////echo "07 =========================";
      //////echo "<br>";

                        //th>dia</th>
                        //th>fecha</th>
                        //th>hora</th>
                        //th>observa</th>
                        //th>turno</th>
                        //th>cl_incid</th>
                        //th>dscr_incid</th>
                        //th>id</th>

      //for ($i = 0; $i <= 29; $i++) (
      //////echo "08 =========================";
      //////echo "<br>";
      $i = 0;
      do {
         $this->table_for_pdf[$i][0] = $this->get_dia($i);
         $this->table_for_pdf[$i][1] = $this->get_fecha($i);
         $this->table_for_pdf[$i][2] = $this->get_hora($i);
         $this->table_for_pdf[$i][3] = $this->get_observa($i);
         $this->table_for_pdf[$i][4] = $this->get_turno($i);
         $this->table_for_pdf[$i][5] = $this->get_clave($i);
         $this->table_for_pdf[$i][6] = $this->get_dscr($i);
         $i++;
         //////echo "($i) ---------";
         //////echo "<br>";
      } while (
         ($this->get_fecha($i) <> null)
      );
      $this->i = $i++;
      return;
   }
   // ------------------------------------------------------------------------//
   // -------------------------------  upd_registro --------------------------//
   // ------------------------------------------------------------------------//
      public function upd_registro($ws_turno, $ws_id) {
//         echo "\n";
//         echo "(". $ws_turno . ")(" . $ws_id . ")\n";
//         echo "\n";
         $ws_sql   = "UPDATE
                        personal.registro
                     SET
                        turno = '$ws_turno'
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
                        ndx = '$ws_id';";
         $ws_res = $this->ws_conn->query($ws_sql);
         if (!$ws_res) {
            die("UPDATE personal.registro Failed: (" . $ws_res . ")(" . $ws_sql . ")\n");
         }
         else {
            return $ws_res;
         }
      }
   // ------------------------------------------------------------------------//
   // -------------------------------  get_group_rpe_registro_full  ---------------//
   // ------------------------------------------------------------------------//
      public function get_group_rpe_registro_full() {
         $ws_sql   = "SELECT
                        personal.registro.rpe
                     FROM
                        personal.registro
                     GROUP BY
                        personal.registro.rpe
                     ORDER BY
                        personal.registro.rpe;";
         $ws_res = $this->ws_conn->query($ws_sql);
         if (!$ws_res) {
            die("GROUP personal.registro Failed: (" . $ws_res . ")(" . $ws_sql . ")\n");
         }
         else {
            return $ws_res;
         }
      }
   // ------------------------------------------------------------------------//
   // -------------------------------  get_group_rpe_registro  ---------------//
   // ------------------------------------------------------------------------//
      public function get_group_rpe_registro($turno) {
         $ws_sql   = "SELECT
                        personal.registro_tmp.rpe
                     FROM
                        personal.registro_tmp
                     GROUP BY
                        personal.registro_tmp.rpe, registro_tmp.turno
                     HAVING
                        (((registro_tmp.turno) = '$turno'))
                     ORDER BY
                        personal.registro_tmp.rpe;";
         $ws_res = $this->ws_conn->query($ws_sql);
         if (!$ws_res) {
            die("GROUP personal.registro Failed: (" . $ws_res . ")(" . $ws_sql . ")\n");
         }
         else {
            return $ws_res;
         }
      }

      // ------------------------------------------------------------------------//
      // ----------------------------  call_upd__registro_tmp_dat  -------------------//
      // ------------------------------------------------------------------------//
      public function call_upd__registro_tmp_dat() {
         $this->ws_sql = "CALL  personal.upd__registro_tmp_dat();";

         echo "<br>";
         echo 'a update registro tmp';
         echo "<br>";
         $this->ws_res = $this->ws_conn->query($this->ws_sql);
         //$this->ws_res = mysqli_query($this->ws_conn. $this->ws_sql);
         echo "<br>";
         echo 'b update registro tmp';
         echo "<br>";
         if (!$this->ws_res) {
            die("MySQL Request: CALL  upd__registro_tmp_dat (" . $this->ws_res . ")\n\n");
         }
         else {
            return $this->ws_res;
         }
      }

   }
   // ------------------------------------------------------------------------//
   // ----------------------------  The Twilight Zone  -------------------//
   // ------------------------------------------------------------------------//
?>

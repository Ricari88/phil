<?php

class ConnDB {
   // INFORMIX Properties
   public $ix_host	    = '10.4.23.14';
   public $ix_server   = 'ha00001';
   public $ix_dbname   = 'haa00ga_sirhcp';
   public $ix_user	    = 'consic';
   public $ix_password = 'C@p@.20';
   public $ix_protocol = 'onsoctcp';
   public $ix_port	    = '1550';
   public $ix_dsn	    = "";
   public $ix_conn	    = '';
   public $ix_sql	    = '';
   public $ix_res	    = '';
   public $ix_nrecs	    = 0;

   public $ix_cnt	    = "";

   // MySQL Properties
   public $my_host	    = '10.43.48.21';
   public $my_dbname   = 'sirh';
   public $my_user	    = 'consic';
   public $my_password = 'C@p@.20';
   public $my_dsn	    = "";
   public $my_conn	    = '';
   public $my_sql	    = '';
   public $my_res	    = '';
   public $ny_nrecs	    = "";
   public $ny_row	    = "";

   public $my_cnt	    = 0;

   // General Properties
   public $informix_tables = array();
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

   public $ws_folioped = "";
   public $ws_folio = "";
   public $ws_rpe = "";
   public $ws_fe_cont = "";
   public $ws_fe_inicio = "";

   public $aaa = 5;
   public $bbb = 7;
   public $ccc = 0;


   // Constructor
   public function __construct($tables) {

	$this->aaa = 5;
	$this->bbb = 7;
	$this->ccc = $this->aaa + $this->bbb;
        printf("----------------%f-----------------\n\n", $this->ccc);
      $this->informix_tables = $tables;
        printf("----------------a-----------------\n\n");
      $this->ntables = count($this->informix_tables);
        printf("----------------b-----------------\n\n");
      $this->ix_dsn	    = "Driver={IBM INFORMIX ODBC DRIVER};Host=$this->ix_host; Service=$this->ix_port; Database=$this->ix_dbname; Server=$this->ix_server";
        printf("----------------c-----------------\n\n");
      $this->my_dsn    = "Driver={MySQL ODBC 8.0 Unicode Driver};Host=$this->my_host; Database=$this->my_dbname";
        printf("----------------d-----------------\n\n");
      $this->ntables = 7;	    //	To tron
	


      // Create INFORMIX connection
      $this->ix_conn = odbc_connect($this->ix_dsn,$this->ix_user,$this->ix_password);
        printf("----------------e-----------------\n\n");
      // Check connection
      if ($this->ix_conn) {
        printf("----------------f-----------------\n\n");
         printf("INFORMIX connection established.\n\n");
      } else{
        printf("----------------g-----------------\n\n");
         die("INFORMIX connection failed.\n\n");
      }

      // Create MySQL connection (object oriented)
        printf("----------------h-----------------\n\n");
      $this->my_conn = new mysqli($this->my_host, $this->my_user, $this->my_password, $this->my_dbname);
        printf("----------------i-----------------\n\n");
      // Check connection
      if ($this->my_conn->connect_error) {
         die("MySQL Connection failed: " . $this->conn->connect_error) . "\n\n";
      } else {
         printf("MySQL Connection succesfully\n\n");
      }
   }

   // Destructor
   public function __destruct() {
      odbc_close($this->ix_conn);
      $this->my_conn->close();  // object oriented
   }

   // Methods
   public function get_ix_TableName($i) {
      return $this->informix_tables[$i];
   }

   public function get_ix($current_tbl, $dsd) {
      if ($current_tbl == 'b_incide') {
         $this->ix_sql = sprintf("SELECT * FROM siradm00.%s WHERE fe_actua >= %s;", $current_tbl, $dsd);
      } else {
         $this->ix_sql = sprintf("SELECT * FROM siradm00.%s", $current_tbl);
      }
      //////	printf("ix_sql: (%s)\n", $this->ix_sql);	// To tron
      $this->ix_res = odbc_exec($this->ix_conn, $this->ix_sql);
      if ($this->ix_res) {
         //////	    printf("INFORMIX select from established.\n");		//  To tron
      } else {
         die("INFORMIX select from failed.\n\n");
      }
   }

   public function cln_MySQLTable($current_tbl) {
      //////	printf("current_tbl: (%s)\n", $current_tbl);	    //To tron

      if ($current_tbl == 'b_incide')
      {
//	   $this->my_sql = sprintf("SELECT * FROM tbl_%s WHERE fe_actua >= %s order by fe_actua;", $current_tbl);
         $this->my_sql = sprintf("SELECT * FROM tbl_b_incide order by fe_ininc DESC;");
         printf("my_sql: (%s)\n", $this->my_sql);		//  To tron
         $this->my_res = $this->my_conn->query($this->my_sql);
         $this->my_row = $this->my_res->fetch_assoc();
         printf("rpe: (%s)\n", $this->my_row["rpe"]);	    //	To tron
         printf("cl_incid: (%s)\n", $this->my_row["cl_incid"]);	    //	To tron
         printf("fe_ininc: (%s)\n", $this->my_row["fe_ininc"]);	    //	To tron
         printf("fe_actua: (%s)\n", $this->my_row["fe_actua"]);	    //	To tron
         printf("usuario: (%s)\n", $this->my_row["usuario"]);	    //	To tron

         $this->tmp = date('Y-m-d', strtotime($this->my_row["fe_actua"]. ' - 14 days'));
         printf("tmp: (%s)\n", $this->tmp);		//  To tron
         $this->desde = "'" . $this->tmp . "'";
         printf("desde: (%s)\n", $this->desde);	    //	To tron
         $this->my_sql = sprintf("DELETE FROM tbl_%s where fe_actua >= %s;", $current_tbl, $this->desde);
         $this->my_res = $this->my_conn->query($this->my_sql);
         if (!$this->my_res) {
            echo "(" . $errcnt . "/" . $okcnt . ")(" . (($errcnt/$okcnt) * 100) . "%)\n";
            echo "Error I'm in shock: " . $Trans->my_sql . "\n" . $Trans->get_my_error();	    //	To tron
         }

//////	    $this->my_sql = sprintf("SELECT * FROM tbl_%s where fe_actua >= %s order by fe_actua asc;", $current_tbl, $this->desde);
//////	    printf("my_sql: (%s)\n", $this->my_sql);
//////	    $this->my_res = $this->my_conn->query($this->my_sql);
//////	    $this->my_row = $this->my_res->fetch_assoc();
//////	    printf("rpe: (%s)\n", $this->my_row["rpe"]);
//////	    printf("cl_incid: (%s)\n", $this->my_row["cl_incid"]);
//////	    printf("fe_ininc: (%s)\n", $this->my_row["fe_ininc"]);
//////	    printf("fe_actua: (%s)\n", $this->my_row["fe_actua"]);
//////	    printf("usuario: (%s)\n", $this->my_row["usuario"]);

//////	    $this->tmp = 0;
//////	    while ($this->my_res->fetch_assoc()) {
//////		$this->tmp++;
//////	    }
//////	    printf("counter: (%s)\n", $this->tmp);

//	    printf("desde: (%s)\n", $this->desde);
//	    if (!$this->my_res) {
//		printf("\n\n*** cleaned of table NOT GOOD ***\n\n");
//	    } else {
//		printf("\n\nMySQL Table successfully cleaned\n\n");
//	    }
         return $this->desde;
      }

      if ($current_tbl == 'b_contra')
      {
//         $this->my_sql = sprintf("SELECT * FROM tbl_b_contra ORDER BY fe_cont DESC;");
         $this->my_sql = sprintf("SELECT * FROM tbl_b_contra ORDER BY foliopad DESC, folio DESC, fe_cont DESC, fe_inico desc, rpe DESC;");
         printf("my_sql: (%s)\n", $this->my_sql);
         $this->my_res = $this->my_conn->query($this->my_sql);
         $this->my_row = $this->my_res->fetch_assoc();
         printf("rpe: (%s)\n", $this->my_row["rpe"]);
         printf("numplaza: (%s)\n", $this->my_row["numplaza"]);
         printf("fe_cont: (%s)\n", $this->my_row["fe_cont"]);
         printf("fe_inicio: (%s)\n", $this->my_row["fe_inicio"]);
         printf("folio: (%s)\n", $this->my_row["folio"]);
         printf("folioped: (%s)\n", $this->my_row["folioped"]);

//   public $ws_folioped = "";
//   public $ws_folio = "";
//   public $ws_rpe = "";
//   public $ws_fe_cont = "";
//   public $ws_fe_inicio = "";

//	    $this->tmp = date('Y-m-d', strtotime($this->my_row["fe_cont"]. ' - 14 days'));
         $this->tmp = substr($this->my_row["fe_cont"], 0, 4) . "/";
         $this->tmp .= substr($this->my_row["fe_cont"], 5, 2) . "/";
         $this->tmp .= substr($this->my_row["fe_cont"], 8, 2);

         printf("tmp: (%s)\n", $this->tmp);
         $this->desde = "'" . $this->tmp . "'";
         printf("desde: (%s)\n", $this->desde);
//	    $this->my_sql = sprintf("DELETE FROM tbl_%s where fe_cont >= %s;", $this->desde);
         $this->my_sql = sprintf("SELECT * FROM tbl_b_contra where fe_cont = %s and rpe = %s and folioped = %s and folio = %s ORDER BY foliopad DESC, folio DESC, fe_cont DESC, fe_inico desc, rpe DESC;", $this->desde, $this->rpe, $this->folioped, $this->folio);
         printf("my_sql: (%s)\n", $this->my_sql);
         $this->my_res = $this->my_conn->query($this->my_sql);
         $this->my_row = $this->my_res->fetch_assoc();
         printf("rpe: (%s)\n", $this->my_row["rpe"]);
         printf("numplaza: (%s)\n", $this->my_row["numplaza"]);
         printf("fe_cont: (%s)\n", $this->my_row["fe_cont"]);
         printf("folio: (%s)\n", $this->my_row["folio"]);

         $this->tmp = 0;
         while ($this->my_res->fetch_assoc()) {
            $this->tmp++;
         }
         printf("counter: (%s)\n", $this->tmp);

         return $this->desde;
      }

      if ($current_tbl == 'b_resanu')
      {
         $this->my_sql = sprintf("SELECT * FROM `tbl_b_parame` ORDER BY aniocale desc, numperio DESC;");
         printf("my_sql: (%s)\n", $this->my_sql);
         $this->my_res = $this->my_conn->query($this->my_sql);
         $this->my_row = $this->my_res->fetch_assoc();
         printf("numnomin: (%s)\n", $this->my_row["numnomin"]);
         printf("aniocale: (%s)\n", $this->my_row["aniocale"]);
         printf("numperio: (%s)\n", $this->my_row["numperio"]);

//	    if ($this->my_row["numperio"] == 1) {
//		$this->year = "'" . ($this->my_row["aniocale"] - 1) . "'";
//		$this->period = "'" . ($this->my_row["numperio"]) . "'";
//	    } else {
//		$this->year = "'" . ($this->my_row["aniocale"]) . "'";
//		$this->period = "'" . ($this->my_row["numperio"] - 1) . "'";
//	    }
         $this->year = "'" . $this->my_row["aniocale"] . "'";
         $this->period = "'" . $this->my_row["numperio"] . "'";
         printf("year: (%s)\n", $this->year);
         printf("period: (%s)\n", $this->period);

         $this->my_sql = sprintf("SELECT * FROM tbl_b_resanu where aniocale >= %s and numperio >= %s;", $this->year, $this->period);
//////         $this->my_sql = sprintf("SELECT * FROM tbl_b_resanu where aniocale > 15 and numperio = 2020;", $this->year, $this->period);
         printf("my_sql: (%s)\n", $this->my_sql);
         $this->my_res = $this->my_conn->query($this->my_sql);
         $this->my_row = $this->my_res->fetch_assoc();
         printf("rpe: (%s)\n", $this->my_row["rpe"]);
         printf("aniocale: (%s)\n", $this->my_row["aniocale"]);
         printf("numperio: (%s)\n", $this->my_row["numperio"]);
         printf("cl_afect: (%s)\n", $this->my_row["cl_afect"]);

         $this->tmp = 0;
         while ($this->my_res->fetch_assoc()) {
            $this->tmp++;
         }
         printf("counter: (%s)\n", $this->tmp);

         return $this->desde;
      }

      $this->my_sql = sprintf("TRUNCATE TABLE tbl_%s;", $current_tbl);
      $this->my_res = $this->my_conn->query($this->my_sql);
//////      printf("Cleaned: (%s)\n", $current_tbl);	    //	To tron
   }

   public function fetch_ix() {
      return odbc_fetch_array($this->ix_res);
   }

   public function get_ix_hwmany_flds() {
      return odbc_num_fields($this->ix_res);
   }

   public function get_ix_fldname($i) {
      return odbc_field_name($this->ix_res, $i);
   }

   public function get_ix_fldtype($i) {
      return odbc_field_type($this->ix_res, $i);
   }

   public function get_ix_result($i) {
      return odbc_result($this->ix_res, $i);
   }

   public function fetch_ny() {
      return odbc_fetch_array($this->ix_res);
   }

   public function insert_my_sql($into, $value, $current_tbl) {
      $this->my_sql = "INSERT INTO tbl_" . $current_tbl;
      $this->my_sql .= " (";
      $this->my_sql .= $into;
      $this->my_sql .= ") VALUES (";
      $this->my_sql .= $value;
      $this->my_sql .= ")";

	return $this->my_conn->query($this->my_sql);
   }

   public function get_my_error() {
      return $this->my_conn->error;
   }

   public function fill_incidencias_for_rh() {
      echo "*** strt fill_altern_tables ***\n";
      $this->my_sql = "call fill_AlternTables;";
      $result = $this->my_conn->query($this->my_sql);
      echo "*** end fill_altern_tables ***\n";
      //$command = '"C:\Program Files (x86)\Google\Chrome\Application\chrome.exe" http://10.43.48.21/rh/fill_incidencias_for_rh.php';
////      $this->command = "\data\sirh\fill_altern_tables.bat";
////      $this->escaped_command = escapeshellcmd($this->command);
////      system($this->escaped_command);
      
      //$command = '\data\sirh\fill_incidencias_for_rh.bat';
      //$escaped_command = escapeshellcmd($command);
      //system($escaped_command);
      //$command = '\data\sirh\renew_estame.bat';
      //$escaped_command = escapeshellcmd($command);
      //system($escaped_command);
      //$command = '\data\sirh\fill_altern_tables.bat';
      //$status = shell_exec('\data\sirh\fill_altern_tables.bat');
      //$escaped_command = escapeshellcmd($command);
      //system($escaped_command);
 

////      $connection = ssh2_connect('10.43.48.21', 22);
////      if (ssh2_auth_password($connection, 'artxp', '@rtxp6238')) {
//          $status = shell_exec('echo @rtxp6238 | sudo -S mysqldump -u root -p@rtxp6238 sirh tbl_incidencias | sed -f /usr/local/sbin/dump-sirh-incidencias.sed > /tmp/dump');
////          $status = shell_exec('/usr/local/sbin/fill_incidencias_for_rh.sh');
//      $status = shell_exec('\data\sirh\fill_incidencias_for_rh.bat');
////      } else {
////          die('Authentication Failed...');
////      }
////      $ssh = new Net_SSH2('www.domain.tld');
////      if (!$ssh->login('username', 'password')) {
////         exit('Login Failed');
////      }

////echo $ssh->exec('pwd');
////echo $ssh->exec('ls -la');


      //	$this->my_sql = sprintf("TRUNCATE TABLE tbl_incidencias;");
      //	$this->my_res = $this->my_conn->query($this->my_sql);
      //	$this->my_sql = sprintf("INSERT INTO tbl_incidencias (rpe, numplaza, cl_incid, hr_ininc, hr_teinc, fe_ininc, fe_teinc, refincid) SELECT rpe, numplaza, cl_incid, hr_ininc, hr_teinc, fe_ininc, fe_teinc, refincid FROM tbl_b_incide;");
      //	$this->my_res = $this->my_conn->query($this->my_sql);
      //	printf("\ntbl_incidencias copied\n\n");	    //	To tron
   }
}

?>

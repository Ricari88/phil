<?php

class ConnDB {
   // MySQL Properties
//   public $my_host	  = '10.43.48.21';
//   public $my_dbname   = 'personal';
//   public $my_user	  = 'accesosql';
//   public $my_password = 'personal';
// -------------------------
   public $my_host	    = '10.43.48.21';
   public $my_dbname   = 'sirh';
   public $my_user	    = 'consic';
   public $my_password = 'C@p@.22';
   public $my_dsn	    = "";
   public $my_conn	    = '';
   public $my_sql	    = '';
   public $my_res	    = '';
   public $ny_nrecs	    = "";
   public $ny_row	    = "";

   public $my_cnt	    = 0;

   // General Properties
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

   //   $this->my_sql = sprintf("TRUNCATE TABLE tbl_%s;", $current_tbl);
   //   $this->my_res = $this->my_conn->query($this->my_sql);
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
   }
}

?>

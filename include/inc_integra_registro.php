<?php
	class ConnDB {
		// Properties
		public $cl_hostname = '10.43.48.21';
		public $cl_username = 'consic';
		public $cl_password = 'C@p@.22';
		public $cl_dbname = 'personal';
		public $cl_conn;
		public $file;
		public $cl_sql;
		public $cl_result;

		// Methods
		function __construct() {
			// Create connection
			$this->cl_conn = mysqli_connect($this->cl_hostname, $this->cl_username, $this->cl_password, $this->cl_dbname);
			// Check connection
			if ($this->cl_conn->connect_error) {
				die("Connection DOA: " . $this->cl_conn->connect_error);
			}
         $this->file = fopen("/home/sirh/data/checadas/chk-o.txt", "r");
		}
		function __destruct() {
         fclose($this->file);
         $this->cl_conn->close();
		}

		function set_query($fn_sql) {
			$this->cl_sql = $fn_sql;
			$this->cl_result = mysqli_query($this->cl_conn, $this->cl_sql);
//					echo "(", $this->cl_sql . ")\n";
				if($this->cl_result) {
					return($this->cl_result);
				} else {
               print "\n*** ERROR***\n";
					print $fn_sql;
               print "\n*** ERROR***\n";
               die("INSERT Error\m" . $this->cl_conn->connect_error);
				}
		}
		function get_conn() {
			return $this->cl_conn;
		}
		function get_result() {
			return $this->cl_result;
		}
		function get_rows() {
			return($this->cl_result->num_rows);
		}
	}
?>

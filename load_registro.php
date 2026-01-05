<?php
	include 'include/inc_load_registro.php';
	$ws_null = "";
   $i = 0;
	$ws_sql[1024] = NULL;


	// --------------- CONNECT --------------------------
//   $shell=$_GET['datafile'];
//   system("php integra_registro " . $shell);
//   exit();
	$Cl_ConnDB = new ConnDB();

	$ws_sql = 'TRUNCATE TABLE personal.registro';
	$Cl_ConnDB->set_query($ws_sql);
   $ws_sql = "LOAD DATA INFILE '/home/sirh/data/checadas.txt' ignore INTO TABLE personal.registro FIELDS TERMINATED BY '|' ENCLOSED BY '' LINES TERMINATED BY '\n' IGNORE 1 LINES;";
	$Cl_ConnDB->set_query($ws_sql);

//	$scr = shell_exec('pwd');
//	echo "<pre>$scr</pre>";
//	$scr = shell_exec('chkcrt-conv');
//	echo "<pre>$scr</pre>";
//	echo "<pre>$ls</pre>";
//	$pwd = shell_exec('pwd');
//	$file = fopen("/home/sirh/data/ofile.txt", "r");
//   exit(0);
   $connection = ssh2_connect('10.43.48.21', 22);
   if (ssh2_auth_password($connection, 'root', '@inf0t3l@')) {
      ssh2_exec($connection, 'sh /var/www/html/personal/chk.sh < /home/sirh/data/checadas/chk.txt');
   } else {
      die('Authentication Failed...');
   }
?>  

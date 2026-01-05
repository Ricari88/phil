<?php

   $argname = "";
   $cnt1 = 0;
   $cnt2 = 0;

   if (strpos($argv[1], ' ') !== false) {
      $argw = explode(" ", $argv[1]);
//      array_unshift($argw, $argv[2]);
      $argv = $argw;
   }

   $tname = $argv[1];
   printf("tname: (%s)\n", $tname);
   //printf("argv0: (%s)\n", $argv[0]);
   //printf("argv1: (%s)\n", $argv[1]);

   $fout = "/home/sirh/data/tmp/" .$tname. ".txt";
   printf("fout: (%s)\n", $fout);
   //==========================================================
   $fp = fopen($fout, "r");
   $i = -1;
   while (!feof($fp)) {
      fgets($fp);
      $i++;
   }
   if ($i == 0) {
      fclose($fp);
      shell_exec("rm -f /home/sirh/data/tmp/" .$tname. ".txt");
      die("file has no data\n");
      exit;
   }
   else {
      printf("File has data\n");
      fclose($fp);
      do {
         $cnt1 = $i;
         $i = -1;
         $fp = fopen($fout, "r");
         sleep(1);
         while (!feof($fp)) {
            fgets($fp);
            $i++;
         }
         fclose($fp);
         printf("(%8.0f)---(%8.0f)\n", $cnt1, $i);
      } while ($cnt1 <> $i);
      printf("cnt1 == i\n");
   }
   shell_exec('sed -f /usr/local/sbin/creapdf.sed < /home/sirh/data/tmp/' .$tname. '.txt > /home/sirh/data/tmp/tbl_' .$tname. '.txt');
   shell_exec('rm -f /home/sirh/data/tmp/' .$tname. '.txt');
   shell_exec('mysql -uroot -p@inf0t3l@ < /usr/local/sbin/load_sirh_' .$tname. '.sql 2> /tmp/' .$tname. '.log');
   shell_exec('rm -f /home/sirh/data/tmp/tbl_'.$tname. '.txt');
   die("end program\n");
   exit;
?>

<?php
   session_start();

   require('include/fpdf.php');
   require('include/font/helvetica.php');
   require('include/font/helveticab.php');
   require 'include/database.php';
   //require 'include/printcards.php';

   class PDF extends FPDF {

      //--------------------------------------------------------
      //------------------ LoadData ----------------------------
      //--------------------------------------------------------
      // Load data
      function LoadData($file) {
         // Read file lines
         echo "LoadData ------------------------";
         echo "<br>";
         echo "file ------------------------";
         echo "<br>";
         print_r($file);
         echo "<br>";
         $lines = file($file);
         echo "lines ------------------------";
         echo "<br>";
         print_r($lines);
         echo "<br>";
         $data = array();
         foreach($lines as $line)
            echo "(" .$i. ")<<<" .$line. ">>>";
            echo "<br>";
            $data[] = explode(';',trim($line));
            print_r($data);
            echo "<br>";
         return $data;
      }

      //--------------------------------------------------------
      //------------------ BasicTable --------------------------
      //--------------------------------------------------------
      // Simple table
      function BasicTable($header, $data) {
         // Header
         //////echo "02 ------------------------";
         //////echo "<br>";
         foreach($header as $col) {
            $this->Cell(40,7,$col,1);
         }
         $this->Ln();
         // Data
         for ($i = 0; $i <= $this->i; $i++) {
            $this->Cell(40,6,$this->table_for_pdf[$i][0],1);
            $this->Cell(40,6,$this->table_for_pdf[$i][1],1);
            $this->Cell(40,6,$this->table_for_pdf[$i][2],1);
            $this->Cell(40,6,$this->table_for_pdf[$i][3],1);
            $this->Cell(40,6,$this->table_for_pdf[$i][4],1);
            $this->Cell(40,6,$this->table_for_pdf[$i][5],1);
            $this->Cell(40,6,$this->table_for_pdf[$i][6],1);
            $this->Ln();
         }
      }

      //--------------------------------------------------------
      //------------------ ImprovedTable -----------------------
      //--------------------------------------------------------
      // Better table
      function ImprovedTable($header, $data) {
         // Column widths
         $w = array(40, 35, 40, 45, 45, 45, 45);
         // Header
         //////echo "03 ------------------------";
         //////echo "<br>";
         for($i=0;$i<count($header);$i++) {
            $this->Cell($w[$i],7,$header[$i],1,0,'C');
         }
         $this->Ln();
         // Data
         for ($i = 0; $i <= $this->i; $i++) {
            $this->Cell($w[0],6,$this->table_for_pdf[$i][0],'LR');
            $this->Cell($w[1],6,$this->table_for_pdf[$i][1],'LR');
            $this->Cell($w[2],6,number_format($this->table_for_pdf[$i][2],1),'LR',0,'R');
            $this->Cell($w[3],6,number_format($this->table_for_pdf[$i][3],1),'LR',0,'R');
            $this->Cell($w[4],6,number_format($this->table_for_pdf[$i][4],1),'LR',0,'R');
            $this->Cell($w[5],6,number_format($this->table_for_pdf[$i][5],1),'LR',0,'R');
            $this->Cell($w[6],6,number_format($this->table_for_pdf[$i][6],1),'LR',0,'R');
            $this->Ln();
         }
         // Closing line
         $this->Cell(array_sum($w),0,'','T');
      }

      //--------------------------------------------------------
      //------------------ FancyTable --------------------------
      //--------------------------------------------------------
      // Colored table
      function FancyTable($header, $data) {
         // Colors, line width and bold font
         $this->SetFillColor(255,0,0);
         $this->SetTextColor(255);
         $this->SetDrawColor(128,0,0);
         $this->SetLineWidth(.3);
         $this->SetFont('','B');
         // Header
         $w = array(40, 35, 40, 45, 45, 45, 45);
         for($i=0;$i<count($header);$i++) {
            $this->Cell($w[$i],7,$header[$i],1,0,'C',true);
         }
         $this->Ln();
         // Color and font restoration
         $this->SetFillColor(224,235,255);
         $this->SetTextColor(0);
         $this->SetFont('');
         // Data
         $fill = false;
         //////echo "04 ------------------------";
         //////echo "<br>";
         //////print_r($this->table_for_pdf);
         //////echo "<br>";
         for ($i = 0; $i <= $this->i; $i++) {
            $this->Cell($w[0],6,$this->table_for_pdf[$i][0],'LR',0,'L',$fill);
            $this->Cell($w[1],6,$this->table_for_pdf[$i][1],'LR',0,'L',$fill);
            $this->Cell($w[2],6,number_format($this->table_for_pdf[$i][2]),'LR',0,'R',$fill);
            $this->Cell($w[3],6,number_format($this->table_for_pdf[$i][3]),'LR',0,'R',$fill);
            $this->Cell($w[4],6,number_format($this->table_for_pdf[$i][4]),'LR',0,'R',$fill);
            $this->Cell($w[5],6,number_format($this->table_for_pdf[$i][5]),'LR',0,'R',$fill);
            $this->Cell($w[6],6,number_format($this->table_for_pdf[$i][6]),'LR',0,'R',$fill);
            $this->Ln();
            $fill = !$fill;
         }
         // Closing line
         $this->Cell(array_sum($w),0,'','T');
      }
   }
   //--------------------------------------------------------
   //-------------------   main   ---------------------------
   //--------------------------------------------------------

   $pdf = new PDF();
   $ws_sirh = new ConnDB();
   $header = array('Día', 'Fecha', 'Hora', 'Observación', 'Origen', 'CveInciden', 'Incidencia');
   $lines = array();

   // Column headings
   //////$header = array('Country', 'Capital', 'Area (sq km)', 'Pop. (thousands)');
   // Data loading
   //////$data = $pdf->LoadData('countries.txt');
   $i = 0;
   $ws_sirh->personal = $_SESSION['personal'];
   //print_r($ws_sirh->personal);
   //echo "<br>";

   for ($i = 0; $i <= $ws_sirh->i; $i++) {
      //echo "01 (" .$ws_sirh->personal[$i][0]. ")------------------------";
      //echo "<br>";
      $rpe = $ws_sirh->personal[$i][0];
      echo "(" .$i. ")(" .$rpe. ")------------------------";
      echo "<br>";

      $card = array();
      // =====================================
      // =====================================
      $ws_sirh->gen_card($rpe);
      // =====================================
      // =====================================
      echo "xx ------------------------";
      echo "<br>";
      print_r($card);
      echo "<br>";
      echo "yy ------------------------";
      echo "<br>";
      print_r($ws_sirh->table_for_pdf);
      echo "<br>";
      echo "zz ------------------------";
      echo "<br>";

      for ($j = 0; $j <= $ws_sirh->j; $j++) {
         $card[$j] = sprintf("%s;%s;%s;%s;%s;%s;%s",
                                             $ws_sirh->table_for_pdf[$j][0], 
                                             $ws_sirh->table_for_pdf[$j][1], 
                                             $ws_sirh->table_for_pdf[$j][2], 
                                             $ws_sirh->table_for_pdf[$j][3], 
                                             $ws_sirh->table_for_pdf[$j][4], 
                                             $ws_sirh->table_for_pdf[$j][5], 
                                             $ws_sirh->table_for_pdf[$j][6]); 
         echo $j. "<<" .$card[$j]. ">>";
         echo "<br>";
      }
      // =====================================
      // =====================================
      //////$data = $pdf->LoadData($card);
      $data = $this->LoadData($card);
      // =====================================
      // =====================================
      echo "10 ------------------------";
      echo "<br>";
      for ($j = 0; $j <= count($data); $j++) {
         echo "<" .$data[$j]. ">";
         echo "<br>";
      }
      //////print_r($data);
      echo "<br>";

      $pdf->SetFont('Arial','',14);
      $pdf->AddPage();
      $pdf->BasicTable($header, $data);
      $pdf->AddPage();
      $pdf->ImprovedTable($header, $data);
      $pdf->AddPage();
      $pdf->FancyTable($header, $data);
      $pdf->Output();
   }

?>

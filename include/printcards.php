<?php
   require('include/fpdf.php');
   require('include/font/helvetica.php');
   require('include/font/helveticab.php');
//   require 'include/database.php';

class PDF extends FPDF {

   // Load data
   function LoadData($file) {
      // Read file lines
      //////      echo "01 ------------------------";
      //////echo "<br>";
      $lines = file($file);
      $data = array();
      foreach($lines as $line)
         $data[] = explode(';',trim($line));
      return $data;
   }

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
      print_r($this->table_for_pdf);
      echo "<br>";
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

?>

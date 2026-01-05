<?php

require('include/fpdf.php');

class PDF extends FPDF {
   function Header() {
       global $title;
       public $desp;
   }

   function Footer() {
   }

   function ChapterTitle($num, $label) {
   }

   function ChapterBody($file) {
      // Leemos el fichero
      $txt = file_get_contents($file);
      if ($desp == a) {
         $this->SetFont('Courier','',6.5);
      }
      else {
         $this->SetFont('Courier','',10.5);
      }

      // Imprimimos el texto justificado
      $this->MultiCell(0,3.73,$txt);
   }

   function PrintChapter($num, $title, $file) {
      $this->AddPage();
      $this->ChapterTitle($num,$title);
      $this->ChapterBody($file);
   }
}

$fname = $_GET['datafile'];
$this->desp = $_GET['desp'];
$pdf = new PDF('P','mm','letter');
//$pdf->PrintChapter(1,'',"/home/sirh/data/pdf/" . $_GET['datafile']);
$pdf->PrintChapter(1,'',"/home/sirh/data/pdf/" . $fname);

$pdf->Output();
?>

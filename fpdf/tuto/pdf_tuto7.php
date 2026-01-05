<?php
define('FPDF_FONTPATH','.');
   require('include/fpdf.php');
   require('include/font/helvetica.php');
   require('include/font/helveticab.php');


$pdf = new FPDF();
$pdf->AddFont('CevicheOne','','CevicheOne-Regular.php');
$pdf->AddPage();
$pdf->SetFont('CevicheOne','',45);
$pdf->Cell(0,10,'Enjoy new fonts with FPDF!');
$pdf->Output();
?>

<?php
require('fpdf.php');

class PDF extends FPDF
{
function Header()
{
    global $title;

}

function Footer()
{
}

function ChapterTitle($num, $label)
{
}

function ChapterBody($file)
{
    // Leemos el fichero
    $txt = file_get_contents($file,FILE_USE_INCLUDE_PATH);
	$this->SetFont('Courier','',6.5);
	
    // Imprimimos el texto justificado
    $this->MultiCell(0,3.73,$txt);
}

function PrintChapter($num, $title, $file)
{
    $this->AddPage();
    $this->ChapterTitle($num,$title);
    $this->ChapterBody($file);
}
}

$pdf = new PDF('P','mm','letter');
$pdf->PrintChapter(1,'pernpnr4.lis',"/home/sirh/data/pdf/" . $_GET['datafile']);
$pdf->Output();
?>

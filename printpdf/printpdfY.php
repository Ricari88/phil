<!DOCTYPE html>
<html lang="en">
<head>
   <title>Imprime PDF</title>
</head>

<body oncontextmenu="return false">
   <br><br>Imprime PDF<br><br>

   <?php
      // Start the session
      session_start();
   ?>

   <?php if ($_SESSION['Authenticated']=="yes"): ?>

   <?php

      require('include/fpdf.php');
      require('include/font/helvetica.php');
      require('include/font/helveticab.php');

      global $title;
      global $desp;

      $file = "";
      $num = 100;

      $fname = $_GET['fname'];
      $file = $_GET['fname'];
      $this->desp = $_GET['desp'];
      //$pdf = new FPDF();
      $pdf = new FPDF('P','mm','letter');
      $pdf->AddPage();
      $pdf->SetFont('Arial','B',6.5);

      //$txt = file_get_contents($fname);
      $txt = file_get_contents("/home/sirh/data/pdf/lis132.lis");
      if ($desp == a) {
         SetFont('Courier','',6.5);
         include('/var/www/html/sirhpdf/creapdf80.php');
      }
      else {
         $this->SetFont('Courier','',10.5);
         include('/var/www/html/sirhpdf/creapdf132.php');
      }
      $pdf->MultiCell(0,3.73,$txt);

      $pdf->Output();

   ?>

   <?php else:
      echo "Sesion no valida.<br>";
   ?>

   <?php endif ?>

</body>
</html>

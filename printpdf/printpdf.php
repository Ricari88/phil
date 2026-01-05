<!DOCTYPE html>
<html lang="en">
<head>
   <title>Imprime PDF</title>
</head>

<!-- <body oncontextmenu="return false"> -->
<body>
   <br><br>Imprime PDF<br><br>

   <?php
      // Start the session
      session_start();
      //$_SESSION['Authenticated']=="yes"):

      $fname = $_GET['fname'];
      $desp = $_GET['desp'];
      echo '<br>';
      echo '+++++('.$fname.')+++++';
      echo '<br>';
      echo '+++++('.$desp.')+++++';
      echo '<br>';

      //global $title;
      //global $desp;

      //$file = "";
      $num = 100;

      //$file = $_GET['fname'];
      //$this->desp = $_GET['desp'];
      //$pdf = new FPDF();
      //$pdf = new FPDF('P','mm','letter');
      //$pdf->AddPage();
      //$pdf->SetFont('Arial','B',6.5);

      //$txt = file_get_contents($fname);
      ////////$txt = file_get_contents("/home/sirh/data/pdf/lis132.lis");
      echo '==============';
      echo '<br>';
      if ($desp == a) {
         echo '++++++++++';
         echo '<br>';
         //SetFont('Courier','',6.5);
         //include('/var/www/html/sirhpdf/creapdf80.php');
         echo '
            <h4>aaaaaaaaaaaaaaaaaaaaaaaaaa</h4>
            <td><a method="GET" href="/var/www/html/sirhpdf/pdf132.php?datafile='.$fname.'"></a</td>
            <h4>xxxxxxxxxxxxxxxxxxxxxxxxxx</h4>
         ';
      }
      else {
         //$this->SetFont('Courier','',10.5);
         //include('/var/www/html/sirhpdf/creapdf132.php');
         echo '
            <h4>bbbbbbbbbbbbbbbbbbbbbbbbbb</h4>
            <td><a method="GET" href="/var/www/html/sirhpdf/pdf132.php?datafile='.$fname.'"></a</td>
         ';
      }
      ////////$pdf->MultiCell(0,3.73,$txt);

      ////////$pdf->Output();

   ?>

   <?php //else:
      //echo "Sesion no valida.<br>";
   ?>

   <?php //endif ?>

</body>
</html>

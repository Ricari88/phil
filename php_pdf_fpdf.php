<?php
   require('include/fpdf.php');
//   require('include/font/helvetica.php');
//   require('include/font/helveticab.php');
   require 'include/vars_pdf_docs.php';

   class PDF extends FPDF {

      //-------   Param_File   -----------------------------
      function Get_Data($ws_filenm, $pageno) {

         $ws_chks_data = array(array("", "", 0, "", ""));

         // Populate rows
         $f = fopen($ws_filenm,'r');
         if(!$f)
            $Error('Can\'t open image sirh->ws_filenm: '.$ws_filenm);
         $i = 0;
         while (!feof($f)) {
            $line = fgets($f);
            $ws_chks_data[$i] = explode(';', $line);
            $i++;
         }
         $ws_chks_data[0][5] = $pageno;

         fclose($f);

         return($ws_chks_data);

      }

      //-------   Header   -----------------------------
      function XHeader($ws_chks_data) {

         $ws_rpe        = $ws_chks_data[0][0];
         $ws_nombre     = $ws_chks_data[0][1];
         $ws_catorcena  = $ws_chks_data[0][2];
         $ws_desde      = $ws_chks_data[0][3];
         $ws_hasta      = $ws_chks_data[0][4];

         $this->SetFont('Arial', 'B', 7);
         $this->Cell(0, 10, 'TARJETA DE ASISTENCIA', 0, 1, 'C');
         $this->Cell(0, 10, '__________________________________________________', 0, 1, 'C');
         $this->Ln(1);

         $this->Cell(15, 5, "RPE:              ", 0, 0, 'L');
         $this->Cell(15, 5, $ws_rpe, 1, 0, 'C');
         //$this->Cell(15, 5, "hello, world", 1, 0, 'C');
         $this->Ln();
         $this->Cell(15, 5, "Nombre:           ", 0, 0, 'L');
         $this->Cell(60, 5, $ws_nombre, 1, 0, 'L');
         $this->Ln();
         $this->Cell(15, 5, "Catorcena:        ", 0, 0, 'L');
         $this->Cell(15, 5, $ws_catorcena, 1, 0, 'L');
         $this->Ln();
         $this->Cell(15, 5, "Desde:            ", 0, 0, 'L');
         $this->Cell(15, 5, $ws_desde, 1, 0, 'L');
         $this->Ln();
         $this->Cell(15, 5, "Hasta:            ", 0, 0, 'L');
         $this->Cell(15, 5, $ws_hasta, 1, 0, 'L');
         $this->Ln();
         $this->Ln();

         // Define column headers
         $columns = ['Día', 'Fecha', 'Hora', 'Incidencia', 'Origen', 'CveIncid', 'DscrIncid', 'id'];

         $this->Cell(15, 10, $columns[0], 1, 0, 'C');
         $this->Cell(17, 10, $columns[1], 1, 0, 'C');
         $this->Cell(15, 10, $columns[2], 1, 0, 'C');
         $this->Cell(60, 10, $columns[3], 1, 0, 'C');
         //$this->Cell(7, 10, $columns[4], 1, 0, 'C');
         $this->Cell(17, 10, $columns[5], 1, 0, 'C');
         $this->Cell(55, 10, $columns[6], 1, 0, 'C');
         //$this->Cell(8, 10, $columns[7], 1, 0, 'C');

         $this->Ln();
      }

      /*
      //-------   Footer   -----------------------------
      function Footer() {
         $this->SetY(-15);
         $this->SetFont('Arial', 'I', 7);
         $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
      }
      */

      //-------   Stamp_Data   -----------------------------
      function Stamp_Data($ws_chks_data) {
         $hwmany = count($ws_chks_data) - 1;
         for ($i = 1; $i < $hwmany; $i++) {
            if ($ws_chks_data[$i][0] <> NULL) { // día
               $this->Cell(15, 5, $ws_chks_data[$i][0], 1, 0, 'L');  // día
               //$this->Cell(15, 5, $i, 1, 0, 'L');  // día
               $this->Cell(17, 5, $ws_chks_data[$i][1], 1, 0, 'C');  // fecha
               $this->Cell(15, 5, $ws_chks_data[$i][2], 1, 0, 'C');  // hora
               $this->Cell(60, 5, $ws_chks_data[$i][3], 1, 0, 'L');  // observs
               //$this->Cell(7, 5, $ws_chks_data[$i][4], 1, 0, 'C');  // origen
               $this->Cell(17, 5, $ws_chks_data[$i][5], 1, 0, 'C');  // cve incid
               $this->Cell(55, 5, $ws_chks_data[$i][6], 1, 0, 'L');  // dscr incid
               //$this->Cellnombre(8, 5, $ws_chks_data[$i][7], 1, 0, 'C');  // id
               $this->Ln();
            }
         }
         $this->Ln();
         $this->Ln();
         $this->Ln();
         $this->Cell(15, 5, "Page:    ", 0, 0, 'C');
         $this->Cell(15, 5, $ws_chks_data[0][5], 1, 0, 'L');
      }

   }

   //--------------------------------------------------------
   //-------------------   main   ----------------------
   //--------------------------------------------------------

   // Create a new PDF instance
   //$ws_chks_data = array("", "", 0, "", "");
   $pdf = new PDF();

   $ws_chks_data = array(array("", "", 0, "", ""));

         //$argc = 2;
         //echo 'argc (' .$argc. ')';
         //echo 'argv[1] (' .$argv[1]. ')';
         //echo 'argv[2] (' .$argv[2]. ')';
         if ($argc == 3) {
            //$ws_filenm = "/tmp/" .$argv[1]. '.txt';
            $ws_filenm = "/home/sirh/data/pdf/impresionc/pdf/tarjetas//" .$argv[1]. '.txt';
            $pageno = $argv[2];
         }
         else {
            echo '(-------   Non Parameter   -------)';
            exit();
         }

   $ws_chks_data = $pdf->Get_Data($ws_filenm, $pageno);

   $pdf->SetFont('Arial', '', 7);
   $pdf->AddPage('P', 'Letter');

   //$ws_data[] = $pdf->Get_Data();


   $pdf->XHeader($ws_chks_data);

   $pdf->Stamp_Data($ws_chks_data);
   $pdf->Output();

?>

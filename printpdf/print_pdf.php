<!DOCTYPE html>
<html>
   <head>
      <title>Impresion Documentos de Texto</title>
   </head>

   <body>
	
	<h2>Impresion a 80 Columnas</h1>

         <tr>
            <td align="center" method="post">
               <form action="printpdf.php" method="post">
                  Imprime PDF
                  <br>
                  <input type="file" name="fname" size="40">
                  <br>
                  <select name="desp">
                     <option value="a">80 Columnas</option>
                     <option value="b">132 Columnas</option>
                  </select>
                  <input type="submit" value="Imprime PDF">
               </form>
            </td>
         </tr

</body>
</html>

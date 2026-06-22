<html lang="es">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <title>CERTIFICACIÓN RENTA</title>
      <style type="text/css">
         @page { margin: 100px 20px 20px 50px;}
         #header { font-family: verdana,arial,sans-serif;font-size:10px;position: fixed; left: 0px; top: -55px; right: 0px; height: 40px; text-align: left;}
         #footer { font-family: verdana,arial,sans-serif;font-size:8px;position: fixed; left: 0px; right: 0px; bottom: 0px;height: 20px;}
         #footer .page:after { content: counter(page, decimal); }

         table.gridtable {
            font-family: verdana,arial,sans-serif;
            font-size:9px;
            color:#333333;
            border-width: 2px;
            border-color: #666666;
            border-collapse: collapse;
            border-radius:5px;
         }
         table.gridtable th {
            border-width: 1px;
            padding: 2px;
            border-style: none;
            border-color: #666666;
            background-color: #4682b4;
            border-radius:2px;
         }
         table.gridtable td {
            border-width: 1px;
            padding: 2px;
            font-size: 8px;
            border-style: solid;
            border-color: #666666;
            background-color: #ffffff;
            border-radius:2px;
         }
      </style>
   </head>
   <body>
      <div id="header">   
         <table class="gridtable" width="100%">
            <tbody>
               <th colspan='6'></th>
               <tr bgcolor="light-gray">
                  <td style="text-align: center;">
                     <img class="img-responsive" src="<?= base_url('/dist/img/logo-horizontal-leyenda.png') ?>" height="40">
                  </td>
                  <td colspan='4' style="text-align: center;"><h2>CERTIFICACIÓN RENTA</h2></td>
                  <td colspan='1' style="text-align: center;"><h3>FECHA GENERACIÓN: <?= date('Y-m-d H:i:s') ?></h3></td>
               </tr>
            </tbody>
         </table>  
      </div>
      <div id="footer">
         <p class="page">Página</p>
      </div>
      <?= $txt; ?>
   </body>
</html>

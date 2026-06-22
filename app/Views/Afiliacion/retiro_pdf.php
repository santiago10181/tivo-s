<html lang="es">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <title>SOLICITUD DE RETIRO</title>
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
            border-style: solid;
            border-color: #666666;
            background-color: #dedede;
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
                  <td colspan='2' style="text-align: center;">
                     <img class="img-responsive" src="<?= base_url('/dist/img/logo-horizontal-leyenda.png') ?>" height="40">
                  </td>
                  <td colspan='4' style="text-align: center;"><h2>SOLICITUD DE RETIRO</h2></td>
               </tr>
            </tbody>
         </table>  
      </div>
      <div id="footer">
         <p class="page">Página</p>
      </div>
      <table class="gridtable" width="100%">
         <thead>
            <tr bgcolor="light-gray">
               <th colspan='6'>DATOS DEL ASOCIADO</th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <th colspan='6'><b>INFORMACIÓN PERSONAL</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>PRIMER APELLIDO</b><br><?= $afiliacion['af_apellido1']?></td>
               <td colspan='2'><b>SEGUNDO APELLIDO</b><br><?= $afiliacion['af_apellido2']?></td>
               <td colspan='2'><b>NOMBRES</b><br><?= $afiliacion['af_nombre1'] . ' ' .$afiliacion['af_nombre2'] ?></td>
            </tr>
            <tr>
               <td colspan='1'><b>TIPO DE DOCUMENTO</b><br><?php
                  foreach ($TipoDoc as $clave => $valor) {
                     if ($afiliacion['af_tipo_doc'] == $clave){
                        echo $valor;  
                        break; 
                     }                                       
                  }
                  ?></td>
               <td colspan='1'><b>No.: </b><br><?= number_format($afiliacion['af_num_doc']) ?></td>
               <td colspan='4'></td>
            <tr>
               <th colspan='6'><b>INFORMACIÓN LABORAL</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>EMPRESA</b><br>
                  <?php
                     foreach ($Empresas as $clave => $valor) {
                        if ($afiliacion['af_empresa_id'] == $clave){
                           echo $valor;
                           break;
                        }                                       
                     }
                  ?>
               </td>
               <td colspan='2'><b>DEPENDENCIA</b><br><?= $afiliacion['af_dependencia'] ?></td>
               <td colspan='2'><b>CARGO</b><br><?= $afiliacion['af_cargo'] ?></td>
            </tr>
            <tr>
               <th colspan='6'><b>INFORMACIÓN RETIRO</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>FECHA DE SOLICITUD DE RETIRO</b><br><?= $afiliacion['af_fecha_solicitud_retiro'] ?></td>
               <td colspan='2'><b>FECHA INICIO DEL RETIRO</b><br><?= $afiliacion['af_fecha_retiro'] ?></td>
               <td colspan='2'><b>FECHA APROBACIÓN DEL RETIRO</b><br><?= $afiliacion['af_fecha_aprobacion_retiro'] ?></td>
            </tr>
            <tr>
               <td colspan='6'><b>¿REALIZAR REINTEGRO AUTOMÁTICO EN TRES (3) MESES?</b><br><?= $afiliacion['af_ret_reingreso_aut']  == '1' ? 'SI' : 'NO'                    ?></td>
            </tr>
            <tr>
               <td colspan='6'><b>MOTIVO DE LA SOLICITUD</b><br><?= $afiliacion['af_motivo_retiro'] ?></td>
            </tr>
            <tr>
               <td colspan='6'><br>Fecha de impresión: <?= date("Y-m-d H:i:s") ?></td>
            </tr>
         </tbody>
      </table>
   </body>
</html>

<html lang="es">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <title>SOLICITUDES DE ASOCIADOS</title>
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
                  <td style="text-align: center;">
                     <img class="img-responsive" src="<?= base_url('/dist/img/logo-horizontal-leyenda.png') ?>" height="40">
                  </td>
                  <td colspan='4' style="text-align: center;"><h2>SOLICITUDES DE ASOCIADOS</h2></td>
                  <td colspan='1' style="text-align: center;"><h3>FECHA SOLICITUD: <?= $solicitud['created_at'] ?></h3></td>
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
               <th colspan='6'>DATOS DEL SOLICITANTE</th>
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
               <td colspan='1'><b>No. Identificación: </b><br><?= $afiliacion['af_num_doc'] ?></td>
               <td colspan='4'><b>CORREO ELECTRÓNICO PERSONAL</b><br><?= $afiliacion['af_email'] ?></td>
            </tr>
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
               <td colspan='1'><b>TELÉFONO OFICINA</b><br><?= $afiliacion['af_tel_oficina'] ?></td>
               <td colspan='1'><b>EXTENSIÓN</b><br><?= $afiliacion['af_ext_tel_oficina'] ?></td>
               <td colspan='4'><b>CORREO ELECTRÓNICO EMPRESARIAL</b><br><?= $afiliacion['af_email_oficina'] ?></td>
            </tr>
            <tr>
               <td colspan='4'><b>DIRECCIÓN RESIDENCIA</b><br><?= $afiliacion['af_dir_casa'] ?></td>
               <td colspan='1'><b>TELEFONO CELULAR</b><br><?= $afiliacion['af_celular'] ?></td>
               <td colspan='1'><b>TELEFONO CASA</b><br><?= $afiliacion['af_tel_casa'] ?></td>
               
            </tr>
            <tr>
               <th colspan='6'><b>INFORMACIÓN DE LA SOLICITUD</b></th>
            </tr>
            <tr>
               <td colspan='3'><b>TIPO DE SOLICITUD</b><br><?= $tiposolicitud['nombre'] ?></td>
               <?php
                  $estado='';
                  if ($solicitud['estado'] == 'N'){
                     $estado='NEGADA';
                  } elseif ($solicitud['estado'] == 'A'){
                     $estado = 'APROBADA';
                  } elseif ($solicitud['estado'] == 'P'){
                     $estado = 'POR REVISAR';
                  } elseif ($solicitud['estado'] == 'C'){
                     $estado = 'CONTABILIZADA';
                  }
               ?>
               <td colspan='3'><b>ESTADO DE LA SOLICITUD</b><br><?= $estado ?></td>
            </tr>
            <?php
               //
               //Realizar las Validaciones según el tipo de Solicitud
               if ($tiposolicitud['codigo_solicitud'] == 'MAP'){
                  //Modificación de Aportes
            ?>
               <tr>
                  <td colspan='2'><b>SALARIO BÁSICO</b><br><?= number_format($solicitud['salario_basico'],0) ?></td>
                  <td colspan='1'><b>PORCENTAJE DE APORTES</b><br><?= $solicitud['porc_aportes'] ?></td>
                  <td colspan='2'><b>VALOR DE APORTES</b><br><?= number_format($solicitud['valor_aportes'],0) ?></td>
                  <td colspan='1'><b>FECHA INICIO MODIFICACIÓN</b><br><?= $solicitud['fecha_ini_solicitud'] ?></td>
               </tr>
            <?php
               }elseif ($tiposolicitud['codigo_solicitud'] == 'PQR'){
                  //PQR
                  foreach ($qrsr as $clave => $valor) { 
                     if ($clave == $solicitud['qrsr']){
                        $tipo_qrsr = $valor;
                        break;
                     }
                  }
            ?>
               <tr>
                  <td colspan='2'><b>TIPO</b><br><?= $tipo_qrsr ?></td>
                  <td colspan='2'><b>FECHA SUCESO</b><br><?= $solicitud['fecha_suceso'] ?></td>
                  <td colspan='2'></td>
               </tr>
               <tr>
                  <td colspan='6'><b>ASUNTO</b><br><?= $solicitud['asunto'] ?></td>
               </tr>
            <?php
               // Auxilios
               }elseif ($tiposolicitud['codigo_solicitud'] == 'AUX'){
                  foreach ($auxilios as $clave => $valor) { 
                     if ($clave == $solicitud['aux_fondo']){
                        $auxfondo = $valor;
                        break;
                     }
                  }
            ?>
               <tr>
                  <td colspan='6'><b>AUXILIO FONDO SOLIDARIO</b><br><?= $auxfondo ?></td>
               </tr>
            <?php
               }
            ?>
            
            <?php
               if ($tiposolicitud['cuotas'] == 'S'){
            ?>
               <tr>
                  <td colspan='6'><b>No. CUOTAS A DESCONTAR POR NÓMINA</b><br><?= $solicitud['cuotas'] ?></td>
               </tr>
            <?php
               }
            ?>
            
            <tr>
               <td colspan='6'><b>DESCRIPCIÓN DE LA SOLICITUD</b><br><?= $solicitud['descripcion'] ?></td>
            </tr>
            <tr>
               <th colspan='6'><b>RESPUESTA DE CORPORATIVO-S</b></th>
            </tr>
            <tr>
               <td colspan='1'><b>FECHA REVISIÓN</b><br><?= $solicitud['fecha_revision'] ?></td>
               <td colspan='5'></td>
            </tr>
            <tr>
               <td colspan='6'><b>OBSERVACIONES</b><br><?= $solicitud['obs_revision'] ?></td>
            </tr>
            <?php
               if ($tiposolicitud['codigo_solicitud'] != 'AUX'){
            ?>
            <tr>
               <th colspan='6'>AUTORIZACIÓN DE DESCUENTO</th>
            </tr>
            <tr>
               <td colspan='6'><p style="text-align:justify">De ser aceptada mi solicitud, en mi condición de trabajador autorizo expresamente al empleador (SOCIEDAD COLOMBIANA DE ANESTESIOLOGIA Y REANIMACIÓN; FEPASDE PRODUCTOS Y SERVICIOS S.A; VITARTIS AGENCIA DE SEGUROS; CORE SERVICIOS S.A.S; INCATEC) descontar de mi salario mensual la suma correspondiente, para que dicho descuento sea abonado al crédito otorgado por la Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E., hasta cubrir el total de la obligación con la cooperativa. Es entendido que en el evento de no efectuarse el descuento por nomina conforme a la autorización aquí otorgada, me obligo a realizar los pagos mensualmente de dichas cuotas mediante consignación en la cuenta corriente que se me indique. Igualmente autorizo de manera permanente e irrevocable al empleador para que una vez termine mi contrato de trabajo, el valor correspondiente a la liquidación de mis salarios, salario integral, sobresueldos, prestaciones sociales, descansos obligatorios remunerados, vacaciones, indemnizaciones, bonificaciones legales y extralegales, premios, bonos, contratos accesorios, primas de éxito, técnicas, de vacaciones, compensaciones, o cualquier otro pago a mi favor presente o futuro, derivado de la relación laboral, sea destinado al pago del saldo insoluto de las obligaciones que he contraído a favor de la Cooperativa de Trabajadores del Grupo Corporativo SCARE cuya sigla es “CORPORATIVO-S”, girando a esta empresa los dineros por el monto que la misma defina.</p></td>
            </tr>
            <?php
               }
            ?>
            <tr>
               <td colspan='6'><br>Fecha de impresión: <?= date("Y-m-d H:i:s") ?></td>
            </tr>
         </tbody>
      </table>
   </body>
</html>

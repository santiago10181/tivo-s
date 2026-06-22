<html lang="es">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <title>SOLICITUD DE CREDITO</title>
        <style>
            @page {
                margin-top: 20mm;
                margin-bottom: 12mm;
                margin-left: 15px;
                margin-right: 15px;
                margin-header: 5mm;
                header: html_pageHeader;
            }
        
            body {
                font-family: Verdana, Arial, sans-serif;
                font-size: 8pt;
                color: #000;
            }
        
            table {
                width: 100%;
                border-collapse: collapse;
                table-layout: fixed;
                margin-bottom: 6px;
            }
        
            th, td {
                border: 0.6px solid #000;
                padding: 2px;
                vertical-align: top;
                word-wrap: break-word;
                font-size: 7pt;
            }
        
            th {
                background-color: #e6e6e6;
                font-weight: bold;
                text-align: center;
            }
        
            tr {
                page-break-inside: avoid;
            }
        
            p {
                margin: 0;
                text-align: justify;
                line-height: 1.2;
                font-size: 8pt;
            }
        
            .section-header {
                background-color: #d9d9d9;
                font-weight: bold;
            }
        
            .firma {
                text-align: center;
                padding-top: 20px;
                padding-bottom: 10px;
            }
        
            .small {
                font-size: 7pt;
            }

            .header-table {
                width: 100%;
                border-collapse: collapse;
                table-layout: fixed;
                margin: 0;
            }

            .header-table td {
                border: 0.6px solid #000;
                padding: 4px;
                vertical-align: middle;
                font-size: 8pt;
            }

            .header-table .title {
                text-align: center;
                font-weight: bold;
                font-size: 10pt;
            }

            .header-table .date {
                text-align: center;
                font-weight: bold;
                font-size: 8pt;
            }
        </style>
   </head>
   <body>

      <htmlpageheader name="pageHeader">
         <table class="header-table">
            <tr class="section-header">
               <td style="width:20%; text-align:center;">
                  <img src="<?= base_url('/dist/img/logo-horizontal-leyenda.png') ?>" style="height:34px;">
               </td>
               <td class="title" style="width:55%;">X - SOLICITUD DE CREDITO No.: <?= number_format($solcredito['id'],0) ?></td>
               <td class="date" style="width:25%;">FECHA SOLICITUD:<br><?= $solcredito['sol_fecha_solicitud'] ?></td>
            </tr>
         </table>
      </htmlpageheader>
      

      <table class="gridtable" width="100%">
         <thead>    
            <tr class="section-header">
               <th colspan='11'>DATOS DE LA SOLICITUD</th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td colspan='2'><b>ESTADO</b><br><?php
               if ($solcredito['sol_estado'] == 'P'){
                  echo 'PRESENTADA';
               }  elseif ($solcredito['sol_estado'] == 'D'){
                  echo 'DEVUELTA';
               }  elseif ($solcredito['sol_estado'] == 'A'){
                  echo 'APROBADA';
               } elseif ($solcredito['sol_estado'] == 'N'){
                  echo 'NEGADA';
               } elseif ($solcredito['sol_estado'] == 'E'){
                  echo 'EN ELABORACIÓN';
               } elseif ($solcredito['sol_estado'] == 'F'){
                  echo 'FIRMADA';
               } elseif ($solcredito['sol_estado'] == 'G'){
                  echo 'DESEMBOLSADA';
               } elseif ($solcredito['sol_estado'] == 'C'){
                  echo 'CONTABILIZADA';
               }
               ?>
               </td>
               <td colspan='1'><b>FECHA DE SOLICITUD</b><br><?= $solcredito['sol_fecha_solicitud']?></td>
               <?php
                  foreach ($aGarantia as $clave => $valor) {
                     if ($solcredito['sol_tipo_garantia'] == $clave) {
                        $tipogarantia = $valor;
                        break;
                     }
                  } ?>
                </td>
               <td colspan='2'><b>TIPO DE GARANTIA</b><br><?= $tipogarantia ?></td>
               <td colspan='2'><b>LINEA DE CREDITO</b><br><?= $lineacredito['lin_nombre']?></td>
               <td colspan='1'><b>MONTO SOLICITADO</b><br><?= number_format($solcredito['sol_valor_credito'],0) ?></td>
               <td colspan='1'><b>TASA</b><br><?= $solcredito['sol_tasa_credito']?></td>
               <td colspan='1'><b>PLAZO</b><br><?= $solcredito['sol_plazo_credito']?></td>
               <td colspan='1'><b>CREDITOS QUE RECOGE</b><br><?= $solcredito['sol_creditos_recoge']?></td>

            </tr>
         </tbody>
      </table>
      <table class="gridtable" width="100%">
         <thead>
            <tr class="section-header">
               <th colspan='10'>DATOS DEL SOLICITANTE</th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <th colspan='10'><b>INFORMACIÓN PERSONAL</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>TIPO DE DOCUMENTO</b><br><?php
                  foreach ($TipoDoc as $clave => $valor) {
                     if ($solcredito['sol_tipo_doc'] == $clave){
                        echo $valor;  
                        break; 
                     }                                       
                  }
                  ?>
               </td>
               <td colspan='1'><b>No.: </b><br><?= number_format((($solcredito['sol_num_doc'] != null)? $solcredito['sol_num_doc'] : 0),0) ?></td>
               <td colspan='1'><b>FECHA DE EXPEDICIÓN</b><br><?= $solcredito['sol_fecha_exp_doc'] ?></td>
               <td colspan='2'><b>PAIS DE EXPEDICIÓN</b><br>
                  <?php
                     foreach ($Paises as $clave => $valor) {
                        if ($solcredito['sol_pais_exp_doc'] == $clave){
                           echo $valor;
                           break; 
                        }                                       
                     }
                  ?>
               </td>
               <td colspan='2'><b>DEPARTAMENTO DE EXPEDICIÓN</b><br>
                  <?php
                     foreach ($departamentos as $depto){
                        if ($solcredito['sol_dpto_exp_doc'] == $depto['cod_dpto']){
                           echo $depto['nom_dpto'];
                           break;  
                        }
                     }
                  ?>
               </td>
               <td colspan='2'><b>CIUDAD DE EXPEDICIÓN</b><br>
                  <?php
                     foreach ($ciudades as $ciudad) {
                        if ($solcredito['sol_ciudad_exp_doc'] == $ciudad['cod_mun']){
                           echo $ciudad['nom_ciudad'];
                           break; 
                        }                                       
                     }
                  ?>
               </td>
            </tr>
            <tr>
               <td colspan='2'><b>PRIMER APELLIDO</b><br><?= $solcredito['sol_apellido1']?></td>
               <td colspan='2'><b>SEGUNDO APELLIDO</b><br><?= $solcredito['sol_apellido2']?></td>
               <td colspan='2'><b>NOMBRES</b><br><?= $solcredito['sol_nombre1'] . ' ' . $solcredito['sol_nombre2'] ?></td>
               <td colspan='2'><b>FECHA NACIMIENTO</b><br><?= $solcredito['sol_fecha_nac'] ?></td>
               <td colspan='2'><b>CIUDAD NACIMIENTO</b><br><?= $solcredito['sol_ciudad_nac'] ?></td>              
            </tr>
         </tbody>
      </table>
      <table class="gridtable" width="100%">
         <thead>
            <tr class="section-header">
               <th colspan='10'><b>INFORMACIÓN COMPLEMENTARIA</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td colspan='1'><b>ESTADO CIVIL</b><br>
                  <?php
                  foreach ($EstCivil as $clave => $valor) {
                     if ($solcredito['sol_estado_civil'] == $clave){
                        echo $valor;
                        break;
                     }                                       
                  }
                  ?>
               </td>
               <td colspan='1'><b>No. DE HIJOS</b><br><?= $solcredito['sol_num_hijos'] ?></td>
               <td colspan='2'><b>PERSONAS A CARGO</b><br><?= $solcredito['sol_personas_cargo'] ?></td>
               <td colspan='4'><b>DIRECCIÓN RESIDENCIA</b><br><?= $solcredito['sol_dir_casa'] ?></td>
               <td colspan='2'><b>CIUDAD</b><br>
                  <?php
                  foreach ($ciudades as $ciudad) {
                     if ($solcredito['sol_ciudad_casa'] == $ciudad['cod_mun']){
                        echo $ciudad['nom_ciudad'];
                        break; 
                     }                                       
                  }
                  ?>
               </td> 
            </tr>
            <tr>         
               <td colspan='1'><b>TELÉFONO RESIDENCIA</b><br><?= $solcredito['sol_tel_casa'] ?></td>
               <td colspan='2'><b>TELÉFONO MÓVIL</b><br><?= $solcredito['sol_celular'] ?></td>
               <td colspan='3'><b>CORREO ELECTRÓNICO PERSONAL</b><br><?= $solcredito['sol_email'] ?></td>
               <td colspan='2'><b>ENVÍO DE CORRESPONDENCIA</b><br>
               <?php
                  if ($solcredito['sol_entrega_correo'] == 'F') {
                     echo 'Física';
                  } elseif ($solcredito['sol_entrega_correo'] == 'E'){
                     echo 'Email';
                  }
               ?>
               </td>
               <td colspan='1'><b>TIPO DE VIVIENDA</b><br>
                  <?php
                  foreach ($aVivienda as $clave => $valor) {
                     if ($solcredito['sol_tipo_vivienda'] == $clave) {
                        echo $valor;
                        break;
                     }
                  } ?>
               </td>
               <td colspan='1'><b>ESTRATO</b><br><?= $solcredito['sol_estrato'] ?></td>
            </tr>
            <tr>
               <th colspan='10'><b>INFORMACIÓN LABORAL</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>OCUPACIÓN O CARGO ACTUAL</b><br><?= $solcredito['sol_cargo'] ?></td>
               <td colspan='2'><b>PROFESIÓN</b><br><?= $solcredito['sol_profesion'] ?></td>
               <td colspan='2'><b>EMPRESA DONDE LABORA</b><br>
                  <?php
                     foreach ($Empresas as $clave => $valor) {
                        if ($solcredito['sol_empresa_id'] == $clave){
                           echo $valor;
                           break;
                        }                                       
                     }
                  ?>
               </td>
               <td colspan='2'><b>DEPENDENCIA</b><br><?= $solcredito['sol_dependencia'] ?></td>
               <td colspan='2'><b>FECHA VINCULACIÓN</b><br><?= $solcredito['sol_fecha_ing_trabajo'] ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>CIUDAD DE TRABAJO</b><br>
                  <?php
                     foreach ($ciudades as $ciudad) {
                        if ($solcredito['sol_ciudad_trabajo'] == $ciudad['cod_mun']){
                           echo $ciudad['nom_ciudad'];
                           break;  
                        }                                       
                     }
                  ?>
               </td>
               <td colspan='1'><b>TELÉFONO OFICINA</b><br><?= $solcredito['sol_tel_oficina'] ?></td>
               <td colspan='1'><b>EXTENSIÓN</b><br><?= $solcredito['sol_ext_tel_oficina'] ?></td>
               <td colspan='1'><b>TELÉFONO 2</b><br><?= $solcredito['sol_tel_oficina2'] ?></td>
               <td colspan='1'><b>EXTENSIÓN</b><br><?= $solcredito['sol_ext_tel_oficina2'] ?></td>
               <td colspan='4'><b>CORREO ELECTRÓNICO EMPRESARIAL</b><br><?= $solcredito['sol_email_oficina'] ?></td>
            </tr>
            <tr>
               <th colspan='10'><b>INFORMACIÓN FINANCIERA</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>SALARIOS</b><br><?= number_format($solcredito['sol_salario'],0) ?></td>
               <td colspan='2'><b>HONORARIOS</b><br><?= number_format($solcredito['sol_honorarios'],0) ?></td>
               <td colspan='2'><b>OTROS INGRESOS</b><br><?= number_format($solcredito['sol_otros_ingresos'],0) ?></td>
               <td colspan='2'><b>CONCEPTO OTROS INGRESOS</b><br><?= $solcredito['sol_otros_ingresos_concepto'] ?></td>
               <td colspan='2'><b>TOTAL INGRESOS NETOS</b><br><?= number_format($solcredito['sol_tot_ingresos'],0) ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>GASTOS FAMILIARES</b><br><?= number_format($solcredito['sol_gasto_familia'],0) ?></td>
               <td colspan='2'><b>GASTOS FINANCIEROS</b><br><?= number_format($solcredito['sol_gasto_financiero'],0) ?></td>
               <td colspan='2'><b>OTROS GASTOS</b><br><?= number_format($solcredito['sol_otros_gastos'],0) ?></td>
               <td colspan='2'><b>CONCEPTO OTROS GASTOS</b><br><?= $solcredito['sol_otros_gastos_concepto'] ?></td>
               <td colspan='2'><b>TOTAL EGRESOS</b><br><?= number_format($solcredito['sol_tot_egresos'],0) ?></td>
            </tr>
            <tr>
               <th colspan='10'><b>PATRIMONIO INMUEBLES</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>TIPO DE INMUEBLE</b><br><?= $solcredito['sol_tipo_inm'] ?></td>
               <td colspan='4'><b>DIRECCIÓN</b><br><?= $solcredito['sol_dir_inm'] ?></td>
               <td colspan='2'><b>CIUDAD</b><br><?= $solcredito['sol_ciudad_inm'] ?></td>
               <td colspan='2'><b>BARRIO</b><br><?= $solcredito['sol_barrio_inm'] ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>VALOR COMERCIAL</b><br><?= number_format($solcredito['sol_valor_inm'],0) ?></td>
               <td colspan='2'><b>VALOR HIPOTECA</b><br><?= number_format($solcredito['sol_hipoteca_inm'],0) ?></td>
               <td colspan='2'><b>SALDO HIPOTECA</b><br><?= number_format($solcredito['sol_saldo_hipot_inm'],0) ?></td>
               <td colspan='4'><b>ENTIDAD</b><br><?= $solcredito['sol_entidad_hipot_inm'] ?></td>
            </tr>
            <tr>
               <th colspan='10'><b>PATRIMONIO VEHICULOS</b></th>
            </tr>
            <tr>
               <td colspan='1'><b>PLACA</b><br><?= $solcredito['sol_placa_vehiculo'] ?></td>
               <td colspan='1'><b>TIPO VEHICULO</b><br><?= $solcredito['sol_tipo_vehiculo'] ?></td>
               <td colspan='3'><b>MARCA</b><br><?= $solcredito['sol_marca_vehiculo'] ?></td>
               <td colspan='3'><b>LINEA</b><br><?= $solcredito['sol_linea_vehiculo'] ?></td>
               <td colspan='1'><b>MODELO</b><br><?= $solcredito['sol_modelo_vehiculo'] ?></td>
               <td colspan='1'><b>VALOR COMERCIAL</b><br><?= number_format($solcredito['sol_valor_vehiculo'],0) ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>PIGNORADO</b><br>
               <?php
                  if ($solcredito['sol_pignora_vehiculo'] == 'S'){
                     echo 'SI';
                  } elseif ($solcredito['sol_pignora_vehiculo'] == 'N'){
                     echo 'NO';
                  }
               ?>
               </td>
               <td colspan='4'><b>ENTIDAD</b><br><?= $solcredito['sol_ent_pignora_vehiculo'] ?></td>
               <td colspan='2'><b>SALDO PRÉSTAMO</b><br><?= number_format($solcredito['sol_saldo_cred_vehiculo'],0) ?></td>
               <td colspan='2'><b>AMORTIZACIÓN MENSUAL</b><br><?= number_format($solcredito['sol_cuota_cred_vehiculo'],0) ?></td>
            </tr>
            <tr>
               <th colspan='10'><b>INFORMACIÓN DE REFERENCIAS</b></th>
            </tr>
            <tr>
               <td colspan='10'><b>REFERENCIA PERSONAL</b></td>
            </tr>
            <tr>
               <td colspan='4'><b>NOMBRES Y APELLIDOS</b><br><?= $solcredito['sol_refp_nombre'] ?></td>
               <td colspan='2'><b>CIUDAD</b><br><?= $solcredito['sol_refp_ciudad'] ?></td>
               <td colspan='2'><b>DIRECCIÓN</b><br><?= $solcredito['sol_refp_direccion'] ?></td>
               <td colspan='1'><b>TELÉFONO</b><br><?= $solcredito['sol_refp_telefono'] ?></td>
               <td colspan='1'><b>PARENTESCO</b><br>
                  <?php
                     foreach ($Parentesco as $clave => $valor) {
                        if ($solcredito['sol_refp_parentesco'] == $clave){
                           echo $valor;
                           break;
                        }
                     }
                  ?>
               </td>
            </tr>
            <tr>
               <td colspan='10'><b>REFERENCIA FAMILIAR DIFERENTE AL CÓNYUGE</b></td>
            </tr>
            <tr>
               <td colspan='4'><b>NOMBRES Y APELLIDOS</b><br><?= $solcredito['sol_reff_nombre'] ?></td>
               <td colspan='2'><b>CIUDAD</b><br><?= $solcredito['sol_reff_ciudad'] ?></td>
               <td colspan='2'><b>DIRECCIÓN</b><br><?= $solcredito['sol_reff_direccion'] ?></td>
               <td colspan='1'><b>TELÉFONO</b><br><?= $solcredito['sol_reff_telefono'] ?></td>
               <td colspan='1'><b>PARENTESCO</b><br>
                  <?php
                     foreach ($Parentesco as $clave => $valor) {
                        if ($solcredito['sol_reff_parentesco'] == $clave){
                           echo $valor;
                           break;
                        }
                     }
                  ?>
               </td>
            </tr>

            <tr>
               <th colspan='10'><b>INFORMACIÓN DEL CÓNYUGE O COMPAÑERO PERMANENTE</b></th>
            </tr>
            <tr>
               <td colspan='1'><b>TIPO DE DOCUMENTO</b><br><?php
                  foreach ($TipoDoc as $clave => $valor) {
                     if ($solcredito['sol_cony_tipo_doc'] == $clave){
                        echo $valor;  
                        break; 
                     }                                       
                  }
                  ?>
               </td>
               <td colspan='1'><b>No.: </b><br><?= number_format((($solcredito['sol_cony_num_doc'] != null)? $solcredito['sol_cony_num_doc'] : 0),0) ?></td>
               <td colspan='4'><b>NOMBRES COMPLETOS</b><br><?= $solcredito['sol_cony_nombres'] ?></td>
               <td colspan='2'><b>PRIMER APELLIDO</b><br><?= $solcredito['sol_cony_apellido1'] ?></td>
               <td colspan='2'><b>SEGUNDO APELLIDO</b><br><?= $solcredito['sol_cony_apellido2'] ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>CELULAR</b><br><?= $solcredito['sol_cony_celular'] ?></td>
               <td colspan='2'><b>TELÉFONO FIJO</b><br><?= $solcredito['sol_cony_telefono'] ?></td>
               <td colspan='6'><b>CORREO ELECTRÓNICO</b><br><?= $solcredito['sol_cony_email'] ?></td>
            </tr>
            <tr>
               <td colspan='4'><b>EMPRESA DONDE LABORA</b><br><?= $solcredito['sol_cony_empresa'] ?></td>
               <td colspan='4'><b>DIRECCIÓN EMPRESA</b><br><?= $solcredito['sol_cony_dir_empresa'] ?></td>
               <td colspan='2'><b>CARGO ACTUAL</b><br><?= $solcredito['sol_cony_cargo_empresa'] ?></td>
            </tr>
         </tbody>
      </table>
      <table class="gridtable" width="100%">
         <thead>
            <tr class="section-header">
               <th><b>DECLARACIÓN DE ORIGEN DE LOS FONDOS</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td><p style="text-align:justify">DECLARO EXPRESAMENTE QUE: 1. Los recursos que poseo provienen de las siguientes fuentes (detalle ocupación, oficio, actividad o negocio): <span class='txtbold'><?= $solcredito['sol_origen_fondos'] ?></span><br> 2. Tanto mi actividad, profesión u oficio es lícita y la ejerzo dentro del marco legal y los recursos que poseo no provienen de actividades ilícitas de las contempladas en el Código Penal Colombiano.<br>3. La información que he suministrado en la solicitud y en este documento es veraz y verificable y me obligo a actualizarla anualmente; asi mismo, autorizo para que se realice la verificación de la misma ante las entidades competentes.<br>4. Los recursos que se deriven del desarrollo de este contrato no se destinarán para lavado de activos y financiación del terrorismo</p></td>
            </tr>
         </tbody>
      </table>
      <table class="gridtable" width="100%">
         <thead>
            <tr class="section-header">
               <th><b>AUTORIZACIÓN PARA CONSULTA Y REPORTE DE INFORMACIÓN PERSONA NATURAL Y JURÍDICA</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td><p style="text-align:justify">El abajo firmante actuando en nombre propio, autorizo a la COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO S.C.A.R.E “Corporativo-s” o a quien delegue o a quien en un futuro se haya cedido sus derechos y ostente la misma posición contractual de manera irrevocable, permanente, escrita, expresa, concreta, suficiente, voluntaria e informada, para que toda la información de mi titularidad ya sea de carácter personal, financiera, comercial y crediticia, origen de fondos, comercial y de servicios que exista o pueda existir en base de datos, centrales de riesgo o de información, nacionales o extranjeras, especialmente aquella referida al nacimiento, ejecución y extinción de obligaciones que directa o indirectamente tengan carácter de dinerarias, independientemente de la naturaleza del acto y/o contrato que les de origen, actual y la que se genere en el futuro fruto de las relaciones asociativas, civiles, comerciales y/o contractuales establecidas con la COOPERATIVA DE TRABAJADORES DEL GRUPO DE CORPORATIVOS S.C.A.R.E “Corporativo-s” o con sus asociados sea consultada, administrativa, capturada, procesada, operada, verificada, transmitida, transferida, usada, divulgada, reportada, y/o puesta en circulación. Igualmente autorizo a la COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO S.C.A.R.E “Corporativo-s”, a entregar mi información de forma verbal, escrita o puesta a disposición de terceras personas, a las autoridad administrativas y judiciales que lo requieran, a los órganos de control y demás dependencias de investigación disciplinaria, fiscal o administrativa cuando sea solicitada en desarrollo de una investigación o a otros operadores cuando tengan una finalidad similar a la que tiene el operador que entrega los datos.<br>
               Bajo la gravedad de juramento certifico que la información por mí suministrada, es veraz, completa, exacta, actualizada y verificable. Por tanto, cualquier error en información por mí suministrada será mi única y exclusiva responsabilidad, lo que exonera a la COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO S.C.A.R.E “Corporativo-s” de su responsabilidad, ante las autoridades judiciales y/o administrativas por la información aquí consignada. Me comprometo actualizar o confirmar la información aquí consignada. Me comprometo actualizar o confirmar la información y/o documentación al menos una vez al año o cada vez que un producto o servicio lo amerite; igualmente me obligo a informar a la COPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO S.C.A.R.E “Corporativo-s” cualquier cambio en la información relacionada con:
               1. Los datos de contacto, 2. El lugar de domicilio físico y el correo electrónico para notificaciones, dentro de 15 días siguientes a la fecha que se produzca el cambio.</p></td>
            </tr>
         </tbody>
      </table>
      <table class="gridtable" width="100%">
         <thead>
            <tr class="section-header">
               <th><b>AUTORIZACIÓN DE DESCUENTO</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td><p style="text-align:justify">De ser aceptada mi solicitud, en mi condición de trabajador autorizo expresamente al empleador (SOCIEDAD COLOMBIANA DE ANESTESIOLOGIA Y REANIMACIÓN; VITARTIS AGENCIA DE SEGUROS; CORE ABOGADOS; INCATEC) descontar de mi salario mensual la suma correspondiente, para que dicho descuento sea abonado al crédito otorgado por la Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E., hasta cubrir el total de la obligación con la cooperativa. Es entendido que en el evento de no efectuarse el descuento por nomina conforme a la autorización aquí otorgada, me obligo a realizar los pagos mensualmente de dichas cuotas mediante consignación en la cuenta corriente que se me indique.<br>
               Igualmente autorizo de manera permanente e irrevocable al empleador para que una vez termine mi contrato de trabajo, el valor correspondiente a la liquidación de mis salarios, salario integral, sobresueldos, prestaciones sociales, descansos obligatorios remunerados, vacaciones, indemnizaciones, bonificaciones legales y extralegales, premios, bonos, contratos accesorios, primas de éxito, técnicas, de vacaciones, compensaciones, o cualquier otro pago a mi favor presente o futuro, derivado de la relación laboral, sea destinado al pago del saldo insoluto de las obligaciones que he contraído a favor de la Cooperativa de Trabajadores del Grupo Corporativo SCARE cuya sigla es “CORPORATIVO-S”, girando a esta empresa los dineros por el monto que la misma defina.</p></td>
            </tr>
         </tbody>
      </table>
      <table class="gridtable" width="100%">
         <thead>
            <tr class="section-header">
               <th><b>AUTORIZACIÓN POLÍTICA TRATAMIENTO DE DATOS PERSONALES</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td><p style="text-align:justify">Sus datos personales han sido y están siendo tratados conforme con nuestra Política de Tratamiento de Datos Personales. La autorización suministrada en el presente formulario faculta a Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E para que dé a sus datos aquí recopilados el tratamiento señalado por la política de tratamiento de datos personales y la legislación vigente, las cuales incluyen, entre otras, el envío de información promocional, la invitación a eventos, así como información del servicio. El titular de los datos podrá, en cualquier momento, solicitar que la información sea consultada, rectificada, actualizada o retirada de las bases de datos de Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E.</p></td>
            </tr>
            <tr>
               <td class="firma">___________________________________________<br><b>FIRMA DEL DEUDOR - FIRMA ELECTRÓNICA</b><br><?= $solcredito['sol_nombre1'] . ' ' . $solcredito['sol_nombre2'] . ' ' . $solcredito['sol_apellido1'] . ' ' . $solcredito['sol_apellido2'] ?><br>
                  <?php
                  foreach ($TipoDoc as $clave => $valor) {
                     if ($solcredito['sol_tipo_doc'] == $clave){
                        echo $valor . ' No.: ';
                        break; 
                     }       
                  }
                  ?>
               <?= number_format($solcredito['sol_num_doc']) ?></td>
            </tr>
            <tr>
               <td><br>Fecha de impresión: <?= date("Y-m-d H:i:s") ?></td>
            </tr>
         </tbody>
      </table>
      <?php
      if ($solcredito['sol_tipo_garantia'] == 'C'){
         foreach ($codeudores as $codeudor){
      ?>
      <pagebreak />
      <table class="gridtable" width="100%">
         <thead>
            <tr class="section-header">
               <th colspan='10'>DATOS DEL CODEUDOR</th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <th colspan='10'><b>INFORMACIÓN PERSONAL</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>TIPO DE DOCUMENTO</b><br><?php
                  foreach ($TipoDoc as $clave => $valor) {
                     if ($codeudor['sol_tipo_doc'] == $clave){
                        echo $valor;  
                        break; 
                     }                                       
                  }
                  ?>
               </td>
               <td colspan='1'><b>No.: </b><br><?= number_format((($codeudor['sol_num_doc'] != null)? $codeudor['sol_num_doc'] : 0),0) ?></td>
               <td colspan='1'><b>FECHA DE EXPEDICIÓN</b><br><?= $codeudor['sol_fecha_exp_doc'] ?></td>
               <td colspan='2'><b>PAIS DE EXPEDICIÓN</b><br>
                  <?php
                     foreach ($Paises as $clave => $valor) {
                        if ($codeudor['sol_pais_exp_doc'] == $clave){
                           echo $valor;
                           break; 
                        }                                       
                     }
                  ?>
               </td>

               <td colspan='2'><b>DEPARTAMENTO DE EXPEDICIÓN</b><br>
                  <?php
                     foreach ($departamentos as $depto){
                        if ($codeudor['sol_dpto_exp_doc'] == $depto['cod_dpto']){
                           echo $depto['nom_dpto'];
                           break;  
                        }
                     }
                  ?>
               </td>
               <td colspan='2'><b>CIUDAD DE EXPEDICIÓN</b><br>
                  <?php
                     foreach ($ciudades as $ciudad) {
                        if ($codeudor['sol_ciudad_exp_doc'] == $ciudad['cod_mun']){
                           echo $ciudad['nom_ciudad'];
                           break; 
                        }                                       
                     }
                  ?>
               </td>
            </tr>
            <tr>
               <td colspan='2'><b>PRIMER APELLIDO</b><br><?= $codeudor['sol_apellido1']?></td>
               <td colspan='2'><b>SEGUNDO APELLIDO</b><br><?= $codeudor['sol_apellido2']?></td>
               <td colspan='2'><b>NOMBRES</b><br><?= $codeudor['sol_nombre1'] . ' ' . $codeudor['sol_nombre2'] ?></td>
               <td colspan='2'><b>FECHA NACIMIENTO</b><br><?= $codeudor['sol_fecha_nac'] ?></td>
               <td colspan='2'><b>CIUDAD NACIMIENTO</b><br><?= $codeudor['sol_ciudad_nac'] ?></td>              
            </tr>
         </tbody>
      </table>
      <table class="gridtable" width="100%">
         <thead>
            <tr class="section-header">
               <th colspan='10'><b>INFORMACIÓN COMPLEMENTARIA</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td colspan='1'><b>ESTADO CIVIL</b><br>
                  <?php
                  foreach ($EstCivil as $clave => $valor) {
                     if ($codeudor['sol_estado_civil'] == $clave){
                        echo $valor;
                        break;
                     }                                       
                  }
                  ?>
               </td>
               <td colspan='1'><b>No. DE HIJOS</b><br><?= $codeudor['sol_num_hijos'] ?></td>
               <td colspan='2'><b>PERSONAS A CARGO</b><br><?= $codeudor['sol_personas_cargo'] ?></td>
               <td colspan='4'><b>DIRECCIÓN RESIDENCIA</b><br><?= $codeudor['sol_dir_casa'] ?></td>
               <td colspan='2'><b>CIUDAD</b><br>
                  <?php
                  foreach ($ciudades as $ciudad) {
                     if ($codeudor['sol_ciudad_casa'] == $ciudad['cod_mun']){
                        echo $ciudad['nom_ciudad'];
                        break; 
                     }                                       
                  }
                  ?>
               </td> 
            </tr>
            <tr>         
               <td colspan='1'><b>TELÉFONO RESIDENCIA</b><br><?= $codeudor['sol_tel_casa'] ?></td>
               <td colspan='2'><b>TELÉFONO MÓVIL</b><br><?= $codeudor['sol_celular'] ?></td>
               <td colspan='3'><b>CORREO ELECTRÓNICO PERSONAL</b><br><?= $codeudor['sol_email'] ?></td>
               <td colspan='2'><b>ENVÍO DE CORRESPONDENCIA</b><br>
               <?php
                  if ($codeudor['sol_entrega_correo'] == 'F') {
                     echo 'Física';
                  } elseif ($codeudor['sol_entrega_correo'] == 'E'){
                     echo 'Email';
                  }
               ?>
               </td>
               <td colspan='1'><b>TIPO DE VIVIENDA</b><br>
                  <?php
                  foreach ($aVivienda as $clave => $valor) {
                     if ($codeudor['sol_tipo_vivienda'] == $clave) {
                        echo $valor;
                        break;
                     }
                  } ?>
               </td>
               <td colspan='1'><b>ESTRATO</b><br><?= $codeudor['sol_estrato'] ?></td>
            </tr>
            <tr>
               <th colspan='10'><b>INFORMACIÓN LABORAL</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>OCUPACIÓN O CARGO ACTUAL</b><br><?= $codeudor['sol_cargo'] ?></td>
               <td colspan='2'><b>PROFESIÓN</b><br><?= $codeudor['sol_profesion'] ?></td>
               <td colspan='2'><b>EMPRESA DONDE LABORA</b><br>
                  <?php
                     foreach ($Empresas as $clave => $valor) {
                        if ($codeudor['sol_empresa_id'] == $clave){
                           echo $valor;
                           break;
                        }                                       
                     }
                  ?>
               </td>
               <td colspan='2'><b>DEPENDENCIA</b><br><?= $codeudor['sol_dependencia'] ?></td>
               <td colspan='2'><b>FECHA VINCULACIÓN</b><br><?= $codeudor['sol_fecha_ing_trabajo'] ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>CIUDAD DE TRABAJO</b><br>
                  <?php
                     foreach ($ciudades as $ciudad) {
                        if ($codeudor['sol_ciudad_trabajo'] == $ciudad['cod_mun']){
                           echo $ciudad['nom_ciudad'];
                           break;  
                        }                                       
                     }
                  ?>
               </td>
               <td colspan='1'><b>TELÉFONO OFICINA</b><br><?= $codeudor['sol_tel_oficina'] ?></td>
               <td colspan='1'><b>EXTENSIÓN</b><br><?= $codeudor['sol_ext_tel_oficina'] ?></td>
               <td colspan='1'><b>TELÉFONO 2</b><br><?= $codeudor['sol_tel_oficina2'] ?></td>
               <td colspan='1'><b>EXTENSIÓN</b><br><?= $codeudor['sol_ext_tel_oficina2'] ?></td>
               <td colspan='4'><b>CORREO ELECTRÓNICO EMPRESARIAL</b><br><?= $codeudor['sol_email_oficina'] ?></td>
            </tr>
            <tr>
               <th colspan='10'><b>INFORMACIÓN FINANCIERA</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>SALARIOS</b><br><?= number_format($codeudor['sol_salario'],0) ?></td>
               <td colspan='2'><b>HONORARIOS</b><br><?= number_format($codeudor['sol_honorarios'],0) ?></td>
               <td colspan='2'><b>OTROS INGRESOS</b><br><?= number_format($codeudor['sol_otros_ingresos'],0) ?></td>
               <td colspan='2'><b>CONCEPTO OTROS INGRESOS</b><br><?= $codeudor['sol_otros_ingresos_concepto'] ?></td>
               <td colspan='2'><b>TOTAL INGRESOS NETOS</b><br><?= number_format($codeudor['sol_tot_ingresos'],0) ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>GASTOS FAMILIARES</b><br><?= number_format($codeudor['sol_gasto_familia'],0) ?></td>
               <td colspan='2'><b>GASTOS FINANCIEROS</b><br><?= number_format($codeudor['sol_gasto_financiero'],0) ?></td>
               <td colspan='2'><b>OTROS GASTOS</b><br><?= number_format($codeudor['sol_otros_gastos'],0) ?></td>
               <td colspan='2'><b>CONCEPTO OTROS GASTOS</b><br><?= $codeudor['sol_otros_gastos_concepto'] ?></td>
               <td colspan='2'><b>TOTAL EGRESOS</b><br><?= number_format($codeudor['sol_tot_egresos'],0) ?></td>
            </tr>
            <tr>
               <th colspan='10'><b>PATRIMONIO INMUEBLES</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>TIPO DE INMUEBLE</b><br><?= $codeudor['sol_tipo_inm'] ?></td>
               <td colspan='4'><b>DIRECCIÓN</b><br><?= $codeudor['sol_dir_inm'] ?></td>
               <td colspan='2'><b>CIUDAD</b><br><?= $codeudor['sol_ciudad_inm'] ?></td>
               <td colspan='2'><b>BARRIO</b><br><?= $codeudor['sol_barrio_inm'] ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>VALOR COMERCIAL</b><br><?= number_format($codeudor['sol_valor_inm'],0) ?></td>
               <td colspan='2'><b>VALOR HIPOTECA</b><br><?= number_format($codeudor['sol_hipoteca_inm'],0) ?></td>
               <td colspan='2'><b>SALDO HIPOTECA</b><br><?= number_format($codeudor['sol_saldo_hipot_inm'],0) ?></td>
               <td colspan='4'><b>ENTIDAD</b><br><?= $codeudor['sol_entidad_hipot_inm'] ?></td>
            </tr>
            <tr>
               <th colspan='10'><b>PATRIMONIO VEHICULOS</b></th>
            </tr>
            <tr>
               <td colspan='1'><b>PLACA</b><br><?= $codeudor['sol_placa_vehiculo'] ?></td>
               <td colspan='1'><b>TIPO VEHICULO</b><br><?= $codeudor['sol_tipo_vehiculo'] ?></td>
               <td colspan='3'><b>MARCA</b><br><?= $codeudor['sol_marca_vehiculo'] ?></td>
               <td colspan='3'><b>LINEA</b><br><?= $codeudor['sol_linea_vehiculo'] ?></td>
               <td colspan='1'><b>MODELO</b><br><?= $codeudor['sol_modelo_vehiculo'] ?></td>
               <td colspan='1'><b>VALOR COMERCIAL</b><br><?= number_format($codeudor['sol_valor_vehiculo'],0) ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>PIGNORADO</b><br>
               <?php
                  if ($codeudor['sol_pignora_vehiculo'] == 'S'){
                     echo 'SI';
                  } elseif ($codeudor['sol_pignora_vehiculo'] == 'N'){
                     echo 'NO';
                  }
               ?>
               </td>
               <td colspan='4'><b>ENTIDAD</b><br><?= $codeudor['sol_ent_pignora_vehiculo'] ?></td>
               <td colspan='2'><b>SALDO PRÉSTAMO</b><br><?= number_format($codeudor['sol_saldo_cred_vehiculo'],0) ?></td>
               <td colspan='2'><b>AMORTIZACIÓN MENSUAL</b><br><?= number_format($codeudor['sol_cuota_cred_vehiculo'],0) ?></td>
            </tr>
            <tr>
               <th colspan='10'><b>INFORMACIÓN DE REFERENCIAS</b></th>
            </tr>
            <tr>
               <td colspan='10'><b>REFERENCIA PERSONAL</b></td>
            </tr>
            <tr>
               <td colspan='4'><b>NOMBRES Y APELLIDOS</b><br><?= $codeudor['sol_refp_nombre'] ?></td>
               <td colspan='2'><b>CIUDAD</b><br><?= $codeudor['sol_refp_ciudad'] ?></td>
               <td colspan='2'><b>DIRECCIÓN</b><br><?= $codeudor['sol_refp_direccion'] ?></td>
               <td colspan='1'><b>TELÉFONO</b><br><?= $codeudor['sol_refp_telefono'] ?></td>
               <td colspan='1'><b>PARENTESCO</b><br>
                  <?php
                     foreach ($Parentesco as $clave => $valor) {
                        if ($codeudor['sol_refp_parentesco'] == $clave){
                           echo $valor;
                           break;
                        }
                     }
                  ?>
               </td>
            </tr>
            <tr>
               <td colspan='10'><b>REFERENCIA FAMILIAR DIFERENTE AL CÓNYUGE</b></td>
            </tr>
            <tr>
               <td colspan='4'><b>NOMBRES Y APELLIDOS</b><br><?= $codeudor['sol_reff_nombre'] ?></td>
               <td colspan='2'><b>CIUDAD</b><br><?= $codeudor['sol_reff_ciudad'] ?></td>
               <td colspan='2'><b>DIRECCIÓN</b><br><?= $codeudor['sol_reff_direccion'] ?></td>
               <td colspan='1'><b>TELÉFONO</b><br><?= $codeudor['sol_reff_telefono'] ?></td>
               <td colspan='1'><b>PARENTESCO</b><br>
                  <?php
                     foreach ($Parentesco as $clave => $valor) {
                        if ($codeudor['sol_reff_parentesco'] == $clave){
                           echo $valor;
                           break;
                        }
                     }
                  ?>
               </td>
            </tr>

            <tr>
               <th colspan='10'><b>INFORMACIÓN DEL CÓNYUGE O COMPAÑERO PERMANENTE</b></th>
            </tr>
            <tr>
               <td colspan='1'><b>TIPO DE DOCUMENTO</b><br><?php
                  foreach ($TipoDoc as $clave => $valor) {
                     if ($codeudor['sol_cony_tipo_doc'] == $clave){
                        echo $valor;  
                        break; 
                     }                                       
                  }
                  ?>
               </td>
               <td colspan='1'><b>No.: </b><br><?= number_format((($codeudor['sol_cony_num_doc'] != null)? $codeudor['sol_cony_num_doc'] : 0),0) ?></td>
               <td colspan='4'><b>NOMBRES COMPLETOS</b><br><?= $codeudor['sol_cony_nombres'] ?></td>
               <td colspan='2'><b>PRIMER APELLIDO</b><br><?= $codeudor['sol_cony_apellido1'] ?></td>
               <td colspan='2'><b>SEGUNDO APELLIDO</b><br><?= $codeudor['sol_cony_apellido2'] ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>CELULAR</b><br><?= $codeudor['sol_cony_celular'] ?></td>
               <td colspan='2'><b>TELÉFONO FIJO</b><br><?= $codeudor['sol_cony_telefono'] ?></td>
               <td colspan='6'><b>CORREO ELECTRÓNICO</b><br><?= $codeudor['sol_cony_email'] ?></td>
            </tr>
            <tr>
               <td colspan='4'><b>EMPRESA DONDE LABORA</b><br><?= $codeudor['sol_cony_empresa'] ?></td>
               <td colspan='4'><b>DIRECCIÓN EMPRESA</b><br><?= $codeudor['sol_cony_dir_empresa'] ?></td>
               <td colspan='2'><b>CARGO ACTUAL</b><br><?= $codeudor['sol_cony_cargo_empresa'] ?></td>
            </tr>
         </tbody>
      </table>
      <table class="gridtable" width="100%">
         <thead>
            <tr class="section-header">
               <th colspan='10'><b>DECLARACIÓN DE ORIGEN DE LOS FONDOS</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td colspan='10'><p style="text-align:justify">DECLARO EXPRESAMENTE QUE: 1. Los recursos que poseo provienen de las siguientes fuentes (detalle ocupación, oficio, actividad o negocio): <span class='txtbold'><?= $codeudor['sol_origen_fondos'] ?></span><br> 2. Tanto mi actividad, profesión u oficio es lícita y la ejerzo dentro del marco legal y los recursos que poseo no provienen de actividades ilícitas de las contempladas en el Código Penal Colombiano.<br>3. La información que he suministrado en la solicitud y en este documento es veraz y verificable y me obligo a actualizarla anualmente; asi mismo, autorizo para que se realice la verificación de la misma ante las entidades competentes.<br>4. Los recursos que se deriven del desarrollo de este contrato no se destinarán para lavado de activos y financiación del terrorismo</p></td>
            </tr>
         </tbody>
      </table>
      <table width="100%">
         <thead>
            <tr class="section-header">>
               <th><b>AUTORIZACIÓN PARA CONSULTA Y REPORTE DE INFORMACIÓN PERSONA NATURAL Y JURÍDICA</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td><p style="text-align:justify">El abajo firmante actuando en nombre propio, autorizo a la COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO S.C.A.R.E “Corporativo-s” o a quien delegue o a quien en un futuro se haya cedido sus derechos y ostente la misma posición contractual de manera irrevocable, permanente, escrita, expresa, concreta, suficiente, voluntaria e informada, para que toda la información de mi titularidad ya sea de carácter personal, financiera, comercial y crediticia, origen de fondos, comercial y de servicios que exista o pueda existir en base de datos, centrales de riesgo o de información, nacionales o extranjeras, especialmente aquella referida al nacimiento, ejecución y extinción de obligaciones que directa o indirectamente tengan carácter de dinerarias, independientemente de la naturaleza del acto y/o contrato que les de origen, actual y la que se genere en el futuro fruto de las relaciones asociativas, civiles, comerciales y/o contractuales establecidas con la COOPERATIVA DE TRABAJADORES DEL GRUPO DE CORPORATIVOS S.C.A.R.E “Corporativo-s” o con sus asociados sea consultada, administrativa, capturada, procesada, operada, verificada, transmitida, transferida, usada, divulgada, reportada, y/o puesta en circulación. Igualmente autorizo a la COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO S.C.A.R.E “Corporativo-s”, a entregar mi información de forma verbal, escrita o puesta a disposición de terceras personas, a las autoridad administrativas y judiciales que lo requieran, a los órganos de control y demás dependencias de investigación disciplinaria, fiscal o administrativa cuando sea solicitada en desarrollo de una investigación o a otros operadores cuando tengan una finalidad similar a la que tiene el operador que entrega los datos.<br>
               Bajo la gravedad de juramento certifico que la información por mí suministrada, es veraz, completa, exacta, actualizada y verificable. Por tanto, cualquier error en información por mí suministrada será mi única y exclusiva responsabilidad, lo que exonera a la COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO S.C.A.R.E “Corporativo-s” de su responsabilidad, ante las autoridades judiciales y/o administrativas por la información aquí consignada. Me comprometo actualizar o confirmar la información aquí consignada. Me comprometo actualizar o confirmar la información y/o documentación al menos una vez al año o cada vez que un producto o servicio lo amerite; igualmente me obligo a informar a la COPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO S.C.A.R.E “Corporativo-s” cualquier cambio en la información relacionada con:
               1. Los datos de contacto, 2. El lugar de domicilio físico y el correo electrónico para notificaciones, dentro de 15 días siguientes a la fecha que se produzca el cambio.</p></td>
            </tr>
         </tbody>
      </table>
      <div style="page-break-after:always; height:1px;"></div>
      <table class="gridtable" width="100%">
         <thead>
            <tr class="section-header">
               <th><b>AUTORIZACIÓN DE DESCUENTO</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td><p style="text-align:justify">De ser aceptada mi solicitud, en mi condición de trabajador autorizo expresamente al empleador (SOCIEDAD COLOMBIANA DE ANESTESIOLOGIA Y REANIMACIÓN; FEPASDE PRODUCTOS Y SERVICIOS S.A; AGENCIA FEPASDE SEGUROS LTDA; CORE SERVICIOS S.A.S; INCATEC) descontar de mi salario mensual la suma correspondiente, para que dicho descuento sea abonado al crédito otorgado por la Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E., hasta cubrir el total de la obligación con la cooperativa. Es entendido que en el evento de no efectuarse el descuento por nomina conforme a la autorización aquí otorgada, me obligo a realizar los pagos mensualmente de dichas cuotas mediante consignación en la cuenta corriente que se me indique.<br>
               Igualmente autorizo de manera permanente e irrevocable al empleador para que una vez termine mi contrato de trabajo, el valor correspondiente a la liquidación de mis salarios, salario integral, sobresueldos, prestaciones sociales, descansos obligatorios remunerados, vacaciones, indemnizaciones, bonificaciones legales y extralegales, premios, bonos, contratos accesorios, primas de éxito, técnicas, de vacaciones, compensaciones, o cualquier otro pago a mi favor presente o futuro, derivado de la relación laboral, sea destinado al pago del saldo insoluto de las obligaciones que he contraído a favor de la Cooperativa de Trabajadores del Grupo Corporativo SCARE cuya sigla es “CORPORATIVO-S”, girando a esta empresa los dineros por el monto que la misma defina.</p></td>
            </tr>
         </tbody>
      </table>
      <table width="100%">
         <thead>
            <tr>
               <th><b>AUTORIZACIÓN POLÍTICA TRATAMIENTO DE DATOS PERSONALES</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td><p>Sus datos personales han sido y están siendo tratados conforme con nuestra Política de Tratamiento de Datos Personales. La autorización suministrada en el presente formulario faculta a Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E para que dé a sus datos aquí recopilados el tratamiento señalado por la política de tratamiento de datos personales y la legislación vigente, las cuales incluyen, entre otras, el envío de información promocional, la invitación a eventos, así como información del servicio. El titular de los datos podrá, en cualquier momento, solicitar que la información sea consultada, rectificada, actualizada o retirada de las bases de datos de Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E.</p></td>
            </tr>
            <tr>
               <td style="text-align:center; padding-top: 100px;">
                  
                  <div style="border-top:1px solid #000; width:350px; margin:0 auto;"></div>
                  
                  <div style="font-weight:bold; margin-top:5px;">
                     FIRMA DEL CODEUDOR - FIRMA ELECTRÓNICA
                  </div>
                  
                  <div>
                     <?= $codeudor['sol_nombre1'] . ' ' . $codeudor['sol_nombre2'] . ' ' . $codeudor['sol_apellido1'] . ' ' . $codeudor['sol_apellido2'] ?>
                  </div>
            
                  <div>
                     <?php
                     foreach ($TipoDoc as $clave => $valor) {
                        if ($codeudor['sol_tipo_doc'] == $clave){
                           echo $valor . ' No.: ';
                           break; 
                        }       
                     }
                     ?>
                     <?= number_format($codeudor['sol_num_doc']) ?>
                  </div>
            
               </td>
            </tr>
            <tr>
               <td><br>X - Fecha de impresión: <?= date("Y-m-d H:i:s") ?></td>
            </tr>
         </tbody>
      </table>
      <?php
         }
      }
      ?>
   </body>
</html>
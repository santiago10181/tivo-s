<html lang="es">
   <head>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <title>SOLICITUD DE AFILIACIÓN</title>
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
                  <td colspan='4' style="text-align: center;"><h2>FORMULARIO DE VINCULACIÓN</h2></td>
                  <td colspan='1' style="text-align: center;"><h3>FECHA SOLICITUD: <?= $afiliacion['created_at'] ?></h3></td>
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
               <td colspan='1'><b>TIPO DE ASOCIADO</b><br><?php
                  foreach ($TipoAsociado as $clave => $valor) {
                     if ($afiliacion['af_tipo_asociado'] == $clave){
                        echo $valor;  
                        break; 
                     }                                       
                  }
                  ?>
               </td>
               <td colspan='2'><b>PRIMER APELLIDO</b><br><?= $afiliacion['af_apellido1']?></td>
               <td colspan='1'><b>SEGUNDO APELLIDO</b><br><?= $afiliacion['af_apellido2']?></td>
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
               <td colspan='1'><b>No.: </b><br><?= $afiliacion['af_num_doc'] ?></td>
               <td colspan='1'><b>FECHA DE EXPEDICIÓN</b><br><?= $afiliacion['af_fecha_exp_doc'] ?></td>
               <td colspan='1'><b>PAIS DE EXPEDICIÓN</b><br>
                  <?php
                     foreach ($Paises as $clave => $valor) {
                        if ($afiliacion['af_pais_exp_doc'] == $clave){
                           echo $valor;
                           break; 
                        }                                       
                     }
                  ?>
               </td>
               <td colspan='1'><b>DEPTO. EXPEDICIÓN</b><br>
                  <?php
                     foreach ($departamentos as $depto){
                        if ($afiliacion['af_dpto_exp_doc'] == $depto['cod_dpto']){
                           echo $depto['nom_dpto'];
                           break;  
                        }
                     }
                  ?>
               </td>
               <td colspan='1'><b>CIUDAD EXPEDICIÓN</b><br>
                  <?php
                     foreach ($ciudades as $ciudad) {
                        if ($afiliacion['af_ciudad_exp_doc'] == $ciudad['cod_mun']){
                           echo $ciudad['nom_ciudad'];
                           break; 
                        }                                       
                     }
                  ?>
               </td>
            </tr>
            <tr>
               <td colspan='1'><b>FECHA NACIMIENTO</b><br><?= $afiliacion['af_fecha_nac'] ?></td>
               <td colspan='2'><b>CIUDAD NACIMIENTO</b><br><?= $afiliacion['af_ciudad_nac'] ?></td>
               <td colspan='1'><b>SEXO</b><br>
                  <?php
                     if ($afiliacion['af_genero'] == 'M'){
                        echo 'Masculino';
                     } else{
                        echo 'Femenino';
                     }
                  ?>
               </td>
               <td colspan='2'><b>NACIONALIDAD</b><br><?= $afiliacion['af_nacionalidad'] ?></td>
               
            </tr>
            <tr>
               <td colspan='1'><b>DIRECCIÓN RESIDENCIA</b><br><?= $afiliacion['af_dir_casa'] ?></td>
               <td colspan='1'><b>BARRIO</b><br><?= $afiliacion['af_barrio_casa'] ?></td>
               <td colspan='1'><b>CIUDAD</b><br>
                  <?php
                  foreach ($ciudades as $ciudad) {
                     if ($afiliacion['af_ciudad_casa'] == $ciudad['cod_mun']){
                        echo $ciudad['nom_ciudad'];
                        break; 
                     }                                       
                  }
                  ?>
               </td>
               <td colspan='1'><b>TELÉFONO RESIDENCIA</b><br><?= $afiliacion['af_tel_casa'] ?></td>
               <td colspan='1'><b>TIPO DE VIVIENDA</b><br>
                  <?php
                     if ($afiliacion['af_tipo_vivienda'] == 'P'){
                        echo 'PROPIA';
                     }elseif ($afiliacion['af_tipo_vivienda'] == 'F'){
                        echo 'FAMILIAR';
                     }elseif ($afiliacion['af_tipo_vivienda'] == 'A'){
                        echo 'ARRENDADA';
                     }
                  ?>
               </td>
               <td colspan='1'><b>ESTRATO</b><br><?= $afiliacion['af_estrato'] ?></td>
            </tr>
            <tr>
               <td colspan='1'><b>ESTADO CIVIL</b><br>
                  <?php
                     foreach ($EstCivil as $clave => $valor) {
                        if ($afiliacion['af_estado_civil'] == $clave){
                           echo $valor;
                           break;
                        }                                       
                     }
                  ?>
               </td>
               <td colspan='1'><b>NIVEL EDUCATIVO</b><br>
                  <?php
                     foreach ($Escolaridad as $clave => $valor) {
                        if ($afiliacion['af_escolaridad'] == $clave){
                           echo $valor;
                           break;
                        }                                       
                     }
                  ?>
               </td>
               <td colspan='1'><b>PERSONAS A CARGO</b><br><?= $afiliacion['af_personas_cargo'] ?></td>
               <td colspan='2'><b>TELÉFONO MÓVIL</b><br><?= $afiliacion['af_celular'] ?></td>
               <td><b>¿POSEE VEHICULO?</b><br>
               <?php
                  if ($afiliacion['af_vehiculo'] == 'S'){
                     echo 'SI';
                  }elseif ($afiliacion['af_vehiculo'] == 'N'){
                     echo 'NO';
                  }
               ?>
               </td>
            </tr>
            <tr>
               <td colspan='2'><b>CORREO ELECTRÓNICO PERSONAL</b><br><?= $afiliacion['af_email'] ?></td>
               <td colspan='4'><b>PROFESIÓN</b><br><?= $afiliacion['af_profesion'] ?></td>
            </tr>
            <tr>
               <th colspan='6'><b>INFORMACIÓN LABORAL</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>TIPO DE TRABAJADOR</b><br><?php
                  foreach ($TipoTrabajador as $clave => $valor) {
                     if ($afiliacion['af_tipo_trabajador'] == $clave){
                        echo $valor;  
                        break; 
                     }                                       
                  }
                  ?>
               </td>
               <td colspan='4'><b>NOMBRE DE LA EMPRESA (Familiares de Asociados)</b><br><?= $afiliacion['af_nom_empresa_ad'] ?>
               </td>
            </tr>
            <tr>
               <td colspan='1'><b>EMPRESA GRUPO SCARE</b><br>
                  <?php
                     foreach ($Empresas as $clave => $valor) {
                        if ($afiliacion['af_empresa_id'] == $clave){
                           echo $valor;
                           break;
                        }                                       
                     }
                  ?>
               </td>
               <td colspan='1'><b>FECHA DE INGRESO A LA EMPRESA</b><br><?= $afiliacion['af_fecha_ing_trabajo'] ?></td>
               <td colspan='1'><b>CIUDAD DE TRABAJO</b><br>
                  <?php
                     foreach ($ciudades as $ciudad) {
                        if ($afiliacion['af_ciudad_trabajo'] == $ciudad['cod_mun']){
                           echo $ciudad['nom_ciudad'];
                           break;  
                        }                                       
                     }
                  ?>
               </td>
               <td colspan='1'><b>DEPENDENCIA</b><br><?= $afiliacion['af_dependencia'] ?></td>
               <td colspan='2'><b>CARGO</b><br><?= $afiliacion['af_cargo'] ?></td>
               
            </tr>
            <tr>
               <td colspan='1'><b>TELÉFONO OFICINA</b><br><?= $afiliacion['af_tel_oficina'] ?></td>
               <td colspan='1'><b>EXTENSIÓN</b><br><?= $afiliacion['af_ext_tel_oficina'] ?></td>
               <td colspan='1'><b>CORREO ELECTRÓNICO EMPRESARIAL</b><br><?= $afiliacion['af_email_oficina'] ?></td>
               <td colspan='1'><b>TIPO DE CUENTA BANCARIA</b><br>
                  <?php
                     if ($afiliacion['af_tipo_cta_banco'] == 'A'){
                        echo 'AHORROS';
                     } elseif ($afiliacion['af_tipo_cta_banco'] == 'C'){
                        echo 'CORRIENTE';
                     }
                  ?>
               </td>
               <td colspan='1'><b>BANCO</b><br><?= $afiliacion['af_nom_banco'] ?></td>
               <td colspan='1'><b>NÚMERO DE CUENTA</b><br><?= $afiliacion['af_num_cta_banco'] ?></td>
            </tr>
            <tr>
               <th colspan='6'><b>INFORMACIÓN FINANCIERA</b></th>
            </tr>
            <tr>
               <td colspan='1'><b>SUELDO</b><br><?= number_format($afiliacion['af_salario'],0) ?></td>
               <td colspan='1'><b>INGRESOS MENSUALES</b><br><?= number_format($afiliacion['af_ingresos'],0) ?></td>
               <td colspan='1'><b>EGRESOS MENSUALES</b><br><?= number_format($afiliacion['af_egresos'],0) ?></td>
               <td colspan='1'><b>OTROS INGRESOS</b><br><?= number_format($afiliacion['af_otros_ingresos'],0) ?></td>
               <td colspan='2'><b>CONCEPTO OTROS INGRESOS</b><br><?= $afiliacion['af_otros_ingresos_concepto'] ?></td>
            </tr>
            <tr>
               <td colspan='1'><b>ACTIVOS</b><br><?= number_format($afiliacion['af_activos'],0) ?></td>
               <td colspan='1'><b>PASIVOS</b><br><?= number_format($afiliacion['af_pasivos'],0) ?></td>
               <td colspan='1'><b>% AHORRO MENSUAL</b><br><?= $afiliacion['af_porc_aporte'] . '%' ?></td>
               <td colspan='3'><b></b><br></td>
            </tr>
            <tr>
               <th colspan='6'><b>INFORMACIÓN CÓNYUGE E HIJOS</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>NOMBRE CÓNYUGE</b><br><?= $afiliacion['af_nom_conyuge'] ?></td>
               <td colspan='1'><b>CÉDULA CÓNYUGE</b><br><?= $afiliacion['af_doc_conyuge'] ?></td>
               <td colspan='3'><b></b><br></td>
            </tr>
            <tr>
               <td colspan='2'><b>NOMBRE HIJO(A)</b><br><?= $afiliacion['af_nom_h1'] ?></td>
               <td colspan='1'><b>NÚMERO DE IDENTIFICACIÓN</b><br><?= $afiliacion['af_num_doc_h1'] ?></td>
               <td colspan='1'><b>FECHA DE NACIMIENTO</b><br><?= $afiliacion['af_fecha_nac_h1'] ?></td>
               <td colspan='2'><b>NIVEL EDUCATIVO</b><br>
                  <?php
                     foreach ($Escolaridad as $clave => $valor) {
                        if ($afiliacion['af_escolaridad_h1'] == $clave){
                           echo $valor;
                           break;
                        }                                       
                     }
                  ?>
               </td>
            </tr>
            <tr>
               <td colspan='2'><b>NOMBRE HIJO(A)</b><br><?= $afiliacion['af_nom_h2'] ?></td>
               <td colspan='1'><b>NÚMERO DE IDENTIFICACIÓN</b><br><?= $afiliacion['af_num_doc_h2'] ?></td>
               <td colspan='1'><b>FECHA DE NACIMIENTO</b><br><?= $afiliacion['af_fecha_nac_h2'] ?></td>
               <td colspan='2'><b>NIVEL EDUCATIVO</b><br>
                  <?php
                     foreach ($Escolaridad as $clave => $valor) {
                        if ($afiliacion['af_escolaridad_h2'] == $clave){
                           echo $valor;
                           break;
                        }                                       
                     }
                  ?>
               </td>
            </tr>
            <tr>
               <td colspan='2'><b>NOMBRE HIJO(A)</b><br><?= $afiliacion['af_nom_h3'] ?></td>
               <td colspan='1'><b>NÚMERO DE IDENTIFICACIÓN</b><br><?= $afiliacion['af_num_doc_h3'] ?></td>
               <td colspan='1'><b>FECHA DE NACIMIENTO</b><br><?= $afiliacion['af_fecha_nac_h3'] ?></td>
               <td colspan='2'><b>NIVEL EDUCATIVO</b><br>
                  <?php
                     foreach ($Escolaridad as $clave => $valor) {
                        if ($afiliacion['af_escolaridad_h3'] == $clave){
                           echo $valor;
                           break;
                        }                                       
                     }
                  ?>
               </td>
            </tr>
            <tr>
               <td colspan='2'><b>NOMBRE HIJO(A)</b><br><?= $afiliacion['af_nom_h4'] ?></td>
               <td colspan='1'><b>NÚMERO DE IDENTIFICACIÓN</b><br><?= $afiliacion['af_num_doc_h4'] ?></td>
               <td colspan='1'><b>FECHA DE NACIMIENTO</b><br><?= $afiliacion['af_fecha_nac_h4'] ?></td>
               <td colspan='2'><b>NIVEL EDUCATIVO</b><br>
                  <?php
                     foreach ($Escolaridad as $clave => $valor) {
                        if ($afiliacion['af_escolaridad_h4'] == $clave){
                           echo $valor;
                           break;
                        }                                       
                     }
                  ?>
               </td>
            </tr>
            <tr>
               <td colspan='2'><b>NOMBRE HIJO(A)</b><br><?= $afiliacion['af_nom_h5'] ?></td>
               <td colspan='1'><b>NÚMERO DE IDENTIFICACIÓN</b><br><?= $afiliacion['af_num_doc_h5'] ?></td>
               <td colspan='1'><b>FECHA DE NACIMIENTO</b><br><?= $afiliacion['af_fecha_nac_h5'] ?></td>
               <td colspan='2'><b>NIVEL EDUCATIVO</b><br>
                  <?php
                     foreach ($Escolaridad as $clave => $valor) {
                        if ($afiliacion['af_escolaridad_h5'] == $clave){
                           echo $valor;
                           break;
                        }                                       
                     }
                  ?>
               </td>
            </tr>
            <tr>
               <th colspan='6'><b>INFORMACIÓN DE BENEFICIARIOS. En caso de fallecimiento indique los beneficiarios y el porcentaje correspondiente de cada uno</b></th>
            </tr>
            <tr>
               <td colspan='2'><b>NOMBRE BENEFICIARIO</b><br><?= $afiliacion['af_nom_b1'] ?></td>
               <td colspan='2'><b>PARENTESCO</b><br>
                  <?php
                     foreach ($Parentesco as $clave => $valor) {
                        if ($afiliacion['af_tipo_relacion_b1'] == $clave){
                           echo $valor;
                           break;
                        }
                     }
                  ?>
               </td>
               <td colspan='2'><b>PORCENTAJE</b><br><?= $afiliacion['af_porc_b1'] .'%' ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>NOMBRE BENEFICIARIO</b><br><?= $afiliacion['af_nom_b2'] ?></td>
               <td colspan='2'><b>PARENTESCO</b><br>
                  <?php
                     foreach ($Parentesco as $clave => $valor) {
                        if ($afiliacion['af_tipo_relacion_b2'] == $clave){
                           echo $valor;
                           break;
                        }
                     }
                  ?>
               </td>
               <td colspan='2'><b>PORCENTAJE</b><br><?= $afiliacion['af_porc_b2'] .'%' ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>NOMBRE BENEFICIARIO</b><br><?= $afiliacion['af_nom_b3'] ?></td>
               <td colspan='2'><b>PARENTESCO</b><br>
                  <?php
                     foreach ($Parentesco as $clave => $valor) {
                        if ($afiliacion['af_tipo_relacion_b3'] == $clave){
                           echo $valor;
                           break;
                        }
                     }
                  ?>
               </td>
               <td colspan='2'><b>PORCENTAJE</b><br><?= $afiliacion['af_porc_b3'] .'%' ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>NOMBRE BENEFICIARIO</b><br><?= $afiliacion['af_nom_b4'] ?></td>
               <td colspan='2'><b>PARENTESCO</b><br>
                  <?php
                     foreach ($Parentesco as $clave => $valor) {
                        if ($afiliacion['af_tipo_relacion_b4'] == $clave){
                           echo $valor;
                           break;
                        }
                     }
                  ?>
               </td>
               <td colspan='2'><b>PORCENTAJE</b><br><?= $afiliacion['af_porc_b4'] .'%' ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>NOMBRE BENEFICIARIO</b><br><?= $afiliacion['af_nom_b5'] ?></td>
               <td colspan='2'><b>PARENTESCO</b><br>
                  <?php
                     foreach ($Parentesco as $clave => $valor) {
                        if ($afiliacion['af_tipo_relacion_b5'] == $clave){
                           echo $valor;
                           break;
                        }
                     }
                  ?>
               </td>
               <td colspan='2'><b>PORCENTAJE</b><br><?= $afiliacion['af_porc_b5'] .'%' ?></td>
            </tr>
            <tr>
               <th colspan='6'><b>OTRA INFORMACIÓN</b></th>
            </tr>
            <tr>
               <td colspan='1'><b>¿ES DECLARANTE DE RENTA?</b><br>
               <?php
                  if ($afiliacion['af_declara_renta'] == 'S'){
                     echo 'SI';
                  }elseif ($afiliacion['af_declara_renta'] == 'N'){
                     echo "NO";
                  }
               ?>
               </td>
               <td colspan='2'><b>¿REALIZA OPERACIONES EN MONEDA EXTRANJERA?</b><br>
               <?php
                  if ($afiliacion['af_moneda_ext'] == 'S'){
                     echo 'SI';
                  }elseif ($afiliacion['af_moneda_ext'] == 'N'){
                     echo "NO";
                  }
               ?>
               </td>
               <td colspan='1'><b>¿MANEJA RECURSOS PÚBLICOS?</b><br>
               <?php
                  if ($afiliacion['af_recursos_publicos'] == 'S'){
                     echo 'SI';
                  }elseif ($afiliacion['af_recursos_publicos'] == 'N'){
                     echo "NO";
                  }
               ?>
               </td>
               <td colspan='1'><b>¿TIENE GRADO DE PODER PÚBLICO?</b><br>
               <?php
                  if ($afiliacion['af_poder_publico'] == 'S'){
                     echo 'SI';
                  }elseif ($afiliacion['af_poder_publico'] == 'N'){
                     echo "NO";
                  }
               ?>
               </td>
               <td colspan='1'><b>¿TIENE FAMILIA PEPS?</b><br>
               <?php
                  if ($afiliacion['af_familia_pep'] == 'S'){
                     echo 'SI';
                  }elseif ($afiliacion['af_familia_pep'] == 'N'){
                     echo "NO";
                  }
               ?>
               </td>               
            </tr>
            <tr>
               <td colspan='1'><b>¿POSEE CUENTAS EN MONEDA EXTRANJERA?</b><br>
               <?php
                  if ($afiliacion['af_cuenta_ext'] == 'S'){
                     echo 'SI';
                  }elseif ($afiliacion['af_cuenta_ext'] == 'N'){
                     echo "NO";
                  }
               ?>
               </td>
               <td colspan='1'><b>PAÍS</b><br><?= $afiliacion['af_cuenta_ext_pais'] ?></td>
               <td colspan='2'><b>NOMBRE DEL BANCO</b><br><?= $afiliacion['af_cuenta_ext_banco'] ?></td>
               <td colspan='2'><b>NÚMERO DE CUENTA</b><br><?= $afiliacion['af_cuenta_ext_num'] ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>¿DESEMPEÑA O HA DESEMPEÑADO EN LOS ULTIMOS 24 MESES CARGOS O ACTIVIDADES PÚBLICAS?</b><br>
               <?php
                  if ($afiliacion['af_cargo_act_pub'] == 'S'){
                     echo 'SI';
                  }elseif ($afiliacion['af_cargo_act_pub'] == 'N'){
                     echo "NO";
                  }
               ?>
               </td>
               <td colspan='4'><b>¿CUÁLES?</b><br><?= $afiliacion['af_cargo_act_pub_cuales'] ?></td>
            </tr>
            <tr>
               <td colspan='2'><b>¿TIENE O GOZA DE RECONOCIMIENTO PÚBLICO?</b><br>
               <?php
                  if ($afiliacion['af_recon_pub'] == 'S'){
                     echo 'SI';
                  }elseif ($afiliacion['af_recon_pub'] == 'N'){
                     echo "NO";
                  }
               ?>
               </td>
               <td colspan='4'><b>¿CUÁL?</b><br><?= $afiliacion['af_recon_pub_cual'] . ' ' ?></td>
            </tr>
         </tbody>
      </table>
      <div style="page-break-after:always;"></div>
      <table class="gridtable" width="100%">
         <thead>
            <tr style="background-color:#e0e0e0;">
               <th colspan='10'><b>AUTORIZACIÓN POLÍTICA DE TRATAMIENTO DE DATOS PERSONALES</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td colspan='10'><p style="text-align:justify">En cumplimiento con la Ley Estatutaria 1581 de 2012 de protección de datos y sus normas concordantes, autorizo expresamente que los datos personales y biométricos (huella dactilar) consignados en el presente formulario sean incorporados en una base de datos responsabilidad de COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE para que sean tratados con la finalidad de realizar marketing, gestión administrativa, gestión de estadísticas internas, fidelización de clientes, prospección comercial, publicidad propia, segmentación de mercados, gestión de cobros y pagos, y transmisión y/o transferencia de datos. De igual modo, en calidad de representante legal del(los) menor(es) y/o con el consentimiento de los beneficiarios registrados en el presente formulario, autorizo que sus datos personales sean incorporados en una base de datos responsabilidad de COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE con la finalidad de realizar gestión de estadísticas internas, procedimientos administrativos, remisión de información relacionada con el objeto social de la organización a los titulares, formación, gestión administrativa, registro de imágenes y de acceder a los beneficios que se generen debido a mi calidad de asociado(a) de COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE . Es de carácter facultativo suministrar información que verse sobre datos sensibles, entendidos como aquellos que afectan la intimidad o sobre menores de edad. De la misma manera, declaro haber sido informado de que puedo ejercitar mis derechos de acceso, corrección, supresión, revocación o reclamo por infracción de mis datos con un escrito dirigido a COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE a través de la dirección de correo electrónico gerente@corporativos.org.co indicando en el asunto el derecho que deseo ejercer, o mediante correo ordinario remitido a la Carrera 15ª No. 120 – 74 en Bogotá.</p></td>
            </tr>
         </tbody>
      </table>

      <table class="gridtable" width="100%">
         <thead>
            <tr bgcolor="light-gray">
               <th colspan='10'><b>AUTORIZACIÓN DESCUENTO CUOTA DE ADMISIÓN</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td colspan='10'><p style="text-align:justify">De ser aceptada esta solicitud, en mi condición de trabajador autorizo expresamente al empleador (SOCIEDAD COLOMBIANA DE ANESTESIOLOGÍA Y REANIMACION S.C.A.R.E. ; VITARTIS AGENCIA DE SEGUROS; CORE SERVICIOS S.A.S; INCATEC) se descuente por una sola vez de mi salario mensual la cuota de admisión equivalente a un salario mínimo diario legal vigente.</p></td>
            </tr>
         </tbody>
      </table>

      <table class="gridtable" width="100%">
         <thead>
            <tr bgcolor="light-gray">
               <th colspan='10'><b>DECLARACIÓN DE ORIGEN DE FONDOS</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td colspan='10'><p style="text-align:justify">Obrando en nombre propio de manera voluntaria y dando certeza de que todo lo aquí consignado es cierto, realizo la presente declaración de origen y bienes de fondos a la Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E “Corporativo-s” con el propósito de que se pueda dar cumplimiento a lo señalado en las normas legales vigentes para la apertura y manejo de productos financieros: 1.los recursos que declaro provienen de mi actividad económica principal. 2.-de claro que estos recursos no provienen de ninguna actividad ilícita de las contempladas en el código penal colombiano o en cualquier norma que lo modifique o adicione. 3.-no admitiré que terceros realicen operaciones en mis cuentas con fondos provenientes de actividades ilícitas contempladas en el código penal colombiano o en cualquier norma que lo modifique o adicione, ni realizare transacciones destinadas a tales actividades.4.-autorizo cancelar las cuentas y/o depósitos que mantenga en la Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E “Corporativo-s” en caso de infracción a los numerales contenidos en este documento, eximiendo a la Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E “Corporativo-s” de toda responsabilidad que se derive por información errónea, falsa o inexacta que yo hubiere proporcionado en este documento.</p></td>
            </tr>
         </tbody>
      </table>

      <table class="gridtable" width="100%">
         <thead>
            <tr bgcolor="light-gray">
               <th colspan='10'><b>AUTORIZACIÓN DE CONSULTA Y REPORTE</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td colspan='10'><p style="text-align:justify">Autorizo en forma expresa e irrevocable a la Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E “Corporativo-s” para reportar, procesar, suministrar y divulgar a las centrales de información y riesgo todo lo relacionado con las obligaciones crediticias que directa o indirectamente haya contraído o vaya a contraer en un futuro con la Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E “Corporativo-s”, según los términos legales. Conozco y acepto la ley 1266 de diciembre de 2008 de habeas data y el alcance de la misma. Adicionalmente autorizo a la Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E “Corporativo-s” de conformidad a la ley 1581 de 2012 y el decreto 1377 de 2013 y demás normas que las modifiquen o adicionen, que toda la información personal que he suministrado puede ser objeto de disposición, uso, actualización, procesamiento, almacenamiento, recolección, exclusión o intercambio, en desarrollo de su objeto social.</p></td>
            </tr>
         </tbody>
      </table>

      <table class="gridtable" width="100%">
         <thead>
            <tr bgcolor="light-gray">
               <th colspan='10'><b>ACUERDO COOPERATIVO</b></th>
            </tr>
         </thead>
         <tbody>
            <tr>
               <td colspan='10'><p style="text-align:justify">l solicitar mi ingreso como asociado a la cooperativa de trabajadores del grupo corporativo S.C.A.R.E “Corporativo-s” acepto los estatutos, reglamentos y demás normas que lo rigen. Si se presentan cambios en los datos aquí consignados, me obligo a informarlos oportunamente a “Corporativo-s” y actualizarlos cuando “Corporativo-s” lo considere conveniente.</p></td>
            </tr>
         </tbody>
      </table>
      <table class="gridtable" width="100%">
         <thead>
            <tr bgcolor="light-gray">
               <th colspan='6'></th>
            </tr>
         </thead>
         <tbody>
            <!-- Agregar firma del solicitante 16/11/2023 -->
            <tr>
               <td colspan='6' style="text-align:center"><br><br><br><br><br>___________________________________________<br><b>FIRMA DEL ASOCIADO</b><br><?= $afiliacion['af_nombre1'] . ' ' . $afiliacion['af_nombre2'] . ' ' . $afiliacion['af_apellido1'] . ' ' . $afiliacion['af_apellido2'] ?><br>
               <?= number_format($afiliacion['af_num_doc']) ?></td>
            </tr>
            <tr>
               <td colspan='6'><br>Fecha de impresión: <?= date("Y-m-d H:i:s") ?></td>
            </tr>
         </tbody>
      </table>
   </body>
</html>

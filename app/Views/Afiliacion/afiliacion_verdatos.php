<div class="modal fade" id="afiliacion-verdatos-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Solicitud de Afiliación de Asociados</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body text-xs">
            <?= form_open_multipart('afiliacion/update', ['id' => 'afiliacion-editar']) ?>
            <input name="id" id="id-edit" type="hidden" class="form-control form-control-sm text-xs" value="<?= $afiliacion['id'] ?>" readonly>
            <!-- general form elements -->
            <div class="card card-primary card-tabs" style="width:100%">
               <div class="card-header p-0 pt-1">
                  <div class="col-12">
                     <h6 class="text-sm">INFORMACIÓN PERSONAL</h6>
                  </div>
               </div>
               <!-- /.card-header -->
               <div class="card-body">
                  <div class="form-row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="af_tipo_asociado">Tipo de Asociado</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_tipo_asociado" id="af_tipo_asociado" value="<?php
                              foreach ($TipoAsociado as $clave => $valor) {
                                 if ($afiliacion['af_tipo_asociado'] == $clave){
                                    echo $valor;  
                                    break; 
                                 }
                              }
                           ?>" readonly>
                        </div>
                     </div>
                  </div>
                  <div class="form-row">
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_nombre1">Primer Nombre</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="af_nombre1" name="af_nombre1" value="<?= $afiliacion['af_nombre1'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_nombre2">Segundo Nombre</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="af_nombre2" name="af_nombre2" value="<?= $afiliacion['af_nombre2'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_apellido1">Primer Apellido</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="af_apellido1" name="af_apellido1" value="<?= $afiliacion['af_apellido1'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                         <div class="form-group">
                           <label for="af_apellido2">Segundo Apellido</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="af_apellido2" name="af_apellido2" value="<?= $afiliacion['af_apellido2'] ?>" readonly>
                        </div>
                     </div>
                  </div>
                  <div class="form-row">
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_genero">Sexo</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_genero" id="af_genero" value=" <?= ($afiliacion['af_genero'] == 'F') ? 'Femenino' : 'Masculino' ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_tipo_doc">Tipo de Documento</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_tipo_doc" id="af_tipo_doc" value="<?php
                              foreach ($TipoDoc as $clave => $valor) {
                                 if ($afiliacion['af_tipo_doc'] == $clave){
                                    echo $valor;  
                                    break; 
                                 }                                       
                              }
                           ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                         <div class="form-group">
                           <label for="af_num_doc">Número de identificación</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="af_num_doc" name="af_num_doc" value="<?= $afiliacion['af_num_doc'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                         <div class="form-group">
                           <label for="af_fecha_exp_doc">Fecha Expedición</label>
                           <input type="date" class="form-control form-control-sm text-xs" id="af_fecha_exp_doc" name="af_fecha_exp_doc" value="<?= $afiliacion['af_fecha_exp_doc'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_pais_exp_doc">País Expedición</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_pais_exp_doc" id="af_pais_exp_doc" value="<?php
                              foreach ($Paises as $clave => $valor) {
                                 if ($afiliacion['af_pais_exp_doc'] == $clave){
                                    echo $valor;
                                    break; 
                                 }                                       
                              }
                           ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_dpto_exp_doc">Depto. Expedición</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_dpto_exp_doc" id="af_dpto_exp_doc" value="<?php
                                 foreach ($departamentos as $depto){
                                    if ($afiliacion['af_dpto_exp_doc'] == $depto['cod_dpto']){
                                       echo $depto['nom_dpto'];
                                       break;
                                    }
                                 }
                              ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_ciudad_exp_doc">Ciudad Expedición</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_ciudad_exp_doc" id="id_ciudad" value="<?php
                                 foreach ($ciudades as $ciudad) {
                                    if ($afiliacion['af_ciudad_exp_doc'] == $ciudad['cod_mun']){
                                       echo $ciudad['nom_ciudad'];
                                       break; 
                                    }                                       
                                 }
                              ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_fecha_nac">Fecha de Nacimiento</label>
                           <div class="input-group">
                              <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                              <input type="date" class="form-control form-control-sm text-xs" id="af_fecha_nac" name="af_fecha_nac" value="<?= $afiliacion['af_fecha_nac'] ?>" readonly>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="form-row">
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_ciudad_nac">Lugar Nacimiento</label>
                           <input type="text" name="af_ciudad_nac" id="af_ciudad_nac" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_ciudad_nac'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_nacionalidad">Nacionalidad</label>
                           <input type="text" name="af_nacionalidad" id="af_nacionalidad" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_nacionalidad'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_estado_civil">Estado Civil</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_estado_civil" id="af_estado_civil" value="<?php
                                 foreach ($EstCivil as $clave => $valor) {
                                    if ($afiliacion['af_estado_civil'] == $clave){
                                       echo $valor;
                                       break;
                                    }                                       
                                 }
                              ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_escolaridad">Nivel Educativo</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_escolaridad" id="af_escolaridad" value="<?php
                                 foreach ($Escolaridad as $clave => $valor) {
                                    if ($afiliacion['af_escolaridad'] == $clave){
                                       echo $valor;
                                       break;
                                    }                                       
                                 }
                              ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-2">
                        <div class="form-group">
                           <label for="af_personas_cargo">Núm. personas a cargo</label>
                           <input type="number" class="form-control form-control-sm text-xs" name="af_personas_cargo" id="af_personas_cargo" value="<?= $afiliacion['af_personas_cargo'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           <label for="af_dir_casa">Dirección Casa</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_dir_casa" id="af_dir_casa" value="<?= $afiliacion['af_dir_casa'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_ciudad_casa">Ciudad de Residencia</label>
                           <input type="text" name="af_ciudad_casa" id="af_ciudad_casa" class="form-control form-control-sm text-xs" value="<?php
                                 foreach ($ciudades as $ciudad) {
                                    if ($afiliacion['af_ciudad_casa'] == $ciudad['cod_mun']){
                                       echo $ciudad['nom_ciudad'];
                                       break;
                                    }                                       
                                 }
                              ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_barrio_casa">Barrio</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_barrio_casa" id="af_barrio_casa" value="<?= $afiliacion['af_barrio_casa'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_tel_casa">Tel&eacute;fono Casa</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_tel_casa" id="af_tel_casa" value="<?= $afiliacion['af_tel_casa'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_tipo_vivienda">Tipo de Vivienda</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_tipo_vivienda" id="af_tipo_vivienda" value="<?php 
                              if ($afiliacion['af_tipo_vivienda'] == 'P'){
                                 echo "Propia";
                              } else if ($afiliacion['af_tipo_vivienda'] == 'F'){
                                 echo "Familiar";
                              } else if ($afiliacion['af_tipo_vivienda'] == 'A'){
                                 echo "Arrendada";
                              } else {
                                 echo "";
                              }
                           ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_estrato">Estrato</label>
                           <input type="number" class="form-control form-control-sm text-xs" name="af_estrato" id="af_estrato" value="<?= $afiliacion['af_estrato'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_celular">Teléfono M&oacute;vil </label>
                           <input type="text" class="form-control form-control-sm text-xs" name="af_celular" id="af_celular" value="<?= $afiliacion['af_celular'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_vehiculo">¿Posee Vehículo?</label>
                           <input type="text" name="af_vehiculo" class="form-control form-control-sm text-xs" value="
                           <?php
                              if ($afiliacion['af_vehiculo'] == 'N'){
                                 echo "NO";
                              }else if ($afiliacion['af_vehiculo']){
                                 echo "SI";
                              }else{
                                 echo "";
                              }
                           ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-4">
                        <div class="form-group">
                           <label for="af_email">Correo Electr&oacute;nico Personal</label>
                           <input type="email" class="form-control form-control-sm text-xs" name="af_email" id="af_email" value="<?= $afiliacion['af_email'] ?>" readonly>
                        </div>
                     </div>

                     <div class="col-md-4">
                        <div class="form-group">
                           <label for="af_profesion">Profesi&oacute;n</label>
                           <input type="´text" class="form-control form-control-sm text-xs" name="af_profesion" id="af_profesion" value="<?= $afiliacion['af_profesion'] ?>" readonly>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- Accordion -->
            <div id="accordion">
               <div class="card card-primary card-tabs" style="width:100%">
                  <div class="card-header p-0 pt-1">
                     <div class="col-md-12">
                        <a class="card-title text-sm" data-toggle="collapse" href="#collapse01">INFORMACIÓN LABORAL</a>
                     </div>
                  </div>
                  <div id="collapse01" class="collapse" data-parent="#accordion">
                     <!-- /.card-header -->
                     <div class="card-body">
                        <div class="form-row">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="af_tipo_trabajador">Tipo de Trabajador</label>
                                 <input type="text" class="form-control form-control-sm text-xs" name="af_tipo_trabajador" id="af_tipo_trabajador" value="<?php
                                    foreach ($TipoTrabajador as $clave => $valor) {
                                       if ($afiliacion['af_tipo_trabajador'] == $clave){
                                          echo $valor;  
                                          break; 
                                       }
                                    }
                                 ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="af_nom_empresa_ad">Nombre Empresa (Para Familiares Asociados)</label>
                                 <input type="text" name="af_nom_empresa_ad" id="af_nom_empresa_ad" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_nom_empresa_ad'] ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_empresa_id">Empresas Grupo S.C.A.R.E.</label>
                                 <input type="text" name="af_empresa_id" id="af_empresa_id" class="form-control form-control-sm text-xs" value="<?php
                                 foreach ($Empresas as $clave => $valor) {
                                    if ($afiliacion['af_empresa_id'] == $clave){
                                       echo $valor;
                                       break;
                                    }                                       
                                 }
                                 ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-2">
                              <div class="form-group">
                                 <label for="af_fecha_ing_trabajo">Fecha Ingreso a la Empresa</label>
                                 <div class="input-group">
                                    <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                    <input type="date" class="form-control form-control-sm text-xs" id="af_fecha_ing_trabajo" name="af_fecha_ing_trabajo" value="<?= $afiliacion['af_fecha_ing_trabajo'] ?>" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_ciudad_trabajo">Ciudad de Trabajo</label>
                                 <input type="text" name="af_ciudad_trabajo" id="af_ciudad_trabajo" class="form-control form-control-sm text-xs" value="<?php
                                       foreach ($ciudades as $ciudad) {
                                          if ($afiliacion['af_ciudad_trabajo'] == $ciudad['cod_mun']){
                                             echo $ciudad['nom_ciudad'];
                                             break;  
                                          }                                       
                                       }
                                 ?>" readonly>
                              </div>                  
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_dependencia">Dependencia</label>
                                 <input type="text" id="af_dependencia" name="af_dependencia" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_dependencia'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_cargo">Cargo</label>
                                 <input type="text" name="af_cargo" id="af_cargo" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_cargo'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-2">
                              <div class="form-group">
                                 <label for="af_tel_oficina">Tel&eacute;fono Oficina</label>
                                 <input type="text" name="af_tel_oficina" id="af_tel_oficina" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_tel_oficina'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-2">
                              <div class="form-group">
                                 <label for="af_ext_tel_oficina">Extensi&oacute;n Tel. Oficina</label>
                                 <input type="number" name="af_ext_tel_oficina" id="af_ext_tel_oficina" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_ext_tel_oficina'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-5">
                              <div class="form-group">
                                 <label for="af_email_oficina">Correo Empresarial</label>
                                 <input type="email" name="af_email_oficina" id="af_email_oficina" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_email_oficina'] ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_tipo_cta_banco">Tipo de Cuenta Bancaria</label>
                                 <input type="text" name="af_tipo_cta_banco" id="af_tipo_cta_banco" class="form-control form-control-sm text-xs" value="<?php
                                     echo ($afiliacion['af_tipo_cta_banco'] == 'A') ? 'Ahorros' : 'Corriente';
                                 ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_nom_banco">Banco</label>
                                 <input type="text" name="af_nom_banco" id="af_nom_banco" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_nom_banco'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_num_cta_banco">N&uacute;mero de Cuenta Bancaria</label>
                                 <input type="text" name="af_num_cta_banco" id="af_num_cta_banco" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_num_cta_banco'] ?>" readonly>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               
               <div class="card card-primary card-tabs" style="width:100%">
                  <div class="card-header p-0 pt-1">
                     <div class="col-md-12">
                        <a class="card-title text-sm" data-toggle="collapse" href="#collapse03">INFORMACIÓN FINANCIERA</a>
                     </div>
                  </div>
                  <div id="collapse03" class="collapse" data-parent="#accordion">
                     <!-- /.card-header -->
                     <div class="card-body">
                        <div class="form-row">
                           <div class="col-md-2">
                              <div class="form-group">
                                 <label for="af_salario">Salario Básico Mensual</label>
                                 <input type="text" name="af_salario" id="af_salario" class="form-control form-control-sm text-xs" value="<?= number_format($afiliacion['af_salario'],0) ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-2">
                              <div class="form-group">
                                 <label for="af_ingresos">Ingresos Mensuales nómina</label>
                                 <input type="text" name="af_ingresos" id="af_ingresos" class="form-control form-control-sm text-xs" value="<?= number_format($afiliacion['af_ingresos'],0) ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-2">
                              <div class="form-group">
                                 <label for="af_egresos">Egresos Mensuales</label>
                                 <input type="text" name="af_egresos" id="af_egresos" class="form-control form-control-sm text-xs" value="<?= number_format($afiliacion['af_egresos'],0) ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-2">
                              <div class="form-group">
                                 <label for="af_otros_ingresos">Otros Ingresos Mensuales</label>
                                 <input type="text" name="af_otros_ingresos" id="af_otros_ingresos" class="form-control form-control-sm text-xs" value="<?= number_format($afiliacion['af_otros_ingresos'],0) ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_otros_ingresos_concepto">Concepto Otros Ingresos</label>
                                 <input type="text" name="af_otros_ingresos_concepto" id="af_otros_ingresos_concepto" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_otros_ingresos_concepto'] ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-2">
                              <div class="form-group">
                                 <label for="af_activos">Activos</label>
                                 <input type="text" name="af_activos" id="af_activos" class="form-control form-control-sm text-xs" value="<?= number_format($afiliacion['af_activos'],0) ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-2">
                              <div class="form-group">
                                 <label for="af_pasivos">Pasivos</label>
                                 <input type="text" name="af_pasivos" class="form-control form-control-sm text-xs" id="af_pasivos" value="<?= number_format($afiliacion['af_pasivos'],0) ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-2">
                              <div class="form-group">
                                 <label for="af_declara_renta">¿Declara renta?</label>
                                 <input type="text" name="af_declara_renta" class="form-control form-control-sm text-xs" value="
                                 <?php
                                    if ($afiliacion['af_declara_renta'] == 'N'){
                                       echo 'NO';
                                    }elseif ($afiliacion['af_declara_renta'] == 'S'){
                                       echo 'SI';
                                    }
                                 ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-2">
                              <div class="form-group">
                                 <label for="af_porc_aporte">Aporte CORPORATIVO-S</label>
                                 <input type="text" id="af_porc_aporte" name="af_porc_aporte" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_porc_aporte'] . '%' ?>" readonly> 
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>

               <div class="card card-primary card-tabs" style="width:100%">
                  <div class="card-header p-0 pt-1">
                     <div class="col-md-12">
                        <a class="card-title text-sm" data-toggle="collapse" href="#collapse05">INFORMACIÓN CÓNYUGE E HIJOS</a>
                     </div>
                  </div>
                  <div id="collapse05" class="collapse" data-parent="#accordion">
                  <!-- /.card-header -->
                     <div class="card-body">
                        <div class="form-row">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="af_nom_conyuge">Nombre C&oacute;nyuge</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_nom_conyuge" name="af_nom_conyuge" value="<?= $afiliacion['af_nom_conyuge'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="af_doc_conyuge">C&eacute;dula C&oacute;nyuge</label>
                                 <input type="number" class="form-control form-control-sm text-xs" id="af_doc_conyuge" name="af_doc_conyuge" value="<?= $afiliacion['af_doc_conyuge'] ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_nom_h1">Nombre Hijo(a)</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_nom_h1" name="af_nom_h1" value="<?= $afiliacion['af_nom_h1'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_num_doc_h1">N&uacute;mero Identificaci&oacute;n</label>
                                 <input type="number" class="form-control form-control-sm text-xs" id="af_num_doc_h1" name="af_num_doc_h1" value="<?= $afiliacion['af_num_doc_h1'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_fecha_nac_h1">Fecha de Nacimiento</label>
                                 <div class="input-group">
                                    <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                    <input type="date" class="form-control form-control-sm text-xs" id="af_fecha_nac_h1" name="af_fecha_nac_h1" value="<?= $afiliacion['af_fecha_nac_h1'] ?>" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_escolaridad_h1">Nivel Educativo</label>
                                 <input type="text" name="af_escolaridad_h1" class="form-control form-control-sm text-xs" id="af_escolaridad_h1" value="<?php
                                       foreach ($Escolaridad as $clave => $valor) {
                                          if ($afiliacion['af_escolaridad_h1'] == $clave){
                                             echo $valor;
                                             break;
                                          }                                       
                                       }
                                 ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_nom_h2">Nombre Hijo(a)</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_nom_h2" name="af_nom_h2" value="<?= $afiliacion['af_nom_h2'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_num_doc_h2">N&uacute;mero Identificaci&oacute;n</label>
                                 <input type="number" class="form-control form-control-sm text-xs" id="af_num_doc_h2" name="af_num_doc_h2" value="<?= $afiliacion['af_num_doc_h2'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_fecha_nac_h2">Fecha de Nacimiento</label>
                                 <div class="input-group">
                                    <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                    <input type="date" class="form-control form-control-sm text-xs" id="af_fecha_nac_h2" name="af_fecha_nac_h2" value="<?= $afiliacion['af_fecha_nac_h2'] ?>" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_escolaridad_h2">Nivel Educativo</label>
                                 <input type="text" name="af_escolaridad_h2" class="form-control form-control-sm text-xs" id="af_escolaridad_h2" value="<?php
                                       foreach ($Escolaridad as $clave => $valor) {
                                          if ($afiliacion['af_escolaridad_h2'] == $clave){
                                             echo $valor;
                                             break;
                                          }                                       
                                       }
                                 ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_nom_h3">Nombre Hijo(a)</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_nom_h3" name="af_nom_h3" value="<?= $afiliacion['af_nom_h3'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_num_doc_h3">N&uacute;mero Identificaci&oacute;n</label>
                                 <input type="number" class="form-control form-control-sm text-xs" id="af_num_doc_h3" name="af_num_doc_h3" value="<?= $afiliacion['af_num_doc_h3'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_fecha_nac_h3">Fecha de Nacimiento</label>
                                 <div class="input-group">
                                    <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                    <input type="date" class="form-control form-control-sm text-xs" id="af_fecha_nac_h3" name="af_fecha_nac_h3" value="<?= $afiliacion['af_fecha_nac_h3'] ?>" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_escolaridad_h3">Nivel Educativo</label>
                                 <input type="text" name="af_escolaridad_h3" class="form-control form-control-sm text-xs" id="af_escolaridad_h3" value="<?php
                                       foreach ($Escolaridad as $clave => $valor) {
                                          if ($afiliacion['af_escolaridad_h3'] == $clave){
                                             echo $valor;
                                             break;
                                          }                                       
                                       }
                                 ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_nom_h4">Nombre Hijo(a)</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_nom_h4" name="af_nom_h4" value="<?= $afiliacion['af_nom_h4'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_num_doc_h4">N&uacute;mero Identificaci&oacute;n</label>
                                 <input type="number" class="form-control form-control-sm text-xs" id="af_num_doc_h4" name="af_num_doc_h4" value="<?= $afiliacion['af_num_doc_h4'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_fecha_nac_h4">Fecha de Nacimiento</label>
                                 <div class="input-group">
                                    <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                    <input type="date" class="form-control form-control-sm text-xs" id="af_fecha_nac_h4" name="af_fecha_nac_h4" value="<?= $afiliacion['af_fecha_nac_h4'] ?>" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_escolaridad_h4">Nivel Educativo</label>
                                 <input type="text" name="af_escolaridad_h4" class="form-control form-control-sm text-xs" value="
                                 <?php
                                    foreach ($Escolaridad as $clave => $valor) {
                                       if ($afiliacion['af_escolaridad_h4'] == $clave){
                                          echo $valor;
                                          break;
                                       }                                       
                                    }
                                 ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_nom_h5">Nombre Hijo(a)</label>
                                 <input type="text" class="form-control form-control-sm text-xs" name="af_nom_h5" value="<?= $afiliacion['af_nom_h5'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_num_doc_h5">N&uacute;mero Identificaci&oacute;n</label>
                                 <input type="number" class="form-control form-control-sm text-xs" id="af_num_doc_h5" name="af_num_doc_h5" value="<?= $afiliacion['af_num_doc_h5'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_fecha_nac_h5">Fecha de Nacimiento</label>
                                 <div class="input-group">
                                    <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                    <input type="date" class="form-control form-control-sm text-xs" id="af_fecha_nac_h5" name="af_fecha_nac_h5" value="<?= $afiliacion['af_fecha_nac_h5'] ?>" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label for="af_escolaridad_h5">Nivel Educativo</label>
                                 <input type="text" name="af_escolaridad_h5" class="form-control form-control-sm text-xs" value="<?php
                                       foreach ($Escolaridad as $clave => $valor) {
                                          if ($afiliacion['af_escolaridad_h5'] == $clave){
                                             echo $valor;
                                             break;
                                          }                                       
                                       }
                                 ?>" readonly>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>

               <div class="card card-primary card-tabs" style="width:100%">
                  <div class="card-header p-0 pt-1">
                     <div class="col-md-12">
                        <a class="card-title text-sm" data-toggle="collapse" href="#collapse06">
                           INFORMACIÓN BENEFICIARIOS. En caso de fallecimiento indique los beneficiarios y el porcentaje correspondiente de cada uno
                        </a>
                     </div>
                  </div>
                  <div id="collapse06" class="collapse" data-parent="#accordion">
                     <!-- /.card-header -->
                     <div class="card-body">
                        <div class="form-row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_nom_b1">Beneficiario</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_nom_b1" name="af_nom_b1" value="<?= $afiliacion['af_nom_b1'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_tipo_relacion_b1">Parentesco</label>
                                 <input type="text" name="af_tipo_relacion_b1" class="form-control form-control-sm text-xs" value="<?php
                                       foreach ($Parentesco as $clave => $valor) {
                                          if ($afiliacion['af_tipo_relacion_b1'] == $clave){
                                             echo $valor;
                                             break;
                                          }
                                       }
                                    ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_porc_b1">Porcentaje</label>
                                 <input type="number" class="form-control form-control-sm text-xs" id="af_porc_b1" name="af_porc_b1" value="<?= $afiliacion['af_porc_b1'] ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_nom_b2">Beneficiario</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_nom_b2" name="af_nom_b2" value="<?= $afiliacion['af_nom_b2'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_tipo_relacion_b2">Parentesco</label>
                                 <input type="text" name="af_tipo_relacion_b2" class="form-control form-control-sm text-xs" value="<?php
                                       foreach ($Parentesco as $clave => $valor) {
                                          if ($afiliacion['af_tipo_relacion_b2'] == $clave){
                                             echo $valor;
                                             break;
                                          }
                                       }
                                    ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_porc_b2">Porcentaje</label>
                                 <input type="number" class="form-control form-control-sm text-xs" id="af_porc_b2" name="af_porc_b2" value="<?= $afiliacion['af_porc_b2'] ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_nom_b3">Beneficiario</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_nom_b3" name="af_nom_b3" value="<?= $afiliacion['af_nom_b3'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_tipo_relacion_b3">Parentesco</label>
                                 <input type="text" name="af_tipo_relacion_b3" class="form-control form-control-sm text-xs" value="<?php
                                       foreach ($Parentesco as $clave => $valor) {
                                          if ($afiliacion['af_tipo_relacion_b3'] == $clave){
                                             echo $valor;
                                             break;
                                          }
                                       }
                                    ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_porc_b3">Porcentaje</label>
                                 <input type="number" class="form-control form-control-sm text-xs" id="af_porc_b3" name="af_porc_b3" value="<?= $afiliacion['af_porc_b3'] ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_nom_b4">Beneficiario</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_nom_b4" name="af_nom_b4" value="<?= $afiliacion['af_nom_b4'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_tipo_relacion_b4">Parentesco</label>
                                 <input type="text" name="af_tipo_relacion_b4" class="form-control form-control-sm text-xs" value="<?php
                                       foreach ($Parentesco as $clave => $valor) {
                                          if ($afiliacion['af_tipo_relacion_b4'] == $clave){
                                             echo $valor;
                                             break;
                                          }
                                       }
                                    ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_porc_b4">Porcentaje</label>
                                 <input type="number" class="form-control form-control-sm text-xs" id="af_porc_b4" name="af_porc_b4" value="<?= $afiliacion['af_porc_b4'] ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_nom_b5">Beneficiario</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_nom_b5" name="af_nom_b5" value="<?= $afiliacion['af_nom_b5'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_tipo_relacion_b5">Parentesco</label>
                                 <input type="text" name="af_tipo_relacion_b5" class="form-control form-control-sm text-xs" value="<?php
                                       foreach ($Parentesco as $clave => $valor) {
                                          if ($afiliacion['af_tipo_relacion_b5'] == $clave){
                                             echo $valor;
                                             break;
                                          }
                                       }
                                    ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_porc_b5">Porcentaje</label>
                                 <input type="number" class="form-control form-control-sm text-xs" id="af_porc_b5" name="af_porc_b5" value="<?= $afiliacion['af_porc_b5'] ?>" readonly>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               
               <div class="card card-primary card-tabs" style="width:100%">
                  <div class="card-header p-0 pt-1">
                     <div class="col-md-12">
                        <a class="card-title text-sm" data-toggle="collapse" href="#collapse10">DECLARACIÓN DE PERSONAS PUBLICAMENTE EXPUESTAS (P.E.P)</a>
                     </div>
                  </div>
                  <div id="collapse10" class="collapse" data-parent="#accordion">
                     <!-- /.card-header -->
                     <div class="card-body">
                        <div class="form-row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_recursos_publicos">¿Maneja recursos públicos?</label>
                                 <input type="text" name="af_recursos_publicos" class="form-control form-control-sm text-xs" value="
                                 <?php
                                    if ($afiliacion['af_recursos_publicos'] == 'N'){
                                       echo "NO";
                                    } elseif ($afiliacion['af_recursos_publicos'] == 'S'){
                                       echo "SI";
                                    }else{
                                       echo "";
                                    }
                                 ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_poder_publico">¿Tiene grado de poder público?</label>
                                 <input type="text" name="af_poder_publico" class="form-control form-control-sm text-xs" value="
                                 <?php
                                    if ($afiliacion['af_poder_publico'] == 'N'){
                                       echo "NO";
                                    } elseif ($afiliacion['af_poder_publico'] == 'S'){
                                       echo "SI";
                                    }else{
                                       echo "";
                                    }
                                 ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_familia_pep">¿Tiene familia P.E.P.?</label>
                                 <input type="text" name="af_familia_pep" class="form-control form-control-sm text-xs" value="
                                 <?php
                                    if ($afiliacion['af_familia_pep'] == 'N'){
                                       echo "NO";
                                    } elseif ($afiliacion['af_familia_pep'] == 'S'){
                                       echo "SI";
                                    }else{
                                       echo "";
                                    }
                                 ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="af_cargo_act_pub">¿Desempeña o ha desempeñado en los últimos 24 meses cargos o actividades públicas?</label>
                                 <input type="text" name="af_cargo_act_pub" class="form-control form-control-sm text-xs" value="
                                 <?php
                                    if ($afiliacion['af_cargo_act_pub'] == 'N'){
                                       echo "NO";
                                    } elseif ($afiliacion['af_cargo_act_pub'] == 'S'){
                                       echo "SI";
                                    }else{
                                       echo "";
                                    }
                                 ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="af_cargo_act_pub_cuales">¿Cuáles?</label>
                                 <textarea rows="4" class="form-control form-control-sm text-xs" id="af_cargo_act_pub_cuales" name="af_cargo_act_pub_cuales" value="<?= $afiliacion['af_cargo_act_pub_cuales'] ?>" readonly>
                                 </textarea>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="af_recon_pub">¿Tiene o goza de reconocimiento público?</label>
                                 <input type="text" name="af_recon_pub" class="form-control form-control-sm text-xs" value="
                                 <?php
                                    if ($afiliacion['af_recon_pub'] == 'N'){
                                       echo "NO";
                                    } elseif ($afiliacion['af_recon_pub'] == 'S'){
                                       echo "SI";
                                    }else{
                                       echo "";
                                    }
                                 ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="af_recon_pub_cual">¿Cuál?</label>
                                 <textarea rows="4" class="form-control form-control-sm text-xs" id="af_recon_pub_cual" name="af_recon_pub_cual" value="<?= $afiliacion['af_recon_pub_cual'] ?>" readonly>
                                 </textarea>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>

               <div class="card card-primary card-tabs" style="width:100%">
                  <div class="card-header p-0 pt-1">
                     <div class="col-md-12">
                        <a class="card-title text-sm" data-toggle="collapse" href="#collapseTwo">OPERACIONES EN MONEDA EXTRANJERA</a>
                     </div>
                  </div>
                  <div id="collapseTwo" class="collapse" data-parent="#accordion">
                     <!-- /.card-header -->
                     <div class="card-body">
                        <div class="form-row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_moneda_ext">¿Realiza operaciones en moneda extranjera?</label>
                                 <input type="text" name="af_moneda_ext" class="form-control form-control-sm text-xs" value="
                                 <?php
                                    if ($afiliacion['af_moneda_ext'] == 'N'){
                                       echo "NO";
                                    } elseif ($afiliacion['af_moneda_ext'] == 'S'){
                                       echo "SI";
                                    }else{
                                       echo "";
                                    }
                                 ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_cuenta_ext">¿Posee cuentas en moneda extranjera?</label>
                                 <input type="text" name="af_cuenta_ext" class="form-control form-control-sm text-xs" value="
                                 <?php
                                    if ($afiliacion['af_cuenta_ext'] == 'N'){
                                       echo "NO";
                                    } elseif ($afiliacion['af_cuenta_ext'] == 'S'){
                                       echo "SI";
                                    }else{
                                       echo "";
                                    }
                                 ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_cuenta_ext_pais">Pa&iacute;s</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_cuenta_ext_pais" name="af_cuenta_ext_pais" value="<?= $afiliacion['af_cuenta_ext_pais'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_cuenta_ext_banco">Banco</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_cuenta_ext_banco" name="af_cuenta_ext_banco" value="<?= $afiliacion['af_cuenta_ext_banco'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_cuenta_ext_num">N&uacute;mero de cuenta</label>
                                 <input type="number" class="form-control form-control-sm text-xs" id="af_cuenta_ext_num" name="af_cuenta_ext_num" value="<?= $afiliacion['af_cuenta_ext_num'] ?>" readonly>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            
            <div class="card card-primary card-tabs" style="width:100%">
               <div class="card-header p-0 pt-1">
                  <div class="col-12">
                     <h6 class="text-sm">DOCUMENTOS ADJUNTOS</h6>
                  </div>
               </div>
               <!-- /.card-header -->
               <div class="card-body">
                  <div class="form-row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="af_cedula_file">Cédula de Ciudadanía</label>
                           <?php
                              if ($afiliacion['af_cedula_file'] <>null){
                           ?>
                           <a href="<?= 'https://www.corporativo-s.com/afiliacion/public/uploads/' . $afiliacion['af_cedula_file'] ?>" class="nav-link"><?= $afiliacion['af_cedula_file'] ?></a>
                           <?php
                              }
                           ?>
                        </div>
                        <?php
                           if ($afiliacion['af_cedula_file'] <>null){
                        ?>
                        <iframe id="pdfcedula" src="<?= 'https://www.corporativo-s.com/afiliacion/public/uploads/' . $afiliacion['af_cedula_file'] ?>"  width="100%" height="500px"></iframe>
                        <?php
                           }
                        ?>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="af_desprendible_file">Desprendible de Pago (2da Quincena)</label>
                           <?php
                              if ($afiliacion['af_desprendible_file'] <>null){
                           ?>
                           <a href="<?= 'https://www.corporativo-s.com/afiliacion/public/uploads/' . $afiliacion['af_desprendible_file'] ?>" class="nav-link"><?= $afiliacion['af_desprendible_file'] ?></a>
                           <?php
                              }
                           ?>
                        </div>
                        <?php
                           if ($afiliacion['af_desprendible_file'] <>null){
                        ?>
                        <iframe id="pdfdesprendible" src="<?= 'https://www.corporativo-s.com/afiliacion/public/uploads/' . $afiliacion['af_desprendible_file'] ?>"  width="100%" height="500px"></iframe>
                        <?php
                           }
                        ?>
                     </div>
                  </div>
                  <?php
                     if ($afiliacion['af_extractos_file'] <> null){
                  ?>
                  <div class="form-row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="af_extractos_file">Extractos Bancarios</label>
                           <a href="<?= 'https://www.corporativo-s.com/afiliacion/public/uploads/' . $afiliacion['af_extractos_file'] ?>" class="nav-link"><?= $afiliacion['af_extractos_file'] ?></a>
                        </div>
                        <iframe id="pdfextractos" src="<?= 'https://www.corporativo-s.com/afiliacion/public/uploads/' . $afiliacion['af_extractos_file'] ?>"  width="100%" height="500px">
                        </iframe>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="af_declaracionrenta_file">Declaración Renta</label>
                           <?php
                              if ($afiliacion['af_declaracionrenta_file'] <> null){
                           ?>
                           <a href="<?= 'https://www.corporativo-s.com/afiliacion/public/uploads/' . $afiliacion['af_declaracionrenta_file'] ?>" class="nav-link"><?= $afiliacion['af_declaracionrenta_file'] ?></a>
                           <?php
                              }
                           ?>
                        </div>
                        <?php
                           if ($afiliacion['af_declaracionrenta_file'] <> null){
                        ?>
                        <iframe id="pdfdeclaracion" src="<?= 'https://www.corporativo-s.com/afiliacion/public/uploads/' . $afiliacion['af_declaracionrenta_file'] ?>"  width="100%" height="500px"></iframe>
                        <?php
                           }
                        ?>
                     </div>
                  </div>
                  <?php
                     }
                  ?>
               </div>
            </div>
            <!-- /.card -->
            <?= form_close() ?>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary close-modal btn-sm" data-dismiss="modal">Cerrar</button>
         </div>
      </div>
   </div>
   <!-- /.container-fluid -->
   </div>
   <!-- /.content -->
</div>
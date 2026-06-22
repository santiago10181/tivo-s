<div class="modal fade" id="solcredito-agregar-modal" data-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h6 class="modal-title" id="exampleModalLabel">Nueva Solicitud de Crédito</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body text-xs">
            
            <?= form_open_multipart('solcredito/agregar', ['id' => 'solcredito-agregar']) ?>
            <div class="form-row">
               <div class="card card-primary card-tabs" style="width:100%">
                  <div class="card-header p-0 pt-1">
                     <div class="col-12">
                        <h6 class="text-sm">DATOS GENERALES DE LA SOLICITUD</h6>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="form-row">
                        <div class="col-md-6">
                           <label for="sol_tipo_garantia">Tipo de Garantía</label>
                           <select class="form-control form-control-sm text-xs" name="sol_tipo_garantia" id="sol_tipo_garantia" onchange="verRequisitos(this.value)" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($aGarantia as $clave => $valor) { ?>
                              <option value="<?= $clave ?>"><?= $valor ?></option>
                              <?php } ?>   
                           </select>
                        </div>
                        <div class="col-md-6">
                           <label for="sol_id_linea_credito">Línea de Crédito</label>
                           <select class='form-control form-control-sm text-xs' name="sol_id_linea_credito" id="sol_id_linea_credito" onchange="verLinCredito(this.value)" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($lineacredito as $linea) { ?>
                              <option value="<?= $linea['id'] ?>"><?= $linea['lin_nombre'] ?></option>
                              <?php } ?>
                           </select>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-md-3">
                           <div class="form-group">
                              <label for="sol_valor_credito">Monto solicitado</label>
                              <input type="text" class="form-control form-control-sm text-xs" id="sol_valor_credito" name="sol_valor_credito" onblur="validaMonto(this.value)" onkeypress="mascara(this,cpf)" required>
                           </div>
                        </div>
                        <div class="col-md-3">
                           <div class="form-group">
                              <label for="sol_plazo_credito">Plazo</label>
                              <input type="number" class="form-control form-control-sm text-xs" name="sol_plazo_credito" id="sol_plazo_credito" min="1" step="1" onblur="validaPlazo(this.value)" required>
                           </div>
                        </div>
                        <div class="col-md-2">
                           <div class="form-group">
                              <label for="sol_tasa_credito">Tasa de Interés</label>
                              <input type="number" class="form-control form-control-sm text-xs" name="sol_tasa_credito" id="sol_tasa_credito" readonly>
                           </div>
                        </div>
                        <div id='Monto_max' hidden>
                           <div class="col-md-2">
                              <div class="form-group">
                                 <label for="max_valor">Monto máximo</label>
                                 <input type="text" class="form-control form-control-sm text-xs" name="max_valor" id="max_valor" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="col-md-2">
                           <div class="form-group">
                              <label for="max_plazo">Plazo máximo</label>
                              <input type="number" class="form-control form-control-sm text-xs" name="max_plazo" id="max_plazo" readonly>
                           </div>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_creditos_recoge">Número Créditos que Recoge</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="sol_creditos_recoge" name="sol_creditos_recoge">
                        </div>
                     </div>
                  </div>
               </div>
            </div>
<!-- Inicio Info del Solicitante -->
            <div class="form-row">
               <div class="card card-primary card-tabs">
                  <div class="card-header p-0 pt-1">
                     <div class="col-12">
                        <h6 class="text-sm">INFORMACIÓN DEL SOLICITANTE</h6>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="form-row">
                        <div class="col-md-3">
                           <label for="sol_nombre1">1er Nombre</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="sol_nombre1" name="sol_nombre1" value="<?= $afiliacion['af_nombre1'] ?>" onkeyup="javascript:this.value=this.value.toUpperCase();" readonly>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_nombre2">2do Nombre</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="sol_nombre2" name="sol_nombre2" value="<?= $afiliacion['af_nombre2'] ?>" onkeyup="javascript:this.value=this.value.toUpperCase();" readonly>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_apellido1">1er Apellido</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="sol_apellido1" name="sol_apellido1" value="<?= $afiliacion['af_apellido1'] ?>" onkeyup="javascript:this.value=this.value.toUpperCase();" readonly>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_apellido2">2do Apellido</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="sol_apellido2" name="sol_apellido2" value="<?= $afiliacion['af_apellido2'] ?>" onkeyup="javascript:this.value=this.value.toUpperCase();" readonly>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-md-3">
                           <label for="sol_tipo_doc">Tipo Documento</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="sol_tipo_doc" id="sol_tipo_doc" value="<?php
                           foreach ($TipoDoc as $clave => $valor) {
                              if ($afiliacion['af_tipo_doc'] == $clave){
                                 echo $valor;  
                                 break; 
                              }                                       
                           } ?>" readonly>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_num_doc">No. identificación</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="sol_num_doc" name="sol_num_doc" value="<?= $afiliacion['af_num_doc'] ?>" readonly>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_fecha_exp_doc">Fecha Expedición</label>
                           <input type="date" class="form-control form-control-sm text-xs" id="sol_fecha_exp_doc" name="sol_fecha_exp_doc" value="<?= $afiliacion['af_fecha_exp_doc'] ?>" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_pais_exp_doc">Pais Expedición</label>
                           <select class="form-control form-control-sm text-xs" name="sol_pais_exp_doc" id="sol_pais_exp_doc" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($Paises as $clave => $valor) { ?>
                              <option value="<?= $clave ?>" <?= (($afiliacion['af_pais_exp_doc'] == $clave)? 'selected' : '') ?>><?= $valor ?></option>
                                       <?php } ?>   
                           </select>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-md-3">
                           <label for="sol_dpto_exp_doc">Depto. Expedición</label>
                           <select class="form-control form-control-sm text-xs" name="sol_dpto_exp_doc" id="sol_dpto_exp_doc" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($departamentos as $depto){ ?>
                              <option value="<?= $depto['cod_dpto'] ?>" <?= (($afiliacion['af_dpto_exp_doc'] == $depto['cod_dpto'])? 'selected' : '') ?>><?= $depto['nom_dpto'] ?></option>
                                       <?php } ?>
                           </select>   
                        </div>
                        <div class="col-md-3">
                           <label for="sol_ciudad_exp_doc">Ciudad Expedición</label>
                           <select class="form-control form-control-sm text-xs" name="sol_ciudad_exp_doc" id="sol_ciudad_exp_doc" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($ciudades as $ciudad) { ?>
                              <option value="<?= $ciudad['cod_mun'] ?>"<?= (($afiliacion['af_ciudad_exp_doc'] == $ciudad['cod_mun'])? 'selected' : '')?>><?= $ciudad['nom_ciudad']?></option>
                                       <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_fecha_nac">Fecha Nacimiento</label>
                           <div class="input-group">
                              <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                              <input type="date" class="form-control form-control-sm text-xs" id="sol_fecha_nac" name="sol_fecha_nac" value="<?= $afiliacion['af_fecha_nac'] ?>" required>
                           </div>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_ciudad_nac">Lugar de Nacimiento</label>
                           <input type="text" name="sol_ciudad_nac" id="sol_ciudad_nac" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_ciudad_nac'] ?>" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="card card-primary card-tabs">
                  <div class="card-header p-0 pt-1">
                     <div class="col-12">
                        <h6 class="text-sm">INFORMACIÓN COMPLEMENTARIA</h6>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="form-row">
                        <div class="col-md-4">
                           <label for="sol_dir_casa">Dirección Residencia</label>
                           <input type="text" class="form-control form-control-sm text-xs" name="sol_dir_casa" id="sol_dir_casa" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion['af_dir_casa']?>" required>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_ciudad_casa">Ciudad de Residencia</label>
                           <select name="sol_ciudad_casa" id="sol_ciudad_casa" class="form-control form-control-sm text-xs" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($ciudades as $ciudad){ ?>
                              <option value="<?= $ciudad['cod_mun'] ?>" <?= (($afiliacion['af_ciudad_casa'] == $ciudad['cod_mun']) ? 'selected' : '') ?>><?= $ciudad['nom_ciudad'] ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_estado_civil">Estado Civil</label>
                           <select class="form-control form-control-sm text-xs" name="sol_estado_civil" id="sol_estado_civil" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($EstCivil as $clave => $valor) { ?>
                              <option value="<?= $clave ?>" <?= (($afiliacion['af_estado_civil'] == $clave) ? 'selected' : '') ?>><?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_num_hijos">No. Hijos</label>
                           <input type="number" name="sol_num_hijos" id="sol_num_hijos" class="form-control form-control-sm text-xs" min="0" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_personas_cargo">Personas a cargo</label>
                           <input type="number" class="form-control form-control-sm text-xs" name="sol_personas_cargo" id="sol_personas_cargo" min="0" value="<?= $afiliacion['af_personas_cargo'] ?>" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_tel_casa">Tel&eacute;fono</label>
                           <input type="number" class="form-control form-control-sm text-xs" name="sol_tel_casa" id="sol_tel_casa" value="<?= $afiliacion['af_tel_casa']?>">
                        </div>
                        <div class="col-md-2">
                           <label for="sol_tipo_vivienda">Tipo de Vivienda</label>
                           <select class="form-control form-control-sm text-xs" name="sol_tipo_vivienda" id="sol_tipo_vivienda">
                              <option value="">Seleccione...</option>
                              <?php foreach ($Vivienda as $clave => $valor) { ?>
                              <option value="<?= $clave ?>" <?= (($afiliacion['af_tipo_vivienda'] == $clave) ? 'selected' : '') ?>><?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_estrato">Estrato</label>
                           <input type="number" class="form-control form-control-sm text-xs" name="sol_estrato" id="sol_estrato" min="0" max="6" value="<?= $afiliacion['af_estrato'] ?>" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_celular">Celular</label>
                           <input type="number" class="form-control form-control-sm text-xs" name="sol_celular" id="sol_celular" value="<?= $afiliacion['af_celular'] ?>" required>
                        </div>

                        <div class="col-md-6">
                           <label for="sol_email">Correo Electr&oacute;nico Personal</label>
                           <input type="email" class="form-control form-control-sm text-xs" name="sol_email" id="sol_email" placeholder="Correo Electrónico Personal" value="<?= $afiliacion['af_email'] ?>" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_entrega_correo">Envio de Correo</label>
                           <select class="form-control form-control-sm text-xs" name="sol_entrega_correo" id="sol_entrega_correo" required>
                              <option value="">Seleccione...</option>
                              <option value="F">Física</option>
                              <option value="E">Email</option>
                           </select>
                        </div>
                     </div>

                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="card card-primary card-tabs">
                  <div class="card-header p-0 pt-1">
                     <div class="col-12">
                        <h6 class="text-sm">INFORMACIÓN LABORAL</h6>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="form-row">
                        <div class="col-md-4">
                           <label for="sol_empresa_id">Empresa</label>
                           <select name="sol_empresa_id" id="sol_empresa_id" class="form-control form-control-sm text-xs" placeholder='Empresa' onchange="verifEmp(this.value);" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($Empresas as $clave => $valor) { ?>
                              <option value="<?= $clave ?>" <?= (($afiliacion['af_empresa_id'] == $clave) ? 'selected' : '') ?>><?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_fecha_ing_trabajo">Fecha de Ingreso</label>
                           <div class="input-group">
                              <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                              <input class="form-control form-control-sm text-xs" id="sol_fecha_ing_trabajo" name="sol_fecha_ing_trabajo" type="date" value="<?= $afiliacion['af_fecha_ing_trabajo'] ?>" required>
                           </div>
                        </div>

                        <div class="col-md-4">
                           <label for="sol_ciudad_trabajo">Ciudad de Trabajo</label>
                           <select name="sol_ciudad_trabajo" id="sol_ciudad_trabajo" class="form-control form-control-sm text-xs"  required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($ciudades as $ciudad) { ?>
                              <option value="<?= $ciudad['cod_mun'] ?>" <?= (($afiliacion['af_ciudad_trabajo'] == $ciudad['cod_mun']) ? 'selected' : '') ?>><?= $ciudad['nom_ciudad'] ?></option>
                              <?php } ?>
                           </select>
                        </div>                  
                        <div class="col-md-4">
                           <label for="sol_dependencia">Dependencia</label>
                           <input type="text" id="sol_dependencia" name="sol_dependencia" class="form-control form-control-sm text-xs" maxlength="100" placeholder="Dependencia" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion['af_dependencia'] ?>" required>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_profesion">Profesión</label>
                           <input type="text" name="sol_profesion" id="sol_profesion" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" maxlength="50" value="<?= $afiliacion['af_profesion'] ?>" required>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_cargo">Cargo</label>
                           <input type="text" name="sol_cargo" id="sol_cargo" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" maxlength="100" value="<?= $afiliacion['af_cargo'] ?>" required>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-md-3">
                           <label for="sol_tel_oficina">Tel&eacute;fono Oficina</label>
                           <input type="text" name="sol_tel_oficina" id="sol_tel_oficina" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_tel_oficina'] ?>" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_ext_tel_oficina">Extensi&oacute;n</label>
                           <input type="number" name="sol_ext_tel_oficina" id="sol_ext_tel_oficina" class="form-control form-control-sm text-xs" value="<?= $afiliacion['af_ext_tel_oficina'] ?>">
                        </div>
                        <div class="col-md-6">
                           <label for="sol_email_oficina">Correo Empresarial</label>
                           <input type="email" name="sol_email_oficina" id="sol_email_oficina" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion['af_email_oficina'] ?>" required>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="card card-primary card-tabs" style="width:100%">
                  <div class="card-header p-0 pt-1">
                     <div class="col-12">
                        <h6 class="text-sm">INFORMACIÓN FINANCIERA</h6>
                     </div>
                  </div>
                  <div class="card-body">
                     <h6 class="text-sm">INGRESOS</h6>
                     <div class="form-row">
                        <div class="col-md-2">
                           <label for="sol_salario">Salarios</label>
                           <input type="text" name="sol_salario" id="sol_salario" class="form-control form-control-sm text-xs" onkeypress="mascara(this,cpf)" onblur="fTotIngresos();" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_honorarios">Comisiones/Prima Téc./Auxilios</label>
                           <input type="text" name="sol_honorarios" id="sol_honorarios" class="form-control form-control-sm text-xs" onkeypress="mascara(this,cpf)" onblur="fTotIngresos();" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_otros_ingresos">Otros Ingresos</label>
                           <input type="text" name="sol_otros_ingresos" id="sol_otros_ingresos" class="form-control form-control-sm text-xs" onkeypress="mascara(this,cpf)" onblur="fTotIngresos();" required>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_otros_ingresos_concepto">Concepto Otros Ingresos</label>
                           <input type="text" name="sol_otros_ingresos_concepto" id="sol_otros_ingresos_concepto" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" >
                        </div>
                        <div class="col-md-2">
                           <label for="sol_tot_ingresos">Total Ingresos</label>
                           <input type="text" name="sol_tot_ingresos" id="sol_tot_ingresos" class="form-control form-control-sm text-xs" readonly>
                        </div>
                     </div>
                     <h6 class="text-sm">EGRESOS</h6>
                     <div class="form-row">
                        <div class="col-md-2">
                           <label for="sol_gasto_familia">Gastos Familiares</label>
                           <input type="text" name="sol_gasto_familia" id="sol_gasto_familia" class="form-control form-control-sm text-xs" onkeypress="mascara(this,cpf)" onblur="fTotEgresos();" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_gasto_financiero">Gastos Financieros</label>
                           <input type="text" name="sol_gasto_financiero" class="form-control form-control-sm text-xs" id="sol_gasto_financiero" onkeypress="mascara(this,cpf)" onblur="fTotEgresos();" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_otros_gastos">Otros Gastos</label>
                           <input type="text" name="sol_otros_gastos" class="form-control form-control-sm text-xs" id="sol_otros_gastos" onkeypress="mascara(this,cpf)" onblur="fTotEgresos();" required>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_otros_gastos_concepto">Concepto Otros Gastos</label>
                           <input type="text" name="sol_otros_gastos_concepto" id="sol_otros_gastos_concepto" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-2">
                           <label for="sol_tot_egresos">Total Egresos</label>
                           <input type="text" name="sol_tot_egresos" class="form-control form-control-sm text-xs" id="sol_tot_egresos" readonly>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="card card-primary card-tabs">
                  <div class="card-header p-0 pt-1">
                     <div class="col-12">
                        <h6 class="text-sm">PATRIMONIO INMUEBLES</h6>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="form-row">
                        <div class="col-md-3">
                           <label for="sol_tipo_inm">Tipo de Inmueble</label>
                           <input type="text" name="sol_tipo_inm" class="form-control form-control-sm text-xs" id="sol_tipo_inm" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_dir_inm">Dirección</label>
                           <input type="text" name="sol_dir_inm" id="sol_dir_inm" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_ciudad_inm">Ciudad</label>
                           <input type="text" name="sol_ciudad_inm" id="sol_ciudad_inm" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_barrio_inm">Barrio</label>
                           <input type="text" name="sol_barrio_inm" id="sol_barrio_inm" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_valor_inm">Valor inmueble</label>
                           <input type="text" name="sol_valor_inm" class="form-control form-control-sm text-xs" id="sol_valor_inm" onkeypress="mascara(this,cpf)">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_hipoteca_inm">Valor Hipoteca</label>
                           <input type="text" name="sol_hipoteca_inm" class="form-control form-control-sm text-xs" id="sol_hipoteca_inm" onkeypress="mascara(this,cpf)">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_saldo_hipot_inm">Saldo Hipoteca</label>
                           <input type="text" name="sol_saldo_hipot_inm" class="form-control form-control-sm text-xs" id="sol_saldo_hipot_inm" onkeypress="mascara(this,cpf)">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_entidad_hipot_inm">Entidad</label>
                           <input type="text" name="sol_entidad_hipot_inm" class="form-control form-control-sm text-xs" id="sol_entidad_hipot_inm" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="card card-primary card-tabs">
                  <div class="card-header p-0 pt-1">
                     <div class="col-12">
                        <h6 class="text-sm">PATRIMONIO VEHICULOS</h6>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="form-row">
                        <div class="col-md-3">
                           <label for="sol_placa_vehiculo">Placa</label>
                           <input type="text" name="sol_placa_vehiculo" class="form-control form-control-sm text-xs" id="sol_placa_vehiculo" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_tipo_vehiculo">Tipo</label>
                           <input type="text" name="sol_tipo_vehiculo" id="sol_tipo_vehiculo" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_marca_vehiculo">Marca</label>
                           <input type="text" name="sol_marca_vehiculo" id="sol_marca_vehiculo" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_linea_vehiculo">Línea</label>
                           <input type="text" name="sol_linea_vehiculo" id="sol_linea_vehiculo" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_modelo_vehiculo">Modelo</label>
                           <input type="number" name="sol_modelo_vehiculo" class="form-control form-control-sm text-xs" id="sol_modelo_vehiculo" min="0">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_valor_vehiculo">Valor Vehiculo</label>
                           <input type="text" name="sol_valor_vehiculo" class="form-control form-control-sm text-xs" id="sol_valor_vehiculo" onkeypress="mascara(this,cpf)">
                        </div>
                        
                        <div class="col-md-3">
                           <label for="sol_pignora_vehiculo">Pignorado</label>
                           <select class="form-control form-control-sm text-xs" name="sol_pignora_vehiculo" id="sol_pignora_vehiculo">
                              <option value="">Seleccione...</option>
                              <option value="S">SI</option>
                              <option value="N">NO</option>
                           </select>
                        </div>
                        <div class="col-md-6">
                           <label for="sol_ent_pignora_vehiculo">Entidad</label>
                           <input type="text" name="sol_ent_pignora_vehiculo" id="sol_ent_pignora_vehiculo" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>

                        <div class="col-md-3">
                           <label for="sol_saldo_cred_vehiculo">Saldo Crédito</label>
                           <input type="text" name="sol_saldo_cred_vehiculo" class="form-control form-control-sm text-xs" id="sol_saldo_cred_vehiculo" onkeypress="mascara(this,cpf)">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_cuota_cred_vehiculo">Cuota Crédito</label>
                           <input type="text" name="sol_cuota_cred_vehiculo" class="form-control form-control-sm text-xs" id="sol_cuota_cred_vehiculo" onkeypress="mascara(this,cpf)">
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="card card-primary card-tabs" style="width:100%">
                  <div class="card-header p-0 pt-1">
                     <div class="col-12">
                        <h6 class="text-sm">REFERENCIAS</h6>
                     </div>
                  </div>
                  <div class="card-body">
                     <h6 class="text-sm">REFERENCIA PERSONAL</h6>
                     <div class="form-row">
                        <div class="col-md-6">
                           <label for="sol_refp_nombre">Nombre</label>
                           <input type="text" name="sol_refp_nombre" class="form-control form-control-sm text-xs" id="sol_refp_nombre" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_refp_telefono">Teléfono</label>
                           <input type="number" name="sol_refp_telefono" id="sol_refp_telefono" class="form-control form-control-sm text-xs" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_refp_parentesco">Parentesco</label>
                           <select name="sol_refp_parentesco" id="sol_refp_parentesco" class="form-control form-control-sm text-xs" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($Parentesco as $clave => $valor) { ?>
                              <option value="<?= $clave ?>"> <?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_refp_ciudad">Ciudad</label>
                           <input type="text" name="sol_refp_ciudad" id="sol_refp_ciudad" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                        </div>
                        <div class="col-md-6">
                           <label for="sol_refp_direccion">Dirección</label>
                           <input type="text" name="sol_refp_direccion" id="sol_refp_direccion" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                        </div>
                     </div>
                     <h6 class="text-sm">REFERENCIA FAMILIAR DIFERENTE AL CÓNYUGE</h6>
                     <div class="form-row">
                        <div class="col-md-6">
                           <label for="sol_reff_nombre">Nombre</label>
                           <input type="text" name="sol_reff_nombre" class="form-control form-control-sm text-xs" id="sol_reff_nombre" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_reff_telefono">Teléfono</label>
                           <input type="number" name="sol_reff_telefono" id="sol_reff_telefono" class="form-control form-control-sm text-xs" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_reff_parentesco">Parentesco</label>
                           <select name="sol_reff_parentesco" id="sol_reff_parentesco" class="form-control form-control-sm text-xs" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($Parentesco as $clave => $valor) { ?>
                              <option value="<?= $clave ?>"> <?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_reff_ciudad">Ciudad</label>
                           <input type="text" name="sol_reff_ciudad" id="sol_reff_ciudad" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                        </div>
                        <div class="col-md-6">
                           <label for="sol_reff_direccion">Dirección</label>
                           <input type="text" name="sol_reff_direccion" id="sol_reff_direccion" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="card card-primary card-tabs">
                  <div class="card-header p-0 pt-1">
                     <div class="col-md-12">
                        <h6 class="text-sm">INFORMACIÓN CÓNYUGE/COMPAÑERO PERMANENTE</h6>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="form-row">
                        <div class="col-md-3">
                           <label for="sol_cony_tipo_doc">Tipo Documento</label>
                           <select name="sol_cony_tipo_doc" class="form-control form-control-sm text-xs" id="sol_cony_tipo_doc">
                              <option value="">Seleccione...</option>
                              <?php foreach ($TipoDoc as $clave => $valor) { ?>
                              <option value="<?= $clave ?>"><?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_cony_num_doc">No. Documento</label>
                           <input type="number" name="sol_cony_num_doc" id="sol_cony_num_doc" class="form-control form-control-sm text-xs">
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-md-6">
                           <label for="sol_cony_nombres">Nombres</label>
                           <input type="text" name="sol_cony_nombres" id="sol_cony_nombres" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_cony_apellido1">Primer Apellido</label>
                           <input type="text" name="sol_cony_apellido1" id="sol_cony_apellido1" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_cony_apellido2">Segundo Apellido</label>
                           <input type="text" name="sol_cony_apellido2" id="sol_cony_apellido2" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_cony_celular">Celular</label>
                           <input type="number" name="sol_cony_celular" id="sol_cony_celular" class="form-control form-control-sm text-xs">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_cony_telefono">Tel. Fijo</label>
                           <input type="number" name="sol_cony_telefono" id="sol_cony_telefono" class="form-control form-control-sm text-xs">
                        </div>
                        <div class="col-md-6">
                           <label for="sol_cony_email">Correo Empresarial</label>
                           <input type="email" name="sol_cony_email" id="sol_cony_email" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-4">
                           <label for="sol_cony_empresa">Empresa donde labora</label>
                           <input type="text" name="sol_cony_empresa" id="sol_cony_empresa" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-4">
                           <label for="sol_cony_dir_empresa">Dirección</label>
                           <input type="text" name="sol_cony_dir_empresa" id="sol_cony_dir_empresa" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                        <div class="col-md-4">
                           <label for="sol_cony_cargo_empresa">Cargo</label>
                           <input type="text" name="sol_cony_cargo_empresa" id="sol_cony_cargo_empresa" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();">
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="form-row"> 
               <!-- /.card -->
               <div class="card card-primary card-tabs">
                  <div class="card-header p-0 pt-1">
                     <div class="col-12">
                        <h6 class="text-sm">DECLARACIÓN DE ORIGEN DE FONDOS</h6>
                     </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                     <p class="card-text" style="text-align:justify">1. Los recursos que poseo provienen de las siguientes fuentes (detalle ocupación, oficio, actividad o negocio): </p>
                     <div class="form-row">
                        <div class="col-md-12">
                           <input type="text" name="sol_origen_fondos" id="sol_origen_fondos" placeholder="Ingrese una descripción breve" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                        </div>
                     </div>
                     <p class="card-text" style="text-align:justify">2. Tanto mi actividad, profesión u oficio es lícita y la ejerzo dentro del marco legal y los recursos que poseo no provienen de actividades ilícitas de las contempladas en el Código Penal Colombiano. 3. La información que he suministrado en la solicitud y en este documento es veraz y verificable y me obligo a actualizarla anualmente; asi mismo, autorizo para que se realice la verificación de la misma ante las entidades competentes. 4. Los recursos que se deriven del desarrollo de este contrato no se destinarán para lavado de activos y fianciación del terrorismo</p>
                  </div>
               </div>
               <!-- /.card -->
            </div>
            <div class="form-row"> 
               <div class="col-md-6">
                  <div class="form-group">
                     <label for="archivo_adjunto">Archivos adjuntos (Máximo 4MB). Formatos permitidos: PDF,JPG y JPEG.</label>
                     <div class="input-group">
                        <div class="custom-file">
                           <input type="file" class="custom-file-input input-sm" name="archivo_adjunto[]" id="archivo_adjunto" multiple accept="application/pdf,image/jpg,image/jpeg" required>
                           <label class="custom-file-label" for="archivo_adjunto">Seleccione archivos</label>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- /.Accordion -->
            <div id="accordion">
               <div class="card card-primary card-tabs">
                  <div class="card-header p-0 pt-1">
                     <div class="col-md-12">
                        <a class="card-title text-sm" data-toggle="collapse" href="#collapse01">AUTORIZACIÓN PARA CONSULTA Y REPORTE DE INFORMACIÓN PERSONA NATURAL Y JURÍDICA</a>
                     </div>
                  </div>
                  <div id="collapse01" class="collapse" data-parent="#accordion">
                     <div class="card-body">
                        <p class="card-text" style="text-align:justify">El abajo firmante actuando en nombre propio, autorizo a la COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO S.C.A.R.E “Corporativo-s” o a quien delegue o a quien en un futuro se haya cedido sus derechos y ostente la misma posición contractual de manera irrevocable, permanente, escrita, expresa, concreta, suficiente, voluntaria e informada, para que toda la información de mi titularidad ya sea de carácter personal, financiera, comercial y crediticia, origen de fondos, comercial y de servicios que exista o pueda existir en base de datos, centrales de riesgo o de información, nacionales o extranjeras, especialmente aquella referida al nacimiento, ejecución y extinción de obligaciones que directa o indirectamente tengan carácter de dinerarias, independientemente de la naturaleza del acto y/o contrato que les de origen, actual y la que se genere en el futuro fruto de las relaciones asociativas, civiles, comerciales y/o contractuales establecidas con la COOPERATIVA DE TRABAJADORES DEL GRUPO DE CORPORATIVOS S.C.A.R.E “Corporativo-s” o con sus asociados sea consultada, administrativa, capturada, procesada, operada, verificada, transmitida, transferida, usada, divulgada, reportada, y/o puesta en circulación. Igualmente autorizo a la COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO S.C.A.R.E “Corporativo-s”, a entregar mi información de forma verbal, escrita o puesta a disposición de terceras personas, a las autoridad administrativas y judiciales que lo requieran, a los órganos de control y demás dependencias de investigación disciplinaria, fiscal o administrativa cuando sea solicitada en desarrollo de una investigación o a otros operadores cuando tengan una finalidad similar a la que tiene el operador que entrega los datos.
                        Bajo la gravedad de juramento certifico que la información por mí suministrada, es veraz, completa, exacta, actualizada y verificable. Por tanto, cualquier error en información por mí suministrada será mi única y exclusiva responsabilidad, lo que exonera a la COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO S.C.A.R.E “Corporativo-s” de su responsabilidad, ante las autoridades judiciales y/o administrativas por la información aquí consignada. Me comprometo actualizar o confirmar la información aquí consignada. Me comprometo actualizar o confirmar la información y/o documentación al menos una vez al año o cada vez que un producto o servicio lo amerite; igualmente me obligo a informar a la COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO S.C.A.R.E “Corporativo-s” cualquier cambio en la información relacionada con:
                        1. Los datos de contacto, 2. El lugar de domicilio físico y el correo electrónico para notificaciones, dentro de 15 días siguientes a la fecha que se produzca el cambio.
                        </p>
                     </div>
                  </div>
               </div> 
               <!-- /.card -->
               <!-- /.card -->
               <div class="card card-primary card-tabs">
                  <div class="card-header p-0 pt-1">
                     <div class="col-md-12">
                        <a class="card-title text-sm" data-toggle="collapse" href="#collapse02">AUTORIZACIÓN DE DESCUENTO</a>
                     </div>
                  </div>
                  <!-- /.card-header -->
                  <div id="collapse02" class="collapse" data-parent="#accordion">
                     <div class="card-body">
                        <p class="card-text" style="text-align:justify">De ser aceptada mi solicitud, en mi condición de trabajador autorizo expresamente al empleador (SOCIEDAD COLOMBIANA DE ANESTESIOLOGIA Y REANIMACIÓN; VITARTIS AGENCIA DE SEGUROS; CORE ABOGADOS) descontar de mi salario mensual la suma correspondiente, para que dicho descuento sea abonado al crédito otorgado por la Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E., hasta cubrir el total de la obligación con la cooperativa. Es entendido que en el evento de no efectuarse el descuento por nomina conforme a la autorización aquí otorgada, me obligo a realizar los pagos mensualmente de dichas cuotas mediante consignación en la cuenta corriente que se me indique.
                        Igualmente autorizo de manera permanente e irrevocable al empleador para que una vez termine mi contrato de trabajo, el valor correspondiente a la liquidación de mis salarios, salario integral, sobresueldos, prestaciones sociales, descansos obligatorios remunerados, vacaciones, indemnizaciones, bonificaciones legales y extralegales, premios, bonos, contratos accesorios, primas de éxito, técnicas, de vacaciones, compensaciones, o cualquier otro pago a mi favor presente o futuro, derivado de la relación laboral, sea destinado al pago del saldo insoluto de las obligaciones que he contraído a favor de la Cooperativa de Trabajadores del Grupo Corporativo SCARE cuya sigla es “CORPORATIVO-S”, girando a esta empresa los dineros por el monto que la misma defina.
                        </p>
                     </div>
                  </div> 
               </div>
               <!-- /.card -->
            </div>
            <!-- /.Accordion -->
            <div class="form-row"> 
               <div class="col-sm-6">
                  <div class="form-group">
                     <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="chk_autorizacion" id="chk_autorizacion">
                        <label for="chk_autorizacion" class="form-check-label">He leído y Autorizo las Consultas y Descuentos a que de lugar esta Solicitud de Crédito</label>
                     </div>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-12">
                  <button type="button" class="btn btn-secondary close-modal btn-sm" data-dismiss="modal">Cancelar</button>
                  <button type="submit" form="solcredito-agregar" class="btn btn-primary btnsubmit btn-sm" name="btnPresentar">Presentar</button>
               </div>
            </div>
            <?= form_close() ?>
         </div>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Solcredito/new.js') ?>" type="text/javascript"></script>
<?= $this->extend('layouts/master') ?>
<?= $this->section('titulo') ?>
Actualización de datos
<?= $this->endSection() ?>
<?= $this->section('contenido') ?>
<!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper text-xs">
      <!-- Content Header (Page header) -->
      <div class="content-header">
         <div class="container-fluid">
            <div class="row mb-2">
               <div class="col-sm-6">
                  <h5 class="m-0">Actualización de datos de Asociados</h5>
               </div><!-- /.col -->
            </div><!-- /.row -->
         </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->
      <!-- Main content -->
      <div class="content">
         <div class="container-fluid text-xs">
            <!-- Small boxes (Stat box) -->
            <div class="form-row">
               <!-- left column -->
               <div class="col-md-12">
                  <!-- form start -->
                  <?= form_open_multipart('afiliacion/editar', ['id' => 'afiliacion-editar']) ?>
                  <input name="id" id="id-edit" type="hidden" class="form-control form-control-sm text-xs" value="<?= $afiliacion[0]['id'] ?>" readonly>
                  <!-- general form elements -->
                  
                     <div class="card card-primary card-tabs" style="width:100%">
                        <div class="card-header p-0 pt-1">
                           <div class="col-12">
                              <h6 class="text-sm">INFORMACIÓN PERSONAL</h6>
                           </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body text-xs">
                           <div class="form-row">
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_tipo_asociado">Tipo de Asociado</label>
                                    <input type="text" name="af_tipo_asociado" id="af_tipo_asociado" class="form-control form-control-sm text-xs" value="<?php
                                          foreach ($TipoAsociado as $clave => $valor) {
                                             if ($afiliacion[0]['af_tipo_asociado'] == $clave){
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
                                    <input type="text" class="form-control form-control-sm text-xs" id="af_nombre1" name="af_nombre1" value="<?= $afiliacion[0]['af_nombre1'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_nombre2">Segundo Nombre</label>
                                    <input type="text" class="form-control form-control-sm text-xs" id="af_nombre2" name="af_nombre2" value="<?= $afiliacion[0]['af_nombre2'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_apellido1">Primer Apellido</label>
                                    <input type="text" class="form-control form-control-sm text-xs" id="af_apellido1" name="af_apellido1" value="<?= $afiliacion[0]['af_apellido1'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                  <div class="form-group">
                                    <label for="af_apellido2">Segundo Apellido</label>
                                    <input type="text" class="form-control form-control-sm text-xs" id="af_apellido2" name="af_apellido2" value="<?= $afiliacion[0]['af_apellido2'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_genero">Sexo</label>
                                    <input type="text" class="form-control form-control-sm text-xs" name="af_genero" id="af_genero" value=" <?= ($afiliacion[0]['af_genero'] == 'F') ? 'Femenino' : 'Masculino' ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_tipo_doc">Tipo de Documento</label>
                                    <input type="text" class="form-control form-control-sm text-xs" name="af_tipo_doc" id="af_tipo_doc" value="<?php
                                       foreach ($TipoDoc as $clave => $valor) {
                                          if ($afiliacion[0]['af_tipo_doc'] == $clave){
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
                                    <input type="text" class="form-control form-control-sm text-xs" id="af_num_doc" name="af_num_doc" value="<?= $afiliacion[0]['af_num_doc'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                  <div class="form-group">
                                    <label for="af_fecha_exp_doc">Fecha de Expedición</label>
                                    <input type="date" class="form-control form-control-sm text-xs" id="af_fecha_exp_doc" name="af_fecha_exp_doc" value="<?= $afiliacion[0]['af_fecha_exp_doc'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_pais_exp_doc">País de Expedición</label>
                                    <input type="text" class="form-control form-control-sm text-xs" name="af_pais_exp_doc" id="af_pais_exp_doc" value="<?php
                                       foreach ($Paises as $clave => $valor) {
                                          if ($afiliacion[0]['af_pais_exp_doc'] == $clave){
                                             echo $valor;
                                             break; 
                                          }                                       
                                       }
                                    ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_dpto_exp_doc">Departamento de Expedición</label>
                                    <select class="form-control form-control-sm text-xs" name="af_dpto_exp_doc" id="af_dpto_exp_doc" onchange="cargaCiudad(this.value);" required>
                                       <option value="">Seleccione...</option>
                                       <?php foreach ($departamentos as $depto){ ?>
                                       <option value="<?= $depto['cod_dpto'] ?>" <?= (($afiliacion[0]['af_dpto_exp_doc'] == $depto['cod_dpto'])? 'selected' : '') ?>><?= $depto['nom_dpto'] ?></option>
                                       <?php } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_ciudad_exp_doc">Ciudad de Expedición</label>
                                    <select class="form-control form-control-sm text-xs" name="af_ciudad_exp_doc" id="af_ciudad_exp_doc" required>
                                       <option value="">Seleccione...</option>
                                       <?php foreach ($ciudades as $ciudad) { ?>
                                          <option value="<?= $ciudad['cod_mun'] ?>" <?= (($afiliacion[0]['af_ciudad_exp_doc'] == $ciudad['cod_mun'])? 'selected' : '') ?>><?= $ciudad['nom_ciudad'] ?></option>
                                       <?php } ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_fecha_nac">Fecha de Nacimiento</label>
                                    <div class="input-group">
                                       <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                       <input type="date" class="form-control form-control-sm text-xs" id="af_fecha_nac" name="af_fecha_nac" value="<?= $afiliacion[0]['af_fecha_nac'] ?>" required>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_ciudad_nac">Lugar de Nacimiento</label>
                                    <input type="text" name="af_ciudad_nac" id="af_ciudad_nac" class="form-control form-control-sm text-xs" value="<?= $afiliacion[0]['af_ciudad_nac'] ?>" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_nacionalidad">Nacionalidad</label>
                                    <input type="text" name="af_nacionalidad" id="af_nacionalidad" class="form-control form-control-sm text-xs" value="<?= $afiliacion[0]['af_nacionalidad'] ?>" readonly>
                                 </div>
                              </div>
                           </div>

                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_estado_civil">Estado Civil</label>
                                    <select class="form-control form-control-sm text-xs" name="af_estado_civil" id="af_estado_civil" required>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($EstCivil as $clave => $valor) {
                                             echo "<option value='" . $clave . "' " . (($afiliacion[0]['af_estado_civil'] == $clave) ? 'selected' : '') .">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_escolaridad">Nivel Educativo</label>
                                    <select class="form-control form-control-sm text-xs" name="af_escolaridad" id="af_escolaridad" required>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Escolaridad as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_escolaridad'] == $clave) ? 'selected' : '') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_personas_cargo">Número de personas a cargo</label>
                                    <input type="number" class="form-control form-control-sm text-xs" name="af_personas_cargo" id="af_personas_cargo" min="0" max="10" value="<?= $afiliacion[0]['af_personas_cargo'] ?>"required>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_dir_casa">Dirección Casa</label>
                                    <input type="text" class="form-control form-control-sm text-xs" name="af_dir_casa" id="af_dir_casa" onkeyup="javascript:this.value=this.value.toUpperCase();" size="100" value="<?= $afiliacion[0]['af_dir_casa']?>" required>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_ciudad_casa">Ciudad de Residencia</label>
                                    <select name="af_ciudad_casa" id="af_ciudad_casa" class="form-control form-control-sm text-xs" placeholder="Ciudad casa" required >
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($ciudades as $ciudad){
                                             echo "<option value='{$ciudad['cod_mun']}'" . (($afiliacion[0]['af_ciudad_casa'] == $ciudad['cod_mun']) ? 'selected' : '') . ">{$ciudad['nom_ciudad']}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_barrio_casa">Barrio</label>
                                    <input type="text" class="form-control form-control-sm text-xs" name="af_barrio_casa" id="af_barrio_casa" placeholder="Barrio" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion[0]['af_barrio_casa']?>" required>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_tel_casa">Tel&eacute;fono Casa</label>
                                    <input type="number" class="form-control form-control-sm text-xs" name="af_tel_casa" id="af_tel_casa" placeholder="Teléfono casa" value="<?= $afiliacion[0]['af_tel_casa']?>">
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_tipo_vivienda">Tipo de Vivienda</label>
                                    <select class="form-control form-control-sm text-xs" name="af_tipo_vivienda" id="af_tipo_vivienda" required>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Vivienda as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_tipo_vivienda'] == $clave) ? 'selected' : '') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_estrato">Estrato</label>
                                    <input type="number" class="form-control form-control-sm text-xs" name="af_estrato" id="af_estrato" min="0" max="6" value="<?= $afiliacion[0]['af_estrato'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_celular">Teléfono M&oacute;vil </label>
                                    <input type="number" class="form-control form-control-sm text-xs" name="af_celular" id="af_celular" placeholder="Móvil Contacto" value="<?= $afiliacion[0]['af_celular'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_vehiculo">¿Posee Vehículo? </label>
                                    <select id="af_vehiculo" name="af_vehiculo" class="form-control form-control-sm text-xs" required>
                                       <option value="">Seleccione ...</option>
                                       <option value="N"<?= ($afiliacion[0]['af_vehiculo'] == 'N') ? 'selected' : ''  ?>>No</option>
                                       <option value="S"<?= ($afiliacion[0]['af_vehiculo'] == 'S') ? 'selected' : ''  ?>>Si</option>
                                    </select>
                                 </div>
                              </div>
                               <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_email">Correo Electr&oacute;nico Personal</label>
                                    <input type="email" class="form-control form-control-sm text-xs" name="af_email" id="af_email" placeholder="Correo Electrónico Personal" value="<?= $afiliacion[0]['af_email'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_profesion">Profesi&oacute;n</label>
                                    <input type="text" class="form-control form-control-sm text-xs" name="af_profesion" id="af_profesion" placeholder="Profesión del Asociado" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion[0]['af_profesion'] ?>" required>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>

                     <div class="card card-primary card-tabs" style="width:100%">
                        <div class="card-header p-0 pt-1">
                           <div class="col-12">
                              <h6 class="text-sm">INFORMACIÓN LABORAL</h6>
                           </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                           <div class="form-row">
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_tipo_trabajador">Tipo de Trabajador</label>
                                    <input type="text" name="af_tipo_trabajador" id="af_tipo_trabajador" class="form-control form-control-sm text-xs" value="<?php
                                          foreach ($TipoTrabajador as $clave => $valor) {
                                             if ($afiliacion[0]['af_tipo_trabajador'] == $clave){
                                                echo $valor;
                                                break; 
                                             }                                       
                                          }
                                       ?>" readonly>
                                 </div>                  
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_empresa_id">Empresa Grupo S.C.A.R.E.</label>
                                    <select name="af_empresa_id" id="af_empresa_id" class="form-control form-control-sm text-xs" placeholder='Empresa' onchange="verifEmp(this.value);" required>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Empresas as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_empresa_id'] == $clave) ? 'selected' : '') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_fecha_ing_trabajo">Fecha de Ingreso a la Empresa</label>
                                    <div class="input-group">
                                       <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                       <input class="form-control form-control-sm text-xs" id="af_fecha_ing_trabajo" name="af_fecha_ing_trabajo" type="date" value="<?= $afiliacion[0]['af_fecha_ing_trabajo'] ?>" required>
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_ciudad_trabajo">Ciudad de Trabajo</label>
                                    <select name="af_ciudad_trabajo" id="af_ciudad_trabajo" class="form-control form-control-sm text-xs" placeholder="Ciudad" required >
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($ciudades as $ciudad) {
                                             echo "<option value='{$ciudad['cod_mun']}'" . (($afiliacion[0]['af_ciudad_trabajo'] == $ciudad['cod_mun']) ? 'selected' : '') . ">{$ciudad['nom_ciudad']}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>                  
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_dependencia">Dependencia</label>
                                    <input type="text" id="af_dependencia" name="af_dependencia" class="form-control form-control-sm text-xs" maxlength="100" placeholder="Dependencia" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion[0]['af_dependencia'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_cargo">Cargo</label>
                                    <input type="text" name="af_cargo" id="af_cargo" class="form-control form-control-sm text-xs" placeholder="Cargo" onkeyup="javascript:this.value=this.value.toUpperCase();" maxlength="100" value="<?= $afiliacion[0]['af_cargo'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_tel_oficina">Tel&eacute;fono Oficina</label>
                                    <input type="text" name="af_tel_oficina" id="af_tel_oficina" class="form-control form-control-sm text-xs" placeholder="Teléfono Oficina" value="<?= $afiliacion[0]['af_tel_oficina'] ?>">
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_ext_tel_oficina">Extensi&oacute;n Tel&eacute;fono Oficina</label>
                                    <input type="number" name="af_ext_tel_oficina" id="af_ext_tel_oficina" class="form-control form-control-sm text-xs" placeholder="Extensión Teléfono Oficina" value="<?= $afiliacion[0]['af_ext_tel_oficina'] ?>">
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_email_oficina">Correo Empresarial</label>
                                    <input type="email" name="af_email_oficina" id="af_email_oficina" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" placeholder="Correo Empresarial" value="<?= $afiliacion[0]['af_email_oficina'] ?>" required >
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_tipo_cta_banco">Tipo de Cuenta Bancaria</label>
                                    <select name="af_tipo_cta_banco" id="af_tipo_cta_banco" class="form-control form-control-sm text-xs" placeholder="Tipo de Cuenta Bancaria" required >
                                       <option value="">Seleccione ...</option>
                                       <option value="A" <?= ($afiliacion[0]['af_tipo_cta_banco'] == 'A') ? 'selected' : ''  ?>>Ahorros</option>
                                       <option value="C" <?= ($afiliacion[0]['af_tipo_cta_banco'] == 'C') ? 'selected' : ''  ?>>Corriente</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_nom_banco">Banco</label>
                                    <input type="text" name="af_nom_banco" id="af_nom_banco" class="form-control form-control-sm text-xs" placeholder="Nombre banco" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion[0]['af_nom_banco'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_num_cta_banco">N&uacute;mero de Cuenta Bancaria</label>
                                    <input type="text" name="af_num_cta_banco" id="af_num_cta_banco" class="form-control form-control-sm text-xs" placeholder="Número de Cuenta Bancaria" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion[0]['af_num_cta_banco'] ?>" required>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>

                     <div class="card card-primary card-tabs" style="width:100%">
                        <div class="card-header p-0 pt-1">
                           <div class="col-12">
                              <h6 class="text-sm">INFORMACIÓN FINANCIERA</h6>
                           </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                           <div class="form-row">
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_salario">Salario Básico Mensual</label>
                                    <input type="number" name="af_salario" id="af_salario" class="form-control form-control-sm text-xs" placeholder="Sueldo"  min="<?php ($afiliacion[0]['af_tipo_trabajador'] == 1)? 1:0 ?>" value="<?= $afiliacion[0]['af_salario'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_ingresos">Ingresos Mensuales</label>
                                    <input type="number" name="af_ingresos" id="af_ingresos" class="form-control form-control-sm text-xs" min="0"  placeholder="Ingresos Mensuales" value="<?= $afiliacion[0]['af_ingresos'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_egresos">Egresos Mensuales</label>
                                    <input type="number" name="af_egresos" id="af_egresos" class="form-control form-control-sm text-xs" placeholder="Egresos Mensuales"  min="0" value="<?= $afiliacion[0]['af_egresos'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_otros_ingresos">Otros Ingresos</label>
                                    <input type="number" name="af_otros_ingresos" id="af_otros_ingresos" class="form-control form-control-sm text-xs"  placeholder="Otros Ingresos" min="0" required onblur="verifOtrosIng(this.value);" value="<?= $afiliacion[0]['af_otros_ingresos'] ?>">
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_otros_ingresos_concepto">Concepto Otros Ingresos</label>
                                    <input type="text" name="af_otros_ingresos_concepto" id="af_otros_ingresos_concepto" class="form-control form-control-sm text-xs" placeholder="Concepto Otros Ingresos" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion[0]['af_otros_ingresos_concepto'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-2">
                                 <div class="form-group">
                                    <label for="af_activos">Activos</label>
                                    <input type="number" name="af_activos" id="af_activos" class="form-control form-control-sm text-xs" placeholder="Activos"  min="0" value="<?= $afiliacion[0]['af_activos'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-2">
                                 <div class="form-group">
                                    <label for="af_pasivos">Pasivos</label>
                                    <input type="number" name="af_pasivos" class="form-control form-control-sm text-xs" id="af_pasivos" placeholder="Pasivos" min="0" value="<?= $afiliacion[0]['af_pasivos'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-2">
                                 <div class="form-group">
                                    <label for="af_declara_renta">¿Declara renta?</label>
                                    <select id="af_declara_renta" name="af_declara_renta" class="form-control form-control-sm text-xs" required>
                                       <option value="">Seleccione...</option>
                                       <option value="N"<?= ($afiliacion[0]['af_declara_renta'] == 'N') ? 'selected' : ''  ?>>No</option>
                                       <option value="S"<?= ($afiliacion[0]['af_declara_renta'] == 'S') ? 'selected' : ''  ?>>Si</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                     <div class="card card-primary card-tabs" style="width:100%">
                        <div class="card-header p-0 pt-1">
                           <div class="col-12">
                              <h6 class="text-sm">INFORMACIÓN CÓNYUGE E HIJOS</h6>
                           </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                           <div class="form-row">
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_nom_conyuge">Nombre C&oacute;nyuge</label>
                                    <input type="text" placeholder="Nombre Cónyuge" class="form-control form-control-sm text-xs" id="af_nom_conyuge" name="af_nom_conyuge" onkeyup="javascript:this.value=this.value.toUpperCase();" onblur="verifConyuge();" value="<?= $afiliacion[0]['af_nom_conyuge'] ?>">
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_doc_conyuge">C&eacute;dula C&oacute;nyuge</label>
                                    <input type="number" placeholder="Cédula Cónyuge" class="form-control form-control-sm text-xs" id="af_doc_conyuge" name="af_doc_conyuge" value="<?= $afiliacion[0]['af_doc_conyuge'] ?>" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_nom_h1">Nombre Hijo(a)</label>
                                    <input type="text" placeholder="Nombre Hijo(a)" class="form-control form-control-sm text-xs" id="af_nom_h1" name="af_nom_h1" onkeyup="javascript:this.value=this.value.toUpperCase();" onblur="verifHijo('h1');" value="<?= $afiliacion[0]['af_nom_h1'] ?>">
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_num_doc_h1">N&uacute;mero Identificaci&oacute;n</label>
                                    <input type="number" placeholder="Número Identificación" class="form-control form-control-sm text-xs" id="af_num_doc_h1" name="af_num_doc_h1" value="<?= $afiliacion[0]['af_num_doc_h1'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_fecha_nac_h1">Fecha de Nacimiento</label>
                                    <div class="input-group">
                                       <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                       <input class="form-control form-control-sm text-xs" id="af_fecha_nac_h1" name="af_fecha_nac_h1" type="date" value="<?= $afiliacion[0]['af_fecha_nac_h1'] ?>" readonly />
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_escolaridad_h1">Nivel Educativo</label>
                                    <select name="af_escolaridad_h1" class="form-control form-control-sm text-xs" id="af_escolaridad_h1" readonly>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Escolaridad as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_escolaridad_h1'] == $clave) ? 'selected' : '') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_nom_h2">Nombre Hijo(a)</label>
                                    <input type="text" placeholder="Nombre Hijo(a)" class="form-control form-control-sm text-xs" id="af_nom_h2" name="af_nom_h2" onkeyup="javascript:this.value=this.value.toUpperCase();" onblur="verifHijo('h2');" value="<?= $afiliacion[0]['af_nom_h2'] ?>">
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_num_doc_h2">N&uacute;mero Identificaci&oacute;n</label>
                                    <input type="number" placeholder="Número Identificación" class="form-control form-control-sm text-xs" id="af_num_doc_h2" name="af_num_doc_h2" value="<?= $afiliacion[0]['af_num_doc_h2'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_fecha_nac_h2">Fecha de Nacimiento</label>
                                    <div class="input-group">
                                       <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                       <input class="form-control form-control-sm text-xs" id="af_fecha_nac_h2" name="af_fecha_nac_h2" type="date" value="<?= $afiliacion[0]['af_fecha_nac_h2'] ?>" readonly />
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_escolaridad_h2">Nivel Educativo</label>
                                    <select name="af_escolaridad_h2" class="form-control form-control-sm text-xs" id="af_escolaridad_h2" readonly>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Escolaridad as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_escolaridad_h2'] == $clave) ? 'selected' : '') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_nom_h3">Nombre Hijo(a)</label>
                                    <input type="text" placeholder="Nombre Hijo(a)" class="form-control form-control-sm text-xs" id="af_nom_h3" name="af_nom_h3" onkeyup="javascript:this.value=this.value.toUpperCase();" onblur="verifHijo('h3');" value="<?= $afiliacion[0]['af_nom_h3'] ?>">
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_num_doc_h3">N&uacute;mero Identificaci&oacute;n</label>
                                    <input type="number" placeholder="Número Identificación" class="form-control form-control-sm text-xs" id="af_num_doc_h3" name="af_num_doc_h3" value="<?= $afiliacion[0]['af_num_doc_h3'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_fecha_nac_h3">Fecha de Nacimiento</label>
                                    <div class="input-group">
                                       <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                       <input class="form-control form-control-sm text-xs" id="af_fecha_nac_h3" name="af_fecha_nac_h3" type="date" value="<?= $afiliacion[0]['af_fecha_nac_h3'] ?>" readonly />
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_escolaridad_h3">Nivel Educativo</label>
                                    <select name="af_escolaridad_h3" class="form-control form-control-sm text-xs" id="af_escolaridad_h3" readonly>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Escolaridad as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_escolaridad_h3'] == $clave) ? 'selected' : '') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_nom_h4">Nombre Hijo(a)</label>
                                    <input type="text" placeholder="Nombre Hijo(a)" class="form-control form-control-sm text-xs" id="af_nom_h4" name="af_nom_h4" onkeyup="javascript:this.value=this.value.toUpperCase();" onblur="verifHijo('h4');" value="<?= $afiliacion[0]['af_nom_h4'] ?>">
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_num_doc_h4">N&uacute;mero Identificaci&oacute;n</label>
                                    <input type="number" placeholder="Número Identificación" class="form-control form-control-sm text-xs" id="af_num_doc_h4" name="af_num_doc_h4" value="<?= $afiliacion[0]['af_num_doc_h4'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_fecha_nac_h4">Fecha de Nacimiento</label>
                                    <div class="input-group">
                                       <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                       <input class="form-control form-control-sm text-xs" id="af_fecha_nac_h4" name="af_fecha_nac_h4" type="date" value="<?= $afiliacion[0]['af_fecha_nac_h4'] ?>" readonly />
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_escolaridad_h4">Nivel Educativo</label>
                                    <select name="af_escolaridad_h4" class="form-control form-control-sm text-xs" id="af_escolaridad_h4" readonly>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Escolaridad as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_escolaridad_h4'] == $clave) ? 'selected' : '') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_nom_h5">Nombre Hijo(a)</label>
                                    <input type="text" placeholder="Nombre Hijo(a)" class="form-control form-control-sm text-xs" id="af_nom_h5" name="af_nom_h5" onkeyup="javascript:this.value=this.value.toUpperCase();" onblur="verifHijo('h5');" value="<?= $afiliacion[0]['af_nom_h5'] ?>">
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_num_doc_h5">N&uacute;mero Identificaci&oacute;n</label>
                                    <input type="number" placeholder="Número Identificación" class="form-control form-control-sm text-xs" id="af_num_doc_h5" name="af_num_doc_h5" value="<?= $afiliacion[0]['af_num_doc_h5'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_fecha_nac_h5">Fecha de Nacimiento</label>
                                    <div class="input-group">
                                       <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                                       <input class="form-control form-control-sm text-xs" id="af_fecha_nac_h5" name="af_fecha_nac_h5" type="date" value="<?= $afiliacion[0]['af_fecha_nac_h5'] ?>" readonly />
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-3">
                                 <div class="form-group">
                                    <label for="af_escolaridad_h5">Nivel Educativo</label>
                                    <select name="af_escolaridad_h5" class="form-control form-control-sm text-xs" id="af_escolaridad_h5" readonly>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Escolaridad as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_escolaridad_h5'] == $clave) ? 'selected' : '') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>

                     <div class="card card-primary card-tabs" style="width:100%">
                        <div class="card-header p-0 pt-1">
                           <div class="col-12">
                              <h6 class="text-sm">INFORMACIÓN BENEFICIARIOS. En caso de fallecimiento indique los beneficiarios y el porcentaje correspondiente de cada uno</h6>
                           </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_nom_b1">Beneficiario</label>
                                    <input type="text" placeholder="Nombre completo beneficiario" class="form-control form-control-sm text-xs" id="af_nom_b1" name="af_nom_b1" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion[0]['af_nom_b1'] ?>" required>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_tipo_relacion_b1">Parentesco</label>
                                    <select name="af_tipo_relacion_b1" class="form-control form-control-sm text-xs" required >
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Parentesco as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_tipo_relacion_b1'] == $clave) ? 'selected':'') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_porc_b1">Porcentaje</label>
                                    <input type="number" placeholder="Porcentaje" class="form-control form-control-sm text-xs" min="1" max="100" id="af_porc_b1" name="af_porc_b1" value="<?= $afiliacion[0]['af_porc_b1'] ?>" required>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_nom_b2">Beneficiario</label>
                                    <input type="text" placeholder="Nombre completo beneficiario" class="form-control form-control-sm text-xs" id="af_nom_b2" name="af_nom_b2" onkeyup="javascript:this.value=this.value.toUpperCase();" onblur="verifBeneficiario('b2');" value="<?= $afiliacion[0]['af_nom_b2'] ?>">
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_tipo_relacion_b2">Parentesco</label>
                                    <select name="af_tipo_relacion_b2" id="af_tipo_relacion_b2" class="form-control form-control-sm text-xs" readonly >
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Parentesco as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_tipo_relacion_b2'] == $clave) ? 'selected':'') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_porc_b2">Porcentaje</label>
                                    <input type="number" placeholder="Porcentaje" class="form-control form-control-sm text-xs" min="1" max="100" id="af_porc_b2" name="af_porc_b2" value="<?= $afiliacion[0]['af_porc_b2'] ?>" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_nom_b3">Beneficiario</label>
                                    <input type="text" placeholder="Nombre completo beneficiario" class="form-control form-control-sm text-xs" id="af_nom_b3" name="af_nom_b3" onkeyup="javascript:this.value=this.value.toUpperCase();" onblur="verifBeneficiario('b3');" value="<?= $afiliacion[0]['af_nom_b3'] ?>">
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_tipo_relacion_b3">Parentesco</label>
                                    <select name="af_tipo_relacion_b3" id="af_tipo_relacion_b3" class="form-control form-control-sm text-xs" readonly>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Parentesco as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_tipo_relacion_b3'] == $clave) ? 'selected':'') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_porc_b3">Porcentaje</label>
                                    <input type="number" placeholder="Porcentaje" class="form-control form-control-sm text-xs" min="1" max="100" id="af_porc_b3" name="af_porc_b3" value="<?= $afiliacion[0]['af_porc_b3'] ?>" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_nom_b4">Beneficiario</label>
                                    <input type="text" placeholder="Nombre completo beneficiario" class="form-control form-control-sm text-xs" id="af_nom_b4" name="af_nom_b4" onkeyup="javascript:this.value=this.value.toUpperCase();" onblur="verifBeneficiario('b4');" value="<?= $afiliacion[0]['af_nom_b4'] ?>">
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_tipo_relacion_b4">Parentesco</label>
                                    <select name="af_tipo_relacion_b4" id="af_tipo_relacion_b4" class="form-control form-control-sm text-xs" readonly>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Parentesco as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_tipo_relacion_b4'] == $clave) ? 'selected':'') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_porc_b4">Porcentaje</label>
                                    <input type="number" placeholder="Porcentaje" class="form-control form-control-sm text-xs" min="1" max="100" id="af_porc_b4" name="af_porc_b4" value="<?= $afiliacion[0]['af_porc_b4'] ?>" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_nom_b5">Beneficiario</label>
                                    <input type="text" placeholder="Nombre completo beneficiario" class="form-control form-control-sm text-xs" id="af_nom_b5" name="af_nom_b5" onkeyup="javascript:this.value=this.value.toUpperCase();" onblur="verifBeneficiario('b5');" value="<?= $afiliacion[0]['af_nom_b5'] ?>">
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_tipo_relacion_b5">Parentesco</label>
                                    <select name="af_tipo_relacion_b5" id="af_tipo_relacion_b5" class="form-control form-control-sm text-xs" readonly>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($Parentesco as $clave => $valor) {
                                             echo "<option value='{$clave}'" . (($afiliacion[0]['af_tipo_relacion_b5'] == $clave) ? 'selected':'') . ">{$valor}</option>";
                                          }
                                       ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_porc_b5">Porcentaje</label>
                                    <input type="number" placeholder="Porcentaje" class="form-control form-control-sm text-xs" min="1" max="100" id="af_porc_b5" name="af_porc_b5" value="<?= $afiliacion[0]['af_porc_b5'] ?>" readonly>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                     <div class="card card-primary card-tabs" style="width:100%">
                        <div class="card-header p-0 pt-1">
                           <div class="col-12">
                              <h6 class="text-sm">DECLARACIÓN DE PERSONAS PUBLICAMENTE EXPUESTAS (P.E.P)</h6>
                           </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_recursos_publicos">¿Maneja recursos públicos?</label>
                                    <select id="af_recursos_publicos" name="af_recursos_publicos" class="form-control form-control-sm text-xs" required>
                                       <option value="">Seleccione...</option>
                                       <option value="N"<?= (($afiliacion[0]['af_recursos_publicos'] == 'N') ? 'selected':'')?>>No</option>
                                       <option value="S"<?= (($afiliacion[0]['af_recursos_publicos'] == 'S') ? 'selected':'')?>>Si</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_poder_publico">¿Tiene grado de poder público?</label>
                                    <select id="af_poder_publico" name="af_poder_publico" class="form-control form-control-sm text-xs" required>
                                       <option value="">Seleccione...</option>
                                       <option value="N"<?= (($afiliacion[0]['af_poder_publico'] == 'N') ? 'selected':'')?>>No</option>
                                       <option value="S"<?= (($afiliacion[0]['af_poder_publico'] == 'S') ? 'selected':'')?>>Si</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_familia_pep">¿Tiene familia P.E.P.?</label>
                                    <select id="af_familia_pep" name="af_familia_pep" class="form-control form-control-sm text-xs" required>
                                       <option value="">Seleccione...</option>
                                       <option value="N"<?= (($afiliacion[0]['af_familia_pep'] == 'N') ? 'selected':'')?>>No</option>
                                       <option value="S"<?= (($afiliacion[0]['af_familia_pep'] == 'S') ? 'selected':'')?>>Si</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_cargo_act_pub">¿Desempeña o ha desempeñado en los últimos 24 meses cargos o actividades públicas?</label>
                                    <select id="af_cargo_act_pub" name="af_cargo_act_pub" class="form-control form-control-sm text-xs" onchange="verifCargoPub(this.value);" required >
                                       <option value="">Seleccione...</option>
                                       <option value="N"<?= (($afiliacion[0]['af_cargo_act_pub'] == 'N') ? 'selected':'')?>>No</option>
                                       <option value="S"<?= (($afiliacion[0]['af_cargo_act_pub'] == 'S') ? 'selected':'')?>>Si</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_cargo_act_pub_cuales">¿Cuáles?</label>
                                    <textarea rows="4" placeholder="Escriba el detalle" class="form-control form-control-sm text-xs" id="af_cargo_act_pub_cuales" name="af_cargo_act_pub_cuales" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion[0]['af_cargo_act_pub_cuales'] ?>" readonly> </textarea>
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_recon_pub">¿Tiene o goza de reconocimiento público?</label>
                                    <select id="af_recon_pub" name="af_recon_pub" class="form-control form-control-sm text-xs" onchange="verifReconPub(this.value);" required>
                                       <option value="">Seleccione...</option>
                                       <option value="N"<?= (($afiliacion[0]['af_recon_pub'] == 'N') ? 'selected':'')?>>No</option>
                                       <option value="S"<?= (($afiliacion[0]['af_recon_pub'] == 'S') ? 'selected':'')?>>Si</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="af_recon_pub_cual">¿Cuál?</label>
                                    <textarea rows="4" class="form-control form-control-sm text-xs" id="af_recon_pub_cual" name="af_recon_pub_cual" placeholder="Escriba el detalle" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion[0]['af_recon_pub_cual'] ?>" readonly>
                                    </textarea>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     
                     <div class="card card-primary card-tabs" style="width:100%">
                        <div class="card-header p-0 pt-1">
                           <div class="col-12">
                              <h6 class="text-sm">OPERACIONES EN MONEDA EXTRANJERA</h6>
                           </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_moneda_ext">¿Realiza operaciones en moneda extranjera?</label>
                                    <select id="af_moneda_ext" name="af_moneda_ext" class="form-control form-control-sm text-xs" required >
                                       <option value="">Seleccione...</option>
                                       <option value="N"<?= (($afiliacion[0]['af_moneda_ext'] == 'N') ? 'selected':'')?>>No</option>
                                       <option value="S"<?= (($afiliacion[0]['af_moneda_ext'] == 'S') ? 'selected':'')?>>Si</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_cuenta_ext">¿Posee cuentas en moneda extranjera?</label>
                                    <select id="af_cuenta_ext" name="af_cuenta_ext" class="form-control form-control-sm text-xs" onchange="verifCtaExt(this.value);">
                                       <option value="">Seleccione...</option>
                                       <option value="N"<?= (($afiliacion[0]['af_cuenta_ext'] == 'N') ? 'selected':'')?>>No</option>
                                       <option value="S"<?= (($afiliacion[0]['af_cuenta_ext'] == 'S') ? 'selected':'')?>>Si</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_cuenta_ext_pais">Pa&iacute;s</label>
                                    <input type="text" placeholder="País" class="form-control form-control-sm text-xs" id="af_cuenta_ext_pais" name="af_cuenta_ext_pais" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion[0]['af_cuenta_ext_pais'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_cuenta_ext_banco">Banco</label>
                                    <input type="text" placeholder="Banco" class="form-control form-control-sm text-xs" id="af_cuenta_ext_banco" name="af_cuenta_ext_banco" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $afiliacion[0]['af_cuenta_ext_banco'] ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="af_cuenta_ext_num">N&uacute;mero de cuenta</label>
                                    <input type="text" placeholder="Número de cuenta" class="form-control form-control-sm text-xs" id="af_cuenta_ext_num" name="af_cuenta_ext_num" value="<?= $afiliacion[0]['af_cuenta_ext_num'] ?>" readonly>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  <?= form_close() ?>
                  <div class="form-group">
                     <a class="btn btn-default btn-sm" href="<?= base_url('home') ?>">Cerrar</a>
                     <button form="afiliacion-editar" type="submit" class="btn btn-primary btnsubmit btn-sm">Actualizar</button>
                  </div>
               </div>
            </div>
         </div>
         <!-- /.container-fluid -->
      </div>
      <!-- /.content -->
   </div>
<!-- Content Wrapper. Contains page content -->
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
   <script src="<?= base_url('js/Afiliacion/edit.js') ?>" type="text/javascript"></script>
   <script>
      function cargaCiudad(idDpto){
         $.ajax({type:"GET",
            url:"afiliacion/consciudad",
            data:{idDpto: idDpto},
            dataType:"json",
            success: function (response) {
               document.getElementById("af_ciudad_exp_doc").innerHTML = response.success;
            }
         });
      }

      function verifConyuge() {
         if ($('#af_nom_conyuge').val() ==''){
            $('#af_doc_conyuge').removeAttr("required");
            $('#af_doc_conyuge').val(null);
            $('#af_doc_conyuge').prop("readonly", true);
         }else{
            $('#af_doc_conyuge').prop("readonly", false);
            $('#af_doc_conyuge').prop("required", true);
         }
      }

      function verifHijo(h) {
         var c1='#af_nom_' + h;
         var c2='#af_num_doc_' + h;
         var c3='#af_fecha_nac_' + h;
         var c4='#af_escolaridad_' + h;

         if ($(c1).val() ==''){
            $(c2).prop("required", false);
            $(c3).prop("required", false);
            $(c4).prop("required", false);
            $(c2).val(null);
            $(c3).val(null);
            $(c4).val(null);
            $(c2).prop("readonly", true);
            $(c3).prop("readonly", true);
            $(c4).prop("readonly", true);      
         }else{
            $(c2).prop("readonly", false);
            $(c3).prop("readonly", false);
            $(c4).prop("readonly", false);
            $(c2).prop("required", true);
            $(c3).prop("required", true);
            $(c4).prop("required", true);
         }
      }

      function verifBeneficiario(b) {
         var c1='#af_nom_' + b;
         var c2='#af_tipo_relacion_' + b;
         var c3='#af_porc_' + b;

         if ($(c1).val() ==''){
            $(c2).prop("required", false);
            $(c3).prop("required", false);
            $(c2).val(null);
            $(c3).val(null);
            $(c2).prop("readonly", true);
            $(c3).prop("readonly", true);      
         }else{
            $(c2).prop("readonly", false);
            $(c3).prop("readonly", false);
            $(c2).prop("required", true);
            $(c3).prop("required", true);
            $(c4).prop("required", true);
         }
      }

      function verifReconPub(val) {
         if (val =='S'){
            $('#af_recon_pub_cual').prop("readonly", false);
            $('#af_recon_pub_cual').prop("required", true);
         }else{
            $('#af_recon_pub_cual').val(null);
            $('#af_recon_pub_cual').prop("required", false);
            $('#af_recon_pub_cual').prop("readonly", true);
         }
      }

      function verifCargoPub(val) {
         if (val =='S'){
            $('#af_cargo_act_pub_cuales').prop("readonly", false);
            $('#af_cargo_act_pub_cuales').prop("required", true);
         }else{
            $('#af_cargo_act_pub_cuales').val(null);
            $('#af_cargo_act_pub_cuales').prop("required", false);
            $('#af_cargo_act_pub_cuales').prop("readonly", true);
         }
      }

      function verifOtrosIng(val) {
         if (val > 0){
            $('#af_otros_ingresos_concepto').prop("readonly", false);
            $('#af_otros_ingresos_concepto').prop("required", true);
         }else{
            $('#af_otros_ingresos_concepto').val(null);
            $('#af_otros_ingresos_concepto').prop("required", false);
            $('#af_otros_ingresos_concepto').prop("readonly", true);
         }
      }

      function verifCtaExt(val) {
         if (val =='S'){
            $('#af_cuenta_ext_pais').prop("readonly", false);
            $('#af_cuenta_ext_banco').prop("readonly", false);
            $('#af_cuenta_ext_num').prop("readonly", false);
            
            $('#af_cuenta_ext_pais').prop("required", true);
            $('#af_cuenta_ext_banco').prop("required", true);
            $('#af_cuenta_ext_num').prop("required", true);
         }else{
            $('#af_cuenta_ext_pais').val(null);
            $('#af_cuenta_ext_banco').val(null);
            $('#af_cuenta_ext_num').val(null);
            
            $('#af_cuenta_ext_pais').prop("required", false);
            $('#af_cuenta_ext_banco').prop("required", false);
            $('#af_cuenta_ext_num').prop("required", false);

            $('#af_cuenta_ext_pais').prop("readonly", true);
            $('#af_cuenta_ext_banco').prop("readonly", true);
            $('#af_cuenta_ext_num').prop("readonly", true);
         }
      }

      function verifEmp(val) {
         if (val !='5'){
            $('#af_fecha_ing_trabajo').prop("readonly", false);
            $('#af_ciudad_trabajo').prop("readonly", false);
            $('#af_dependencia').prop("readonly", false);
            $('#af_cargo').prop("readonly", false);
            $('#af_tel_oficina').prop("readonly", false);
            $('#af_ext_tel_oficina').prop("readonly", false);
            $('#af_email_oficina').prop("readonly", false);

            $('#af_fecha_ing_trabajo').prop("required", true);
            $('#af_ciudad_trabajo').prop("required", true);
            $('#af_dependencia').prop("required", true);
            $('#af_cargo').prop("required", true);
            $('#af_tel_oficina').prop("required", true);
            $('#af_email_oficina').prop("required", true);

         }else{
            $('#af_fecha_ing_trabajo').prop("required", false);
            $('#af_ciudad_trabajo').prop("required", false);
            $('#af_dependencia').prop("required", false);
            $('#af_cargo').prop("required", false);
            $('#af_tel_oficina').prop("required", false);
            $('#af_email_oficina').prop("required", false);


            $('#af_fecha_ing_trabajo').prop("readonly", true);
            $('#af_ciudad_trabajo').prop("readonly", true);
            $('#af_dependencia').prop("readonly", true);
            $('#af_cargo').prop("readonly", true);
            $('#af_tel_oficina').prop("readonly", true);
            $('#af_ext_tel_oficina').prop("readonly", true);
            $('#af_email_oficina').prop("readonly", true);
         }
      }

   </script>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<div class="viewmodal"></div>
<?= $this->endSection() ?>
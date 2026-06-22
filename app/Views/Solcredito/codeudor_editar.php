<div class="modal fade" id="codeudor-editar-modal" data-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-xl">
      <div class="modal-content">
         <div class="modal-header">
            <h6 class="modal-title" id="exampleModalLabel">Codeudores de la Solicitud de Crédito</h6>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body text-xs">
            <?= form_open_multipart('solcredito/update_codeudor', ['id' => 'codeudor-editar']) ?>
            <input type="hidden" name="_method" value="PUT" />
            <input name="id" id="id" type="hidden" class="form-control" value="<?= $codeudor['id'] ?>" readonly>
            
<!-- Inicio Info del Solicitante -->
            <div class="form-row">
               <div class="card card-primary card-tabs">
                  <div class="card-header p-0 pt-1">
                     <div class="col-12">
                        <h6 class="text-sm">INFORMACIÓN DEL CODEUDOR</h6>
                     </div>
                  </div>
                  <div class="card-body">
                     <div class="form-row">
                        <div class="col-md-3">
                           <label for="sol_tipo_doc">Tipo Documento</label>
                           <select class="form-control form-control-sm text-xs" name="sol_tipo_doc" id="sol_tipo_doc" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($TipoDoc as $clave => $valor) { ?>
                              <option value="<?= $clave ?>" <?= (($codeudor['sol_tipo_doc'] == $clave)? 'selected':'') ?>><?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_num_doc">No. identificación</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="sol_num_doc" name="sol_num_doc" value="<?= $codeudor['sol_num_doc'] ?>" onblur="revCodeudor(this.value);" required>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-md-3">
                           <label for="sol_nombre1">1er Nombre</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="sol_nombre1" name="sol_nombre1" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_nombre1'] ?>" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_nombre2">2do Nombre</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="sol_nombre2" name="sol_nombre2" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_nombre2'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_apellido1">1er Apellido</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="sol_apellido1" name="sol_apellido1" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_apellido1'] ?>" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_apellido2">2do Apellido</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="sol_apellido2" name="sol_apellido2" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_apellido2'] ?>" >
                        </div>
                        <div class="col-md-3">
                           <label for="sol_fecha_exp_doc">Fecha Expedición</label>
                           <input type="date" class="form-control form-control-sm text-xs" id="sol_fecha_exp_doc" name="sol_fecha_exp_doc" value="<?= $codeudor['sol_fecha_exp_doc'] ?>" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_pais_exp_doc">Pais Expedición</label>
                           <select class="form-control form-control-sm text-xs" name="sol_pais_exp_doc" id="sol_pais_exp_doc" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($Paises as $clave => $valor) { ?>
                              <option value="<?= $clave ?>" <?= (($codeudor['sol_pais_exp_doc'] == $clave)? 'selected':'') ?>><?= $valor ?></option>
                              <?php } ?>   
                           </select>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_dpto_exp_doc">Depto. Expedición</label>
                           <select class="form-control form-control-sm text-xs" name="sol_dpto_exp_doc" id="sol_dpto_exp_doc" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($departamentos as $depto){ ?>
                              <option value="<?= $depto['cod_dpto'] ?>" <?= (($codeudor['sol_dpto_exp_doc'] == $depto['cod_dpto'])? 'selected':'') ?>><?= $depto['nom_dpto'] ?></option>
                                       <?php } ?>
                           </select>   
                        </div>
                        <div class="col-md-3">
                           <label for="sol_ciudad_exp_doc">Ciudad Expedición</label>
                           <select class="form-control form-control-sm text-xs" name="sol_ciudad_exp_doc" id="sol_ciudad_exp_doc" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($ciudades as $ciudad) { ?>
                              <option value="<?= $ciudad['cod_mun'] ?>" <?= (($codeudor['sol_ciudad_exp_doc'] == $ciudad['cod_mun'])? 'selected':'') ?>><?= $ciudad['nom_ciudad']?></option>
                                       <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_fecha_nac">Fecha Nacimiento</label>
                           <div class="input-group">
                              <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                              <input type="date" class="form-control form-control-sm text-xs" id="sol_fecha_nac" name="sol_fecha_nac" value="<?= $codeudor['sol_fecha_nac'] ?>" required>
                           </div>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_ciudad_nac">Lugar de Nacimiento</label>
                           <input type="text" name="sol_ciudad_nac" id="sol_ciudad_nac" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_ciudad_nac'] ?>"required>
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
                           <input type="text" class="form-control form-control-sm text-xs" name="sol_dir_casa" id="sol_dir_casa" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_dir_casa'] ?>" required>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_ciudad_casa">Ciudad de Residencia</label>
                           <select name="sol_ciudad_casa" id="sol_ciudad_casa" class="form-control form-control-sm text-xs" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($ciudades as $ciudad){ ?>
                              <option value="<?= $ciudad['cod_mun'] ?>" <?= (($codeudor['sol_ciudad_casa'] == $ciudad['cod_mun'])? 'selected':'') ?>><?= $ciudad['nom_ciudad'] ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_estado_civil">Estado Civil</label>
                           <select class="form-control form-control-sm text-xs" name="sol_estado_civil" id="sol_estado_civil" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($EstCivil as $clave => $valor) { ?>
                              <option value="<?= $clave ?>" <?= (($codeudor['sol_estado_civil'] == $clave)? 'selected':'') ?>><?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_num_hijos">No. Hijos</label>
                           <input type="number" name="sol_num_hijos" id="sol_num_hijos" class="form-control form-control-sm text-xs" min="0" value="<?= $codeudor['sol_num_hijos'] ?>" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_personas_cargo">Personas a cargo</label>
                           <input type="number" class="form-control form-control-sm text-xs" name="sol_personas_cargo" id="sol_personas_cargo" min="0" value="<?= $codeudor['sol_personas_cargo'] ?>" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_tel_casa">Tel&eacute;fono</label>
                           <input type="number" class="form-control form-control-sm text-xs" name="sol_tel_casa" id="sol_tel_casa" value="<?= $codeudor['sol_tel_casa'] ?>">
                        </div>
                        <div class="col-md-2">
                           <label for="sol_tipo_vivienda">Tipo de Vivienda</label>
                           <select class="form-control form-control-sm text-xs" name="sol_tipo_vivienda" id="sol_tipo_vivienda" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($Vivienda as $clave => $valor) { ?>
                              <option value="<?= $clave ?>" <?= (($codeudor['sol_tipo_vivienda'] == $clave)? 'selected':'') ?>><?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_estrato">Estrato</label>
                           <input type="number" class="form-control form-control-sm text-xs" name="sol_estrato" id="sol_estrato" min="0" max="6" value="<?= $codeudor['sol_estrato'] ?>" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_celular">Celular</label>
                           <input type="number" class="form-control form-control-sm text-xs" name="sol_celular" id="sol_celular" value="<?= $codeudor['sol_celular'] ?>" required>
                        </div>

                        <div class="col-md-6">
                           <label for="sol_email">Correo Electr&oacute;nico Personal</label>
                           <input type="email" class="form-control form-control-sm text-xs" name="sol_email" id="sol_email" placeholder="Correo Electrónico Personal" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_email'] ?>" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_entrega_correo">Envio de Correo</label>
                           <select class="form-control form-control-sm text-xs" name="sol_entrega_correo" id="sol_entrega_correo" required>
                              <option value="">Seleccione...</option>
                              <option value="F" <?= (($codeudor['sol_entrega_correo'] == 'F')? 'selected':'') ?>>Física</option>
                              <option value="E" <?= (($codeudor['sol_entrega_correo'] == 'E')? 'selected':'') ?>>Email</option>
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
                           <input type="text" name="sol_empresa_id" id="sol_empresa_id" class="form-control form-control-sm text-xs" placeholder='Nombre Empresa' onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_empresa_id'] ?>" required>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_fecha_ing_trabajo">Fecha de Ingreso</label>
                           <div class="input-group">
                              <div class="input-group-addon"><i class="fa-fode-calendar"></i></div>
                              <input class="form-control form-control-sm text-xs" id="sol_fecha_ing_trabajo" name="sol_fecha_ing_trabajo" type="date" value="<?= $codeudor['sol_fecha_ing_trabajo'] ?>" required>
                           </div>
                        </div>

                        <div class="col-md-4">
                           <label for="sol_ciudad_trabajo">Ciudad de Trabajo</label>
                           <select name="sol_ciudad_trabajo" id="sol_ciudad_trabajo" class="form-control form-control-sm text-xs"  required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($ciudades as $ciudad) { ?>
                              <option value="<?= $ciudad['cod_mun'] ?>" <?= (($codeudor['sol_ciudad_trabajo'] == $ciudad['cod_mun'])? 'selected':'') ?>><?= $ciudad['nom_ciudad'] ?></option>
                              <?php } ?>
                           </select>
                        </div>                  
                        <div class="col-md-4">
                           <label for="sol_dependencia">Dependencia</label>
                           <input type="text" id="sol_dependencia" name="sol_dependencia" class="form-control form-control-sm text-xs" maxlength="100" placeholder="Dependencia" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_dependencia'] ?>" required>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_profesion">Profesión</label>
                           <input type="text" name="sol_profesion" id="sol_profesion" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" maxlength="50" value="<?= $codeudor['sol_profesion'] ?>" required>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_cargo">Cargo</label>
                           <input type="text" name="sol_cargo" id="sol_cargo" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" maxlength="100" value="<?= $codeudor['sol_cargo'] ?>" required>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-md-3">
                           <label for="sol_tel_oficina">Tel&eacute;fono Oficina</label>
                           <input type="text" name="sol_tel_oficina" id="sol_tel_oficina" class="form-control form-control-sm text-xs" value="<?= $codeudor['sol_tel_oficina'] ?>" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_ext_tel_oficina">Extensi&oacute;n</label>
                           <input type="number" name="sol_ext_tel_oficina" id="sol_ext_tel_oficina" class="form-control form-control-sm text-xs" value="<?= $codeudor['sol_ext_tel_oficina'] ?>">
                        </div>
                        <div class="col-md-6">
                           <label for="sol_email_oficina">Correo Empresarial</label>
                           <input type="email" name="sol_email_oficina" id="sol_email_oficina" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_email_oficina'] ?>" required>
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
                           <input type="text" name="sol_salario" id="sol_salario" class="form-control form-control-sm text-xs" onkeypress="mascara(this,cpf)" onblur="fTotIngresos();" value="<?= number_format($codeudor['sol_salario']) ?>" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_honorarios">Honorarios</label>
                           <input type="text" name="sol_honorarios" id="sol_honorarios" class="form-control form-control-sm text-xs" onkeypress="mascara(this,cpf)" onblur="fTotIngresos();" value="<?= number_format($codeudor['sol_honorarios']) ?>" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_otros_ingresos">Otros Ingresos</label>
                           <input type="text" name="sol_otros_ingresos" id="sol_otros_ingresos" class="form-control form-control-sm text-xs" onkeypress="mascara(this,cpf)" onblur="fTotIngresos();" value="<?= number_format($codeudor['sol_otros_ingresos']) ?>" required>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_otros_ingresos_concepto">Concepto Otros Ingresos</label>
                           <input type="text" name="sol_otros_ingresos_concepto" id="sol_otros_ingresos_concepto" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_otros_ingresos_concepto'] ?>" >
                        </div>
                        <div class="col-md-2">
                           <label for="sol_tot_ingresos">Total Ingresos</label>
                           <input type="text" name="sol_tot_ingresos" id="sol_tot_ingresos" class="form-control form-control-sm text-xs" onkeypress="mascara(this,cpf)" value="<?= number_format($codeudor['sol_tot_ingresos']) ?>" readonly>
                        </div>
                     </div>
                     <h6 class="text-sm">EGRESOS</h6>
                     <div class="form-row">
                        <div class="col-md-2">
                           <label for="sol_gasto_familia">Gastos Familiares</label>
                           <input type="text" name="sol_gasto_familia" id="sol_gasto_familia" class="form-control form-control-sm text-xs" onkeypress="mascara(this,cpf)" onblur="fTotEgresos();" value="<?= number_format($codeudor['sol_gasto_familia']) ?>" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_gasto_financiero">Gastos Financieros</label>
                           <input type="text" name="sol_gasto_financiero" class="form-control form-control-sm text-xs" id="sol_gasto_financiero" onkeypress="mascara(this,cpf)" onblur="fTotEgresos();" value="<?= number_format($codeudor['sol_gasto_financiero']) ?>" required>
                        </div>
                        <div class="col-md-2">
                           <label for="sol_otros_gastos">Otros Gastos</label>
                           <input type="text" name="sol_otros_gastos" id="sol_otros_gastos" class="form-control form-control-sm text-xs" onkeypress="mascara(this,cpf)" onblur="fTotEgresos();" value="<?= number_format($codeudor['sol_otros_gastos']) ?>" required>
                        </div>
                        <div class="col-md-4">
                           <label for="sol_otros_gastos_concepto">Concepto Otros Gastos</label>
                           <input type="text" name="sol_otros_gastos_concepto" id="sol_otros_gastos_concepto" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_otros_gastos_concepto'] ?>">
                        </div>
                        <div class="col-md-2">
                           <label for="sol_tot_egresos">Total Egresos</label>
                           <input type="text" name="sol_tot_egresos" id="sol_tot_egresos" class="form-control form-control-sm text-xs" onkeypress="mascara(this,cpf)" value="<?= number_format($codeudor['sol_tot_egresos']) ?>" readonly>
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
                           <input type="text" name="sol_tipo_inm" class="form-control form-control-sm text-xs" id="sol_tipo_inm" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_tipo_inm'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_dir_inm">Dirección</label>
                           <input type="text" name="sol_dir_inm" id="sol_dir_inm" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_dir_inm'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_ciudad_inm">Ciudad</label>
                           <input type="text" name="sol_ciudad_inm" id="sol_ciudad_inm" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_ciudad_inm'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_barrio_inm">Barrio</label>
                           <input type="text" name="sol_barrio_inm" id="sol_barrio_inm" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_barrio_inm'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_valor_inm">Valor inmueble</label>
                           <input type="text" name="sol_valor_inm" class="form-control form-control-sm text-xs" id="sol_valor_inm" onkeypress="mascara(this,cpf)" value="<?= number_format($codeudor['sol_valor_inm']) ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_hipoteca_inm">Valor Hipoteca</label>
                           <input type="text" name="sol_hipoteca_inm" class="form-control form-control-sm text-xs" id="sol_hipoteca_inm" onkeypress="mascara(this,cpf)" value="<?= number_format($codeudor['sol_hipoteca_inm']) ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_saldo_hipot_inm">Saldo Hipoteca</label>
                           <input type="text" name="sol_saldo_hipot_inm" class="form-control form-control-sm text-xs" id="sol_saldo_hipot_inm" onkeypress="mascara(this,cpf)" value="<?= number_format($codeudor['sol_saldo_hipot_inm']) ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_entidad_hipot_inm">Entidad</label>
                           <input type="text" name="sol_entidad_hipot_inm" class="form-control form-control-sm text-xs" id="sol_entidad_hipot_inm" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_entidad_hipot_inm'] ?>">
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
                           <input type="text" name="sol_placa_vehiculo" class="form-control form-control-sm text-xs" id="sol_placa_vehiculo" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_placa_vehiculo'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_tipo_vehiculo">Tipo</label>
                           <input type="text" name="sol_tipo_vehiculo" id="sol_tipo_vehiculo" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_tipo_vehiculo'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_marca_vehiculo">Marca</label>
                           <input type="text" name="sol_marca_vehiculo" id="sol_marca_vehiculo" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_marca_vehiculo'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_linea_vehiculo">Línea</label>
                           <input type="text" name="sol_linea_vehiculo" id="sol_linea_vehiculo" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_linea_vehiculo'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_modelo_vehiculo">Modelo</label>
                           <input type="number" name="sol_modelo_vehiculo" class="form-control form-control-sm text-xs" id="sol_modelo_vehiculo" min="0" value="<?= $codeudor['sol_modelo_vehiculo'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_valor_vehiculo">Valor Vehiculo</label>
                           <input type="text" name="sol_valor_vehiculo" class="form-control form-control-sm text-xs" id="sol_valor_vehiculo" onkeypress="mascara(this,cpf)" value="<?= number_format($codeudor['sol_valor_vehiculo']) ?>">
                        </div>   
                        <div class="col-md-3">
                           <label for="sol_pignora_vehiculo">Pignorado</label>
                           <select name="sol_pignora_vehiculo" id="sol_pignora_vehiculo" class="form-control form-control-sm text-xs">
                              <option value="">Seleccione...</option>
                              <option value="S" <?= (($codeudor['sol_pignora_vehiculo'] =='S')? 'selected':'') ?>>SI</option>
                              <option value="N" <?= (($codeudor['sol_pignora_vehiculo'] =='N')? 'selected':'') ?>>NO</option>
                           </select>
                        </div>
                        <div class="col-md-6">
                           <label for="sol_ent_pignora_vehiculo">Entidad</label>
                           <input type="text" name="sol_ent_pignora_vehiculo" id="sol_ent_pignora_vehiculo" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_ent_pignora_vehiculo'] ?>">
                        </div>

                        <div class="col-md-3">
                           <label for="sol_saldo_cred_vehiculo">Saldo Crédito</label>
                           <input type="text" name="sol_saldo_cred_vehiculo" class="form-control form-control-sm text-xs" id="sol_saldo_cred_vehiculo" onkeypress="mascara(this,cpf)" value="<?= number_format($codeudor['sol_saldo_cred_vehiculo']) ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_cuota_cred_vehiculo">Cuota Crédito</label>
                           <input type="text" name="sol_cuota_cred_vehiculo" id="sol_cuota_cred_vehiculo" class="form-control form-control-sm text-xs" onkeypress="mascara(this,cpf)" value="<?= number_format($codeudor['sol_cuota_cred_vehiculo']) ?>">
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
                           <input type="text" name="sol_refp_nombre" class="form-control form-control-sm text-xs" id="sol_refp_nombre" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_refp_nombre'] ?>" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_refp_telefono">Teléfono</label>
                           <input type="number" name="sol_refp_telefono" id="sol_refp_telefono" class="form-control form-control-sm text-xs" value="<?= $codeudor['sol_refp_telefono'] ?>" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_refp_parentesco">Parentesco</label>
                           <select name="sol_refp_parentesco" id="sol_refp_parentesco" class="form-control form-control-sm text-xs" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($Parentesco as $clave => $valor) { ?>
                              <option value="<?= $clave ?>" <?= (($codeudor['sol_refp_parentesco'] == $clave)? 'selected':'') ?>> <?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_refp_ciudad">Ciudad</label>
                           <input type="text" name="sol_refp_ciudad" id="sol_refp_ciudad" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_refp_ciudad'] ?>" required>
                        </div>
                        <div class="col-md-6">
                           <label for="sol_refp_direccion">Dirección</label>
                           <input type="text" name="sol_refp_direccion" id="sol_refp_direccion" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_refp_direccion'] ?>" required>
                        </div>
                     </div>
                     <h6 class="text-sm">REFERENCIA FAMILIAR DIFERENTE AL CÓNYUGE</h6>
                     <div class="form-row">
                        <div class="col-md-6">
                           <label for="sol_reff_nombre">Nombre</label>
                           <input type="text" name="sol_reff_nombre" class="form-control form-control-sm text-xs" id="sol_reff_nombre" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_reff_nombre'] ?>" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_reff_telefono">Teléfono</label>
                           <input type="number" name="sol_reff_telefono" id="sol_reff_telefono" class="form-control form-control-sm text-xs" value="<?= $codeudor['sol_reff_telefono'] ?>" required>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_reff_parentesco">Parentesco</label>
                           <select name="sol_reff_parentesco" id="sol_reff_parentesco" class="form-control form-control-sm text-xs" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($Parentesco as $clave => $valor) { ?>
                              <option value="<?= $clave ?>" <?= (($codeudor['sol_reff_parentesco'] == $clave)? 'selected':'') ?>> <?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_reff_ciudad">Ciudad</label>
                           <input type="text" name="sol_reff_ciudad" id="sol_reff_ciudad" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_reff_ciudad'] ?>" required>
                        </div>
                        <div class="col-md-6">
                           <label for="sol_reff_direccion">Dirección</label>
                           <input type="text" name="sol_reff_direccion" id="sol_reff_direccion" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_reff_direccion'] ?>" required>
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
                              <option value="<?= $clave ?>" <?= (($codeudor['sol_cony_tipo_doc'] == $clave)? 'selected':'') ?>><?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                        <div class="col-md-3">
                           <label for="sol_cony_num_doc">No. Documento</label>
                           <input type="number" name="sol_cony_num_doc" id="sol_cony_num_doc" class="form-control form-control-sm text-xs" value="<?= $codeudor['sol_cony_num_doc'] ?>">
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-md-6">
                           <label for="sol_cony_nombres">Nombres</label>
                           <input type="text" name="sol_cony_nombres" id="sol_cony_nombres" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_cony_nombres'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_cony_apellido1">Primer Apellido</label>
                           <input type="text" name="sol_cony_apellido1" id="sol_cony_apellido1" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_cony_apellido1'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_cony_apellido2">Segundo Apellido</label>
                           <input type="text" name="sol_cony_apellido2" id="sol_cony_apellido2" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_cony_apellido2'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_cony_celular">Celular</label>
                           <input type="number" name="sol_cony_celular" id="sol_cony_celular" class="form-control form-control-sm text-xs" value="<?= $codeudor['sol_cony_celular'] ?>">
                        </div>
                        <div class="col-md-3">
                           <label for="sol_cony_telefono">Tel. Fijo</label>
                           <input type="number" name="sol_cony_telefono" id="sol_cony_telefono" class="form-control form-control-sm text-xs" value="<?= $codeudor['sol_cony_telefono'] ?>">
                        </div>
                        <div class="col-md-6">
                           <label for="sol_cony_email">Correo Empresarial</label>
                           <input type="email" name="sol_cony_email" id="sol_cony_email" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_cony_email'] ?>">
                        </div>
                        <div class="col-md-4">
                           <label for="sol_cony_empresa">Empresa donde labora</label>
                           <input type="text" name="sol_cony_empresa" id="sol_cony_empresa" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_cony_empresa'] ?>">
                        </div>
                        <div class="col-md-4">
                           <label for="sol_cony_dir_empresa">Dirección</label>
                           <input type="text" name="sol_cony_dir_empresa" id="sol_cony_dir_empresa" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_cony_dir_empresa'] ?>">
                        </div>
                        <div class="col-md-4">
                           <label for="sol_cony_cargo_empresa">Cargo</label>
                           <input type="text" name="sol_cony_cargo_empresa" id="sol_cony_cargo_empresa" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_cony_cargo_empresa'] ?>">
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
                           <input type="text" name="sol_origen_fondos" id="sol_origen_fondos" placeholder="Ingrese una descripción breve" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $codeudor['sol_origen_fondos'] ?>" required>
                        </div>
                     </div>
                     <p class="card-text" style="text-align:justify">2. Tanto mi actividad, profesión u oficio es lícita y la ejerzo dentro del marco legal y los recursos que poseo no provienen de actividades ilícitas de las contempladas en el Código Penal Colombiano. 3. La información que he suministrado en la solicitud y en este documento es veraz y verificable y me obligo a actualizarla anualmente; asi mismo, autorizo para que se realice la verificación de la misma ante las entidades competentes. 4. Los recursos que se deriven del desarrollo de este contrato no se destinarán para lavado de activos y fianciación del terrorismo</p>
                  </div> 
               </div>
               <!-- /.card -->
            </div>
            <div class="form-row">
               <div class="col-md-12">
                  <button type="button" class="btn btn-secondary close-modal btn-sm" data-dismiss="modal">Cancelar</button>
                  <?php
                  if (($solcredito['sol_estado'] == 'D' || $solcredito['sol_estado'] == 'E') && session()->get('admin') != 1){
                  ?>
                  <button type="submit" form="codeudor-editar" class="btn btn-primary btnsubmit btn-sm" name="btnGuardar">Actualizar</button>
                  <?php
                  }
                  ?>
               </div>
            </div>
            <?= form_close() ?>
         </div>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Solcredito/edit_codeudor.js') ?>" type="text/javascript"></script>
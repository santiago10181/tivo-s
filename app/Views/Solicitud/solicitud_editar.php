<div class="modal fade" id="solicitud-editar-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content text-xs">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Solicitudes de Asociados</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <!-- Small boxes (Stat box) -->
            <div class="form-row"> 
               <div class="col-md-12">           
                  <div class="alert alert-warning alert-dismissible">
                     <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                     <h5><i class="icon fas fa-exclamation-triangle"></i> ¡Atención!</h5>
                     La Aprobación de la solicitud está sujeta a las politicas y reglamentación de CORPORATIVO-S. 
                  </div>
               </div>
            </div>
            <?= form_open_multipart('solicitud/update', ['id' => 'solicitud-editar']) ?>
            <input type="hidden" name="_method" value="PUT" />
            <input name="id" id="id" type="hidden" class="form-control" value="<?= $solicitud['id'] ?>" readonly>
            <input name="tipo" id="tipo" type="hidden" class="form-control" value="<?= $solicitud['tipo'] ?>" readonly>
            <div class="form-row">
               <div class="col-md-6">
                  <div class="form-group">
                     <label for="desc_tipo">Tipo de Solicitud</label>
                     <input type="text" class="form-control form-control-sm" name="desc_tipo" id="desc_tipo" value="<?= $tiposolicitud['nombre'] ?>" readonly>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="form-group">
                     <label for="created_at">Fecha de Solicitud</label>
                     <input type="text" class="form-control form-control-sm" name="created_at" id="created_at" value="<?= $solicitud['created_at'] ?>" readonly>
                  </div>
               </div>
            </div>
            <?php
            if ($tiposolicitud['codigo_solicitud'] == 'MAP'){
               //Modificación de Aportes
            ?>
            <div id="div_modAportes">
               <div class="form-row">
                  <div class="col-md-3">
                     <div class="form-group">
                        <label for="af_nombre2">Salario Básico Actual</label>
                        <input type="text" class="form-control form-control-sm" id="salario_basico" name="salario_basico" min="1" value="<?= number_format($solicitud['salario_basico'],0) ?>" readonly>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="form-group">
                        <label for="porc_aportes">Porcentaje de Aportes</label>
                        <input type="number" class="form-control form-control-sm" name="porc_aportes" id="porc_aportes" min="2" max="20" step="1" value="<?= $solicitud['porc_aportes'] ?>" readonly>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="form-group">
                        <label for="valor_aportes">Valor Aportes</label>
                        <input type="text" class="form-control form-control-sm" name="valor_aportes" id="valor_aportes" min="1" value="<?= number_format($solicitud['valor_aportes'],0) ?>"readonly>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="form-group">
                        <label for="fecha_modificacion">Inicio Modificación</label>
                        <input type="date" class="form-control form-control-sm" id="fecha_ini_solicitud" name="fecha_ini_solicitud" value="<?= $solicitud['fecha_ini_solicitud'] ?>" readonly>
                     </div>
                  </div>
               </div>
            </div>
            <?php
            }
            ?>
            <?php
            if ($tiposolicitud['codigo_solicitud'] == 'AUX'){
               //Auxilios Solidarios
            ?>
            <div id="div_auxFondo">
               <div class="form-row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <label for="tipo">Auxilio Fondo Solidario</label>
                        <select class="form-control form-control-sm" name="aux_fondo" id="aux_fondo">
                           <option value="">Seleccione...</option>
                           <?php foreach ($auxilios as $clave => $valor) { ?>
                           <option value="<?= $clave ?>" <?= (($clave == $solicitud['aux_fondo'])? 'selected': '') ?>><?= $valor ?></option>
                           <?php } ?>
                        </select>
                     </div>
                  </div>
               </div>         
            </div>
            <?php
            }
            ?>
            <?php
            if ($tiposolicitud['codigo_solicitud'] == 'BOL'){
               //Boletería y Pasaportes
            ?>
            <div id="div_boleteria">
               <div class="form-row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <label for="tipo_boleteria">Tipo de servicio</label>
                        <select class="form-control form-control-sm" name="tipo_boleteria" id="tipo_boleteria">
                           <option value="">Seleccione...</option>
                           <?php foreach ($boleteria as $clave => $valor) { ?>
                           <option value="<?= $clave ?>" <?= (($clave == $solicitud['tipo_boleteria'])? 'selected': '') ?>><?= $valor ?></option>
                           <?php } ?>
                        </select>
                     </div>
                  </div>
               </div>         
            </div>
            <?php
            }
            ?>
            <?php
            if ($tiposolicitud['codigo_solicitud'] == 'PQR'){
               //Peticiones Quejar, Reclamos, Felicitaciones
            ?>
            <div id="div_qrsr">
               <div class="form-row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <label for="tipo">Tipo de Solicitud</label>
                        <input type="text" class="form-control form-control-sm" name="qrsr" id="qrsr" value="<?php
                           foreach ($qrsr as $clave => $valor) { 
                              if ($clave == $solicitud['qrsr']) {
                                 echo $valor;
                                 break;
                              }
                           }
                        ?>" readonly>                        
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="form-group">
                        <label for="fecha_suceso">Fecha suceso</label>
                        <input type="date" name="fecha_suceso" id="fecha_suceso" class="form-control form-control-sm" value="<?= $solicitud['fecha_suceso'] ?>" readonly>
                     </div>
                  </div>
               </div>
               <div class="form-row">
                  <div class="col-md-12">
                     <div class="form-group">
                        <label for="asunto">Asunto</label>
                        <input type="text" name="asunto" id="asunto" placeholder="Ingrese el asunto (hasta 255 caracteres)" class="form-control form-control-sm" onkeyup="javascript:this.value=this.value.toUpperCase();" value="<?= $solicitud['asunto'] ?>" readonly>
                     </div>
                  </div>
               </div>  
            </div>
            <?php
            }
            ?>
            <?php
            if ($tiposolicitud['cuotas'] == 'S'){
            ?>
            <div id="div_cuotas">
               <div class="form-row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <label for="cuotas">No. Cuotas a descontar por nómina</label>
                        <input type='number' class="form-control form-control-sm" name="cuotas" id="cuotas" min="1" value="<?= $solicitud['cuotas'] ?>" required>
                     </div>
                  </div>
               </div>
            </div>
            <?php
            }
            ?>
<!-- campos comunes a todas las solicitudes -->
            <div class="form-row">
               <div class="col-md-12">
                  <div class="form-group">
                     <label for="descripcion" class="">Descripción de su solicitud (Diligenciar teniendo en cuenta las instrucciones arriba descritas)</label>
                     <textarea name="descripcion" id="descripcion" placeholder="Ingrese una descripción breve (hasta 255 caracteres)" rows="2" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" required><?= $solicitud['descripcion'] ?></textarea>
                  </div>
               </div>
            </div>

            <?php
            if($solicitud['estado'] != 'P'){
               //Solicitud Ya presentada. Mostrar Resultados de la Revisión
            ?>
            <div class="form-row"> 
               <div class="col-md-12">                 
                  <div class="card card-primary card-tabs">
                     <div class="card-header p-0 pt-1">
                        <div class="col-md-12">
                           <h6 class="text-sm">RESULTADO REVISIÓN POR CORPORATIVO-S</h6>
                        </div>
                     </div>
                     <div class="card-body">
                        <div class="form-row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="estado">Estado de la Solicitud</label>
                                 <input type="text" class="form-control form-control-sm" name="estado" id="estado" value="<?php 
                                 if ($solicitud['estado'] == 'P'){
                                    echo 'POR REVISAR';
                                 }elseif ($solicitud['estado'] == 'A'){
                                    echo 'APROBADA';
                                 }elseif ($solicitud['estado'] == 'N'){
                                    echo 'NEGADA';
                                 }elseif ($solicitud['estado'] == 'D'){
                                    echo 'DEVUELTA';
                                 }elseif ($solicitud['estado'] == 'C'){
                                    echo 'CONTABILIZADA';
                                 }
                                 ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="fecha_revision" class="">Fecha Revisión</label>
                                 <input type="text" name="fecha_revision" id="fecha_revision" class="form-control form-control-sm" value="<?= $solicitud['fecha_revision'] ?>" readonly>
                              </div>
                           </div>
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="fec_contabilizada" class="">Fecha Contabilización</label>
                                 <input type="text" name="fec_contabilizada" id="fec_contabilizada" class="form-control form-control-sm" value="<?= $solicitud['fec_contabilizada'] ?>" readonly>
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-md-12">
                              <div class="form-group">
                                 <label for="obs_revision" class="">Observaciones</label>
                                 <textarea name="obs_revision" id="obs_revision" rows="2" class="form-control form-control-sm" readonly><?= $solicitud['obs_revision'] ?>
                                 </textarea>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?php
            }
            ?>
            <div class="form-row">
               <div class="col-md-12">
                  <div class="card card-primary card-tabs">
                     <div class="card-header p-0 pt-1">
                        <div class="col-md-12">
                           <h6 class="text-sm">ARCHIVO ADJUNTO</h6>
                        </div>
                     </div>
                     <div class="card-body">
                        <div class="form-row">
                           <div class="col-md-12">
                              <div class="form-group">
                                 <?php
                                    if ($solicitud['archivo_adjunto'] <>null){
                                 ?>
                                 <a href="<?= base_url('/uploads/solicitud/' . $solicitud['archivo_adjunto']) ?>" class="nav-link"><?= $solicitud['archivo_adjunto'] ?></a>
                                 <?php
                                    }
                                 ?>
                              </div>
                              <?php
                                 if ($solicitud['archivo_adjunto'] <>null){
                              ?>
                              <iframe id="pdfadjunto" src="<?= base_url('/uploads/solicitud/' . $solicitud['archivo_adjunto']) ?>"  width="100%" height="500px"></iframe>
                              <?php
                                 }
                              ?>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <!-- /.card -->
<!-- Fin campos comunes a todas las solicitudes -->
            <?= form_close() ?>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary close-modal" data-dismiss="modal">Cerrar</button>
            <?php
            if (($solicitud['estado'] == 'D') && (session()->get('admin') != 1 && session()->get('af_activo'))){
            ?>
            <button type="submit" form="solicitud-editar" class="btn btn-primary btnsubmit btn-sm" name="btnPresentar">Grabar y Presentar</button>
            <?php
            }
            ?>
         </div>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Solicitud/edit.js') ?>" type="text/javascript"></script>
<?= $this->extend('layouts/master') ?>
<?= $this->section('titulo') ?>
Retiro de Asociados
<?= $this->endSection() ?>
<?= $this->section('contenido') ?>
<!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper text-xs">
      <!-- Content Header (Page header) -->
      <div class="content-header">
         <div class="container-fluid">
            <div class="row mb-2">
               <div class="col-sm-6">
                  <h6 class="m-0">Solicitud de Retiro de Asociados</h6>
               </div><!-- /.col -->
            </div><!-- /.row -->
         </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->
      <!-- Main content -->
      <div class="content">
         <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
               <!-- left column -->
               <div class="col-md-12">
                  <!-- form start -->
                  <?= form_open('afiliacion/retirar_af', ['id' => 'afiliacion-retirar']) ?>
                  <input name="id" id="id" type="hidden" class="form-control" value="<?= $afiliacion[0]['id'] ?>" readonly>
                  <input name="otra_cuenta" id="otra_cuenta" type="hidden" value="0">
                  <input name="reintegro_aut" id="reintegro_aut" type="hidden" value="0">

                     <!-- general form elements -->
                     <div class="form-row">
                        <div class="col-md-3">
                           <div class="form-group">
                              <label for="af_fecha_retiro">Fecha de Retiro</label>
                              <input type="date" class="form-control form-control-sm text-xs" id="af_fecha_retiro" name="af_fecha_retiro" value="<?= date("Y-m-d") ?>" required>
                           </div>
                        </div>
                        <div class="col-xs-6 col-md-6">
                           <div class="form-group">
                              <label for="af_motivo_retiro">Motivo del retiro</label>
                              <input type="text" class="form-control form-control-sm text-xs" id="af_motivo_retiro" name="af_motivo_retiro" placeholder="Indique brevemente el motivo del retiro" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                           </div>
                        </div>  
                     </div>
                     <div class="form-row">
                        <div class="col-md-6">
                           <div class="checkbox">
                              <label style="font-size: 14px;"><input type="checkbox" name="af_ret_reingreso_aut" id="af_ret_reingreso_aut" onclick="handleClick1(this);"> ¿Realizar reintegro automático en tres (3) meses?</label>
                           </div>
                        </div>
                     </div>

                     <div class="form-row">
                        <div class="col-md-6">
                           <div class="checkbox">
                              <label style="font-size: 14px;"><input type="checkbox" name="af_ret_usar_cuenta_reg" id="af_ret_usar_cuenta_reg" onclick="handleClick(this);"> ¿Usar otra cuenta bancaria para consignar devolución de aportes?</label>
                           </div>
                        </div>
                     </div>
                     <div id="cta_consign">
                        <div class="form-row">
                           <div class="col-md-4">
                              <div class="form-group">
                                 <label for="af_ret_num_cuenta">Número de cuenta</label>
                                 <input type="text" class="form-control form-control-sm text-xs" id="af_ret_num_cuenta" name="af_ret_num_cuenta">
                              </div>
                           </div>
                           <div class="col-md-6">
                              <div class="form-group">
                                 <label for="af_ret_banco">Banco</label>
                                 <input type="text" placeholder="Nombre de la entidad bancaria" class="form-control form-control-sm text-xs" id="af_ret_banco" name="af_ret_banco" onkeyup="javascript:this.value=this.value.toUpperCase();">
                              </div>
                           </div>
                        </div>
                        <div class="form-row">
                           <div class="col-xs-6 col-md-4">
                              <div class="form-group">
                                 <label for="af_ret_tip_cuenta">Tipo de Cuenta</label>
                                 <select name="af_ret_tip_cuenta" id="af_ret_tip_cuenta" class="form-control form-control-sm text-xs">
                                    <option value="" selected>Seleccione ...</option>
                                    <option value="A">Ahorros</option>
                                    <option value="C">Corriente</option>
                                 </select>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="card card-primary">
                        <div class="card-header">
                           <h3 class="card-title"></h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                           <p class="card-text" style="text-align:justify">Nota: Se recuerda al Asociado los Estatutos Articulo. 33 Devolución de Aportes “Los Asociados que pierdan la calidad de tales por cualquier motivo, tendrán derecho a que la Cooperativa les devuelva el valor de los aportes, afectados proporcionalmente en caso de que exista pérdida, y las demás sumas que resulten a su favor, de conformidad con la Ley y deducidas sus obligaciones pendientes. Dicha cancelación se deberá efectuar dentro de los 90 días siguientes a la fecha que se decretó la perdida de la calidad de Asociado”.</p>
                        </div>
                     </div>
                     <!-- /.card -->
                  <?= form_close() ?>
                  <button form="afiliacion-retirar" type="submit" class="btn btn-primary btn-sm btnsubmit">Enviar</button>
               </div>
            </div>
         </div>
         <!-- /.container-fluid -->
      </div>
      <!-- /.content -->
   </div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
   <script>
      $(document).ready(function() {
         $('#cta_consign').hide();
         $.fx.speeds._default = 1000;
      });

      function handleClick(cb) {
         if (cb.checked == true){
            $('#otra_cuenta').val('1');
            $('#af_ret_num_cuenta').prop("required", true);
            $('#af_ret_banco').prop("required", true);
            $('#af_ret_tip_cuenta').prop("required", true);
            $('#cta_consign').show();
         }else{
            $('#otra_cuenta').val('0');
            $('#af_ret_num_cuenta').removeAttr("required");
            $('#af_ret_banco').removeAttr("required");
            $('#af_ret_tip_cuenta').removeAttr("required");
            $('#af_ret_num_cuenta').val(null);
            $('#af_ret_banco').val(null);
            $('#af_ret_tip_cuenta').val(null);
            $('#cta_consign').hide();
         }
      }

      function handleClick1(cb) {
         if (cb.checked == true){
            $('#reintegro_aut').val('1');
         }else{
            $('#reintegro_aut').val('0');
         }
      }
   </script>
   <script src="<?= base_url('js/Afiliacion/retirar.js') ?>" type="text/javascript"></script>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<div class="viewmodal"></div>
<?= $this->endSection() ?>
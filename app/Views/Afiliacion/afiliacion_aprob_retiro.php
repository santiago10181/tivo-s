<div class="modal fade" id="afiliacion-aprob_retiro-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Solicitud de Retiro de Asociados</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <?= form_open('afiliacion/ap_retiro_af', ['id' => 'afiliacion-aprob_retiro']) ?>
            <input name="id" id="id" type="hidden" class="form-control form-control-sm" value="<?= $id ?>" readonly>
            <!-- general form elements -->
            <div class="form-row">
               <div class="col-xs-6 col-md-4">
                  <div class="form-group">
                     <label for="af_fecha_solicitud_retiro">Fecha de Solicitud</label>
                     <input type="text" class="form-control form-control-sm" id="af_fecha_solicitud_retiro" name="af_fecha_solicitud_retiro" value="<?= $af_fecha_solicitud_retiro ?>" readonly>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-xs-6 col-md-4">
                  <div class="form-group">
                     <label for="af_fecha_retiro">Fecha de Retiro</label>
                     <input type="date" class="form-control form-control-sm" id="af_fecha_retiro" name="af_fecha_retiro" value="<?= $af_fecha_retiro ?>" readonly>
                  </div>
               </div>
               <div class="col-xs-6 col-md-8">
                  <div class="form-group">
                     <label for="af_motivo_retiro">Motivo del retiro</label>
                     <input type="text" class="form-control form-control-sm" id="af_motivo_retiro" name="af_motivo_retiro" placeholder="Indique brevemente el motivo del retiro" value="<?= $af_motivo_retiro ?>"readonly >
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-6">
                  <div class="checkbox">
                     <label><input type="checkbox" name="af_ret_reingreso_aut" id="af_ret_reingreso_aut" <?= ($af_ret_reingreso_aut == '1') ? 'checked': '' ?> readonly> ¿Realizar reintegro automático en tres (3) meses?</label>
                  </div>
               </div>
               <div class="col-md-6">
                  <div class="form-group">
                     <label for="af_fecha_reingreso_aut">Fecha Reingreso Calculada</label>
                     <input type="date" class="form-control form-control-sm" id="af_fecha_reingreso_aut" name="af_fecha_reingreso_aut" value="<?= $af_fecha_reingreso_aut ?>" readonly>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-xs-12 col-md-12">
                  <div class="checkbox">
                     <label><input type="checkbox" name="af_ret_usar_cuenta_reg" id="af_ret_usar_cuenta_reg" <?= ($af_ret_usar_cuenta_reg == '1') ? 'checked': '' ?> readonly> ¿Usar otra cuenta bancaria para consignar devolución de aportes?</label>
                  </div>
               </div>
            </div>
            <div id="cta_consign">
               <div class="form-row">
                  <div class="col-xs-6 col-md-6">
                     <div class="form-group">
                        <label for="af_ret_num_cuenta">Número de cuenta</label>
                        <input type="text" class="form-control form-control-sm" id="af_ret_num_cuenta" name="af_ret_num_cuenta" value="<?= $af_ret_num_cuenta ?>" readonly>
                     </div>
                  </div>
                  <div class="col-xs-6 col-md-6">
                     <div class="form-group">
                        <label for="af_ret_banco">Banco</label>
                        <input type="text" class="form-control form-control-sm" id="af_ret_banco" name="af_ret_banco" value="<?= $af_ret_banco ?>" readonly>
                     </div>
                  </div>
               </div>
               <div class="form-row">
                  <div class="col-xs-6 col-md-4">
                     <div class="form-group">
                        <label for="af_ret_tip_cuenta">Tipo de Cuenta</label>
                        <input type="text" class="form-control form-control-sm" id="af_ret_tip_cuenta" name="af_ret_tip_cuenta" value="<?php ($af_ret_tip_cuenta == 'A') ? 'AHORROS' : 'CORRIENTE' ?>" readonly>
                     </div>
                  </div>
               </div>
            </div>
            <?= form_close() ?>
            <button form="afiliacion-aprob_retiro" type="submit" class="btn btn-primary btnsubmit btn-sm">Aprobar Retiro</button>
         </div>
      </div>
   </div>
   <!-- /.content -->
</div>
<script>

   $("#afiliacion-aprob_retiro").submit(function (e) {
      e.preventDefault();
      var r = confirm("¿Está seguro de Solicitar el Retiro como asociado?");      
      if (r === true) {
         $.ajax({
            type: "POST",
            url: $(this).attr("action"),
            data: $(this).serialize(),
            dataType: "json",

            beforeSend: function () {
               $(".btnsubmit").attr("disable", "disabled");
               $(".btnsubmit").html('<i class="fa fa-spin fa-spinner"></i>');
            },
         
            success: function (response) {
               $("#afiliacion-aprob_retiro-modal").modal("hide");
               if (response.success) {
                  $(".cuadro-alertas").html(
                     `<div class="alert alert-success alert-dismissible fade show" role="alert">
                     ${response.success}
                     <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                     </div>`
                  );
                  table.ajax.reload();
               }
               if (response.error) {
                  $(".cuadro-alertas").html(
                     `<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        ${response.error}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                           <span aria-hidden="true">&times;</span>
                        </button>
                     </div>`
                  );
               }
            },
         
            error: function (xhr, ajaxOption, thrownError) {
               alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
            },
         });
      }
      return false;
   });
</script>
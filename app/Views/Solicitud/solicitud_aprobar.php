<div class="modal fade" id="solicitud-aprobar-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Aprobar la solicitud del Asociado </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <h4 class="card-title">¡Atención! </h4>
            <h6> Está a punto de Aprobar/Negar/Devolver la solicitud : </h6>
            <h5><?= '#' . $id ?></h5>
            <?= form_open('solicitud/aprobar_solicitud', ['id' => 'solicitud-aprobar']) ?>
            <input type="hidden" name="_method" value="PUT" readonly />
            <input name="id" type="hidden" class="form-control" value="<?= $id ?>" readonly>
            <div class="form-row">
               <div class="col-md-6">
                  <div class="form-group">
                     <label for="estado">Resultado de la revisión</label>
                     <select id="estado" name="estado" class="form-control form-control-sm"required>
                        <option value="">Seleccione...</option>
                        <option value="A">Aprobada</option>
                        <option value="N">Negada</option>
                        <option value="D">Devuelta para corrección</option>
                     </select>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-12">
                  <div class="form-group">
                     <label for="obs_revision" class="">Observaciones sobre la revisión</label>
                     <textarea name="obs_revision" id="obs_revision" placeholder="Descripción breve (hasta 255 caracteres)" rows="2" class="form-control form-control-sm" onkeyup="javascript:this.value=this.value.toUpperCase();"required></textarea>
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
            <button form="solicitud-aprobar" id="btnSubmit" type="submit" class="btn btn-danger btnsubmit btn-sm">Enviar</button>
            <?= form_close() ?>
         </div>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Solicitud/aprobar.js') ?>" type="text/javascript"></script>
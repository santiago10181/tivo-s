<div class="modal fade" id="solcredito-aprobar-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg text-xs">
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
            <?= form_open('solcredito/aprobar_solicitud', ['id' => 'solcredito-aprobar']) ?>
            <input type="hidden" name="_method" value="PUT" readonly />
            <input name="id" type="hidden" class="form-control" value="<?= $id ?>" readonly>
            <div class="form-row">
               <div class="col-md-6">
                  <div class="form-group">
                     <label for="sol_estado">Aprobar/Negar/Devolver la Solicitud?</label>
                     <select id="sol_estado" name="sol_estado" class="form-control form-control-sm" required>
                        <option value="">Seleccione...</option>
                        <option value="A">Aprobada</option>
                        <option value="N">Negada</option>
                        <option value="D">Devuelta para corrección</option>

                     </select>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-3">
                  <div class="form-group">
                     <label for="sol_valor_aprobado">Valor Aprobado</label>
                     <input type="text" name="sol_valor_aprobado" id="sol_valor_aprobado" class="form-control form-control-sm" onkeypress="mascara(this,cpf)" required>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-12">
                  <div class="form-group">
                     <label for="sol_observacion" class="">Observaciones sobre la revisión</label>
                     <textarea name="sol_observacion" id="sol_observacion" placeholder="Descripción breve (hasta 255 caracteres)" rows="2" class="form-control form-control-sm" onkeyup="javascript:this.value=this.value.toUpperCase();" required></textarea>
                  </div>
               </div>
            </div>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-warning btn-sm" data-dismiss="modal">Cancelar</button>
            <button form="solcredito-aprobar" id="btnSubmit" type="submit" class="btn btn-danger btnsubmit btn-sm">Enviar</button>
         </div>
         <?= form_close() ?>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Solcredito/aprobar.js') ?>" type="text/javascript"></script>
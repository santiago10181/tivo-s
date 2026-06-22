<div class="modal fade" id="solcredito-contabilizar-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-md text-xs">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Contabilización de la solicitud de Crédito</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <h4 class="card-title">¡Atención! </h4>
            <h6> Está a punto de Cambiar el Estado de la solicitud : </h6>
            <h5><?= '#' . $id ?> a CONTABILIZADA</h5>
            <?= form_open('solcredito/contabilizar_solicitud', ['id' => 'solcredito-contabilizar']) ?>
            <input type="hidden" name="_method" value="PUT" readonly />
            <input name="id" type="hidden" class="form-control" value="<?= $id ?>" readonly>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-warning btn-sm" data-dismiss="modal">Cancelar</button>
            <button form="solcredito-contabilizar" id="btnSubmit" type="submit" class="btn btn-danger btnsubmit btn-sm">Enviar</button>
         </div>
         <?= form_close() ?>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Solcredito/contabilizar.js') ?>" type="text/javascript"></script>
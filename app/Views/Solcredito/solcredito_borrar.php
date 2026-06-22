<div class="modal fade" id="solcredito-borrar-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content text-center">
         <div class="modal-header">
            <h5 class="modal-title">Eliminar Solicitud de Crédito</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <h4 class="card-title">¡Atención!</h4>
            <h6>Esta a punto de eliminar borrador de Solicitud de crédito</h6>
            <h6><?= '#' . $id . ' ' ?></h6>
            <h6>Se perderán todos los datos ingresados</h6>
            <?= form_open('solcredito/delete', ['id' => 'solcredito-borrar']) ?>
            <input type="hidden" name="_method" value="DELETE" readonly />
            <input name="id" type="hidden" class="form-control" value="<?= $id ?>" readonly>
            <button type="button" class="btn btn-warning btn-sm" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger btn-sm btnsubmit">Aceptar</button>
            <?= form_close() ?>
         </div>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Solcredito/delete.js') ?>" type="text/javascript"></script>
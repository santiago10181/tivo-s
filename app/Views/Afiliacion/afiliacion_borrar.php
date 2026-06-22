<div class="modal fade" id="afiliacion-borrar-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content text-center">
         <div class="modal-header">
            <h5 class="modal-title"><?= $deleted_at == null ? 'Desactivar' : 'Activar' ?> registro </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <h5>¡ATENCIÓN! Está a pundo de <?= $deleted_at == null ? 'Desactivar' : 'Activar' ?> el registro: </h5>
            <h5><?= '#' . $id . ' - Num. Doc. ' . $af_num_doc . ' Nombres: ' . $af_nombre1 . ' ' . $af_apellido1 ?></h5>
            <?= form_open('afiliacion/delete', ['id' => 'afiliacion-borrar']) ?>
            <input type="hidden" name="_method" value="DELETE" readonly />
            <input name="id" type="hidden" class="form-control" value="<?= $id ?>" readonly>
            <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger btnsubmit">Aceptar</button>
            <?= form_close() ?>
         </div>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Afiliacion/delete.js') ?>" type="text/javascript"></script>
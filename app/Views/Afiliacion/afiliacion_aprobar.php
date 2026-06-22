<div class="modal fade" id="afiliacion-aprobar-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content text-center">
         <div class="modal-header">
            <h5 class="modal-title">Aprobar Solicitud de Afiliación</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <h4 class="card-title">¡Atención!</h4>
            <h5>Está a punto de APROBAR la solicitud de Afiliación No.: <?= $id ?></h5>
            <?= form_open('afiliacion/accept', ['id' => 'afiliacion-aprobar']) ?>
            <input type="hidden" name="_method" value="POST" readonly />
            <input name="id" type="hidden" class="form-control" value="<?= $id ?>" readonly>
            <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-danger btnsubmit">Aceptar</button>
            <?= form_close() ?>
         </div>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Afiliacion/accept.js') ?>" type="text/javascript"></script>
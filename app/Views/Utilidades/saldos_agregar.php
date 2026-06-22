<div class="modal fade" id="saldos-agregar-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Cargar Archivos de Saldos</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <?= form_open_multipart('agregar_saldos', ['id' => 'saldos-agregar']) ?>
            <div class="form-row">
               <div class="col-md-6">
                  <div class="form-group">
                     <label for="anno" class="">Año</label>
                     <input type="text" name="anno" id="anno" class="form-control" value="<?= $anno ?>" readonly>
                  </div>
               </div>
               <div class="col-md-3">
                  <div class="form-group">
                     <label for="mes" class="">Mes</label>
                     <input type="text" name="mes" id="mes" class="form-control" value="<?= str_pad($mes, 2, "0", STR_PAD_LEFT) ?>" readonly>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-6">
                  <div class="form-group">
                     <label for="file_saldos">Archivo de Saldos</label>
                     <div class="input-group">
                        <div class="custom-file">
                           <input type="file" class="custom-file-input input-sm" name="file_saldos" id="file_saldos" accept=".jar" required>
                           <label class="custom-file-label" for="file_saldos">Seleccione archivo</label>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <?= form_close() ?>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary close-modal" data-dismiss="modal">Cancelar</button>
            <button form="saldos-agregar" type="submit" class="btn btn-primary btnsubmit">Cargar</button>
         </div>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Utilidades/saldos_cargar.js') ?>" type="text/javascript"></script>
<div class="modal fade" id="tiposolicitud-editar-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Modificar Tipo de Solicitud/Servicio</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <?= form_open('tiposolicitud/update', ['id' => 'tiposolicitud-editar']) ?>
            <input type="hidden" name="_method" value="PUT" />
            <input name="id" id="id-edit" type="hidden" class="form-control" value="<?= $id ?>" readonly>
            <div class="form-row">
               <div class="col-md-12">
                  <div class="form-group">
                     <label for="nombre" class="">Nombre</label>
                     <input name="nombre" id="nombre" placeholder="Ingrese el nombre" type="text" class="form-control form-control-sm" value="<?= $nombre ?>" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-12">
                  <div class="form-group">
                     <label for="descripcion" class="">Descripción</label>
                     <textarea name="descripcion" id="descripcion" placeholder="Ingrese una descripción breve (hasta 255 caracteres)" rows="2" class="form-control form-control-sm" required><?= $descripcion ?></textarea>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-4">
                  <div class="form-group">
                     <label for="dias_maximo" class="">Máximo días</label>
                     <input type="number" name="dias_maximo" id="dias_maximo" min="1" class="form-control form-control-sm" value="<?= $dias_maximo ?>" required>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="form-group">
                     <label for="requiere_archivo">¿Requiere adjuntar Archivo?</label>
                     <select id="requiere_archivo" name="requiere_archivo" class="form-control form-control-sm" required >
                        <option value="">Seleccione...</option>
                        <option value="N"<?= (($requiere_archivo == 'N') ? 'selected':'')?>>No</option>
                        <option value="S"<?= (($requiere_archivo == 'S') ? 'selected':'')?>>Si</option>
                     </select>
                  </div>
               </div>
            </div>
            <?= form_close() ?>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary close-modal" data-dismiss="modal">Cancelar</button>
            <button form="tiposolicitud-editar" type="submit" class="btn btn-primary btnsubmit">Actualizar</button>
         </div>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Tiposolicitud/edit.js') ?>" type="text/javascript"></script>
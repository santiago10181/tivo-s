<div class="modal fade" id="tiposolicitud-agregar-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Agregar Nuevo Tipo de Solicitud o Servicio</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <?= form_open('tiposolicitud/agregar', ['id' => 'tiposolicitud-agregar']) ?>
            <div class="form-row">
               <div class="col-md-12">
                  <div class="form-group">
                     <label for="nombre" class="">Nombre</label>
                     <input name="nombre" id="nombre" placeholder="Nombre para mostrar" type="text" class="form-control form-control-sm" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-12">
                  <div class="form-group">
                     <label for="descripcion" class="">Descripción</label>
                     <textarea name="descripcion" id="descripcion" placeholder="Ingrese una descripción breve (hasta 255 caracteres)" rows="2" class="form-control form-control-sm" required>
                     </textarea>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-4">
                  <div class="form-group">
                     <label for="dias_maximo" class="">Máximo días</label>
                     <input type="number" name="dias_maximo" id="dias_maximo" min="1" class="form-control form-control-sm" required>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="form-group">
                     <label for="requiere_archivo" class="">¿Requiere adjuntar Archivo?</label>
                     <select id="requiere_archivo" name="requiere_archivo" class="form-control form-control-sm" required>
                        <option value="">Seleccione ...</option>
                        <option value="N">No</option>
                        <option value="S">Si</option>
                     </select>
                  </div>
               </div>
            </div>
            <?= form_close() ?>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary close-modal" data-dismiss="modal">Cancelar</button>
            <button form="tiposolicitud-agregar" type="submit" class="btn btn-primary btnsubmit">Guardar</button>
         </div>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Tiposolicitud/new.js') ?>" type="text/javascript"></script>
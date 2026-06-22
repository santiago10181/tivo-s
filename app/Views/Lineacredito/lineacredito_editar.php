<div class="modal fade" id="lineacredito-editar-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Modificar Línea de Crédito</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <?= form_open('lineacredito/update', ['id' => 'lineacredito-editar']) ?>
            <input type="hidden" name="_method" value="PUT" />
            <input name="id" id="id-edit" type="hidden" class="form-control" value="<?= $id ?>" readonly>
            <div class="form-row">
               <div class="col-md-12">
                  <div class="form-group">
                     <label for="lin_nombre" class="">Nombre</label>
                     <input name="lin_nombre" id="lin_nombre" placeholder="Ingrese el nombre" type="text" class="form-control" value="<?= $lin_nombre ?>" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-12">
                  <div class="form-group">
                     <label for="lin_descripcion" class="">Descripción</label>
                     <textarea name="lin_descripcion" id="lin_descripcion" placeholder="Ingrese una descripción breve (hasta 255 caracteres)" rows="2" class="form-control" required><?= $lin_descripcion ?></textarea>
                  </div>
               </div>
            </div>
            <div class="form-row">
               <div class="col-md-4">
                  <div class="form-group">
                     <label for="lin_max_valor" class="">Valor Máximo</label>
                     <input type="number" name="lin_max_valor" id="lin_max_valor" min="1" placeholder="Valor máximo permitido"  class="form-control" value="<?= $lin_max_valor ?>" required>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="form-group">
                     <label for="lin_max_plazo" class="">Plazo Máximo</label>
                     <input type="number" name="lin_max_plazo" id="lin_max_plazo" min=1 placeholder="Plazo máximo permitido" class="form-control" value="<?= $lin_max_plazo ?>" required>
                  </div>
               </div>
               <div class="col-md-4">
                  <div class="form-group">
                     <label for="lin_tasa_int" class="">Tasa interés</label>
                     <input type="number" name="lin_tasa_int" id="lin_tasa_int" step="any" class="form-control" value="<?= $lin_tasa_int ?>" required>
                  </div>
               </div>
            </div>
            <?= form_close() ?>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary close-modal" data-dismiss="modal">Cancelar</button>
            <button form="lineacredito-editar" type="submit" class="btn btn-primary btnsubmit">Actualizar</button>
         </div>
      </div>
   </div>
</div>
<script src="<?= base_url('js/Lineacredito/edit.js') ?>" type="text/javascript"></script>
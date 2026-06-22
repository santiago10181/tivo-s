<?= $this->extend('layouts/master') ?>
<?= $this->section('titulo') ?>
Simulador Crédito
<?= $this->endSection() ?>
<?= $this->section('contenido') ?>
<!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper text-xs">
      <!-- Content Header (Page header) -->
      <div class="content-header">
         <div class="container-fluid">
            <div class="row mb-2">
               <div class="col-sm-6">
                  <h6 class="m-0">Simulador de Créditos</h6>
               </div><!-- /.col -->
            </div><!-- /.row -->
         </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->
      <!-- Main content -->
      <div class="content">
         <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="row">
               <!-- left column -->
               <div class="col-md-12">
                  <!-- form start -->
                  <?= form_open('utilidades/calcular_credito', ['id' => 'simulador-credito']) ?>
                     <!-- /.card-header -->
                     <div class="card card-primary card-tabs" style="width:100%">
                        <div class="card-header p-0 pt-1">
                           <div class="col-12">
                              <h6 class="text-sm">DATOS GENERALES</h6>
                           </div>
                        </div>
                        <div class="card-body">
                           <div class="form-row">
                               <div class="col-md-12">
                                 <div class="form-group">
                                    <label for="linea_credito">Línea de Crédito</label>
                                    <select class='form-control form-control-sm text-xs' name="linea_credito" id="linea_credito" onchange="cargaDatos(this.value);" required>
                                       <option value="">Seleccione...</option>
                                       <?php
                                          foreach ($lineacredito as $linea) : 
                                       ?>
                                          <option value="<?= $linea['id'] ?>"><?= $linea['lin_nombre'] ?></option>
                                       <?php
                                          endforeach;
                                       ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-12">
                                 <div class="form-group">
                                    <label for="lin_descripcion">Descripción</label>
                                    <textarea rows="2" class="form-control form-control-sm text-xs" id="lin_descripcion" name="lin_descripcion" readonly></textarea>
                                 </div>
                              </div> 
                           </div>
                           <div class="form-row">       
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="lin_tasa_int">Tasa de interés</label>
                                    <input type="number" class="form-control form-control-sm text-xs" id="lin_tasa_int" name="lin_tasa_int" readonly>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="lin_max_plazo">Plazo máximo</label>
                                    <input type="number" class="form-control form-control-sm text-xs" id="lin_max_plazo" name="lin_max_plazo" readonly>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="lin_max_valor">Valor máximo</label>
                                    <input type="text" class="form-control form-control-sm text-xs" id="lin_max_valor" name="lin_max_valor" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="vlr_credito">Valor del Crédito</label>
                                    <input type="number" class="form-control form-control-sm text-xs" min="1" max="" id="vlr_credito" name="vlr_credito" required>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="plazo">Número de cuotas</label>
                                    <input type="number" class="form-control form-control-sm text-xs" min="1" max="" id="plazo" name="plazo" required>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="forma_pago">Forma de pago</label>
                                    <select id="forma_pago" name="forma_pago" class="form-control form-control-sm text-xs" >
                                       <option value="M">Mensual</option>
                                    </select>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <button type="button" class="btn btn-primary btn-sm btnsubmit" onclick="calcular();">Calcular</button>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-12">
                                 <div class="form-group">
                                    <div id="viewCuotas"></div>
                                 </div>
                              </div>  
                           </div>
                        </div>
                     </div>
                  <!-- /.card -->
                  <?= form_close() ?>
               </div>
            </div>
         </div>
         <!-- /.container-fluid -->
      </div>
      <!-- /.content -->
   </div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
   <script>
      $(document).ready(function() {
         $('#tCuotas').hide(); //muestro mediante id  
         $.fx.speeds._default = 1000;
            
         $(function () {
            $('#datetimepicker1').datetimepicker();
         });
      });

      function cargaDatos(idLinea){
         $.ajax({type:"GET",
            url:"<?php echo base_url('utilidades/conLineaCredito')?>",
            data:{idLinea: idLinea},
            dataType:"json",
            success: function (response) {
               max_valor=Number(response.success[0]['lin_max_valor']);
               $("#lin_descripcion").val(response.success[0]['lin_descripcion']);
               $("#lin_tasa_int").val(response.success[0]['lin_tasa_int']);
               $("#lin_max_plazo").val(response.success[0]['lin_max_plazo']);
               $("#lin_max_valor").val(max_valor.toLocaleString('en-US'));
               $('#vlr_credito').attr('max', response.success[0]['lin_max_valor']);
               $('#plazo').attr('max', response.success[0]['lin_max_plazo']);
            }
         });
      }

      function calcular(){

         if ($("#vlr_credito").val() > 0 && $("#plazo").val() > 0 ){
            if (parseInt($("#vlr_credito").val()) <= parseInt($("#lin_max_valor").val().replace(/,/g, "")) && (parseInt($("#plazo").val()) <= parseInt($("#lin_max_plazo").val()))){
               $.ajax({
                  type: "GET",
                  url:"<?php echo base_url('utilidades/calcularCredito')?>",
                  data: {idLinea: $("#linea_credito").val(),vlrCredito: $("#vlr_credito").val(), plazo: $("#plazo").val()},
                  dataType: "json",

                  beforeSend: function () {
                  },

                  success: function (response) {
                     $("#viewCuotas").html(response.success);
                  },
               });
            } else{
               alert("Los valores no pueden superar los máximos permitidos");   
            }
         }else{
            alert("Faltan valores para cálculo de las cuotas");
         }
      }

   </script>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<div class="viewmodal"></div>
<?= $this->endSection() ?>
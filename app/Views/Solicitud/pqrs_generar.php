<?= $this->extend('layouts/master') ?>
<?= $this->section('titulo') ?>
Generar PQRs
<?= $this->endSection() ?>
<?= $this->section('contenido') ?>
<!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper text-xs">
      <!-- Content Header (Page header) -->
      <div class="content-header">
         <div class="container-fluid">
            <div class="row mb-2">
               <div class="col-sm-6">
                  <h5 class="m-0">Generación de PQRs</h5>
               </div><!-- /.col -->
            </div><!-- /.row -->
         </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->
      <!-- Main content -->
      <div class="content">
         <div class="container-fluid">
            <div class="form-row">
               <div class="col-md-12">
                  <!-- form start -->
                  <?= form_open_multipart('solicitud/agregar', ['id' => 'pqrs-generar']) ?>
                  <input name="tipo" id="tipo" type="hidden" class="form-control form-control-sm" value="PQR" hidden readonly>
                  <input name="id_asociado" id="id_asociado" type="hidden" class="form-control form-control-sm text-xs" value="<?= $afiliacion['id'] ?>" type="hidden" readonly>
                  <div class="form-row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="af_nombre1">Nombre del Asociado</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="nombre" name="nombre" value="<?= $afiliacion['af_nombre1'] . ' ' . $afiliacion['af_nombre2']. ' ' . $afiliacion['af_apellido1'] . ' ' . $afiliacion['af_apellido2'] ?>" readonly>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_nombre1">Identificación</label>
                           <input type="text" class="form-control form-control-sm text-xs" id="identificacion" name="identificacion" value="<?= $afiliacion['af_num_doc'] ?>" readonly>
                        </div>
                     </div>
                  </div>
                  <div class="form-row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="tipo">Tipo de Solicitud</label>
                           <select class="form-control form-control-sm text-xs" name="qrsr" id="qrsr" required>
                              <option value="">Seleccione...</option>
                              <?php foreach ($qrsr as $clave => $valor) { ?>
                              <option value="<?= $clave ?>"><?= $valor ?></option>
                              <?php } ?>
                           </select>
                        </div>
                     </div>
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="fecha_suceso">Fecha suceso</label>
                           <input type="date" name="fecha_suceso" id="fecha_suceso" class="form-control form-control-sm text-xs" required>
                        </div>
                     </div>
                  </div>
                  <div class="form-row">
                     <div class="col-md-12">
                        <div class="form-group">
                           <label for="asunto">Asunto</label>
                           <input type="text" name="asunto" id="asunto" placeholder="Ingrese el asunto (hasta 255 caracteres)" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" required>
                        </div>
                     </div>
                  </div>         
                  <!-- campos comunes a todas las solicitudes -->
                  <div class="form-row">
                     <div class="col-md-12">
                        <div class="form-group">
                           <label for="descripcion" class="">Descripción de su solicitud</label>
                           <textarea name="descripcion" id="descripcion" placeholder="Ingrese una descripción breve (hasta 255 caracteres)" rows="2" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" required></textarea>
                        </div>
                     </div>
                  </div>
                  <div class="form-row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="archivo_adjunto">Archivo adjunto (Máximo 4MB). Formatos permitidos PDF y JPEG.</label>
                           <div class="input-group">
                              <div class="custom-file">
                                 <input type="file" class="custom-file-input input-sm text-xs" name="archivo_adjunto" id="archivo_adjunto" required>
                                 <label class="custom-file-label" for="archivo_soporte">Seleccione archivo</label>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="form-row"> 
                     <!-- /.card -->
                     <div class="card card-primary card-tabs" style="width:100%">
                        <div class="card-header p-0 pt-1">
                           <div class="col-12">
                              <h6 class="text-sm">AUTORIZACIÓN POLITICA DE TRATAMIENTO DE DATOS PERSONALES</h6>
                           </div>
                        </div>
                        <div class="card-body">
                           <p class="card-text" style="text-align:justify">En cumplimiento con la Ley Estatutaria 1581 de 2012 de protección de datos y sus normas concordantes, autorizo expresamente que los datos personales y biométricos (huella dactilar) consignados en el presente formulario sean incorporados en una base de datos responsabilidad de COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE para que sean tratados con la finalidad de realizar marketing, gestión administrativa, gestión de estadísticas internas, fidelización de clientes, prospección comercial, publicidad propia, segmentación de mercados, gestión de cobros y pagos, y transmisión y/o transferencia de datos. De igual modo, en calidad de representante legal del(los) menor(es) y/o con el consentimiento de los beneficiarios registrados en el presente formulario, autorizo que sus datos personales sean incorporados en una base de datos responsabilidad de COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE con la finalidad de realizar gestión de estadísticas internas, procedimientos administrativos, remisión de información relacionada con el objeto social de la organización a los titulares, formación, gestión administrativa, registro de imágenes y de acceder a los beneficios que se generen debido a mi calidad de asociado(a) de COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE . Es de carácter facultativo suministrar información que verse sobre datos sensibles, entendidos como aquellos que afectan la intimidad o sobre menores de edad. De la misma manera, declaro haber sido informado de que puedo ejercitar mis derechos de acceso, corrección, supresión, revocación o reclamo por infracción de mis datos con un escrito dirigido a COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE a través de la dirección de correo electrónico gerente@corporativos.org.co indicando en el asunto el derecho que deseo ejercer, o mediante correo ordinario remitido a la Carrera 15ª No. 120 – 74 en Bogotá D.C. </p>
                        </div>
                     </div>
                     <!-- /.card -->
                  </div>
                  <?= form_close() ?>
                  <div class="form-group">
                     <a class="btn btn-default btn-sm" id="btnCerrar" href="<?= base_url('home') ?>">Cerrar</a>
                     <button form="pqrs-generar" id="btnSubmit" type="submit" class="btn btn-primary btnsubmit btn-sm">Enviar</button>
                  </div>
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
   $(function () {
      bsCustomFileInput.init();
   });

   $("#pqrs-generar").submit(function (e) {
      e.preventDefault();
      var r = confirm("¿Está seguro de enviar esta PQRS?");
      if (r === true) {
         $.ajax({
            type: "POST",
            url: $(this).attr("action"),
            data: new FormData(this),
            contentType: false,  
            cache: false,  
            processData:false, 
            dataType: "json",

         beforeSend: function () {
            $(".btnsubmit").attr("disable", "disabled");
            $(".btnsubmit").html('<i class="fa fa-spin fa-spinner"></i>');
         },
               
         complete: function () {
            $(".btnsubmit").removeAttr("disable");
            $(".btnsubmit").html("Enviar");
         },
             
         success: function (response) {
            if (response.error) {
               alert(response.error);
            } else {
               alert("Los datos fueron grabados correctamente. Su solicitud será enviada para revisión.");
               var elemento = document.getElementById('btnCerrar');
               elemento.click();
            }

            try {
               home();
            } catch (error) {
               console.log();
               }
            },
            
            error: function (xhr, ajaxOption, thrownError) {
               alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
            },
         });
      }
      return false;
   });
</script>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<div class="viewmodal"></div>
<?= $this->endSection() ?>
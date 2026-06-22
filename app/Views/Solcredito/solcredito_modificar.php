<?= $this->extend('layouts/master') ?>
<?= $this->section('titulo') ?>
Actualización de datos
<?= $this->endSection() ?>
<?= $this->section('contenido') ?>
<!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <div class="content-header">
         <div class="container-fluid">
            <div class="row mb-2">
               <div class="col-sm-6">
                  <h1 class="m-0">Modificación de Aportes de Asociados</h1>
               </div><!-- /.col -->
            </div><!-- /.row -->
         </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->
      <!-- Main content -->
      <div class="content">
         <div class="container-fluid">
            <!-- Small boxes (Stat box) -->
            <div class="form-row"> 
               <div class="col-md-12">           
                  <div class="alert alert-warning alert-dismissible">
                     <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                     <h5><i class="icon fas fa-exclamation-triangle"></i> ¡Atención!</h5>
                     La Aprobación de la solicitud está sujeta a las politicas y reglamentación de CORPORATIVO-S. 
                  </div>
               </div>
            </div>

            <div class="form-row">
               <div class="col-md-12">
                  <!-- form start -->
                  <?= form_open_multipart('aportes/enviar_solicitud', ['id' => 'aportes-modificar']) ?>
                  <input name="id_asociado" id="id_asociado" type="hidden" class="form-control form-control-sm" value="<?= $afiliacion['id_asociado'] ?>" readonly>
                  <div class="form-row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="af_nombre1">Nombre del Asociado</label>
                           <input type="text" class="form-control form-control-sm" id="nombre" name="nombre" value="<?= $afiliacion['af_nombre1'] . ' ' . $afiliacion['af_nombre2']. ' ' . $afiliacion['af_apellido1'] . ' ' . $afiliacion['af_apellido2'] ?>" readonly>
                        </div>
                     </div>
                  </div>
                  <div class="form-row">
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="af_nombre2">Salario Básico Actual</label>
                           <input type="number" class="form-control form-control-sm" id="salario_basico" name="salario_basico" min="1" value="<?= $afiliacion['af_salario'] ?>" required>
                        </div>
                     </div>
                  </div>

                  <div class="form-row">
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="porc_aportes">Porcentaje de Aportes</label>
                           <input type="number" class="form-control form-control-sm" name="porc_aportes" id="porc_aportes" min="2" max="20">
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="valor_aportes">Valor Aportes</label>
                           <input type="number" class="form-control form-control-sm" name="valor_aportes" id="valor_aportes" >
                        </div>
                     </div>
                  </div>
                  <div class="form-row">
                     <div class="col-md-3">
                        <div class="form-group">
                           <label for="fecha_modificacion">Fecha Inicio Modificación</label>
                           <input type="date" class="form-control form-control-sm" id="fecha_modificacion" name="fecha_modificacion" required>
                        </div>
                     </div>
                  </div>
                  <div class="form-row">
                     <div class="col-md-6">
                        <div class="form-group">
                           <label for="archivo_soporte">Desprendible de Pago (2da Quincena) (Formato JPG o PDF)</label>
                           <div class="input-group">
                              <div class="custom-file">
                                 <input type="file" class="custom-file-input input-sm" name="archivo_soporte" id="archivo_soporte" required>
                                 <label class="custom-file-label" for="archivo_soporte">Seleccione archivo</label>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="form-row"> 
                     <!-- /.card -->
                     <div class="card card-primary">
                        <div class="card-header">
                           <h3 class="card-title">AUTORIZACIÓN POLITICA DE TRATAMIENTO DE DATOS PERSONALES</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                           <p class="card-text" style="text-align:justify">En cumplimiento con la Ley Estatutaria 1581 de 2012 de protección de datos y sus normas concordantes, autorizo expresamente que los datos personales y biométricos (huella dactilar) consignados en el presente formulario sean incorporados en una base de datos responsabilidad de COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE para que sean tratados con la finalidad de realizar marketing, gestión administrativa, gestión de estadísticas internas, fidelización de clientes, prospección comercial, publicidad propia, segmentación de mercados, gestión de cobros y pagos, y transmisión y/o transferencia de datos. De igual modo, en calidad de representante legal del(los) menor(es) y/o con el consentimiento de los beneficiarios registrados en el presente formulario, autorizo que sus datos personales sean incorporados en una base de datos responsabilidad de COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE con la finalidad de realizar gestión de estadísticas internas, procedimientos administrativos, remisión de información relacionada con el objeto social de la organización a los titulares, formación, gestión administrativa, registro de imágenes y de acceder a los beneficios que se generen debido a mi calidad de asociado(a) de COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE . Es de carácter facultativo suministrar información que verse sobre datos sensibles, entendidos como aquellos que afectan la intimidad o sobre menores de edad. De la misma manera, declaro haber sido informado de que puedo ejercitar mis derechos de acceso, corrección, supresión, revocación o reclamo por infracción de mis datos con un escrito dirigido a COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE a través de la dirección de correo electrónico gerente@corporativos.org.co indicando en el asunto el derecho que deseo ejercer, o mediante correo ordinario remitido a la Carrera 15ª No. 120 – 74 en Bogotá D.C. </p>
                        </div>
                     </div>
                     <!-- /.card -->
                  </div>
                  <?= form_close() ?>
                  <div class="form-group">
                     <a class="btn btn-default btn-sm" href="<?= base_url('home') ?>">Cerrar</a>
                     <button form="aportes-modificar" type="submit" class="btn btn-primary btnsubmit btn-sm">Enviar</button>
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

$("#aportes-modificar").submit(function (e) {
   e.preventDefault();
   var r = confirm("¿Está seguro de enviar esta solicitud?");
   if (r === true) {
      var seguir=true;
      alert("Voy aqui");

      if ($('#porc_aportes').val="" && $('#porc_aportes').val=""){
         alert("Debe ingresar un Porcentaje o un Valor de Aportes");
         return false;
      }

      if (seguir){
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
                  alert("Hay un error en la validación: Verifique archivos adjuntos");
               } else {
                  alert("Los datos fueron grabados correctamente. Su solicitud será enviada para aprobación.");
                  window.location.href = "https://www.corporativo-s.com/";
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
   }
   return false;
});
</script>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<div class="viewmodal"></div>
<?= $this->endSection() ?>
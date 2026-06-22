<!DOCTYPE html>
<html lang="es">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta http-equiv="Content-Language" content="es">
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <?= csrf_meta() ?>
      <meta name="msapplication-tap-highlight" content="no" />

      <title>CORPORATIVO-S | Confirmación</title>
      <link rel="shortcut icon" href="<?= base_url('dist/img/logo-corporativos.png') ?>" type="image/png">
    
      <!-- Google Font: Source Sans Pro -->
      <link href="https://fonts.googleapis.com/css?family=Roboto:400%7CLexend:500%2C400%7CPoppins:600&amp;display=swap" rel="stylesheet" property="stylesheet" media="all" type="text/css">
      <!-- Font Awesome -->
      <link rel="stylesheet" href="<?= base_url('plugins/fontawesome-free/css/all.min.css') ?>">
      <!-- Theme style -->
      <link rel="stylesheet" href="<?= base_url('dist/css/adminlte.min.css') ?>">
      <!-- Theme style -->
      <link rel="stylesheet" href="<?= base_url('dist/css/betheme/betheme.min.css') ?>">
   </head>
   <body class="hold-transition login-page">
      <div class="card">
         <div class="login-logo">
            <a href="#" class="brand-link">
               <img src="<?= base_url('dist/img/logo-corporativos.png') ?>" alt="Corporativo-S" class="brand-image img-circle elevation-3" style="opacity: .8">
               <span><h2><b>CORPORATIVO-S</h2></span>
            </a>
         </div>
         <!-- /.login-logo -->
         <div class="card">
            <div class="card-body login-card-body">
               <p class="login-box-msg">Confirmación de Afiliación como Asociado</p>
               <div class="row">
                  <!-- left column -->
                  <div class="col-md-12">
                     <!-- form start -->
                     <?= form_open('afiliacion/confirmar', ['id' => 'afiliacion-confirmar']) ?>
                     <input name="id" id="id" value="<?= $id ?>" hidden readonly>
                     <input name="num_doc" id="num_doc" value="<?= $af_num_doc ?>" hidden readonly>
                     <!-- general form elements -->
                     <div class="card card-primary">
                        <div class="card-header">
                           <h3 class="card-title">Información Personal</h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                           <div class="form-row">
                              <div class="col-md-6">
                                 <div class="form-group">
                                    <label for="nombre" class="">Nombres</label>
                                    <input name="nombre" id="nombre" type="text" class="form-control form-control-sm" value="<?= $af_nombre1 ?>" readonly>
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="position-relative form-group">
                                    <label for="apellido" class="">Apellidos</label>
                                    <input name="apellido" id="apellido" type="text" class="form-control form-control-sm" value="<?= $af_apellido1 ?>" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-12">
                                 <div class="position-relative form-group">
                                    <label for="username" class="">Nombre de Usuario</label>
                                    <input name="username" id="username" type="text" class="form-control form-control-sm" value="<?= $af_tipo_asociado == '2' ? $af_email : $af_email_oficina ?>" readonly>
                                 </div>
                              </div>
                           </div>
                           <div class="form-row">
                              <div class="col-md-6">
                                 <div class="position-relative form-group">
                                    <label for="password" class="">Contraseña</label>
                                    <input name="password" id="password" placeholder="Ingrese su Contraseña" type="password" class="form-control form-control-sm">
                                    <div class="invalid-feedback validationPassword">
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-6">
                                 <div class="position-relative form-group">
                                    <label for="password_confirm" class="">Confirme Contraseña</label>
                                    <input name="password_confirm" id="password_confirm" placeholder="Ingrese Nuevamente su contraseña" type="password" class="form-control form-control-sm">
                                    <div class="invalid-feedback validationPasswordConfirm">
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <button type="submit" id="btnSubmit" class="btn btn-primary btnsubmit">Confirmar</button>
                     <?= form_close() ?> 
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- jQuery -->
      <script src="<?= base_url('plugins/jquery/jquery.min.js') ?>"></script>
      <!-- Bootstrap 4 -->
      <script src="<?= base_url('plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
      <script type="text/javascript">

         $("#afiliacion-confirmar").submit(function(e) {
            e.preventDefault();
            $.ajax({
               type: "POST",
               url: $(this).attr("action"),
               data: $(this).serialize(),
               dataType: "json",

               beforeSend: function() {
                  $('.btnsubmit').attr('disable', 'disabled');
                  $('.btnsubmit').html('<i class="fa fa-spin fa-spinner"></i>')
               },
               complete: function() {
                  $('.btnsubmit').removeAttr('disable');
                  $('.btnsubmit').html('Confirmar')
               },
               success: function(response) {
                  if (response.error) {
                     if (response.error.password) {
                        $('#password').addClass('is-invalid');
                        $('.validationPassword').html(response.error.password);
                     } else {
                        $('#password').removeClass('is-invalid');
                        $('.validationPassword').html('');
                     }
                     if (response.error.password_confirm) {
                        $('#password_confirm').addClass('is-invalid');
                        $('.validationPasswordConfirm').html(response.error.password_confirm);
                     } else {
                        $('#password_confirm').removeClass('is-invalid');
                        $('.validationPasswordConfirm').html('');
                     }
                  } else {
                     alert(response.success);
                     window.location.href = "https://www.corporativo-s.com";
                  }
               },
               error: function(xhr, ajaxOption, thrownError) {
                  alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
               }
            });
            return false;
         })
      </script>
   </body>
</html>
<!DOCTYPE html>
<html lang="es">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta http-equiv="Content-Language" content="es">
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <?= csrf_meta() ?>
      <title>CORPORATIVO-S | Log in</title>
      <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
      <meta name="msapplication-tap-highlight" content="no" />
      <link rel="shortcut icon" href="<?= base_url('dist/img/logo-corporativos.png') ?>" type="image/png">
    
      <!-- Google Font: Source Sans Pro -->
      <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
      <!-- Font Awesome -->
      <link rel="stylesheet" href="<?= base_url('plugins/fontawesome-free/css/all.min.css') ?>">
      <!-- Theme style -->
      <link rel="stylesheet" href="<?= base_url('dist/css/adminlte.min.css') ?>">
   </head>
   <body class="hold-transition login-page">
      <div class="login-box">
         <div class="login-logo">
            <a href=""><b>CORPORATIVO-S</a>
         </div>
         <!-- /.login-logo -->
         <div class="card">
            <div class="card-body login-card-body">
               <p class="login-box-msg">Inicie sesión en su cuenta</p>

               <?php if (isset($validation)) : ?>
                  <div class="alert alert-danger alert-dismissible fade show" role="alert">
                  <?= $validation->listErrors() ?>
                     <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
               <?php endif; ?>
               <form action="<?= site_url('login') ?>" id="login" method="POST" autocomplete="off">
                  <?= csrf_field() ?>
                  <div class="input-group mb-3">
                     <input type="text" name="username" id="username" class="form-control form-control-sm" placeholder="Usuario" required>
                     <div class="input-group-append">
                        <div class="input-group-text">
                           <span class="fas fa-envelope"></span>
                        </div>
                     </div>
                  </div>
                  <div class="input-group mb-3">
                     <input type="password" name="password" id="password" class="form-control form-control-sm" placeholder="Contraseña" required autocomplete="off">
                     <div class="input-group-append">
                        <div class="input-group-text">
                           <span class="fas fa-lock"></span>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <!-- /.col -->
                     <div class="col-6">
                        <button type="submit" class="btn btn-primary btn-block btn-sm">Iniciar sesión</button>
                     </div>
                     <!-- /.col -->
                  </div>
                  <div class="row"></div>

               </form>

               <p class="mb-1">
                  <a id='btnRecuperar' data-toggle='modal' class="text-sm" href='#RecuperaPasswd'>Restablecer/Cambiar contraseña</a>
               </p>
            </div>
            <!-- /.login-card-body -->
         </div>

         <div class="modal fade" id="RecuperaPasswd" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-md">
               <div class="modal-content">
                  <div class="modal-header">
                     <h5 class="modal-title" id="exampleModalLabel">Restablecer/Cambiar contraseña</h5>
                     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                  <div class="modal-body">
                     <?= form_open('afiliacion/recupera_passwd', ['id' => 'afiliacion-recupera_passwd']) ?>
                     <div class="form-row">
                        <div class="col-md-12">
                           <div class="input-group mb-3">
                              <input type="text" name="email" id="email" class="form-control form-control-sm text-xs" placeholder="Email" required>
                              <div class="input-group-append">
                                 <div class="input-group-text">
                                    <span class="fas fa-envelope"></span>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-md-12">
                           <div class="input-group mb-3">
                              <input type="number" name="af_num_doc" id="af_num_doc" class="form-control form-control-sm text-xs" placeholder="No. de Identificación" required>
                           </div>
                        </div>
                     </div>
                     <?= form_close() ?>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-secondary close-modal btn-sm" data-dismiss="modal">Cerrar</button>
                     <button form="afiliacion-recupera_passwd" type="submit" class="btn btn-primary btn-sm btnsubmit">Enviar</button>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- /.login-box -->
      <!-- jQuery -->
      <script src="<?= base_url('plugins/jquery/jquery.min.js') ?>"></script>
      <!-- Bootstrap 4 -->
      <script src="<?= base_url('plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
      <!-- AdminLTE App -->
      <script src="<?= base_url('dist/js/adminlte.min.js') ?>"></script>
      <script type="text/javascript" src="<?= base_url('js/main.js')?>"></script>
      <script>   
         $("#afiliacion-recupera_passwd").submit(function (e) {
            e.preventDefault();
            $.ajax({
               type: "POST",
               url: $(this).attr("action"),
               data: $(this).serialize(),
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
                  if (response.success) {
                     alert(response.success);
                  }
                  if (response.error) {
                     alert(response.error);
                  }
                  location.reload();
               },
               
               error: function (xhr, ajaxOption, thrownError) {
                  alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
               },
            });
            return false;
         });
      </script>
   </body>
</html>
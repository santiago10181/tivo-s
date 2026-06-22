<!doctype html>
<html lang="es">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta http-equiv="Content-Language" content="es">
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <?= csrf_meta() ?>
      <title>CORPORATIVO-S | <?= $this->renderSection('titulo') ?></title>
      <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
      <meta name="msapplication-tap-highlight" content="no" />
      <link rel="shortcut icon" href="<?= base_url('dist/img/logo-corporativos.png') ?>" type="image/png">
      <!-- Google Font: Source Sans Pro -->
      <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
      <!-- Font Awesome -->
      <link rel="stylesheet" href="<?= base_url('plugins/fontawesome-free/css/all.min.css') ?>">
      <!-- Ionicons -->
      <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
      <!-- Theme style -->
      <link rel="stylesheet" href="<?= base_url('dist/css/adminlte.min.css') ?>">
      <!-- Daterange picker -->
      <link rel="stylesheet" href="<?= base_url('plugins/daterangepicker/daterangepicker.css')  ?>">
      <!-- DataTables -->
      <link rel="stylesheet" href="<?= base_url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
      <link rel="stylesheet" href="<?= base_url('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') ?>">
      <link rel="stylesheet" href="<?= base_url('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') ?>">
   </head>
   <body class="hold-transition sidebar-mini layout-fixed text-sm">
      <div class="wrapper">
        <!-- Preloader -->
         <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="<?= base_url('dist/img/logo-corporativos.png') ?>" alt="Logo" height="60" width="60">
         </div>
      <?= $this->include('layouts/header') ?>
      <?= $this->include('layouts/sidebar') ?>
      <?= $this->renderSection('contenido') ?>
      <?= $this->include('layouts/footer') ?>

      <!-- jQuery -->
      <script src="<?= base_url('plugins/jquery/jquery.min.js') ?>"></script>
      <!-- jQuery UI 1.11.4 -->
      <script src="<?= base_url('plugins/jquery-ui/jquery-ui.min.js') ?>"></script>
      <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
      <script>
         $.widget.bridge('uibutton', $.ui.button)
      </script>
      <!-- Bootstrap 4 -->
      <script src="<?= base_url('plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
      <!-- daterangepicker -->
      <script src="<?= base_url('plugins/moment/moment.min.js') ?>"></script>
      <script src="<?= base_url('plugins/daterangepicker/daterangepicker.js') ?>"></script>
      <!-- jQuery Knob Chart -->
      <script src="<?= base_url('plugins/jquery-knob/jquery.knob.min.js') ?>"></script>
      <!-- Summernote -->
      <script src="<?= base_url('plugins/summernote/summernote-bs4.min.js') ?>"></script>
      <!-- bs-custom-file-input -->
      <script src="<?= base_url('plugins/bs-custom-file-input/bs-custom-file-input.min.js') ?>"></script>
      <!-- AdminLTE App -->
      <script src="<?= base_url('dist/js/adminlte.js') ?>"></script>
      <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
      <script src="<?= base_url('dist/js/pages/dashboard.js') ?>"></script>
      <!-- DataTables  & Plugins -->
      <script src="<?= base_url('plugins/datatables/jquery.dataTables.min.js') ?>"></script>
      <script src="<?= base_url('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
      <script src="<?= base_url('plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
      <script src="<?= base_url('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') ?>"></script>
      <script src="<?= base_url('plugins/datatables-buttons/js/dataTables.buttons.min.js') ?>"></script>
      <script src="<?= base_url('plugins/datatables-buttons/js/buttons.bootstrap4.min.js') ?>"></script>
      <script src="<?= base_url('plugins/datatables-buttons/js/buttons.html5.min.js') ?>"></script>
      <script src="<?= base_url('plugins/datatables-buttons/js/buttons.print.min.js') ?>"></script>
      <script src="<?= base_url('plugins/datatables-buttons/js/buttons.colVis.min.js') ?>"></script>
      <script>
         $(function () {
            bsCustomFileInput.init();
         });
      </script>
      <?= $this->renderSection('scripts') ?>
      <?= $this->renderSection('modals') ?>

   </body>
</html>

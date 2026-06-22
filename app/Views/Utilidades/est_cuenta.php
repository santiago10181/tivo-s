<?= $this->extend('layouts/master') ?> 
<?= $this->section('titulo') ?>
Afiliaciones a la Cooperativa
<?= $this->endSection() ?>
<?= $this->section('contenido') ?>
<!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <div class="content-header">
         <div class="container-fluid">
            <div class="row mb-2">
               <div class="col-sm-6">
                  <h1 class="m-0">Afiliaciones a la Cooperativa</h1>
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
               <div class="col-12 cuadro-alertas">
               </div>
               <!-- left column -->
               <div class="col-md-12">
                  <div class="card">
                     <div class="card-header">
                        <h3 class="card-title"><?= $texto ?></h3>
                        <input type="text" name="filtro" id="filtro" value="<?= $filtro ?>" hidden readonly>
                     </div>
                     <!-- /.card-header -->
                     <div class="card-body">
                        <div class="table-responsive">
                           <table class="mb-0 table table-bordered text-center" id="myTable" style="width:100%">
                              <thead>
                                 <tr>
                                    <th>Id</th>
                                    <th>Fecha solicitud</th>
                                    <th>Estado</th>
                                    <th>Fecha aprobación</th>
                                    <th>Identificación</th>
                                    <th>Nombres</th>
                                    <th>Actualización</th>
                                    <th>Registro</th>
                                    <th>Opciones</th>
                                 </tr>
                              </thead>
                              <tbody></tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('js/Afiliacion/afiliacion.js') ?>" type="text/javascript"></script>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<div class="viewmodal"></div>
<?= $this->endSection() ?>
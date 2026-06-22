<?= $this->extend('layouts/master') ?> 
<?= $this->section('titulo') ?>
Solicitudes
<?= $this->endSection() ?>
<?= $this->section('contenido') ?>
<!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper text-xs">
      <!-- Content Header (Page header) -->
      <div class="content-header">
         <div class="container-fluid">
            <div class="row mb-2">
               <div class="col-sm-6">
                  <h5 class="m-0">Solicitudes de Asociados</h5>
               </div><!-- /.col -->
               <div class="col-sm-6">
                  <?php if (session()->get('admin') != 1 && session()->get('af_activo') ) : ?>
                  <button type="button" class="btn btn-sm btn-primary btn-sm" id="agregarBtn" onclick="agregar()">
                     <span class="btn-icon-wrapper pr-2 opacity-7">
                        <i class="fa fa-plus-circle fa-w-20"></i>
                     </span>
                     Nueva Solicitud
                  </button>
                  <a href="<?= base_url('/uploads/formatos/formato-reglamento-de-solidaridad-y-bienestar.pdf') ?>" target="_blank" class="btn btn-sm btn-primary btn-sm">
                     <span class="btn-icon-wrapper pr-2 opacity-7">
                        <i class="fas fa-file-pdf"></i>
                     </span>
                     Reglamento de Solidaridad y Bienestar
                  </a>
                  <?php endif; ?>
               </div>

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
                     <!-- /.card-header -->
                     <div class="card-body">
                        <div class="table-responsive">
                           <table class="mb-0 table table-sm table-bordered text-center" id="myTable" style="width:100%">
                              <thead>
                                 <tr>
                                    <th>Id</th>
                                    <th>Fecha Solicitud</th>
                                    <th>Doc. Identidad</th>
                                    <th>Nombres del Asociado</th>
                                    <th>Tipo</th>
                                    <th>Descripción</th>
                                    <th>Estado</th>
                                    <th>Fecha Revision</th>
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
<script src="<?= base_url('js/Solicitud/solicitud.js') ?>" type="text/javascript"></script>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<div class="viewmodal"></div>
<?= $this->endSection() ?>
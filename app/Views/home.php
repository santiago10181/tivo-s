<?= $this->extend('layouts/master') ?>
<?= $this->section('titulo') ?>
Inicio
<?= $this->endSection() ?>
<?= $this->section('contenido') ?>
<!-- Content Wrapper. Contains page content -->
  	<div class="content-wrapper text-xs">
   	<!-- Content Header (Page header) -->
    	<div class="content-header">
      	<div class="container-fluid">
        		<div class="row mb-2">
          		<div class="col-sm-6">
            		<h1 class="m-0">Dashboard</h1>
          		</div><!-- /.col -->
          		<div class="col-sm-6">
            		<ol class="breadcrumb float-sm-right">
              			<li class="breadcrumb-item"><a href="#">Home</a></li>
              			<li class="breadcrumb-item active">Dashboard v1</li>
            		</ol>
          		</div><!-- /.col -->
        		</div><!-- /.row -->
      	</div><!-- /.container-fluid -->
    	</div>
    	<!-- /.content-header -->
    	<!-- Main content -->
    	<div class="content">
    		<div class="container-fluid">
        		<!-- Small boxes (Stat box) -->
        		<?php
               if (session()->get('admin') == 1){
            ?>
            <div class="row">
               <div class="col-md-12">
                  <div class="card">
                     <div class="card-header">
                        <h3 class="card-title">Afiliaciones</h3>
                     </div>
                     <!-- /.card-header -->
                     <div class="card-body">
                        <div class="form-row">
                     
                           <div class="col-md-3">
   						         <!-- small box -->
   						         <div class="small-box bg-success">
   					  		         <div class="inner">
                                    <h3 id="afiliaciones"><?= $afiliaciones; ?></h3>
   								         <p>Afiliados Activos</p>
   					  		         </div>
   					  		         <div class="icon">
                                    <i class="ion ion-person-stalker"></i>
   					  		         </div>
   					  		         <a href="<?= base_url('afiliacion') ?>" class="small-box-footer">Ver más...<i class="fas fa-arrow-circle-right"></i></a>
   						         </div>
                           </div>
                           <!-- ./col -->
                           <div class="col-md-3">
                              <!-- small box -->
                              <div class="small-box bg-warning">
                           		<div class="inner">
                           			<h3 id="por_aprobar"><?= $por_aprobar; ?></h3>
                           			<p>Nuevas solicitudes</p>
                           		</div>
                           		<div class="icon">
                           			<i class="ion ion-person-add"></i>
                           		</div>
                           		<a href="<?= base_url('por_aprobar') ?>" class="small-box-footer">Ver más...<i class="fas fa-arrow-circle-right"></i></a>
                              </div>
                              <!-- ./Fin small box -->   
                           </div>
                           <div class="col-md-3">
                              <!-- small box -->
                              <div class="small-box bg-info">
                                 <div class="inner">
                                    <h3 id="por_confirmar"><?= $por_confirmar; ?></h3>
                                    <p>Por Confirmación Afiliado</p>
                                 </div>
                                 <div class="icon">
                                    <i class="ion ion-checkmark-round"></i>
                                 </div>
                                 <a href="<?= base_url('por_confirmar') ?>" class="small-box-footer">Ver más...<i class="fas fa-arrow-circle-right"></i></a>
                              </div>
                           </div>
             		         <!-- ./col -->
                           <div class="col-md-3">
                              <!-- small box -->
                              <div class="small-box bg-danger">
                           		<div class="inner">
                           			<h3 id="por_retirar"><?= $por_retirar; ?></h3>
                           			<p>Por Retirar</p>
                           		</div>
                           		<div class="icon">
                           			<i class="ion ion-close-circled"></i>
                           		</div>
                           		<a href="<?= base_url('por_retirar') ?>" class="small-box-footer">Ver más...<i class="fas fa-arrow-circle-right"></i></a>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <!-- small box -->
                              <div class="small-box bg-primary">
                                 <div class="inner">
                                    <h3 id="retirados"><?= $retirados; ?></h3>
                                    <p>Retirados</p>
                                 </div>
                                 <div class="icon">
                                    <i class="ion ion-locked"></i>
                                 </div>
                                 <a href="<?= base_url('retirados') ?>" class="small-box-footer">Ver más...<i class="fas fa-arrow-circle-right"></i></a>
                              </div>
                           </div>
          		            <!-- ./col -->
                        </div>
                     </div>  
                  </div>
               </div>
            </div>

            <div class="row">
               <div class="col-12 cuadro-alertas">
               </div>
               <!-- left column -->
               <div class="col-md-12">
                  <div class="card">
                     <div class="card-header">
                        <h3 class="card-title">Solicitudes de Crédito</h3>
                     </div>
                     <!-- /.card-header -->
                     <div class="card-body">
                        <div class="form-row">
                           <div class="col-md-3">
                              <!-- small box -->
                              <div class="small-box bg-warning">
                                 <div class="inner">
                                    <h3 id="presentada"><?= $solcredito_presentada; ?></h3>
                                    <p>Nuevas solicitudes</p>
                                 </div>
                                 <div class="icon">
                                    <i class="ion ion-archive"></i>
                                 </div>
                                 <a href="<?= base_url('solcredito') ?>" class="small-box-footer">Ver más...<i class="fas fa-arrow-circle-right"></i></a>
                              </div>
                           <!-- ./Fin small box -->   
                           </div>
                           <div class="col-md-3">
                              <!-- small box -->
                              <div class="small-box bg-success">
                                 <div class="inner">
                                    <h3 id="presentada"><?= $solcredito_aprobada; ?></h3>
                                    <p>Aprobadas</p>
                                 </div>
                                 <div class="icon">
                                    <i class="ion ion-checkmark-round"></i>
                                 </div>
                                 <a href="<?= base_url('solcredito') ?>" class="small-box-footer">Ver más...<i class="fas fa-arrow-circle-right"></i></a>
                              </div>
                           <!-- ./Fin small box -->   
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>

            <div class="row">
               <div class="col-12 cuadro-alertas">
               </div>
               <!-- left column -->
               <div class="col-md-12">
                  <div class="card">
                     <div class="card-header">
                        <h3 class="card-title">Solicitudes de Auxilios y Convenios</h3>
                     </div>
                     <!-- /.card-header -->
                     <div class="card-body">
                        <div class="form-row">
                           <div class="col-md-3">
                              <!-- small box -->
                              <div class="small-box bg-warning">
                                 <div class="inner">
                                    <h3 id="presentada"><?= $solicitud_por_aprobar; ?></h3>
                                    <p>Nuevas Solicitudes</p>
                                 </div>
                                 <div class="icon">
                                    <i class="ion ion-archive"></i>
                                 </div>
                                 <a href="<?= base_url('solicitud') ?>" class="small-box-footer">Ver más...<i class="fas fa-arrow-circle-right"></i></a>
                              </div>
                           <!-- ./Fin small box -->   
                           </div>
                           <div class="col-md-3">
                              <!-- small box -->
                              <div class="small-box bg-success">
                                 <div class="inner">
                                    <h3 id="presentada"><?= $solicitud_aprobada; ?></h3>
                                    <p>Aprobadas</p>
                                 </div>
                                 <div class="icon">
                                    <i class="ion ion-checkmark-round"></i>
                                 </div>
                                 <a href="<?= base_url('solicitud') ?>" class="small-box-footer">Ver más...<i class="fas fa-arrow-circle-right"></i></a>
                              </div>
                           <!-- ./Fin small box -->   
                           </div>

                        </div>
                     </div>
                  </div>
               </div>
            </div>

        		<?php
               }
            ?>
            <!-- /.row -->
      	</div><!-- /.container-fluid -->
    	</div>
    	<!-- /.content -->
  	</div>
  	<!-- /.content-wrapper -->
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('js/Home/home.js') ?>"></script>
<?= $this->endSection() ?>
<?= $this->section('modals') ?>
<div class="viewmodal"></div>
<?= $this->endSection() ?>
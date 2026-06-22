<!-- Main Sidebar Container -->
   <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      <a href="#" class="brand-link">
         <img src="<?= base_url('dist/img/logo-corporativos.png') ?>" alt="Corporativo-S" class="brand-image img-circle elevation-3" style="opacity: .8">
         <span class="brand-text font-weight-light">CORPORATIVO-S</span>
      </a>
      <!-- Sidebar -->
      <div class="sidebar">
         <!-- Sidebar user (optional) -->
         <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
               <?php
               if (session()->get('admin') == 1){
               ?>
               <img src="<?= base_url('dist/img/user2-160x160.jpg') ?>" class="img-circle elevation-2" alt="User Image">
               <?php
               }else{
               ?>
               <img src="<?= base_url('dist/img/user_generico.jpg') ?>" class="img-circle elevation-2" alt="User Image">
               <?php
               }
               ?>
            </div>
            <div class="info">
               <a href="#" class="d-block"><?= session('nombre') . ' ' . session('apellido') ?></a>
            </div>
         </div>

      <!-- SidebarSearch Form -->
         <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
               <input class="form-control form-control-sidebar" type="search" id="buscar" placeholder="Buscar" aria-label="Search">
               <div class="input-group-append">
                  <button class="btn btn-sidebar">
                     <i class="fas fa-search fa-fw"></i>
                  </button>
               </div>
            </div>
         </div>
         <!-- Sidebar Menu -->
         <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
               <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
               <?php
               //Administrador
               if (session()->get('admin') == 1){
               ?>
               <li class="nav-item">
                  <a href="<?= base_url('home') ?>" class="nav-link">
                     <i class="nav-icon fas fa-tachometer-alt"></i>
                     <p>
                        Dashboard
                        <i class="right fas fa-angle-left"></i>
                     </p>
                  </a>
               </li>            
               <li class="nav-item">
                  <a href="<?= base_url('afiliacion') ?>" class="nav-link">
                     <i class="nav-icon fas fa-th"></i>
                     <p>Afiliaciones</p>
                  </a>
               </li>
               <?php } ?>
               <?php
               //Opciones para el Asociado
               if (session()->get('admin') != 1 && session()->get('af_activo') ){ 
               ?>
               <li class="nav-item">
                  <a href="<?= base_url('actdatos') ?>" class="nav-link">
                     <i class="nav-icon fas fa-edit"></i>
                     <p>Actualizar datos</p>
                  </a>
               </li>
               <li class="nav-item">
                  <a href="<?= base_url('retirar') ?>" class="nav-link">
                     <i class="nav-icon fas fa-user-times"></i>
                     <p>Solicitar retiro</p>
                  </a>
               </li>
               <li class="nav-item">
                  <a href="<?= base_url('solicitud/modificar_aportes') ?>" class="nav-link">
                     <i class="nav-icon fas fa-retweet"></i>
                     <p>Modificar Valor Aportes</p>
                  </a>
               </li>
               <?php
               }
               ?>
               <li class="nav-item">
                  <a href="<?= base_url('solicitud') ?>" class="nav-link">
                     <i class="nav-icon fas fa-cart-plus"></i>
                     <p>Solicitud Auxilios y Convenios</p>
                  </a>
               </li>

               <li class="nav-item">
                  <a href="<?= base_url('solcredito') ?>" class="nav-link">
                     <i class="nav-icon fas fa-dollar-sign"></i>
                     <p>Solicitud de Crédito</p>
                  </a>
               </li>

               <?php
               if (session()->get('admin') != 1){
               ?>
               <li class="nav-item">
                  <a href="<?= base_url('estado_cuenta') ?>" class="nav-link">
                     <i class="nav-icon fas fa-piggy-bank"></i>
                     <p>Estado de Cuenta</p>
                  </a>
               </li>
               <li class="nav-item">
                  <a href="<?= base_url('certificado_renta') ?>" class="nav-link">
                     <i class="nav-icon fas fa-file-invoice-dollar"></i>
                     <p>Certificado Renta</p>
                  </a>
               </li>
               <li class="nav-item">
                  <a href="<?= base_url('solicitud/pqrs_generar') ?>" class="nav-link">
                     <i class="nav-icon fas fa-handshake"></i>
                     <p>Generar PQRs</p>
                  </a>
               </li>
               <?php
               }
               ?>
               <li class="nav-item">
                  <a href="<?= base_url('simulador') ?>" class="nav-link">
                     <i class="nav-icon fas fa-calculator"></i>
                     <p>Simulador de Crédito</p>
                  </a>
               </li>
               
               <?php
               if (session()->get('admin') == 1){
                  //Administrador
               ?>
               <li class="nav-item">
                  <a href="#" class="nav-link">
                     <i class="nav-icon fas fa-wrench"></i>
                     <p>
                        Utilidades
                        <i class="fas fa-angle-left right"></i>
                     </p>
                  </a>
                  <ul class="nav nav-treeview">
                     <li class="nav-item">
                        <a href="<?= base_url('tiposolicitud') ?>" class="nav-link">
                           <i class="far fa-circle nav-icon"></i>
                           <p>Tipos de Solicitud</p>
                        </a>
                     </li>
                  </ul>
                  <ul class="nav nav-treeview">
                     <li class="nav-item">
                        <a href="<?= base_url('lineacredito') ?>" class="nav-link">
                           <i class="far fa-circle nav-icon"></i>
                           <p>Líneas de Crédito</p>
                        </a>
                     </li>
                  </ul>
                  <ul class="nav nav-treeview">
                     <li class="nav-item">
                        <a href="<?= base_url('saldos') ?>" class="nav-link">
                           <i class="far fa-circle nav-icon"></i>
                           <p>Saldos de Asociados</p>
                        </a>
                     </li>
                  </ul>
                  <ul class="nav nav-treeview">
                     <li class="nav-item">
                        <a href="<?= base_url('generar_usuarios') ?>" class="nav-link">
                           <i class="far fa-circle nav-icon"></i>
                           <p>Generar Usuarios</p>
                        </a>
                     </li>
                  </ul>
               </li>
               <?php
               }
               ?>
               <li class="nav-item">
                  <a href="<?= base_url('logout') ?>" class="nav-link">
                     <i class="nav-icon fas fa-power-off"></i>
                     <p>Cerrar Sesión</p>
                  </a>
               </li>
            </ul>
         </nav>
         <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
   </aside>
<!-- Main Sidebar Container -->
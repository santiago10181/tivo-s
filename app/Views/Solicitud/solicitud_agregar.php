<div class="modal fade" id="solicitud-agregar-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog modal-lg">
      <div class="modal-content text-xs">
         <div class="modal-header">
            <h6 class="modal-title" id="exampleModalLabel">Nueva Solicitud de Servicio</h6>
            <button type="button" class="close btn-sm" data-dismiss="modal" aria-label="Close">
               <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <!-- Small boxes (Stat box) -->
            <div class="form-row"> 
               <div class="col-md-12">           
                  <div class="alert alert-warning alert-dismissible">
                     <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                     <h6><i class="icon fas fa-exclamation-triangle"></i> ¡Atención!</h6>
                     La Aprobación de la solicitud está sujeta a las politicas y reglamentación de CORPORATIVO-S.  
                  </div>
               </div>
            </div>
            <?= form_open_multipart('solicitud/agregar', ['id' => 'solicitud-agregar']) ?>
            <div class="form-row">
               <div class="col-md-6">
                  <div class="form-group">
                     <label for="tipo">Tipos de Solicitud</label>
                     <select class="form-control form-control-sm text-xs" name="tipo" id="tipo" onchange="tipoSolicitud(this.value)" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($tiposolicitud as $tipo){ ?>
                           <option value="<?= $tipo['codigo_solicitud'] ?>"><?= $tipo['nombre'] ?></option>
                        <?php } ?>
                     </select>
                  </div>
               </div>
            </div>
            <div id="div_auxFondo" hidden>
               <div class="form-row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <label for="tipo">Auxilio Fondo Solidario</label>
                        <select class="form-control form-control-sm text-xs" name="aux_fondo" id="aux_fondo" >
                           <option value="">Seleccione...</option>
                           <?php foreach ($auxilios as $clave => $valor) { ?>
                           <option value="<?= $clave ?>"><?= $valor ?></option>
                           <?php } ?>
                        </select>
                     </div>
                  </div>
               </div>         
            </div>
            <div id="div_boleteria" hidden>
               <div class="form-row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <label for="tipo_boleteria">Tipo de Servicio</label>
                        <select class="form-control form-control-sm text-xs" name="tipo_boleteria" id="tipo_boleteria" >
                           <option value="">Seleccione...</option>
                           <?php foreach ($boleteria as $clave => $valor) { ?>
                           <option value="<?= $clave ?>"><?= $valor ?></option>
                           <?php } ?>
                        </select>
                     </div>
                  </div>
               </div>         
            </div>
            <div id="div_cuotas" hidden>
               <div class="form-row">
                  <div class="col-md-6">
                     <div class="form-group">
                        <label for="cuotas">No. Cuotas a descontar por nómina</label>
                        <input type='number' class="form-control form-control-sm text-xs" name="cuotas" id="cuotas" min="0">
                     </div>
                  </div>
               </div>
            </div>
<!-- campos comunes a todas las solicitudes -->
            <!-- /.Accordion -->
            <div id="accordion">
               <div class="card card-primary card-tabs">
                  <div class="card-header p-0 pt-1">
                     <div class="col-md-12">
                        <a class="card-title text-xs" data-toggle="collapse" href="#collapse01">INSTRUCCIONES PARA SU SOLICITUD  (Clic para Expandir/Contraer)</a>
                     </div>
                  </div>
                  <div id="collapse01" class="collapse show" data-parent="#accordion">
                     <div class="card-body">
                        <p class="card-text" style="text-align:justify"><strong>AUXILIOS SOLIDARIOS</strong>: Requiere una antigüedad de un año en la Cooperativa, adjuntar la documentación de acuerdo al auxilio no mayor a 30 días calendario, Soportes. Auxilio óptico (factura de compra), Auxilio nacimiento (registro civil hijos), Axilio funerario (registro civil de defunción padres-hijos-conyugue) auxilio tratamiento médico (Historia Clínica, fórmulas y exámenes médicos y Factura no POS).<br><strong>BOLETERIA y/o PASAPORTES</strong>: Incluir cantidad de Boletas y/o Pasaportes a solicitar, Nombre del Convenio y Valor Total del descuento, Número de cuotas para descontar por nómina.<br><strong>SOAT</strong>: Escribir los siguientes datos del propietario del vehiculo: Nombres y Apellidos, Fecha de Nacimiento, Dirección y Teléfono, Número de cuotas para descontar por nómina. Adjuntar Imágen de Tarjeta de Propiedad.<br><strong>SERVICIOS  DE SALUD</strong>: Incluir el nombre del Convenio, Plan solicitado,Beneficiarios del Asociado, Fechas de nacimiento y Parentesco de cada uno de ellos.<br><strong>SERVICIOS EXEQUIALES</strong>: Incluir el nombre del Convenio, Plan Solicitado, Beneficiarios del Asociado, Fechas de nacimiento y Parentesco de cada uno de ellos.<br><strong>SERVICIO DE GIMNASIO</strong>: Diligenciar la matriz de datos y adjuntarla a la solicitud.<br></p>
                     </div>
                  </div>
               </div> 
               <!-- /.card -->
            </div>
            <!-- /.Accordion -->

            <div class="form-row">
               <div class="col-md-12">
                  <div class="form-group">
                     <label for="descripcion" class="">Descripción de su solicitud (Diligenciar teniendo en cuenta las instrucciones arriba descritas)</label>
                     <textarea name="descripcion" id="descripcion" placeholder="Ingrese una descripción breve (hasta 255 caracteres)" rows="2" class="form-control form-control-sm text-xs" onkeyup="javascript:this.value=this.value.toUpperCase();" required></textarea>
                  </div>
               </div>
            </div>

            <div class="form-row"> 
               <div class="col-md-6">
                  <div class="form-group">
                     <label for="archivo_adjunto">Archivo adjunto (Máximo 4MB). Formatos permitidos son PDF, JPG y JPEG.</label>
                     <div class="input-group">
                        <div class="custom-file">
                           <input type="file" class="custom-file-input input-sm text-xs" name="archivo_adjunto" id="archivo_adjunto" accept="application/pdf,image/jpg,image/jpeg">
                           <label class="custom-file-label" for="archivo_adjunto">Seleccione archivo</label>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div id="div_aut_descuento" class="form-row"> 
               <!-- /.card -->
               <div class="card card-primary card-tabs">
                  <div class="card-header p-0 pt-1">
                     <div class="col-12">
                        <h6 class="text-sm">AUTORIZACIÓN DE DESCUENTO</h6>
                     </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                     <p class="card-text" style="text-align:justify">De ser aceptada mi solicitud, en mi condición de trabajador autorizo expresamente al empleador (SOCIEDAD COLOMBIANA DE ANESTESIOLOGIA Y REANIMACIÓN; FEPASDE PRODUCTOS Y SERVICIOS S.A; VITARTIS AGENCIA DE SEGUROS; CORE ABOGADOS) descontar de mi salario mensual la suma correspondiente, para que dicho descuento sea abonado al crédito otorgado por la Cooperativa de Trabajadores del Grupo Corporativo S.C.A.R.E., hasta cubrir el total de la obligación con la cooperativa. Es entendido que en el evento de no efectuarse el descuento por nomina conforme a la autorización aquí otorgada, me obligo a realizar los pagos mensualmente de dichas cuotas mediante consignación en la cuenta corriente que se me indique. Igualmente autorizo de manera permanente e irrevocable al empleador para que una vez termine mi contrato de trabajo, el valor correspondiente a la liquidación de mis salarios, salario integral, sobresueldos, prestaciones sociales, descansos obligatorios remunerados, vacaciones, indemnizaciones, bonificaciones legales y extralegales, premios, bonos, contratos accesorios, primas de éxito, técnicas, de vacaciones, compensaciones, o cualquier otro pago a mi favor presente o futuro, derivado de la relación laboral, sea destinado al pago del saldo insoluto de las obligaciones que he contraído a favor de la Cooperativa de Trabajadores del Grupo Corporativo SCARE cuya sigla es “CORPORATIVO-S”, girando a esta empresa los dineros por el monto que la misma defina.</p>
                  </div>
               </div>
               <!-- /.card -->
            </div>

<!-- Fin campos comunes a todas las solicitudes -->
            <?= form_close() ?>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm close-modal" data-dismiss="modal">Cancelar</button>
            <button form="solicitud-agregar" type="submit" class="btn btn-primary btn-sm btnsubmit">Enviar</button>
         </div>
      </div>
   </div>
</div>
<script>
   function tipoSolicitud(val) {
      //Mostrar u ocultar secciones de la página
      if (val == 'AUX'){
         // Mostrar seccion
         $('#div_aut_descuento').prop('hidden',true);
         $('#div_auxFondo').prop('hidden',false);
         $('#div_boleteria').prop('hidden',true);
         $('#div_cuotas').prop('hidden',true);
      } else if (val == 'BOL'){
         // Mostrar seccion
         $('#div_aut_descuento').prop('hidden',false);
         $('#div_boleteria').prop('hidden',false);
         $('#div_cuotas').prop('hidden',false);
         $('#div_auxFondo').prop('hidden',true);
      } else if (val == 'SOA'){
         // Mostrar seccion
         $('#div_aut_descuento').prop('hidden',false);
         $('#div_boleteria').prop('hidden',true);
         $('#div_auxFondo').prop('hidden',true);
         $('#div_cuotas').prop('hidden',false);

      } else if (val == 'EXE'){
         // Mostrar seccion
         $('#div_aut_descuento').prop('hidden',false);
         $('#div_boleteria').prop('hidden',true);
         $('#div_auxFondo').prop('hidden',true);
         $('#div_cuotas').prop('hidden',false);

      } else if (val == 'GYM'){
         // Mostrar seccion
         $('#div_aut_descuento').prop('hidden',false);
         $('#div_boleteria').prop('hidden',true);
         $('#div_auxFondo').prop('hidden',true);
         $('#div_cuotas').prop('hidden',false);

      } else if (val == 'SAL'){
         // Mostrar seccion
         $('#div_aut_descuento').prop('hidden',false);
         $('#div_boleteria').prop('hidden',true);
         $('#div_auxFondo').prop('hidden',true);
         $('#div_cuotas').prop('hidden',false);
         
      } else{
         // Mostrar seccion
         $('#div_aut_descuento').prop('hidden',false);
         $('#div_boleteria').prop('hidden',true);
         $('#div_auxFondo').prop('hidden',true);
      }
   }
</script>
<script src="<?= base_url('js/Solicitud/new.js') ?>" type="text/javascript"></script>
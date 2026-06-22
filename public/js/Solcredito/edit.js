$(function () {
   bsCustomFileInput.init();
});

function fTotIngresos(){
   var salario = isNaN($('#sol_salario').val())? $('#sol_salario').val() : '0';
   var honorarios = isNaN($('#sol_honorarios').val())? $('#sol_honorarios').val() : '0';
   var otros_ingresos = isNaN($('#sol_otros_ingresos').val())? $('#sol_otros_ingresos').val() : '0';

   var vsalario = parseInt(salario.replace(/[$,]/g,''),10);
   var vhonorarios = parseInt(honorarios.replace(/[$,]/g,''),10);
   var votros_ingresos = parseInt(otros_ingresos.replace(/[$,]/g,''),10);
   var vtot_ingresos = vsalario+vhonorarios+votros_ingresos;

   $('#sol_tot_ingresos').val(formatNumber(vtot_ingresos));
   return false;
}

function fTotEgresos(){
   var gasto_familia = isNaN($('#sol_gasto_familia').val())? $('#sol_gasto_familia').val() : '0' ;
   var gasto_financiero = isNaN($('#sol_gasto_financiero').val())? $('#sol_gasto_financiero').val() : '0';
   var otros_gastos = isNaN($('#sol_otros_gastos').val())? $('#sol_otros_gastos').val() : '0';
   
   var vgasto_familia = parseInt(gasto_familia.replace(/[$,]/g,''),10);
   var vgasto_financiero = parseInt(gasto_financiero.replace(/[$,]/g,''),10);
   var votros_gastos = parseInt(otros_gastos.replace(/[$,]/g,''),10);
   var vtot_egresos = vgasto_familia+vgasto_financiero+votros_gastos;

   $('#sol_tot_egresos').val(formatNumber(vtot_egresos));
   return false;
}

$('#solcredito-complementaria').submit(function(e) {
   e.preventDefault();
   $.ajax({
      type: "POST",
      url: $(this).attr('action'),
      data: $(this).serialize(),
      dataType: "json",
      beforeSend: function() {
         $('.btnsubmit-edit').attr('disable', 'disabled');
         $('.btnsubmit-edit').html('<i class="fa fa-spin fa-spinner"></i>')
      },
      
      complete: function() {
         $('.btnsubmit-edit').removeAttr('disable');
         $('.btnsubmit-edit').html('Actualizar')
      },
      
      success: function(response) {
         if (response.error) {
            alert(response.error);
         } else {
            alert(response.success);
            $("#modalComplementaria").modal('hide');
         }
      },
      
      error: function(xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      }
   });
   return false;
})

$('#solcredito-laboral').submit(function(e) {
   e.preventDefault();
   $.ajax({
      type: "POST",
      url: $(this).attr('action'),
      data: $(this).serialize(),
      dataType: "json",
      beforeSend: function() {
         $('.btnsubmit-edit').attr('disable', 'disabled');
         $('.btnsubmit-edit').html('<i class="fa fa-spin fa-spinner"></i>')
      },
      
      complete: function() {
         $('.btnsubmit-edit').removeAttr('disable');
         $('.btnsubmit-edit').html('Actualizar')
      },
      
      success: function(response) {
         if (response.error) {
            alert(response.error);
         } else {
            alert(response.success);
            $("#modalLaboral").modal('hide');
         }
      },
      
      error: function(xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      }
   });
   return false;
})

$('#solcredito-financiera').submit(function(e) {
   e.preventDefault();
   $.ajax({
      type: "POST",
      url: $(this).attr('action'),
      data: $(this).serialize(),
      dataType: "json",
      beforeSend: function() {
         $('.btnsubmit-edit').attr('disable', 'disabled');
         $('.btnsubmit-edit').html('<i class="fa fa-spin fa-spinner"></i>')
      },
      
      complete: function() {
         $('.btnsubmit-edit').removeAttr('disable');
         $('.btnsubmit-edit').html('Actualizar')
      },
      
      success: function(response) {
         if (response.error) {
            alert(response.error);
         } else {
            alert(response.success);
            $("#modalFinanciera").modal('hide');
         }
      },
      
      error: function(xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      }
   });
   return false;
})

$('#solcredito-inmuebles').submit(function(e) {
   e.preventDefault();
   $.ajax({
      type: "POST",
      url: $(this).attr('action'),
      data: $(this).serialize(),
      dataType: "json",
      beforeSend: function() {
         $('.btnsubmit').attr('disable', 'disabled');
         $('.btnsubmit').html('<i class="fa fa-spin fa-spinner"></i>')
      },
      
      complete: function() {
         $('.btnsubmit').removeAttr('disable');
         $('.btnsubmit').html('Actualizar')
      },
      
      success: function(response) {
         if (response.error) {
            alert(response.error);
         } else {
            alert(response.success);
            $("#modalInmuebles").modal('hide');
         }
      },
      
      error: function(xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      }
   });
   return false;
})

$('#solcredito-vehiculos').submit(function(e) {
   e.preventDefault();
   $.ajax({
      type: "POST",
      url: $(this).attr('action'),
      data: $(this).serialize(),
      dataType: "json",
      beforeSend: function() {
         $('.btnsubmit').attr('disable', 'disabled');
         $('.btnsubmit').html('<i class="fa fa-spin fa-spinner"></i>')
      },
      
      complete: function() {
         $('.btnsubmit').removeAttr('disable');
         $('.btnsubmit').html('Actualizar')
      },
      
      success: function(response) {
         if (response.error) {
            alert(response.error);
         } else {
            alert(response.success);
            $("#modalVehiculos").modal('hide');
         }
      },
      
      error: function(xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      }
   });
   return false;
})

$('#solcredito-referencias').submit(function(e) {
   e.preventDefault();
   $.ajax({
      type: "POST",
      url: $(this).attr('action'),
      data: $(this).serialize(),
      dataType: "json",
      beforeSend: function() {
         $('.btnsubmit').attr('disable', 'disabled');
         $('.btnsubmit').html('<i class="fa fa-spin fa-spinner"></i>')
      },
      
      complete: function() {
         $('.btnsubmit').removeAttr('disable');
         $('.btnsubmit').html('Actualizar')
      },
      
      success: function(response) {
         if (response.error) {
            alert(response.error);
         } else {
            alert(response.success);
            $("#modalReferencias").modal('hide');
         }
      },
      
      error: function(xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      }
   });
   return false;
})

$('#solcredito-conyuge').submit(function(e) {
   e.preventDefault();
   $.ajax({
      type: "POST",
      url: $(this).attr('action'),
      data: $(this).serialize(),
      dataType: "json",
      beforeSend: function() {
         $('.btnsubmit').attr('disable', 'disabled');
         $('.btnsubmit').html('<i class="fa fa-spin fa-spinner"></i>')
      },
      
      complete: function() {
         $('.btnsubmit').removeAttr('disable');
         $('.btnsubmit').html('Actualizar')
      },
      
      success: function(response) {
         if (response.error) {
            alert(response.error);
         } else {
            alert(response.success);
            $("#modalConyuge").modal('hide');
         }
      },
      
      error: function(xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      }
   });
   return false;
})

$('#solcredito-editar').submit(function(e) {
   e.preventDefault();
   if ($("#chk_autorizacion").prop('checked') == true){
      var r = confirm("Está seguro de Presentar esta Solicitud?" );
      if (r === true) {
         $.ajax({
            type: "POST",
            url: $(this).attr('action'),
            data: $(this).serialize(),
            dataType: "json",
            beforeSend: function() {
               $('.btnsubmit').attr('disable', 'disabled');
               $('.btnsubmit').html('<i class="fa fa-spin fa-spinner"></i>')
            },
            
            complete: function() {
               $('.btnsubmit').removeAttr('disable');
               $('.btnsubmit').html('Actualizar')
            },
            
            success: function(response) {
               if (response.error) {
               } else {
                  $("#solcredito-editar-modal").modal('hide');
                  $(".cuadro-alertas").html(
                     `<div class="alert alert-success alert-dismissible fade show" role="alert">
                     ${response.success}
                     <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                     </button>
                     </div>`
                  );table.ajax.reload(null, false );
               }
            },
            
            error: function(xhr, ajaxOption, thrownError) {
               alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
            }
         });
      }
   } else{
      alert('Debe Autorizar las Consultas y Descuentos a que de lugar la solicitud');
   }
   return false;
})

function verLinCredito(idLinea){
   $.ajax({
      type: "GET",
      url: 'solcredito/verlincredito',
      data:{idLinea: idLinea},
      dataType: "json",
      
      success: function (response) {
         if (response.error) {
            alert(response.error);
         } else {
            $("#max_plazo").val(response.max_plazo);
            $("#max_valor").val(formatNumber(response.max_valor));
            $("#sol_tasa_credito").val(response.tasa_int);
         }
      },
   });
}

function validaPlazo(plazo){
   if (parseInt(plazo,10) > parseInt($("#max_plazo").val(),10)){
      alert('El Plazo debe ser menor o igual al de la línea de crédito seleccionada: (' + $("#max_plazo").val() + ')');
      $("#sol_plazo_credito").val(null);
      $("#sol_plazo_credito").focus();
   }
}

function validaMonto(monto){
   monto=monto.replace(/,/g, "");
   maximo=$("#max_valor").val().replace(/,/g, "");
   if (parseInt(monto)  > parseInt(maximo)){
      alert('El Valor solicitado debe ser menor o igual al de la línea de crédito seleccionada: (' + $("#max_valor").val() + ')');
      $("#sol_valor_credito").val(null);
      $("#sol_valor_credito").focus();
   }
}

function mascara(o,f){  
   v_obj=o;  
   v_fun=f;  
   setTimeout("execmascara()",1);  
}  
         
function execmascara(){   
   v_obj.value=v_fun(v_obj.value);
}  
         
function cpf(v){     
   v=v.replace(/([^0-9\.]+)/g,''); 
   v=v.replace(/^[\.]/,''); 
   v=v.replace(/[\.][\.]/g,''); 
   v=v.replace(/\.(\d)(\d)(\d)/g,'.$1$2'); 
   v=v.replace(/\.(\d{1,2})\./g,'.$1'); 
   v=v.toString().split('').reverse().join('').replace(/(\d{3})/g,'$1,');    
   v=v.split('').reverse().join('').replace(/^[\,]/,''); 
   return v;  
} 

function formatNumber(n) {
   return n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function codeudor_agregar() {
   var idSolCredito = $('#id').val();
   $.ajax({
      type: "POST",
      url: "solcredito/new_codeudor",
      data: {
         id: idSolCredito,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#codeudor-agregar-modal").modal("show");
         }
      },
      
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function edit_codeudor(id) {
   $.ajax({
      type: "POST",
      url: "solcredito/editar_codeudor",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#codeudor-editar-modal").modal("show");
         }
      },
      
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function ver_anexo(id) {
   $.ajax({
      type: "GET",
      url: "solcredito/verAnexo",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      
      success: function (response) {
         var iframe = document.getElementById("ifAdjunto");
         iframe.setAttribute("src", response.success);
      },
      
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function del_anexo(id) {
   var r = confirm("Está seguro de BORRAR este archivo?" );
   if (r === true) {
      $.ajax({
         type: "POST",
         url: "solcredito/delAnexo",
         data: {
            id: id,
            csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
         },
         dataType: "json",
         
         success: function (response) {
            if (response.success) {
               alert(response.success);
               window.location.reload();
            }
         },
         
         error: function (xhr, ajaxOption, thrownError) {
            alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
         },
      });
   }
}

$("#solcredito-addanexo").submit(function (e) {
   e.preventDefault();
   var r = confirm("Está seguro de Adjuntar los archivos?" );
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
            $(".btnsubmit").html("Adjuntar Archivos");
         },
               
         success: function(response) {
            if (response.error) {
               alert(response.error);
            } else {
               alert(response.success);
               $("#modalAnexos").modal('hide');
            }
            window.location.reload();
         },
               
         error: function (xhr, ajaxOption, thrownError) {
            alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
         },
      });
   }
   return false;
});
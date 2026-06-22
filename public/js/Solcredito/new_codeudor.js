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

$("#codeudor-agregar-modal").on("hidden.bs.modal", function () {
   $(".modal-backdrop").remove();
});

$("#codeudor-agregar").submit(function (e) {
   e.preventDefault();
   if ($("#chk_autorizacion").prop('checked') == true){
      var r = confirm("Está seguro de Agregar este Codeudor?" );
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
               $(".btnsubmit").html("Guardar");
            },
               
            success: function (response) {
               if (response.error) {
                  alert(response.error);
               } else {
                  $("#codeudor-agregar-modal").modal("hide");
                  alert(response.success);
                  window.location.reload();
               }
            },
               
            error: function (xhr, ajaxOption, thrownError) {
               alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
            },
         });
      }
   }else{
      alert('Debe Autorizar las Consultas y Descuentos a que de lugar la solicitud');
   }
   return false;
});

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

function revCodeudor(numDoc) {
   $idSolcredito = $('#id_solcredito').val();

   $.ajax({
   type: "GET",
      url: 'solcredito/verCodeudor',
      data: {idSolcredito : $idSolcredito, idCodeudor: numDoc},
      dataType: "json",
         success: function (response) {
         if (response.error) {
            alert(response.error);
            $('#sol_num_doc').val('');
            $('#sol_num_doc').focus();
         }
      },
   });
}
$("#solcredito-aprobar").submit(function (e) {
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
         $('.btnsubmit').html('Enviar')
      },
         
      success: function (response) {
         $("#solcredito-aprobar-modal").modal("hide");
         if (response.success) {
            $(".cuadro-alertas").html(
               `<div class="alert alert-success alert-dismissible fade show" role="alert">
                  ${response.success}
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
               </div>`
            );
            table.ajax.reload();
         }
         if (response.error) {
            $(".cuadro-alertas").html(
               `<div class="alert alert-danger alert-dismissible fade show" role="alert">
                  ${response.error}
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                  </button>
               </div>`
            );
         }
      },
       
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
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
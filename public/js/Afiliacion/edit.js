$("#afiliacion-editar").submit(function (e) {
   e.preventDefault();
   var r = confirm("¿Está seguro de Actualizar los datos como asociado?");      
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
            $(".btnsubmit").html("Actualizar");
         },
         
         success: function (response) {
            if (response.error) {
               alert("Hubo un error en la validación");
            } else {
               alert(response.success);
               window.location.reload();
            }
         },
         
         error: function (xhr, ajaxOption, thrownError) {
            alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
         },
      });
   }
   return false;
});
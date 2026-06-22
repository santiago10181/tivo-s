$("#afiliacion-retirar").submit(function (e) {
   e.preventDefault();
   var r = confirm("¿Está seguro de Solicitar el Retiro como asociado? Algunas opciones del menú serán deshabilitadas.");      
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
            $(".btnsubmit").html("Enviar");
         },
       
         success: function (response) {
            if (response.error) {
               alert(response.error);
            } else {
               alert(response.success);
               window.location.href = "home";
            }   
         },

         error: function (xhr, ajaxOption, thrownError) {
            alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
         },
      });
   }
   return false;
});
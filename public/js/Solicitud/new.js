$(function () {
   bsCustomFileInput.init();
});

$("#solicitud-agregar-modal").on("hidden.bs.modal", function (event) {
   document.getElementById("solicitud-agregar").reset();
});

$("#solicitud-agregar").submit(function (e) {
   e.preventDefault();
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
            $("#solicitud-agregar-modal").modal("hide");
            $(".cuadro-alertas").html(
               `<div class="alert alert-success alert-dismissible fade show" role="alert">
                    ${response.success}
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                  </button>
               </div>`
            );
            table.ajax.reload(null, false);
         }
      },
      
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
});
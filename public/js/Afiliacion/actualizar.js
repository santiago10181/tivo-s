$("#afiliacion-actdatos").submit(function (e) {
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
         $(".btnsubmit").html("Guardar");
      },
      
      success: function (response) {
         if (response.error) {
            if (response.error.codigo) {
               $("#codigo").addClass("is-invalid");
               $(".validationCodigo").html(response.error.codigo);
            } else {
               $("#codigo").removeClass("is-invalid");
               $(".validationCodigo").html("");
            }

            if (response.error.nombre_animal) {
               $("#nombre_animal_edit").addClass("is-invalid");
               $(".validationNombre").html(response.error.nombre_animal);
            } else {
               $("#nombre_animal_edit").removeClass("is-invalid");
               $(".validationNombre").html("");
            }
         } else {
            $("#animal-editar-modal").modal("hide");
            $(".cuadro-alertas").html(
               `<div class="alert alert-success alert-dismissible fade show" role="alert">
                  ${response.success}
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
               </div>`
            );
            try {
               home();
            } catch (error) {
               console.log();
            }
            try {
               table.ajax.reload(null, false);
            } catch (error) {
               console.log();
            }
         }
      },
      
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
   return false;
});
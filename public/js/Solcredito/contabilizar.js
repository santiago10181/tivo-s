$("#solcredito-contabilizar").submit(function (e) {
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
         $("#solcredito-contabilizar-modal").modal("hide");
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
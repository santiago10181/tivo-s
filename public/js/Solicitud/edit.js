$('#solicitud-editar').submit(function(e) {
   e.preventDefault();
   var r = confirm("Está seguro de Presentar nuevamente esta Solicitud?" );
   if (r === true) {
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
            } else {
               $("#solicitud-editar-modal").modal('hide');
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
   return false;
})
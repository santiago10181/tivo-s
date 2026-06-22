function home() {
   $.ajax({
      type: "POST",
      url: "Home/datosHome",
      data: {
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      
      success: (data) => {
         let afiliaciones = document.getElementById("afiliaciones");
         let por_aprobar = document.getElementById("por_aprobar");
         let por_confirmar = document.getElementById("por_confirmar");
         let por_retirar = document.getElementById("por_retirar");
         let retirados = document.getElementById("retirados");
      
         afiliaciones.innerHTML = data.afiliaciones;
         por_aprobar.innerHTML = data.por_aprobar;
         por_confirmar.innerHTML = data.por_confirmar;
         por_retirar.innerHTML = data.por_retirar;
         retirados.innerHTML = data.retirados;
      },
      
      error: (xhr, ajaxOption, thrownError) =>
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError),
   });
}
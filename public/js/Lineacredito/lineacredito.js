function agregar() {
   $.ajax({
      type: "POST",
      url: "lineacredito/new",
      data: {
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      beforeSend: function () {
         $("#agregarBtn").attr("disable", "disabled");
         $("#agregarBtn").html('<i class="fa fa-spin fa-spinner"></i>');
      },
      complete: function () {
         $("#agregarBtn").removeAttr("disable");
         $("#agregarBtn").html("Nueva Línea");
      },
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#lineacredito-agregar-modal").modal("show");
         }
      },
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function edit(id) {
   $.ajax({
      type: "POST",
      url: "lineacredito/editar",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#lineacredito-editar-modal").modal("show");
         }
      },
      
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function activar_desactivar(id) {
   $.ajax({
      type: "POST",
      url: "lineacredito/borrar",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#lineacredito-borrar-modal").modal("show");
         }
      },
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

var table = $("#myTable").DataTable({
   language: {
      processing: "Procesando...",
      lengthMenu: "Mostrar _MENU_ registros",
      zeroRecords: "No se encontraron resultados",
      emptyTable: "Ningún dato disponible en esta tabla",
      info:
      "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
      infoEmpty: "Mostrando registros del 0 al 0 de un total de 0 registros",
      infoFiltered: "(filtrado de un total de _MAX_ registros)",
      search: "Buscar:",
      infoThousands: ",",
      loadingRecords: "Cargando...",
      paginate: {
         first: "Primero",
         last: "Último",
         next: "Siguiente",
         previous: "Anterior",
      },
      aria: {
         sortAscending: ": Activar para ordenar la columna de manera ascendente",
         sortDescending: ": Activar para ordenar la columna de manera descendente",
      },
      buttons: {
         copy: "Copiar",
         colvis: "Visibilidad",
         collection: "Colección",
         colvisRestore: "Restaurar visibilidad",
         copyKeys:
         "Presione ctrl o u2318 + C para copiar los datos de la tabla al portapapeles del sistema. <br /> <br /> Para cancelar, haga clic en este mensaje o presione escape.",
         copySuccess: {
            1: "Copiada 1 fila al portapapeles",
            _: "Copiadas %d fila al portapapeles",
         },
         copyTitle: "Copiar al portapapeles",
         csv: "CSV",
         excel: "Excel",
         pageLength: {
            "-1": "Mostrar todas las filas",
            1: "Mostrar 1 fila",
            _: "Mostrar %d filas",
         },
         pdf: "PDF",
         print: "Imprimir",
      },
      decimal: ",",
      searchPanes: {
         clearMessage: "Borrar todo",
         collapse: {
            0: "Paneles de búsqueda",
            _: "Paneles de búsqueda (%d)",
         },
         count: "{total}",
         countFiltered: "{shown} ({total})",
         emptyPanes: "Sin paneles de búsqueda",
         loadMessage: "Cargando paneles de búsqueda",
         title: "Filtros Activos - %d",
      },
      select: {
         1: "%d fila seleccionada",
         _: "%d filas seleccionadas",
         cells: {
            1: "1 celda seleccionada",
            _: "$d celdas seleccionadas",
         },
         columns: {
            1: "1 columna seleccionada",
            _: "%d columnas seleccionadas",
         },
      },
      thousands: ".",
   },
   ajax: {
      url: "lineacredito/lista",
      type: "POST",
      data: {
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataSrc: "data",
      
      complete: ()=>{$(function () {
         $('[data-toggle="tooltip"]').tooltip()
      })}
   },
   columns: [
      {
         data: "id",
      },
      {
         data: "lin_nombre",
      },
      {
         data: "lin_max_plazo",
      },
      {
         data: "lin_max_valor",
      },
      {
         data: "lin_tasa_int",
      },
      {
         data: "deleted_at",
      },
      {
         data: "opciones",
      },
   ],
   columnDefs: [
      { targets: 3, render: $.fn.dataTable.render.number(',', '.', 0, '')},
   ],
});

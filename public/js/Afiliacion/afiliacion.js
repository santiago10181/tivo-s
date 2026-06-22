var filtro=$("#filtro").val();

function verAf(id) {
   $.ajax({
      type: "POST",
      url: "afiliacion/verAfiliacion",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#afiliacion-verdatos-modal").modal("show");
         }
      },
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function imprimir(id) {
   $.ajax({
      type: "POST",
      url: "afiliacion/imprimir",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      
      success: function (response) {
         table.ajax.reload();
      },
      
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function pdf_retiro(id) {
   $.ajax({
      type: "POST",
      url: "afiliacion/pdf_retiro",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      
      success: function (response) {
         table.ajax.reload();
      },
      
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function activar_desactivar(id) {
   $.ajax({
      type: "POST",
      url: "afiliacion/borrar",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#afiliacion-borrar-modal").modal("show");
         }
      },
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function aprobar(id) {
   $.ajax({
      type: "POST",
      url: "afiliacion/aprobar",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#afiliacion-aprobar-modal").modal("show");
         }
      },
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function aprob_retiro(id) {
   $.ajax({
      type: "POST",
      url: "afiliacion/aprob_retiro",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#afiliacion-aprob_retiro-modal").modal("show");
         }
      },
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function reversar_ret(id) {
   $.ajax({
      type: "POST",
      url: "afiliacion/reversar_retiro",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#afiliacion-reversar-modal").modal("show");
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
      searchBuilder: {
         add: "Añadir condición",
         button: {
            0: "Constructor de búsqueda",
            _: "Constructor de búsqueda (%d)",
         },
         clearAll: "Borrar todo",
         condition: "Condición",
         conditions: {
            date: {
               after: "Despues",
               before: "Antes",
               between: "Entre",
               empty: "Vacío",
               equals: "Igual a",
               not: "No",
               notBetween: "No entre",
               notEmpty: "No Vacio",
            },
            moment: {
               after: "Despues",
               before: "Antes",
               between: "Entre",
               empty: "Vacío",
               equals: "Igual a",
               not: "No",
               notBetween: "No entre",
               notEmpty: "No vacio",
            },
            number: {
               between: "Entre",
               empty: "Vacio",
               equals: "Igual a",
               gt: "Mayor a",
               gte: "Mayor o igual a",
               lt: "Menor que",
               lte: "Menor o igual que",
               not: "No",
               notBetween: "No entre",
               notEmpty: "No vacío",
            },
            string: {
               contains: "Contiene",
               empty: "Vacío",
               endsWith: "Termina en",
               equals: "Igual a",
               not: "No",
               notEmpty: "No Vacio",
               startsWith: "Empieza con",
            },
         },
         data: "Data",
         deleteTitle: "Eliminar regla de filtrado",
         leftTitle: "Criterios anulados",
         logicAnd: "Y",
         logicOr: "O",
         rightTitle: "Criterios de sangría",
         title: {
            0: "Constructor de búsqueda",
            _: "Constructor de búsqueda (%d)",
         },
         value: "Valor",
      },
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
      url: "afiliacion/lista",
      type: "POST",
      data: {
         filtro: filtro,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataSrc: "data",
      
      complete: ()=>{$(function () {
         $('[data-toggle="tooltip"]').tooltip()
      })}
   },
   columns: [
      {
         data: "id", "visible": false
      },
      {
         data: "created_at",
      },
      {
         data: "tipo_asociado",
      },
      {
         data: "estado_solicitud",
      },
      {
         data: "af_fecha_aprobacion",
      },
      {
         data: "af_fecha_retiro",
      },
      {
         data: "af_num_doc",
      },
      {
         data: "nombre",
      },
      {
         data: "updated_at",
      },
      {
         data: "deleted_at",
      },
      {
         data: "opciones",
      }
   ],

   columnDefs: [
      { targets: 6, render: $.fn.dataTable.render.number(',', '.', 0, '')},
   ],

   "rowCallback": function( row, data, index ) {
       const estadoColores = {
           'RETIRADO': 'red',
           'POR RETIRAR': 'yellow',
           'REINTEGRO': '#f4d03f',
           'POR CONFIRMAR': '#1abc9c',
           'AFILIADO': 'lime'
       };

       const color = estadoColores[data.estado_solicitud] || ''; // Usa color vacío si no hay coincidencia
       $("td:eq(2)", row).css('background-color', color);
   },
});
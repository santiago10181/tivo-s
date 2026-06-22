function agregar() {
   $.ajax({
      type: "POST",
      url: "solcredito/new",
      data: {
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      
      beforeSend: function () {
         $("#agregarBtn").attr("disable", "disabled");
      },
      
      complete: function () {
         $("#agregarBtn").removeAttr("disable");
      },
      
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#solcredito-agregar-modal").modal("show");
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
      url: "solcredito/editar",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#solcredito-editar-modal").modal("show");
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
      url: "solcredito/aprobar",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#solcredito-aprobar-modal").modal("show");
         }
      },
      
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function eliminar(id) {
   $.ajax({
      type: "POST",
      url: "solcredito/borrar",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#solcredito-borrar-modal").modal("show");
         }
      },
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function firmar(id) {
   $.ajax({
      type: "POST",
      url: "solcredito/firmar",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#solcredito-firmar-modal").modal("show");
         }
      },
      
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function desembolsar(id) {
   $.ajax({
      type: "POST",
      url: "solcredito/desembolsar",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#solcredito-desembolsar-modal").modal("show");
         }
      },
      
      error: function (xhr, ajaxOption, thrownError) {
         alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
      },
   });
}

function contabilizar(id) {
   $.ajax({
      type: "POST",
      url: "solcredito/contabilizar",
      data: {
         id: id,
         csrf_test_name: $("meta[name='X-CSRF-TOKEN']").attr("content"),
      },
      dataType: "json",
      success: function (response) {
         if (response.success) {
            $(".viewmodal").html(response.success);
            $("#solcredito-contabilizar-modal").modal("show");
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

      decimal: ",",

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

   pageLength: 50,
   order: [[0, 'desc']],
   ajax: {
      url: "solcredito/lista",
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
         data: "sol_fecha_solicitud",
      },
      {
         data: "sol_num_doc", className: "text-right",
      },
      {
         data: "nombre_asociado",
      },
      {
         data: "lin_nombre",
      },
      {
         data: "sol_valor_credito",className: "text-right",
      },
      {
         data: "sol_plazo_credito",
      },
      {
         data: "sol_tasa_credito",
      },
      {
         data: "sol_fecha_revision",
      },
      {
         data: "sol_estado",
      },
      {
         data: "opciones",
      },
   ],

   columnDefs: [
      { targets: 0, visible: true},
      { targets: 2, render: $.fn.dataTable.render.number(',', '.', 0, '')},
      { targets: 5, render: $.fn.dataTable.render.number(',', '.', 0, '')},
   ],
   "rowCallback": function( row, data, index ) {
       const estadoColores = {
           'PRESENTADA': '#f4d03f',
           'DEVUELTA': '#bbc6c4',
           'APROBADA': 'orange',
           'NEGADA': 'red',
           'FIRMADA': 'forestgreen',           
           'DESEMBOLSADA': '#07fbcf',
           'CONTABILIZADA': 'lime',
       };

       const color = estadoColores[data.sol_estado] || ''; // Usa color vacío si no hay coincidencia
       $("td:eq(9)", row).css('background-color', color);
   },
});

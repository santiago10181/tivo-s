<?php
//Helper con funciones generales y utilidades de uso común en la app
if (!function_exists('fmes_esp')) {
    function fmes_esp($fecha = null)
    {
        $meses = [
            1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
            5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
            9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre',
        ];

        // Usa la fecha actual si no se pasa ninguna
        $numeroMes = $fecha ? date('n', strtotime($fecha)) : date('n');

        return $meses[intval($numeroMes)] ?? 'mes inválido';
    }
}

if (!function_exists('fp_fecha_completa_esp')) {
   function fp_fecha_completa_esp($fecha = null)
   {
      $dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
      $meses = [
         1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
         5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
         9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre',
      ];

      $fecha = $fecha ? strtotime($fecha) : time();

      $diaSemana = $dias[date('w', $fecha)];
      $dia = date('d', $fecha);
      $mes = $meses[date('n', $fecha)];
      $anio = date('Y', $fecha);

      return "$diaSemana, $dia de $mes de $anio";
   }
}
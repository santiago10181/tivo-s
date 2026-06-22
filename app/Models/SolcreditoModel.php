<?php

namespace App\Models;

use CodeIgniter\Model;

class SolcreditoModel extends Model
{
   protected $table            = 'solcredito';
   protected $primaryKey       = 'id';
   protected $useAutoIncrement = true;
   protected $returnType       = 'array';
   protected $useSoftDeletes   = true;
   protected $useTimestamps    = true;
   protected $createdField     = 'created_at';
   protected $updatedField     = 'updated_at';
   protected $deletedField     = 'deleted_at';
   protected $allowedFields    = [
      //Datos especificos de la solicitud
      'sol_id_linea_credito',
      'sol_fecha_solicitud',
      'sol_valor_credito',
      'sol_plazo_credito',
      'sol_tasa_credito',
      'sol_tipo_garantia',
      'sol_creditos_recoge',

      //Identificacion del Asociado solicitante
      'sol_num_doc',
      //Resultado de revision
      'sol_estado',
      'sol_fecha_revision',
      'sol_observacion',
      'sol_valor_aprobado',
      //Datos del Solicitante
      'sol_nombre1',
      'sol_nombre2',
      'sol_apellido1',
      'sol_apellido2',
      'sol_tipo_doc',
      'sol_fecha_exp_doc',
      'sol_pais_exp_doc',
      'sol_dpto_exp_doc',
      'sol_ciudad_exp_doc',
      'sol_fecha_nac',
      'sol_ciudad_nac',
      //Informacion Complementaria
      'sol_estado_civil',
      'sol_num_hijos',
      'sol_personas_cargo',
      'sol_ciudad_casa',
      'sol_dir_casa',
      'sol_tel_casa',
      'sol_tipo_vivienda',
      'sol_estrato',
      'sol_celular',
      'sol_email',
      'sol_entrega_correo',
      //Informacion Laboral
      'sol_empresa_id',
      'sol_fecha_ing_trabajo',
      'sol_ciudad_trabajo',
      'sol_dependencia',
      'sol_cargo',
      'sol_profesion',
      'sol_tel_oficina',
      'sol_ext_tel_oficina',
      'sol_tel_oficina2',
      'sol_ext_tel_oficina2',
      'sol_email_oficina',
      //Informacion Financiera
      'sol_salario',
      'sol_honorarios',
      'sol_otros_ingresos',
      'sol_otros_ingresos_concepto',
      'sol_tot_ingresos',
      'sol_gasto_familia',
      'sol_gasto_financiero',
      'sol_otros_gastos',
      'sol_otros_gastos_concepto',
      'sol_tot_egresos',
      //Patrimonio Inmuebles
      'sol_tipo_inm',
      'sol_dir_inm',
      'sol_ciudad_inm',
      'sol_barrio_inm',
      'sol_valor_inm',
      'sol_hipoteca_inm',
      'sol_saldo_hipot_inm',
      'sol_entidad_hipot_inm',
      //Patrimonio Vehiculos
      'sol_placa_vehiculo',
      'sol_tipo_vehiculo',
      'sol_marca_vehiculo',
      'sol_linea_vehiculo',
      'sol_modelo_vehiculo',
      'sol_pignora_vehiculo',
      'sol_ent_pignora_vehiculo',
      'sol_valor_vehiculo',
      'sol_saldo_cred_vehiculo',
      'sol_cuota_cred_vehiculo',
      //Referencia Personal
      'sol_refp_nombre',
      'sol_refp_ciudad',
      'sol_refp_direccion',
      'sol_refp_telefono',
      'sol_refp_parentesco',
      //Referencia Familiar
      'sol_reff_nombre',
      'sol_reff_ciudad',
      'sol_reff_direccion',
      'sol_reff_telefono',
      'sol_reff_parentesco',
      //Informacion Conyuge
      'sol_cony_tipo_doc',
      'sol_cony_num_doc',
      'sol_cony_nombres',
      'sol_cony_apellido1',
      'sol_cony_apellido2',
      'sol_cony_celular',
      'sol_cony_telefono',
      'sol_cony_email',
      'sol_cony_empresa',
      'sol_cony_dir_empresa',
      'sol_cony_cargo_empresa',
      //Origen de Fondos
      'sol_origen_fondos',
      //Archivo Adjunto
      'archivo_adjunto',
      //Indicador de Devolucion
      'sol_num_dev',
      //Fechas de Actualización trámites
      'sol_fec_firmada',
      'sol_fec_desembolsada',
      'sol_fec_contabilizada',
      //Datos de auditoria
      'usuario_id',
      'created_at',
      'updated_at',
      'deleted_at'
   ];
}
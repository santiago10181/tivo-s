<?php

namespace App\Models;

use CodeIgniter\Model;

class AfiliacionModel extends Model
{
   protected $table            = 'afiliacion';
   protected $primaryKey       = 'id';
   protected $useAutoIncrement = true;
   protected $returnType       = 'array';
   protected $useSoftDeletes   = true;
   protected $useTimestamps    = true;
   protected $createdField     = 'created_at';
   protected $updatedField     = 'updated_at';
   protected $deletedField     = 'deleted_at';
   protected $allowedFields    = [
      'af_tipo_asociado',
      'af_tipo_trabajador',
      'af_nom_empresa_ad',
      'af_nombre1',
      'af_nombre2',
      'af_apellido1',
      'af_apellido2',
      'af_genero',
      'af_tipo_doc',
      'af_num_doc',
      'af_fecha_exp_doc',
      'af_pais_exp_doc',
      'af_dpto_exp_doc',
      'af_ciudad_exp_doc',
      'af_fecha_nac',
      'af_ciudad_nac',
      'af_nacionalidad',
      'af_estado_civil',
      'af_escolaridad',
      'af_personas_cargo',
      'af_dir_casa',
      'af_ciudad_casa',
      'af_barrio_casa',
      'af_tel_casa',
      'af_tipo_vivienda',
      'af_estrato',
      'af_celular',
      'af_email',
      'af_vehiculo',
      'af_profesion',
      //Informacion Laboral
      'af_empresa_id',
      'af_fecha_ing_trabajo',
      'af_ciudad_trabajo',
      'af_dependencia',
      'af_cargo',
      'af_tel_oficina',
      'af_ext_tel_oficina',
      'af_email_oficina',
      'af_tipo_cta_banco',
      'af_nom_banco',
      'af_num_cta_banco',
      //Informacion Financiera
      'af_salario',
      'af_ingresos',
      'af_egresos',
      'af_otros_ingresos',
      'af_otros_ingresos_concepto',
      'af_activos',
      'af_pasivos',
      'af_porc_aporte',
      //Informacion Cónyuge e Hijos
      'af_nom_conyuge',
      'af_doc_conyuge',
      'af_nom_h1',
      'af_num_doc_h1',
      'af_fecha_nac_h1',
      'af_escolaridad_h1',
      'af_nom_h2',
      'af_num_doc_h2',
      'af_fecha_nac_h2',
      'af_escolaridad_h2',
      'af_nom_h3',
      'af_num_doc_h3',
      'af_fecha_nac_h3',
      'af_escolaridad_h3',
      'af_nom_h4',
      'af_num_doc_h4',
      'af_fecha_nac_h4',
      'af_escolaridad_h4',
      'af_nom_h5',
      'af_num_doc_h5',
      'af_fecha_nac_h5',
      'af_escolaridad_h5',
      //Informacion Beneficiarios.
      'af_nom_b1',
      'af_tipo_relacion_b1',
      'af_porc_b1',
      'af_nom_b2',
      'af_tipo_relacion_b2',
      'af_porc_b2',
      'af_nom_b3',
      'af_tipo_relacion_b3',
      'af_porc_b3',
      'af_nom_b4',
      'af_tipo_relacion_b4',
      'af_porc_b4',
      'af_nom_b5',
      'af_tipo_relacion_b5',
      'af_porc_b5',
      //Otra Informacion
      'af_declara_renta',
      'af_moneda_ext',
      'af_recursos_publicos',
      'af_poder_publico',
      'af_familia_pep',
      'af_cuenta_ext',
      'af_cuenta_ext_pais',
      'af_cuenta_ext_banco',
      'af_cuenta_ext_num',
      'af_cargo_act_pub',
      'af_cargo_act_pub_cuales',
      'af_recon_pub',
      'af_recon_pub_cual',
      //Archivos adjuntos
      'af_cedula_file',
      'af_desprendible_file',
      'af_extractos_file',
      'af_declaracionrenta_file',
      //Estado de la Solicitud
      'af_estado_solicitud',
      'af_fecha_aprobacion',
      'af_fecha_confirmacion',
      'af_hash',
      //Retiro del asociado
      'af_fecha_retiro',
      'af_fecha_solicitud_retiro',
      'af_motivo_retiro',
      'af_fecha_aprobacion_retiro',
      'af_ret_usar_cuenta_reg',
      'af_ret_num_cuenta',
      'af_ret_banco',
      'af_ret_tip_cuenta',
      'af_ret_reingreso_aut',
      'af_fecha_reingreso_aut',
      
      'usuario_id',
      'activo',
      'created_at',
      'updated_at',
      'deleted_at'
   ];
}
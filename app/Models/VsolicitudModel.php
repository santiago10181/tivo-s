<?php
//solicitudes de servicio de los Asociados
namespace App\Models;

use CodeIgniter\Model;

class VsolicitudModel extends Model
{
   protected $table            = 'vSolicitud';
   protected $primaryKey       = 'id';
   protected $useAutoIncrement = true;
   protected $returnType       = 'array';
   protected $useSoftDeletes   = true;
   protected $useTimestamps    = true;
   protected $createdField     = 'created_at';
   protected $updatedField     = 'updated_at';
   protected $deletedField     = 'deleted_at';
   protected $allowedFields    = [
      //Campos comunes a todos los tipos de solicitud
      'tipo',
      'af_num_doc',
      'descripcion',
      'archivo_adjunto',
      'estado',
      'fecha_ini_solicitud',
      'cuotas',
      //Campos de Modificacion de Aportes
      'salario_basico',
      'porc_aportes',
      'valor_aportes',
      //Campos de Auxilio Fondo
      'aux_fondo',
      //QRSR
      'qrsr',
      'asunto',
      'fecha_suceso',
      //Boleteria
      'tipo_boleteria',
      //Respuesta a la revision de la solicitud
      'fecha_revision',
      'obs_revision',
      //Fecha de Contabilización
      'fec_contabilizada',
      //datos de auditoria
      'usuario_id',
      'created_at',
      'updated_at',
      'deleted_at',
      //Datos del join con Tipo Solicitud
      'tip_solicitud',
      //Datos del join con Afiliacion
      'nombre_completo'
   ];
}
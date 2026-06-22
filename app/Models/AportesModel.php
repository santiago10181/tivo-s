<?php
//solicitudes de servicio de los Asociados
namespace App\Models;

use CodeIgniter\Model;

class AportesModel extends Model
{
   protected $table            = 'modif_aportes';
   protected $primaryKey       = 'id';
   protected $useAutoIncrement = true;
   protected $returnType       = 'array';
   protected $useSoftDeletes   = true;
   protected $useTimestamps    = true;
   protected $createdField     = 'created_at';
   protected $updatedField     = 'updated_at';
   protected $deletedField     = 'deleted_at';
   protected $allowedFields    = [
      'id_asociado',
      'fecha_solicitud',
      'salario_basico',
      'porc_aportes',
      'valor_aportes',
      'fecha_modificacion',
      'archivo_soporte',
      //Datos de auditoria
      'usuario_id',
      'created_at',
      'updated_at',
      'deleted_at'
   ];
}
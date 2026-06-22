<?php

namespace App\Models;

use CodeIgniter\Model;

class TiposolicitudModel extends Model
{
   protected $table            = 'tipo_solicitud';
   protected $primaryKey       = 'id';
   protected $useAutoIncrement = true;
   protected $returnType       = 'array';
   protected $useSoftDeletes   = true;
   protected $useTimestamps    = true;
   protected $createdField     = 'created_at';
   protected $updatedField     = 'updated_at';
   protected $deletedField     = 'deleted_at';
   protected $allowedFields    = [
      'nombre',
      'descripcion',
      'requiere_archivo',
      'dias_maximo',
      'activo',
      //datos de auditoria
      'usuario_id',
      'created_at',
      'updated_at',
      'deleted_at'
   ];
}
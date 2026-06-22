<?php

namespace App\Models;

use CodeIgniter\Model;

class LineacreditoModel extends Model
{
   protected $table            = 'lineacredito';
   protected $primaryKey       = 'id';
   protected $useAutoIncrement = true;
   protected $returnType       = 'array';
   protected $useSoftDeletes   = true;
   protected $useTimestamps    = true;
   protected $createdField     = 'created_at';
   protected $updatedField     = 'updated_at';
   protected $deletedField     = 'deleted_at';
   protected $allowedFields    = [
      
      'lin_nombre',
      'lin_max_valor',
      'lin_descripcion',
      'lin_tasa_int',
      'lin_max_plazo',
      'activo',
      'created_at',
      'updated_at',
      'deleted_at'
   ];
}
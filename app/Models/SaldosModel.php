<?php

namespace App\Models;

use CodeIgniter\Model;

class SaldosModel extends Model
{
   protected $table            = 'saldos';
   protected $primaryKey       = 'id';
   protected $useAutoIncrement = true;
   protected $returnType       = 'array';
   protected $useSoftDeletes   = true;
   protected $useTimestamps    = true;
   protected $createdField     = 'created_at';
   protected $updatedField     = 'updated_at';
   protected $deletedField     = 'deleted_at';
   protected $allowedFields    = [
      
      'anno',
      'mes',
      'archivo',
      'usuario_id',
      'activo',
      'created_at',
      'updated_at',
      'deleted_at'
   ];
}
<?php

namespace App\Models;

use CodeIgniter\Model;

class AnexoModel extends Model
{
   protected $table            = 'anexo';
   protected $primaryKey       = 'id';
   protected $useAutoIncrement = true;
   protected $returnType       = 'array';
   protected $useSoftDeletes   = true;
   protected $useTimestamps    = true;
   protected $createdField     = 'created_at';
   protected $updatedField     = 'updated_at';
   protected $deletedField     = 'deleted_at';
   protected $allowedFields    = [

      'id_solcredito',
      //Nombre del Archivo Adjunto
      'archivo_adjunto',
      //Datos de auditoria
      'usuario_id',
      'created_at',
      'updated_at',
      'deleted_at'
   ];
}
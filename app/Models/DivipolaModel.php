<?php

namespace App\Models;

use CodeIgniter\Model;

class DivipolaModel extends Model
{
   protected $table      = 'divipola';
   protected $primaryKey = 'cod_mun';

   protected $useAutoIncrement = false;

   protected $returnType     = 'array';
   protected $useSoftDeletes = false;
   protected $useTimestamps = false;
   protected $allowedFields = [
     'cod_dpto',
     'nom_dpto',
     'cod_mun',
     'nom_mun'
   ];
}

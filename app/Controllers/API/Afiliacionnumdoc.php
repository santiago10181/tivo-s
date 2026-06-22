<?php

namespace App\Controllers\API;
use CodeIgniter\RESTful\ResourceController;
use App\Models\AfiliacionModel;

class Afiliacionnumdoc extends ResourceController
{
   public function revisar_af($num_doc)
   {
      $afiliacionModel = new AfiliacionModel();
      $data['data'] = $afiliacionModel->select("afiliacion.*")
         ->where('af_num_doc',$num_doc)
         ->withDeleted()
         ->findAll();

      // Verifica si hay resultados
      if (!empty($data)) {
         return $this->respond(['success' => true, 'data' => $data], 200);
      } else {
         return $this->respond(['success' => false, 'message' => 'No se encontraron registros'], 404);
      }
   } 
}
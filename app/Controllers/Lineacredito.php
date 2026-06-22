<?php

namespace App\Controllers;
use App\Models\LineacreditoModel;

class Lineacredito extends BaseController
{

   public function index()
   {
      $data['vista'] = 'lineacredito';
      return view('Lineacredito/lineacredito', $data);
   }

   public function obtenerData()
   {
      if ($this->request->isAJAX()) {
         $lineacreditoModel = new LineacreditoModel();
         $data['data'] = $lineacreditoModel->withDeleted()->findAll();
         foreach ($data['data'] as $i => $row) {
            $btnEditar = "";
            $btnBorrar = "";
            $btnEditar = '<button type="button" class="btn-shadow btn btn-primary btn-sm" onclick="edit(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fas fa-edit"></i></button>';
            if (session()->get('admin') == 1) {
               if ($row['deleted_at'] == null) {
                  $btnBorrar = '<button type="button" class="btn btn-danger btn-sm" onclick="activar_desactivar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Desactivar"><i class="fas fa-trash-alt"></i></button>';
               } else {
                  $btnBorrar = '<button type="button" class="btn btn-warning btn-sm" onclick="activar_desactivar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Activar"><i class="fas fa-recycle"></i></button>';
               }
            }
            $data['data'][$i]['created_at'] = date('d/m/Y H:i:s', strtotime($data['data'][$i]['created_at']));
            $data['data'][$i]['deleted_at'] = $data['data'][$i]['deleted_at'] == null ? 'Activo' : 'Desactivado';
            $data['data'][$i]['opciones'] = '<div class="btn-group">' . $btnEditar . $btnBorrar . '</div>';
         }
         return json_encode($data);
      }
   }

   public function new()
   {
      if ($this->request->isAJAX()) {
         $msg['success'] = view("Lineacredito/lineacredito_agregar");
         return json_encode($msg);
      }
   }

   public function agregar()
   {
      if ($this->request->isAJAX()) {
         $lineacreditoModel = new LineacreditoModel();
         $datos = [
            'lin_nombre' => $this->request->getPost('lin_nombre'),
            'lin_descripcion' => $this->request->getPost('lin_descripcion'),
            'lin_max_valor' => $this->request->getPost('lin_max_valor'),
            'lin_max_plazo' => $this->request->getPost('lin_max_plazo'),
            'lin_tasa_int' => $this->request->getPost('lin_tasa_int'),
            
            //Datos de log auditoria
            'usuario_id' => session('id')
         ];
         $lineacreditoModel->save($datos);
         $msg['success'] = 'Registro creado correctamente';
         return json_encode($msg);
      }
   }

   public function editar()
   {
      if ($this->request->isAJAX()) {
         $id = $this->request->getVar('id');
         $lineacreditoModel = new LineacreditoModel();
         $data = $lineacreditoModel->withDeleted()->find($id);
         
         $msg['success'] = view("Lineacredito/lineacredito_editar", $data);
         return json_encode($msg);
      }
   }

   public function update()
   {
      if ($this->request->isAJAX()) {
         $id = $this->request->getPost('id');
         $lineacreditoModel = new LineacreditoModel();
         $datos = [
            'lin_nombre' => $this->request->getPost('lin_nombre'),
            'lin_descripcion' => $this->request->getPost('lin_descripcion'),
            'lin_max_valor' => $this->request->getPost('lin_max_valor'),
            'lin_max_plazo' => $this->request->getPost('lin_max_plazo'),
            'lin_tasa_int' => $this->request->getPost('lin_tasa_int'),
            //Datos de log auditoria
            'usuario_id' => session('id')
         ];
         $lineacreditoModel->update($id, $datos);
         $msg['success'] = "Linea de crédito #{$id} modificada exitosamente";
         return json_encode($msg);
      }
   }

   public function borrar()
	{
      if ($this->request->isAJAX()) {
         $id = $this->request->getVar('id');
			$lineacreditoModel = new LineacreditoModel();

			$data = $lineacreditoModel->withDeleted()->find($id);
			$msg['success'] = view("Lineacredito/lineacredito_borrar", $data);
			return json_encode($msg);
		}
	}

	public function delete()
	{
		if ($this->request->isAJAX()) {
			$lineacreditoModel = new LineacreditoModel();
			$id = $this->request->getVar('id');
			$lineacredito = $lineacreditoModel->withDeleted()->find($id);
			if ($lineacredito) {
				if ($lineacredito['deleted_at'] === null) {
					$lineacreditoModel->delete($id);
					$msg['success'] = "Línea de credito #{$id} desactivada";
				} else {
					$lineacreditoModel->update($id, ['deleted_at' => null]);
					$msg['success'] = "Línea de crédito #{$id} activada";
				}
			} else {
				$msg['error'] = "Error al intentar modificar Línea de crédito #{$id}";
			}
			return json_encode($msg);
		}
	}
}
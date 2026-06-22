<?php

namespace App\Controllers;
use App\Models\TiposolicitudModel;

class Tiposolicitud extends BaseController
{

   public function index()
   {
      $data['vista'] = 'tiposolicitud';
      return view('Tiposolicitud/tiposolicitud', $data);
   }

   public function obtenerData()
   {
      if ($this->request->isAJAX()) {
         $tiposolicitudModel = new TiposolicitudModel();
         $data['data'] = $tiposolicitudModel->withDeleted()->findAll();
         foreach ($data['data'] as $i => $row) {
            $btnEditar = "";
            $btnBorrar = "";
            $btnEditar = '<button type="button" class="btn-shadow btn btn-primary" onclick="edit(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fas fa-edit"></i></button>';
            if (session()->get('admin') == 1) {
               if ($row['deleted_at'] == null) {
                  $btnBorrar = '<button type="button" class="btn btn-danger" onclick="activar_desactivar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Desactivar"><i class="fas fa-trash-alt"></i></button>';
               } else {
                  $btnBorrar = '<button type="button" class="btn btn-warning" onclick="activar_desactivar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Activar"><i class="fas fa-recycle"></i></button>';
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
         $msg['success'] = view("Tiposolicitud/tiposolicitud_agregar");
         return json_encode($msg);
      }
   }

   public function agregar()
   {
      if ($this->request->isAJAX()) {
         $tiposolicitudModel = new TiposolicitudModel();
         $datos = [
            'nombre' => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'requiere_archivo' => $this->request->getPost('requiere_archivo'),
            'dias_maximo' => $this->request->getPost('dias_maximo'),
            //Datos de log auditoria
            'usuario_id' => session('id')
         ];
         $tiposolicitudModel->save($datos);
         $msg['success'] = 'Registro creado correctamente';
         return json_encode($msg);
      }
   }

   public function editar()
   {
      if ($this->request->isAJAX()) {
         $id = $this->request->getVar('id');
         $tiposolicitudModel = new TiposolicitudModel();
         $data = $tiposolicitudModel->withDeleted()->find($id);
         
         $msg['success'] = view("Tiposolicitud/tiposolicitud_editar", $data);
         return json_encode($msg);
      }
   }

   public function update()
   {
      if ($this->request->isAJAX()) {
         $id = $this->request->getPost('id');
         $tiposolicitudModel = new TiposolicitudModel();
         $datos = [
            'nombre' => $this->request->getPost('nombre'),
            'descripcion' => $this->request->getPost('descripcion'),
            'requiere_archivo' => $this->request->getPost('requiere_archivo'),
            'dias_maximo' => $this->request->getPost('dias_maximo'),
            //Datos de log auditoria
            'usuario_id' => session('id')
         ];
         $tiposolicitudModel->update($id, $datos);
         $msg['success'] = "Tipo de Solicitud #{$id} modificado exitosamente";
         return json_encode($msg);
      }
   }

   public function borrar()
	{
      if ($this->request->isAJAX()) {
         $id = $this->request->getVar('id');
			$tiposolicitudModel = new TiposolicitudModel();

			$data = $tiposolicitudModel->withDeleted()->find($id);
			$msg['success'] = view("Tiposolicitud/tiposolicitud_borrar", $data);
			return json_encode($msg);
		}
	}

	public function delete()
	{
		if ($this->request->isAJAX()) {
			$tiposolicitudModel = new TiposolicitudModel();
			$id = $this->request->getVar('id');
			$tiposolicitud = $tiposolicitudModel->withDeleted()->find($id);
			if ($tiposolicitud) {
				if ($tiposolicitud['deleted_at'] === null) {
					$tiposolicitudModel->delete($id);
					$msg['success'] = "Tipo de Solicitud #{$id} desactivado";
				} else {
					$tiposolicitudModel->update($id, ['deleted_at' => null]);
					$msg['success'] = "Tipo de Solicitud #{$id} activado";
				}
			} else {
				$msg['error'] = "Error al intentar modificar Tipo de Solicitud #{$id}";
			}
			return json_encode($msg);
		}
	}
}
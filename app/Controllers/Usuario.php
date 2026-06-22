<?php

namespace App\Controllers;
use App\Models\UsuarioModel;
use App\Models\AfiliacionModel;
class Usuario extends BaseController
{
   
   public function login()
   {
      $data = [];
      if ($this->request->getMethod() == 'post') {
         //let's do the validation here
         $rules = [
            'username' => 'required',
            'password' => 'required|validateUser[username,password]',
         ];
         $messages = [
            'password' => [
               'validateUser' => 'Credenciales incorrectas, intente nuevamente',
               'required' => 'Ingrese la contraseña'
            ],
            'username' => [
               'required' => 'Ingrese el nombre de usuario'
            ]
         ];
            
         if (!$this->validate($rules, $messages)) {
            $data['validation'] = $this->validator;
         } else {
            $usuarioModel = new UsuarioModel();
            $usuario = $usuarioModel->where('username', $this->request->getPost('username'))->first();
            $this->setUserSession($usuario);
            return redirect()->to('home');
         }
      }
      return view('Usuario/login', $data);
   }

   private function setUserSession($user)
   //Iniciar variables de sesión
   {    
      //Verificar Estado de la Afiliación cuando no es el administrador
      $af_activo = TRUE;
      if ($user['admin'] != '1'){
         $afiliacionModel = new AfiliacionModel();

         $array = array(
            'af_num_doc' => $user['num_doc'],
            'af_estado_solicitud' => 'A'
            );
         $afiliacion = $afiliacionModel->where($array)->first();
         if ($afiliacion['af_fecha_retiro'] != NULL && $afiliacion['af_fecha_aprobacion_retiro'] == NULL){
            $af_activo = FALSE;
         }
      }

      $data = [
         'id' => $user['id'],
         'num_doc' => $user['num_doc'],
         'username' => $user['username'],
         'nombre' => $user['nombre'],
         'apellido' => $user['apellido'],
         'activo' => $user['deleted_at'],
         'af_activo' => $af_activo,
         'email' => $user['email'],
         'admin' => $user['admin'],
         'isLoggedIn' => true,
      ];
      session()->set($data);
      return true;
   }

   public function index()
   {
      $data['vista'] = 'usuario';
      return view('Usuario/usuario', $data);
   }

   public function obtenerData()
   {
      if ($this->request->isAJAX()) {
         $usuarioModel = new UsuarioModel();
         $data['data'] = $usuarioModel->withDeleted()->findAll();
         foreach ($data['data'] as $i => $row) {
            $btnEditar = "";
            $btnBorrar = "";
            if (session()->get('admin') == 1 || session()->get('id') == $row['id']) {
               $btnEditar = '<button type="button" class="btn-shadow btn btn-primary" onclick="edit(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fas fa-edit"></i></button>';
            }
            if (session()->get('admin') == 1 && session()->get('id') != $row['id']) {
               $btnBorrar = $row['deleted_at'] == null ? '<button type="button" class="btn btn-danger" onclick="activar_desactivar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Desactivar"><i class="fas fa-trash-alt"></i></button>' : '<button type="button" class="btn btn-warning" onclick="activar_desactivar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Activar"><i class="fas fa-recycle"></i></button>';
            }
            $data['data'][$i]['admin'] = $data['data'][$i]['admin'] == 1 ? '<i class="fas fa-check-circle text-success"></i>' : '<i class="fas fa-times-circle text-danger"></i>';
            $data['data'][$i]['created_at'] = date('d/m/Y H:i:s', strtotime($data['data'][$i]['created_at']));
            $data['data'][$i]['deleted_at'] = $data['data'][$i]['deleted_at'] == null ? 'Activo' : 'Desactivado';
            $data['data'][$i]['opciones'] = '<div class="btn-group">' . $btnEditar . $btnBorrar . '</div>';
         }
         return json_encode($data);
      }
   }

   public function agregar()
   {
      if ($this->request->isAJAX()) {
         $rules = [
            'nombre' => 'required|max_length[50]',
            'apellido' => 'required|max_length[50]',
            'username' => 'required|max_length[50]|is_unique[usuario.username]',
            'email' => 'required|valid_email|max_length[255]|is_unique[usuario.email]',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]'
         ];
         $messages = [
            'nombre' => [
               'required' => 'Debe ingresar el Nombre',
               'max_length' => 'Nombre excede el largo de 50 caracteres'
            ],
            'apellido' => [
               'required' => 'Debe ingresar el Apellido',
               'max_length' => 'Apellido excede el largo de 50 caracteres'
            ],
            'username' => [
               'required' => 'Debe ingresar el Nombre de Usuario',
               'max_length' => 'Nombre de Usuario excede el largo de 50 caracteres',
               'is_unique' => 'El nombre de usuario ingresado ya esta en uso'
            ],
            'email' => [
               'required' => 'Debe ingresar su Email',
               'valid_email' => 'Formato de email no valido',
               'max_length' => 'Email excede el largo de 255 caracteres',
               'is_unique' => 'El email ingresado ya esta en uso'
            ],
            'password' => [
               'required' => 'Debe ingresar su contraseña',
               'min_length' => 'Su contraseña debe tener como minimo 8 caracteres'
            ],
            'password_confirm' => [
               'required' => 'Debe confirmar su contraseña',
               'matches' => 'Su contraseña no coincide'
            ]
         ];
         if (!$this->validate($rules, $messages)) {
            $msg['error'] = [
               'nombre' => $this->validator->getError('nombre'),
               'apellido' => $this->validator->getError('apellido'),
               'username' => $this->validator->getError('username'),
               'email' => $this->validator->getError('email'),
               'password' => $this->validator->getError('password'),
               'password_confirm' => $this->validator->getError('password_confirm'),
            ];
         } else {
            $usuarioModel = new UsuarioModel();
            $datos = [
               'nombre' => $this->request->getPost('nombre'),
               'apellido' => $this->request->getPost('apellido'),
               'username' => $this->request->getPost('username'),
               'email' => $this->request->getPost('email'),
               'password' => $this->request->getPost('password'),
               'admin' => $this->request->getPost('admin')
            ];
            $usuarioModel->save($datos);
            $msg['success'] = 'Usuario Ingresado Correctamente';
         }
         return json_encode($msg);
      }
   }

   public function editar()
   {
      if ($this->request->isAJAX()) {
         $id = $this->request->getVar('id');
         $usuarioModel = new UsuarioModel();
         $data = $usuarioModel->withDeleted()->find($id);
         $data['perfiles']= [
            ['id'=>1,'nombre' =>'Administrador'],
            ['id'=>2,'nombre' =>'Digitador'],
            ['id'=>3,'nombre' =>'Consultas']
         ];
         $msg['success'] = view("Usuario/usuario_editar", $data);
         return json_encode($msg);
      }
   }

   public function update()
   {
      if ($this->request->isAJAX()) {
         $id = $this->request->getPost('id');
         $rules = [
            'nombre' => 'required|max_length[50]',
            'apellido' => 'required|max_length[50]',
            'email' => "required|valid_email|max_length[255]|is_unique[usuario.email,id,$id]",
         ];

         $messages = [
            'nombre' => [
               'required' => 'Debe ingresar el Nombre',
               'max_length' => 'Nombre excede el largo de 50 caracteres'
            ],
            'apellido' => [
               'required' => 'Debe ingresar el Apellido',
               'max_length' => 'Apellido excede el largo de 50 caracteres'
            ],
            'email' => [
               'required' => 'Debe ingresar su Email',
               'valid_email' => 'Formato de email no valido',
               'max_length' => 'Email excede el largo de 255 caracteres',
               'is_unique' => 'El email ingresado ya esta en uso'
            ]
         ];
         if ($this->request->getPost('check-pass') !== null) {
            $rules = [
               'password' => 'required|validatePass[$id,password]',
               'new_password' => 'required|min_length[8]',
               'password_confirm' => 'required|matches[new_password]'
            ];
            $messages = [
               'password' => [
                  'required' => 'Debe ingresar su contraseña actual',
                  'validatePass' => 'Su contraseña es erronea',
               ],
               'new_password' => [
                  'required' => 'Debe ingresar su nueva contraseña',
                  'min_length' => 'Su contraseña debe tener como minimo 8 caracteres'
               ],
               'password_confirm' => [
                  'required' => 'Debe confirmar su contraseña',
                  'matches' => 'Su contraseña no coincide'
               ]
            ];
         }
         if (!$this->validate($rules, $messages)) {
            $msg['error'] = [
               'nombre' => $this->validator->getError('nombre'),
               'apellido' => $this->validator->getError('apellido'),
               'email' => $this->validator->getError('email'),
               'password' => $this->validator->getError('password'),
               'new_password' => $this->validator->getError('new_password'),
               'password_confirm' => $this->validator->getError('password_confirm'),
            ];
         } else {
            $usuarioModel = new UsuarioModel();
            $datos = [
               'nombre' => $this->request->getPost('nombre'),
               'apellido' => $this->request->getPost('apellido'),
               'email' => $this->request->getPost('email'),
               'admin' => $this->request->getPost('admin')
            ];
            if($this->request->getPost('password')){
               $datos['password'] = $this->request->getPost('new_password');
            }
            $usuarioModel->update($id, $datos);
            $msg['success'] = "Usuario #{$id} modificado exitosamente";
         }
         return json_encode($msg);
      }
   }

   public function borrar()
	{
      if ($this->request->isAJAX()) {
         $id = $this->request->getVar('id');
			$usuarioModel = new UsuarioModel();

			$data = $usuarioModel->withDeleted()->find($id);
			$msg['success'] = view("Usuario/usuario_borrar", $data);
			return json_encode($msg);
		}
	}

	public function delete()
	{
		if ($this->request->isAJAX()) {
			$usuarioModel = new UsuarioModel();
			$id = $this->request->getVar('id');
			$usuario = $usuarioModel->withDeleted()->find($id);
			if ($usuario) {
				if ($usuario['deleted_at'] === null) {
					$usuarioModel->delete($id);
					$msg['success'] = "Usuario #{$id} desactivado";
				} else {
					$usuarioModel->update($id, ['deleted_at' => null]);
					$msg['success'] = "Usuario #{$id} activado";
				}
			} else {
				$msg['error'] = "Error al intentar modificar Usuario #{$id}";
			}
			return json_encode($msg);
		}
	}

   public function logout()
   {
      session()->destroy();
      return redirect()->to('login');
   }

   public function generar_usuarios()
   {
      //Generar Usuarios para Todos los Asociados
      $usuarioModel = new UsuarioModel();
      $afiliacionModel = new AfiliacionModel();
      $encontrados=0;
      $creados=0;
      $afiliacion = $afiliacionModel->where(['af_estado_solicitud' => 'A'])->withDeleted()->findAll();
      if ($afiliacion){
         foreach($afiliacion as $asociado){
            $usuario=$usuarioModel->where(['num_doc' => $asociado['af_num_doc']])->withDeleted()->first();
            if (!$usuario){
               $datos=[
                  'num_doc' => $asociado['af_num_doc'],
                  'nombre' => $asociado['af_nombre1'],
                  'apellido' => $asociado['af_apellido1'],
                  'username' => $asociado['af_email_oficina'],
                  'email' => $asociado['af_email_oficina'],
                  'password' => $asociado['af_num_doc'],
                  'activo' => '1',
                  'admin' => '4'
               ];
               $usuarioModel->save($datos);
               $creados++;
            }else{
               $encontrados++;

            }
         }
      }
      exit('Usuarios encontrados: ' . $encontrados . ' Creados: ' . $creados);
   }
}
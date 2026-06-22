<?php

namespace App\Controllers;

date_default_timezone_set('America/Bogota');
setlocale(LC_TIME, 'es_CO.UTF-8');

use App\Models\AfiliacionModel;
use App\Models\DivipolaModel;
use App\Models\UsuarioModel;
use CodeIgniter\Files\File;
require_once APPPATH . '/ThirdParty/dompdf/autoload.inc.php';
//use Dompdf\Options;
use Dompdf\Dompdf;

class Afiliacion extends BaseController
{

	public function __construct()
	{
		helper(['form', 'url']);
	}

	public function index($filtro)
	{
		$data['vista'] = 'afiliacion';
      $data['filtro']=$filtro;
      switch ($filtro) {
         case 0:
            $data['texto']='Afiliados Activos';
            break;
         case 1:
            $data['texto']='Solicitudes de Afiliación';
            break;
         case 2:
            $data['texto']='Afiliaciones Por Confirmar';
            break;
         case 3:
            $data['texto']='Afiliados Por Retirar';
            break;
         case 4:
            $data['texto']='Asociados Retirados';
            break;
      }
      return view('Afiliacion/afiliacion', $data);
	}

	public function obtenerData()
	{
      if ($this->request->isAJAX()) {
         $filtro=$this->request->getPost('filtro');
         $afiliacionModel = new AfiliacionModel();
         if ($filtro == 0){
            //Afiliados Activos
            $Where="(af_estado_solicitud = 'A') AND (af_fecha_retiro IS NULL)";
         }elseif ($filtro==1){
            //Pendientes de aprobación
            $Where = "( ((af_estado_solicitud = 'P') AND (af_fecha_aprobacion IS null)) OR ((af_estado_solicitud = 'R') AND af_fecha_reingreso_aut <= NOW()))";
         } elseif($filtro == '2'){
            $Where="(af_estado_solicitud = 'P') AND (af_fecha_aprobacion IS NOT NULL) AND (af_fecha_confirmacion IS NULL)";
         }elseif($filtro=='3'){
            //Por Retirar
            $Where = "(af_estado_solicitud = 'A') AND (af_fecha_retiro IS NOT null) AND (af_fecha_aprobacion_retiro IS NULL)";
         }elseif($filtro=='4'){
            $Where = "(af_estado_solicitud = 'R') AND (af_fecha_retiro is not null) AND (af_fecha_aprobacion_retiro is not NULL)";
         }
         //Afiliados Activos
         $data['data'] = $afiliacionModel->select("afiliacion.*,
               CONCAT(af_nombre1,' ',af_nombre2,' ',af_apellido1,' ',af_apellido2) AS nombre,
               CASE
                  WHEN af_estado_solicitud = 'P' AND af_fecha_aprobacion IS NULL THEN 'POR APROBAR'
                  WHEN af_estado_solicitud = 'P' AND af_fecha_aprobacion IS NOT NULL AND af_fecha_confirmacion IS NULL THEN 'POR CONFIRMAR'
                  WHEN af_estado_solicitud = 'A' AND af_fecha_retiro IS NULL THEN 'AFILIADO'
                  WHEN af_estado_solicitud = 'A' AND af_fecha_retiro IS NOT NULL AND af_fecha_aprobacion_retiro IS NULL THEN 'POR RETIRAR'
                  WHEN af_estado_solicitud = 'R' AND af_ret_reingreso_aut = '1' AND af_fecha_reingreso_aut <= NOW() THEN 'REINTEGRO'
                  WHEN af_estado_solicitud = 'R' AND af_fecha_aprobacion_retiro IS NOT NULL THEN 'RETIRADO'
                  
               END AS estado_solicitud,
               CASE
                  WHEN af_tipo_asociado = 1 THEN 'Asociado S.C.A.R.E'
                  WHEN af_tipo_asociado = 2 THEN 'Pensionado S.C.A.R.E.'
                  WHEN af_tipo_asociado = 3 THEN 'Familiares'
               END AS tipo_asociado
               ")
               ->where($Where)
               ->withDeleted()
               ->findAll();

			foreach ($data['data'] as $i => $row) {
				$btnVer = "";
            $btnAprobar = "";
            $btnImprimir = "";
            $btnPDF_retiro = "";
				$btnBorrar = "";
            $btnRetirar = "";
            $btnRevRetiro = "";
				$btnVer = '<button type="button" class="btn-shadow btn btn-primary btn-sm" onclick="verAf(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Ver Afiliación"><i class="fas fa-eye"></i></button>';
				if (session()->get('admin') == 1) {
					if ($row['deleted_at'] == null) {
						$btnBorrar = '<button type="button" class="btn btn-danger btn-sm" onclick="activar_desactivar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Desactivar"><i class="fas fa-trash-alt"></i></button>';   
					} else {
						$btnBorrar = '<button type="button" class="btn btn-warning btn-sm" onclick="activar_desactivar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Activar"><i class="fas fa-recycle"></i></button>';
					}

               if (($row['af_estado_solicitud'] == 'P' && $row['af_fecha_aprobacion'] == null) || ($row['af_estado_solicitud'] == 'R' && $row['af_ret_reingreso_aut'] == '1' && $row['af_fecha_reingreso_aut'] <= date('Y-m-d'))) {
                  $btnAprobar = '<button type="button" class="btn btn-success btn-sm" onclick="aprobar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Aprobar"><i class="fas fa-check-circle"></i></button>';   
               } elseif ($row['af_estado_solicitud'] == 'A' && $row['af_fecha_retiro'] != null && $row['af_fecha_aprobacion_retiro'] == null){
                  //Por Retirar
                  //Botón Aprobar retiro
                  $btnRetirar = '<button type="button" class="btn btn-warning btn-sm" onclick="aprob_retiro(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Aprobar"><i class="fas fa-user-times"></i></button>';
                  //Botón Reversar Solicitud de Retiro
                  $btnRevRetiro = '<button type="button" class="btn btn-warning btn-sm" onclick="reversar_ret(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Reversar Retiro"><i class="fa fa-history"></i></button>';
               } elseif ($row['af_estado_solicitud'] == 'R' && $row['af_fecha_retiro'] != null && $row['af_fecha_aprobacion_retiro'] != null){
                  $url= "afiliacion/pdf_retiro/" . $row['id'];
                  $btnPDF_retiro = "<a class='btn btn-info btn-sm' href='" . base_url($url) . "' data-toggle='tooltip' data-placement='top' title='PDF Retiro'><i class='fas fa-file-pdf'></i></a>";
               }

               //$btnImprimir = '<button type="button" class="btn btn-success" onclick="imprimir(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Imprimir"><i class="fas fa-file-pdf"></i></button>';

               $url= "afiliacion/imprimir/" . $row['id'];
               $btnImprimir = "<a class='btn btn-warning btn-sm' href='" . base_url($url) . "' target='_blank' rel='noopener noreferrer' data-toggle='tooltip' title='PDF Afiliación'><i class='fas fa-file-pdf'></i></a>";
				}

				$data['data'][$i]['deleted_at'] = $data['data'][$i]['deleted_at'] == null ? 'Activo' : 'Desactivado';
				$data['data'][$i]['opciones'] = '<div class="btn-group">' . $btnVer . $btnAprobar . $btnRetirar . $btnImprimir . $btnPDF_retiro . $btnBorrar . $btnRevRetiro . '</div>';
			}
			return json_encode($data);
		}
	}
	
   public function verAfiliacion()
   //Mostrar Afiliación
   {
      if ($this->request->isAJAX()) {
         $data['Parentesco'] =  $this->aParentesco;
         $data['Escolaridad'] =  $this->aEscolaridad;
         $data['TipoDoc'] =  $this->aTipoDoc;
         $data['EstCivil'] =  $this->aEstCivil;
         $data['Paises'] =  $this->aPaises;
         $data['Empresas'] =  $this->aEmpresas;
         $data['TipoAsociado'] =  $this->aTipoAsociado;
         $data['TipoTrabajador'] =  $this->aTipoTrabajador;
         
         $id = $this->request->getVar('id');
         $afiliacionModel = new AfiliacionModel();
         $divipolaModel = new DivipolaModel();
         $data['departamentos'] = $divipolaModel->select('cod_dpto,nom_dpto')
            ->groupby('cod_dpto,nom_dpto')
            ->findAll();
         $data['ciudades'] = $divipolaModel->select("cod_mun,CONCAT(nom_mun,' - ',nom_dpto) as nom_ciudad")
            ->orderBy('nom_mun,nom_dpto')->findAll();
         
         $data['afiliacion'] = $afiliacionModel->withDeleted()->find($id);

         $msg['success'] = view("Afiliacion/afiliacion_verdatos", $data);
         return json_encode($msg);
      }
   }
	
	public function borrar()
   //Desactiva o Reactiva el registro de la afiliación. Si está en estado ACTIVO pasa a estado RETIRADO 
	{
      if ($this->request->isAJAX()) {
			$id = $this->request->getVar('id');
			$afiliacionModel = new AfiliacionModel();
			$data = $afiliacionModel->withDeleted()->find($id);
			$msg['success'] = view("Afiliacion/afiliacion_borrar", $data);
			return json_encode($msg);
		}
	}

   public function aprobar()
   //Presentar modal para iniciar Aprobación de una solicitud de Afiliación 
   //desde listado de nuevas solicitudes.
   {
      if ($this->request->isAJAX()) {
         $id = $this->request->getVar('id');
         $afiliacionModel = new AfiliacionModel();
         $data = $afiliacionModel->withDeleted()->find($id);
         $msg['success'] = view("Afiliacion/afiliacion_aprobar", $data);
         return json_encode($msg);
      }
   }

   public function accept()
   {
      //Aprobación de la solicitud por parte de CORPORATIVOS
      //Enviar correo al nuevo asociado para que proceda a crear el usuario
      if ($this->request->isAjax()) {
         $afiliacionModel = new AfiliacionModel();
         $id = $this->request->getVar('id');
         $afiliacion = $afiliacionModel->find($id);
         if ($afiliacion) {
            if ($afiliacion['af_tipo_asociado'] == '2'){             //Pensionado SCARE. No tiene mail empresarial
               $email=strtolower($afiliacion['af_email']);           //Email Personal del Afiliado
            }else{
               $email=strtolower($afiliacion['af_email_oficina']);  // Email Corporativo del Afiliado   
            }
            //Actualizar fecha de Aprobación de la Afiliación y Generar hash
            $hash = md5(rand(0,1000));
            //
            $afiliacionModel->update($id, [
               'af_fecha_aprobacion' => date("Y-m-d H:i:s"),
               'af_estado_solicitud' => 'P',
               //  
               'af_fecha_aprobacion_retiro' => NULL,
               'af_fecha_retiro' => NULL,
               'af_motivo_retiro' => NULL,
               'af_ret_reingreso_aut' => NULL,
               'af_fecha_reingreso_aut' => NULL,
               //
               'af_fecha_confirmacion' => NULL,
               //
               'usuario_id' => session('id'),
               'af_hash' => $hash
            ]);
                           
            $msg['success'] = "Afiliación #{$id} aprobada. Fue enviado correo al Afiliado (" . $email . ") para confirmación.";

            //Enviar email al Afiliado para confirmar y terminar proceso
            $to      = $email . ",gerentecorporativos@scare.org.co"; // Email Corporativo del Afiliado y Copia al Gerente de la Cooperativa
            $subject = 'Verificar Afiliación'; // Give the email a subject 
            ////Cuerpo del mensaje
            $message = '<h4>¡Su solicitud de Afiliación ha sido aprobada!</h4>';
            $message .= "<p>Usuario : <b>" . $email . "</b></p>";
            $message .= "<p>Para completar el proceso, haga clic en el siguiente enlace para activar su cuenta y crear su usuario:</p>";
            $message .= "<p>https://www.corporativos.ingenialmedia.com/public/verifmail?id=" . $id . "&hash=". $hash . "&email=" . $email . "</p>";            
            
            //Fin cuerpo del mensaje
            //
            $headers = 'From:gerencia@corporativo-s.com' . "\r\n"; // Set from headers
            $email = \Config\Services::email();
            $email->setTo($to);
            $email->setFrom('gerencia@corporativo-s.com', 'Gerencia CORPORATIVO-S');
     
            $email->setSubject($subject);
            $email->setMessage($message);
            $email->send();

         } else {
            $msg['error'] = "Error al intentar aprobar solicitud #{$id}. No se encontró el registro.";
         }
         return json_encode($msg);
      }
   }

   public function imprimir($id)
   //Generar PDF con datos de Solicitud de Afiliación
   {
      $data['Parentesco'] =  $this->aParentesco;
      $data['Escolaridad'] =  $this->aEscolaridad;
      $data['TipoDoc'] =  $this->aTipoDoc;
      $data['EstCivil'] =  $this->aEstCivil;
      $data['Paises'] =  $this->aPaises;
      $data['Empresas'] =  $this->aEmpresas;
      $data['TipoAsociado'] =  $this->aTipoAsociado;
      $data['TipoTrabajador'] =  $this->aTipoTrabajador;

      $afiliacionModel = new AfiliacionModel();
      $divipolaModel = new DivipolaModel();
      //
      $data['departamentos'] = $divipolaModel->select('cod_dpto,nom_dpto')
         ->groupby('cod_dpto,nom_dpto')
         ->findAll();
      $data['ciudades'] = $divipolaModel->select("cod_mun,CONCAT(nom_mun,' - ',nom_dpto) as nom_ciudad")
         ->orderBy('nom_mun,nom_dpto')->findAll();
      //
      $data['afiliacion'] = $afiliacionModel->withDeleted()->find($id);
      //
      $html = view("Afiliacion/afiliacion_pdf", $data);
      //
      $dompdf = new Dompdf();
      $dompdf->set_option('isRemoteEnabled', true);
      $dompdf->loadHTML($html);
      $dompdf->setPaper('Letter', 'portrait');
      $dompdf->render();
      $dompdf->stream("afiliacion.pdf", array("Attachment"=>true));
   }

   public function pdf_retiro($id)
   //Generar PDF con datos de Solicitud de Retiro
   {
      $data['TipoDoc'] =  $this->aTipoDoc;
      $data['Empresas'] =  $this->aEmpresas;

      $afiliacionModel = new AfiliacionModel();
      $data['afiliacion'] = $afiliacionModel->withDeleted()->find($id);
      //
      $html = view("Afiliacion/retiro_pdf", $data);
      //
      $dompdf = new Dompdf();
      $dompdf->set_option('isRemoteEnabled', true);
      $dompdf->loadHTML($html);
      $dompdf->setPaper('Letter', 'portrait');
      $dompdf->render();
      $dompdf->stream("retiro.pdf", array("Attachment"=>1));
   }

   public function aprob_retiro()
   //Presentar datos para Aprobación de la Solicitud de Retiro del Asociado
   {
      if ($this->request->isAJAX()) {
         $id = $this->request->getVar('id');
         $afiliacionModel = new AfiliacionModel();
         $data = $afiliacionModel->withDeleted()->find($id);
         $msg['success'] = view("Afiliacion/afiliacion_aprob_retiro", $data);
         return json_encode($msg);
      }
   }

   public function reversar_retiro()
   //Vuelve a estado Activo una Afiliación que está por retirar
   //Creado: Enero 2025
   {
      if ($this->request->isAJAX()) {
         $id = $this->request->getVar('id');
         $afiliacionModel = new AfiliacionModel();
         $data = $afiliacionModel->withDeleted()->find($id);
         $msg['success'] = view("Afiliacion/afiliacion_reversar_retiro", $data);
         return json_encode($msg);
      }
   }

   public function ap_retiro_af()
   // Aprobación de la Solicitud de Retiro por parte de CORPORATIVOS
   {
      if ($this->request->isAjax()) {
         $afiliacionModel = new AfiliacionModel();
         $id = $this->request->getVar('id');
         $afiliacion = $afiliacionModel->withDeleted()->find($id);
         if ($afiliacion) {
            if ($afiliacion['af_tipo_asociado'] == '2'){             //Pensionado SCARE. No tiene mail empresarial
               $email=strtolower($afiliacion['af_email']);           //Email Personal del Afiliado
            }else{
               $email=strtolower($afiliacion['af_email_oficina']);  // Email Corporativo del Afiliado   
            }
            //Deshabilitar Usuario
            $usuarioModel = new UsuarioModel();
            $usuario = $usuarioModel->where('username',$email)->first();
            if ($usuario){
               $usuarioModel->where('id', $usuario['id'])->delete();
            }
            //Actualiza fecha de Aprobación y estado
            $afiliacionModel->update($id, [
               'af_fecha_aprobacion_retiro' => date("Y-m-d H:i:s"),
               'af_estado_solicitud' => 'R',
               //
               'usuario_id' => session('id'),
            ]);
            //Enviar mail informando de la aprobación de la solicitud de retiro y terminar proceso
            $to      = $email; // Email Personal del Afiliado
            $subject = 'Retiro de Asociados'; // Give the email a subject 
            $message = "<h4>¡Su solicitud de Retiro de CORPORATIVO-S ha sido aprobada!</h4>";
            $message .= "Si su retiro es voluntario y desea afiliarse nuevamente, deberá esperar noventa (90) días para
            vincularse a CORPORATIVO-S.";                     
            
            $headers = 'From:gerencia@corporativo-s.com' . "\r\n"; // Set from headers
            //Envío del mensaje
            $email = \Config\Services::email();
            $email->setTo($to);
            $email->setFrom('gerencia@corporativo-s.com', 'Gerencia CORPORATIVO-S');
            $email->setSubject($subject);
            $email->setMessage($message);
            $email->send();
            //
            $msg['success'] = "Retiro aprobado.";
         } else {
            $msg['error'] = "Error al intentar aprobar solicitud #{$id}";
         }
         return json_encode($msg);
      }
   }

	public function delete()
   //El administrador puede desactivar la afiliación y Retirar al asociado.
   //Cambiar estado de la Afiliación a RETIRADO y el registro queda desactivado
   //Modificado: Enero 2025
	{
      if ($this->request->isAjax()) {
			$afiliacionModel = new AfiliacionModel();
			$id = $this->request->getVar('id');
			$afiliacion = $afiliacionModel->withDeleted()->find($id);
			if ($afiliacion) {
            if ($afiliacion['deleted_at'] == null) {
               //Deshabilitar Usuario
               $usuarioModel = new UsuarioModel();
               $usuario = $usuarioModel->where('username',$afiliacion['af_email_oficina'])->first();
               if ($usuario){
                  $usuarioModel->where('id', $usuario['id'])->delete();
               }
               //Actualiza fecha de Aprobación y estado
               $afiliacionModel->update($id, [
                  //Datos relacionados con el retiro
                  'af_fecha_retiro' => date("Y-m-d H:i:s"),
                  'af_fecha_solicitud_retiro' => date("Y-m-d H:i:s"),
                  'af_motivo_retiro' => 'RETIRADO POR EL ADMINISTRADOR',
                  'af_fecha_aprobacion_retiro' => date("Y-m-d H:i:s"),
                  'af_estado_solicitud' => 'R',
                  'usuario_id' => session('id'),
               ]);
               //Desactivar el registro de la Afiliación
               $afiliacionModel->delete($id);
					$msg['success'] = "Afiliación #{$id} desactivada por el Administrador";

				} else {
               //Reactivar registro y dejar en estado ACTIVO
               $usuarioModel = new UsuarioModel();
               $usuario = $usuarioModel->withDeleted()->where('username',$afiliacion['af_email_oficina'])->first();
               if ($usuario){
                  $usuarioModel->update($usuario['id'], [
                     'deleted_at' => NULL,
                  ]);
               }
               //Actualiza fecha de Aprobación y estado
               $afiliacionModel->update($id, [
                  //Datos relacionados con el retiro
                  'deleted_at' => NULL,
                  'af_fecha_retiro' => NULL,
                  'af_fecha_solicitud_retiro' => NULL,
                  'af_motivo_retiro' => NULL,
                  'af_fecha_aprobacion_retiro' => NULL,
                  'af_estado_solicitud' => 'A',
                  'usuario_id' => session('id'),
               ]);
					$msg['success'] = "Afiliación #{$id} activada";
				}
			} else {
				$msg['error'] = "Error al intentar modificar Afiliación #{$id}";
			}
			return json_encode($msg);
		}
	}

   public function reversar_retiro_af()
   //Reactivar Afiliación de un Asociado que ha solicitado el Retiro pero ya no lo va a hacer.
   //Se puede realizar siempre y cuando no se haya Aprobado el Retiro
   {
      if ($this->request->isAjax()) {
         $id = $this->request->getVar('id');
         $afiliacionModel = new AfiliacionModel();
         $afiliacion = $afiliacionModel->withDeleted()->find($id);
         if ($afiliacion) {
            if ($afiliacion['af_estado_solicitud'] == "A") {         
               $afiliacionModel->update($id, [
                  //Datos del retiro
                  'af_fecha_retiro' => NULL,
                  'af_fecha_solicitud_retiro' => NULL,
                  'af_motivo_retiro' => NULL,
                  //Datos de la cuenta para consignar
                  'af_ret_usar_cuenta_reg' => NULL,
                  'af_ret_num_cuenta' => NULL,
                  'af_ret_banco' => NULL,
                  'af_ret_tip_cuenta' => NULL,
                  //
                  'af_ret_reingreso_aut' => NULL,
                  'af_fecha_reingreso_aut' => NULL,
                  //Datos del usuario que realiza la operación
                  'usuario_id' => session('id'),
               ]);
               $msg['success'] = "Solicitud de Retiro de la Afiliación #{$id} fue reversada por el Administrador";
            }
         } else {
            $msg['error'] = "Error al intentar modificar Afiliación #{$id}";
         }
         return json_encode($msg);
      }
   }

	public function consciudad()
	//Obtener las ciudades de un departamento
   {
      $idDpto = $this->request->getVar('idDpto');
		$divipolaModel = new DivipolaModel();
		$ciudades = $divipolaModel->where('cod_dpto', $idDpto)->findAll();
      //
		$txt = "<option value='0'>Seleccione...</option>";
		foreach ($ciudades as $ciudad){
			$txt .= "<option value='" . $ciudad['cod_mun'] . "'>" . $ciudad['nom_mun'] . "</option>";
      }
		$msg['success'] = $txt;
		return json_encode($msg);
	}

   public function verifmail()
   //Confirmar la afiliación por parte del Asociado a partir de correo enviado
   {
      $data['vista'] = 'afiliacion_confirmar';

      if(isset($_GET['id']) && !empty($_GET['id']) && isset($_GET['email']) && !empty($_GET['email']) AND isset($_GET['hash']) && !empty($_GET['hash'])) {
         // Verify data
         $id = $_GET['id'];
         $email = strtoupper($_GET['email']);
         $hash = $_GET['hash'];
         //Buscar el registro para confirmar
         $afiliacionModel = new AfiliacionModel();
         $param = array(
            'af_email' => $email,
            'af_hash' => $hash,
            'af_fecha_confirmacion' => NULL,
            'af_estado_solicitud' => 'P',
         );
         $data['afiliacion'] = $afiliacionModel->find($id);
         if ($data['afiliacion']){
            return view('Afiliacion/afiliacion_confirmar', $data['afiliacion']);
         }else{
            $data['titulo'] = "Confirmación de Afiliación";
            $data['error'] = 'Enlace caducado';
            $data['mensaje'] = "La página solicitada ya no se encuentra disponible.";
            return view('Afiliacion/afiliacion_error', $data);
         }      
      }
   }

   public function confirmar()
   //Confirmación de la Afiliacion por parte del solicitante. Se crea registro de nuevo usuario de la App.
   {
      if ($this->request->isAjax()) {
         $rules = [
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]'
         ];
         $messages = [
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
               'password' => $this->validator->getError('password'),
               'password_confirm' => $this->validator->getError('password_confirm'),
            ];
         } else {
            $usuarioModel = new UsuarioModel();
            $datos = [
               'nombre' => $this->request->getVar('nombre'),
               'num_doc' => $this->request->getVar('num_doc'),
               'apellido' => $this->request->getVar('apellido'),
               'username' => $this->request->getVar('username'),
               'email' => $this->request->getVar('username'),
               'password' => $this->request->getVar('password'),
               'admin' => 4,
            ];
            //Verificar si ya existe el usuario
            //En caso de que la persona se haya retirado y se vuelva a Afiliar
            $result=$usuarioModel->where('username',$this->request->getVar('username'))->findAll();
            if($result){
               $idUsuario=$result[0]['id'];
               $usuarioModel->update($idUsuario,$datos);               
            }else{
               $usuarioModel->save($datos);   
            }
      
            $id = $this->request->getVar('id');
            $afiliacionModel = new AfiliacionModel();
            //Buscar el registro para confirmar
            $afiliacion = $afiliacionModel->find($id);
            if ($afiliacion) {
               //Se encontró el registro. Cambiar estado y Fecha de confirmación del usuario
               $afiliacionModel->update($id, [
                  'af_fecha_confirmacion' => date("Y-m-d H:i:s"),
                  'af_estado_solicitud' => 'A',
                  'af_hash' => NULL
               ]);
               $msg['success'] = "Afiliación Confirmada. A continuación será redireccionado a la página principal.";
            } else{
               $msg['error'] = "Error al intentar confirmar Afiliación #{$id}";
            }
         }
         return json_encode($msg);
      }
   }

   public function recupera_passwd()
   // Enviar enlace para recuperar contraseña de un asociado ACTIVO
   {
      if ($this->request->isAjax()) {
         $email=$this->request->getVar('email');
         $numDoc=$this->request->getVar('af_num_doc');
         $afiliacionModel = new AfiliacionModel();
         $usuarioModel = new UsuarioModel();
         //1. Buscar Afiliación Activa y que corresponda al documento especificado
         $datos = [
            'af_num_doc' => $numDoc,
            'af_estado_solicitud' =>'A'
         ];
         $afiliacion = $afiliacionModel->where($datos)->findAll();
         if ($afiliacion) {
            //2. Buscar usuario donde coincida el email y el documento especificados
            $datos = [
               'num_doc' => $numDoc,
               'username' => strtoupper($email),
            ];
   
            $usuario = $usuarioModel->where($datos)->findAll();
            if ($usuario){
               if ($afiliacion[0]['af_tipo_asociado'] == '2'){             //Pensionado SCARE. No tiene mail empresarial
                  $email=strtolower($afiliacion[0]['af_email']);           //Email Personal del Afiliado
               }else{
                  $email=strtolower($afiliacion[0]['af_email_oficina']);  // Email Corporativo del Afiliado   
               }
               //Generar hash para validar la vigencia de la operacion
               $hash = md5(rand(0,1000));
               //Actualiza hash
               $afiliacionModel->update($afiliacion[0]['id'], ['af_hash' => $hash]);
               $msg['success'] = "Fue enviado correo al Afiliado (" . $email . ") para confirmación.";

               //Enviar email al Afiliado para confirmar y terminar proceso
               $to      = $email . ",gerentecorporativos@scare.org.co"; // Email Personal del Afiliado
               $subject = 'Recuperación Contraseña Oficina Virtual'; // Give the email a subject 
               $message = '

                  ¡Su solicitud de Recuperación de contraseña ha sido aprobada!
               
                  Usuario : ' . $email;
               $message .= '
               
                  Para completar el proceso, haga clic en el siguiente enlace para reactivar su cuenta y crear su contraseña:
                  https://www.corporativos.ingenialmedia.com/public/verifPasswd?id=' . $afiliacion[0]['id'] . '&hash='. $hash . '&email=' . $email;            
               $headers = 'From:gerencia@corporativo-s.com' . "\r\n"; // Set from headers
               //mail($to, $subject, $message, $headers); 
               $email = \Config\Services::email();
               $email->setTo($to);
               $email->setFrom('gerencia@corporativo-s.com', 'Gerencia CORPORATIVO-S');
        
               $email->setSubject($subject);
               $email->setMessage($message);
               $email->send();
            }else{
               $msg['error'] = "Error al intentar recuperar contraseña. No se ha encontrado el registro (usuario).";   
            }

         } else {
            $msg['error'] = "Error al intentar recuperar contraseña. No se ha encontrado el registro (afiliación).";
         }
         return json_encode($msg);
      }
   }

   public function verifPasswd()
   //Recuperar (VOLVER A REGISTRAR ) contraseña de un asociado
   {
      $data['vista'] = 'afiliacion_recuperar';

      if(isset($_GET['id']) && !empty($_GET['id']) && isset($_GET['email']) && !empty($_GET['email']) AND isset($_GET['hash']) && !empty($_GET['hash'])) {
         // Verify data
         $id = $_GET['id'];
         $email = strtoupper($_GET['email']);
         $hash = $_GET['hash'];

         $afiliacionModel = new AfiliacionModel();
         $usuarioModel = new UsuarioModel();
         //1. Verificar que exista la afiliacion Activa 
         $datos = [
            'id' => $id,
            'af_hash' => $hash,
            'af_estado_solicitud' => 'A',
         ];
 
         $afiliacion = $afiliacionModel->where($datos)->first();
         if ($afiliacion){
            //2. Buscar usuario donde coincida el email y el documento
            $datos = [
               'num_doc' => $afiliacion['af_num_doc'],
               'username' => $email,
            ];
            $usuario = $usuarioModel->where($datos)->first();
            if ($usuario){
               $data['id']=$id;
               $data['nombre']=$afiliacion['af_nombre1'];
               $data['apellido']=$afiliacion['af_apellido1'];
               $data['username']=$email;
               return view('Afiliacion/afiliacion_recuperar', $data);
            }else{
               $data['titulo'] = "Recuperación de contraseñas";
               $data['error'] = 'Usuario no encontrado';
               $data['mensaje'] = "No se encontró un usuario con esa identificación.";
               return view('Afiliacion/afiliacion_error', $data);   
            }
         }else{
            $data['titulo'] = "Recuperación de contraseñas";
            $data['error'] = 'Enlace caducado';
            $data['mensaje'] = "La página solicitada ya no se encuentra disponible.";
            return view('Afiliacion/afiliacion_error', $data);
         }      
      }
   }

   public function recuperar()
   {
   //Actualizar datos de contraseña de usuario
      if ($this->request->isAjax()) {
         $rules = [
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]'
         ];
         $messages = [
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
               'password' => $this->validator->getError('password'),
               'password_confirm' => $this->validator->getError('password_confirm'),
            ];
         } else {
            $id = $this->request->getVar('id');
            $username = $this->request->getVar('username');
            $usuarioModel = new UsuarioModel();
            $usuario = $usuarioModel->where('username',$username)->first();
            if ($usuario){
               $idUsr=$usuario['id'];
               $datos = [
                  'password' => $this->request->getVar('password'),
               ];
               $usuarioModel->update($idUsr,$datos);
               $afiliacionModel = new AfiliacionModel();
               //Buscar el registro para actualizar hash y deshabilitar vinculo
               $afiliacion = $afiliacionModel->find($id);
               if ($afiliacion) {
                  //Se encontró el registro. Cambiar estado y Fecha de confirmación del usuario
                  //Eliminar el hash para desactivar enlace
                  $afiliacionModel->update($id, [
                     'af_hash' => null,
                  ]);
                  $msg['success'] = "Contraseña actualizada. A continuación será redireccionado a la página principal.";
               }else{
                  $msg['error'] = "Error al actualizar contraseña. (Hash)";   
               }
            } else{
               $msg['error'] = "Error al actualizar contraseña. (Usuario No encontrado)";
            }
         }
         return json_encode($msg);
      }
   }

   public function actdatos()
   //Mostrar Formulario para Actualización de datos por parte del asociado
   {
      $data['vista'] = 'afiliacion_editar';
      $data['Parentesco'] =  $this->aParentesco;
      $data['Escolaridad'] =  $this->aEscolaridad;
      $data['TipoDoc'] =  $this->aTipoDoc;
      $data['EstCivil'] =  $this->aEstCivil;
      $data['Paises'] =  $this->aPaises;
      $data['Empresas'] =  $this->aEmpresas;
      $data['Vivienda'] = $this->aVivienda;
      $data['TipoAsociado'] =  $this->aTipoAsociado;
      $data['TipoTrabajador'] =  $this->aTipoTrabajador;
      //Modelos
      $divipolaModel = new DivipolaModel();
      $afiliacionModel = new AfiliacionModel();

      $data['departamentos'] = $divipolaModel->select('cod_dpto,nom_dpto')
         ->groupby('cod_dpto,nom_dpto')
         ->findAll();
      $data['ciudades'] = $divipolaModel->select("cod_mun,CONCAT(nom_mun,' - ',nom_dpto) as nom_ciudad")
         ->orderBy('nom_mun,nom_dpto')->findAll();
      
      $array = array(
         'af_num_doc' => session()->get('num_doc'),
         'af_estado_solicitud' => 'A'
         );
      $data['afiliacion'] = $afiliacionModel->where($array)->findAll();
      return view("Afiliacion/afiliacion_editar", $data);
   }

   public function editar()
   {
      // Actualizar en BD los datos personales del Asociado
      if ($this->request->isAjax()) {

         $afiliacionModel = new AfiliacionModel();
         $id = $this->request->getVar('id');
         $datos = [
            //Datos de identificacion del solicitante
            'af_dpto_exp_doc'=>$this->request->getPost('af_dpto_exp_doc'),
            'af_ciudad_exp_doc'=>$this->request->getPost('af_ciudad_exp_doc'),
            'af_fecha_exp_doc'=>$this->request->getPost('af_fecha_exp_doc'),
            'af_fecha_nac'=>$this->request->getPost('af_fecha_nac'),
            'af_ciudad_nac'=>$this->request->getPost('af_ciudad_nac'),
            'af_email'=>$this->request->getPost('af_email'),
            'af_estado_civil'=>$this->request->getPost('af_estado_civil'),
            'af_escolaridad'=>$this->request->getPost('af_escolaridad'),
            'af_personas_cargo'=>$this->request->getPost('af_personas_cargo'),
            'af_dir_casa'=>$this->request->getPost('af_dir_casa'),
            'af_ciudad_casa'=>$this->request->getPost('af_ciudad_casa'),
            'af_barrio_casa'=>$this->request->getPost('af_barrio_casa'),
            'af_tel_casa'=>$this->request->getPost('af_tel_casa'),
            'af_tipo_vivienda'=>$this->request->getPost('af_tipo_vivienda'),
            'af_estrato'=>$this->request->getPost('af_estrato'),
            'af_celular'=>$this->request->getPost('af_celular'),
            'af_vehiculo'=>$this->request->getVar('af_vehiculo'),
            'af_email'=>$this->request->getPost('af_email'),
            'af_profesion'=>$this->request->getPost('af_profesion'),
            //Informacion Laboral
            'af_empresa_id'=>$this->request->getPost('af_empresa_id'),
            'af_fecha_ing_trabajo'=>$this->request->getPost('af_fecha_ing_trabajo'),
            'af_ciudad_trabajo'=>$this->request->getPost('af_ciudad_trabajo'),
            'af_dependencia'=>$this->request->getPost('af_dependencia'),
            'af_cargo'=>$this->request->getPost('af_cargo'),
            'af_tel_oficina'=>$this->request->getPost('af_tel_oficina'),
            'af_ext_tel_oficina'=>$this->request->getPost('af_ext_tel_oficina'),
            'af_email_oficina'=>$this->request->getPost('af_email_oficina'),
            'af_tipo_cta_banco'=>$this->request->getPost('af_tipo_cta_banco'),
            'af_nom_banco'=>$this->request->getPost('af_nom_banco'),
            'af_num_cta_banco'=>$this->request->getPost('af_num_cta_banco'),
            //Informacion Financiera
            'af_salario'=>$this->request->getPost('af_salario'),
            'af_ingresos'=>$this->request->getPost('af_ingresos'),
            'af_egresos'=>$this->request->getPost('af_egresos'),
            'af_otros_ingresos'=>$this->request->getPost('af_otros_ingresos'),
            'af_otros_ingresos_concepto'=>$this->request->getPost('af_otros_ingresos_concepto'),
            'af_activos'=>$this->request->getPost('af_activos'),
            'af_pasivos'=>$this->request->getPost('af_pasivos'),
            'af_porc_aporte'=>$this->request->getPost('af_porc_aporte'),
            //Informacion Cónyuge e Hijos
            'af_nom_conyuge'=>$this->request->getPost('af_nom_conyuge'),
            'af_doc_conyuge'=>$this->request->getPost('af_doc_conyuge'),
            'af_nom_h1'=>$this->request->getPost('af_nom_h1'),
            'af_num_doc_h1'=>$this->request->getPost('af_num_doc_h1'),
            'af_fecha_nac_h1'=>$this->request->getPost('af_fecha_nac_h1'),
            'af_escolaridad_h1'=>$this->request->getPost('af_escolaridad_h1'),
            'af_nom_h2'=>$this->request->getPost('af_nom_h2'),
            'af_num_doc_h2'=>$this->request->getPost('af_num_doc_h2'),
            'af_fecha_nac_h2'=>$this->request->getPost('af_fecha_nac_h2'),
            'af_escolaridad_h2'=>$this->request->getPost('af_escolaridad_h2'),
            'af_nom_h3'=>$this->request->getPost('af_nom_h3'),
            'af_num_doc_h3'=>$this->request->getPost('af_num_doc_h3'),
            'af_fecha_nac_h3'=>$this->request->getPost('af_fecha_nac_h3'),
            'af_escolaridad_h3'=>$this->request->getPost('af_escolaridad_h3'),
            'af_nom_h4'=>$this->request->getPost('af_nom_h4'),
            'af_num_doc_h4'=>$this->request->getPost('af_num_doc_h4'),
            'af_fecha_nac_h4'=>$this->request->getPost('af_fecha_nac_h4'),
            'af_escolaridad_h4'=>$this->request->getPost('af_escolaridad_h4'),
            'af_nom_h5'=>$this->request->getPost('af_nom_h5'),
            'af_num_doc_h5'=>$this->request->getPost('af_num_doc_h5'),
            'af_fecha_nac_h5'=>$this->request->getPost('af_fecha_nac_h5'),
            'af_escolaridad_h5'=>$this->request->getPost('af_escolaridad_h5'),

            //Informacion Beneficiarios.
            'af_nom_b1'=>$this->request->getPost('af_nom_b1'),
            'af_tipo_relacion_b1'=>$this->request->getPost('af_tipo_relacion_b1'),
            'af_porc_b1'=>$this->request->getPost('af_porc_b1'),
            'af_nom_b2'=>$this->request->getPost('af_nom_b2'),
            'af_tipo_relacion_b2'=>$this->request->getPost('af_tipo_relacion_b2'),
            'af_porc_b2'=>$this->request->getPost('af_porc_b2'),
            'af_nom_b3'=>$this->request->getPost('af_nom_b3'),
            'af_tipo_relacion_b3'=>$this->request->getPost('af_tipo_relacion_b3'),
            'af_porc_b3'=>$this->request->getPost('af_porc_b3'),
            'af_nom_b4'=>$this->request->getPost('af_nom_b4'),
            'af_tipo_relacion_b4'=>$this->request->getPost('af_tipo_relacion_b4'),
            'af_porc_b4'=>$this->request->getPost('af_porc_b4'),
            'af_nom_b5'=>$this->request->getPost('af_nom_b5'),
            'af_tipo_relacion_b5'=>$this->request->getPost('af_tipo_relacion_b5'),
            'af_porc_b5'=>$this->request->getPost('af_porc_b5'),
            //Otra Informacion
            'af_declara_renta'=>$this->request->getPost('af_declara_renta'),
            'af_moneda_ext'=>$this->request->getPost('af_moneda_ext'),
            'af_recursos_publicos'=>$this->request->getPost('af_recursos_publicos'),
            'af_poder_publico'=>$this->request->getPost('af_poder_publico'),
            'af_familia_pep'=>$this->request->getPost('af_familia_pep'),
            'af_cuenta_ext'=>$this->request->getPost('af_cuenta_ext'),
            'af_cuenta_ext_pais'=>$this->request->getPost('af_cuenta_ext_pais'),
            'af_cuenta_ext_banco'=>$this->request->getPost('af_cuenta_ext_banco'),
            'af_cuenta_ext_num'=>$this->request->getPost('af_cuenta_ext_num'),
            'af_cargo_act_pub'=>$this->request->getPost('af_cargo_act_pub'),
            'af_cargo_act_pub_cuales'=>$this->request->getPost('af_cargo_act_pub_cuales'),
            'af_recon_pub'=>$this->request->getPost('af_recon_pub'),
            'af_recon_pub_cual'=>$this->request->getPost('af_recon_pub_cual'),
            //Datos de log auditoria
            'usuario_id' => session('id'),
         ];
         $afiliacionModel->update($id,$datos);
         $msg['success'] = 'Datos actualizados correctamente';
      }
      return json_encode($msg);
   }

   public function retirar()
   {
      //Diligenciar Solicitud de Retiro por parte del Asociado
      $data['vista'] = 'afiliacion_retirar';   
      $afiliacionModel = new AfiliacionModel();
      $array = array(
         'af_num_doc' => session()->get('num_doc'),
         'af_estado_solicitud' => 'A'
         );

      $data['afiliacion'] = $afiliacionModel->select('*')
         ->where($array)
         ->findAll();

      return view("Afiliacion/afiliacion_retirar", $data);
   }

   public function retirar_af()
   {
      // Actualizar datos de Solicitud de Retiro por parte del asociado
      if ($this->request->isAjax()) {
         $fecha_retiro = $this->request->getVar('af_fecha_retiro');
         $fecha_reingreso_aut = NULL;
         $motivo_retiro = $this->request->getVar('af_motivo_retiro');
         //Cuenta para consignar devolución de aportes
         $otra_cuenta = $this->request->getVar('otra_cuenta');
         //Reintegro Automático
         $reintegro_aut = $this->request->getVar('reintegro_aut');
         if ($reintegro_aut == '1'){
            // Crear un objeto DateTime con la fecha de retiro
            $fecha_retiro_obj = new \DateTime($fecha_retiro);
            // Sumar 90 días a la fecha de retiro
            $fecha_reingreso_obj = $fecha_retiro_obj->modify('+90 days');
            // Obtener la fecha de reingreso en el formato que necesites
            $fecha_reingreso_aut = $fecha_reingreso_obj->format('Y-m-d');
         }
         //
         $af_ret_num_cuenta = ($otra_cuenta == '1') ? $this->request->getVar('af_ret_num_cuenta'): null;
         $af_ret_banco = ($otra_cuenta == '1') ? $this->request->getVar('af_ret_banco') : null;
         $af_ret_tip_cuenta = ($otra_cuenta == '1') ? $this->request->getVar('af_ret_tip_cuenta') : null;

         if ($fecha_retiro < date("Y-m-d")){
            $msg['error'] = "La fecha de retiro no puede ser menor o igual a hoy";
         } else {
            $afiliacionModel = new AfiliacionModel();
            $id = $this->request->getVar('id');
            $afiliacion = $afiliacionModel->find($id);
            if ($afiliacion) {
               if ($afiliacion['af_estado_solicitud'] == "A") {         
                  //Actualiza fecha de Aprobación y hash
                  $afiliacionModel->update($id, [
                     //Datos del retiro
                     'af_fecha_retiro' => $fecha_retiro,
                     'af_fecha_solicitud_retiro' => date("Y-m-d H:i:s"),
                     'af_motivo_retiro' => $motivo_retiro,
                     //Datos de la cuenta para consignar
                     'af_ret_usar_cuenta_reg' => $otra_cuenta,
                     'af_ret_num_cuenta' => $af_ret_num_cuenta,
                     'af_ret_banco' => $af_ret_banco,
                     'af_ret_tip_cuenta' => $af_ret_tip_cuenta,
                     //Tipo de Reintegro
                     'af_ret_reingreso_aut' => $reintegro_aut,
                     'af_fecha_reingreso_aut' => $fecha_reingreso_aut, 
                     //
                     'usuario_id' => session('id'),
                  ]);
                  //Actualizar variable de sesión
                  $data = [
                     'af_activo' => FALSE,
                  ];
                  session()->set($data);
                  $msg['success'] = "Solicitud de Retiro radicada.";
               } else {
                  $msg['error'] = "Error: La afiliación no está vigente";
               } 
            } else{
               $msg['error'] = "Error: No se encontró la afiliación #{$id}. Por favor informe al Administrador de la aplicación.";
            }
         }
      }
      return json_encode($msg);
   }

   public function simulador()
   //Simulador de Valores de cuota por Línea de Crédito
   {
      $data['vista'] = 'simulador_credito';
      return view("Utilidades/simulador_credito", $data);
   }
}
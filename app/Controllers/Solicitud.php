<?php

namespace App\Controllers;

date_default_timezone_set('America/Bogota');
setlocale(LC_TIME, 'es_CO.UTF-8');

use App\Models\AfiliacionModel;
use App\Models\UsuarioModel;
use App\Models\SolicitudModel;
use App\Models\TiposolicitudModel;
use App\Models\VsolicitudModel;

use CodeIgniter\Files\File;
require_once APPPATH . '/ThirdParty/dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;

class Solicitud extends BaseController
{
   //Tipos de Auxilios
   public $aAuxilios = [
      "1" => "NACIMIENTO HIJO",
      "2" => "CALAMIDAD DOMÉSTICA",
      "3" => "FALLECIMIENTO DE FAMILIAR",
      "4" => "LENTES O GAFAS",
      "5" => "TRATAMIENTO MÉDICO"
   ];
   //Tipos de QRSF
   public $aQrsr = [
      "1" => "QUEJA",
      "2" => "RECLAMO",
      "3" => "SUGERENCIA",
      "4" => "FELICITACIÓN"
   ];
   //Tipos de Boleteria
   public $aBoleteria = [
      "1" => "CINE",
      "2" => "RECREACIÓN",
      "3" => "TURISMO",
   ];

	public function __construct()
	{
		helper(['form', 'url']);
	}

	public function index()
	//Vista por defecto. Listado de las Solicitudes con DataTables
   {
      $data['vista'] = 'solicitud';
      return view('Solicitud/solicitud', $data);
	}

	public function obtenerData()
   //Obtener datos para DataTable
	{
      if ($this->request->isAJAX()) {
         //Selección para ver Estado de solicitudes del Asociado o del Administrador
         $num_doc = session()->get('num_doc');
         //Consulta a la vista en la BD
         $solicitudModel = new VsolicitudModel();
         if (session()->get('admin') != 1){
            //Si es un Asociado obtener solo las solicitudes creadas por él
            $data['data'] = $solicitudModel->select("vSolicitud.*")
               ->where('af_num_doc',$num_doc)
               ->findAll();
         }else{
            //Si es el Administrador obtenr todas las solicitudes
            $data['data'] = $solicitudModel->select("vSolicitud.*")->findAll();
         }

         foreach ($data['data'] as $i => $row) {
            //Botones a utilizar
            $btnEditar = "";
            $btnAprobar = "";
            $btnImprimir = "";
				$btnBorrar = "";
            //
            $btnEditar = '<button type="button" class="btn-shadow btn btn-primary btn-sm" onclick="edit(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Revisar"><i class="fas fa-edit"></i></button>';
				//Imprimir PDF
            $url= "solicitud/imprimir/" . $row['id'];
            $btnImprimir = "<a class='btn btn-warning btn-sm' href='" . base_url($url) . "' data-toggle='tooltip' data-placement='top' title='Imprimir'><i class='fas fa-file-pdf'></i></a>";
            //
            if (session()->get('admin') == 1) {
               //Opciones para el Administrador
					if ($row['deleted_at'] == null) {
                  //Desactivar el registro
						$btnBorrar = '<button type="button" class="btn btn-danger btn-sm" onclick="activar_desactivar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Desactivar"><i class="fas fa-trash-alt"></i></button>';   
					} else {
                  //Reactivar el Registro
						$btnBorrar = '<button type="button" class="btn btn-warning btn-sm" onclick="activar_desactivar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Activar"><i class="fas fa-recycle"></i></button>';
					}

               if ($row['estado'] == 'P') {
                  //Solicitud por Aprobar
                  $btnAprobar = '<button type="button" class="btn btn-success btn-sm" onclick="aprobar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Aprobar"><i class="fas fa-check-circle"></i></button>';
               }elseif ($row['estado'] == 'A') {
                  //Solicitud Aprobada
                  //Solo las solicitudes en estado APROBADA se pueden pasar a estado CONTABILIZADA
                  $btnAprobar = '<button type="button" class="btn btn-success btn-sm" onclick="contabilizar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Contabilizar"><i class="fas fa-calculator"></i></button>';
               }
				}

				$data['data'][$i]['deleted_at'] = $data['data'][$i]['deleted_at'] == null ? 'Activo' : 'Desactivado';
				$data['data'][$i]['opciones'] = '<div class="btn-group">' . $btnEditar . $btnAprobar . $btnImprimir . $btnBorrar . '</div>';
			}
			return json_encode($data);
		}
	}
	
   public function new()
   //Mostrar vista para Agregar una nueva Solicitud de Servicio
   //Uso exclusivo para el Asociado 
   {
      if ($this->request->isAJAX()) {
         $tiposolicitudModel = new TiposolicitudModel();
         $data['tiposolicitud'] = $tiposolicitudModel->where('codigo_solicitud !=','MAP')->where('codigo_solicitud !=','PQR')->findAll();
         $data['auxilios'] = $this->aAuxilios;
         $data['boleteria'] = $this->aBoleteria;
         $msg['success'] = view("Solicitud/solicitud_agregar",$data);
         return json_encode($msg);
      }
   }

   public function agregar()
   //Agregar una nueva solicitud de Servicio a la Base de Datos
   {
      if ($this->request->isAJAX()) {
         
         $solicitudModel = new SolicitudModel();
         $tiposolicitudModel = new TiposolicitudModel();
         
         $tipo = $this->request->getPost('tipo');
         $error = 0;
         $file_adjunto = null;
         //Determinar parametros según el tipo de Solicitud 
         $tipoSolicitud = $tiposolicitudModel->where('codigo_solicitud', $tipo)->first();
         $idTipoSolicitud = $tipoSolicitud['id'];
         //Datos desde la Vista
         //Modificacion de Aportes
         $salario_basico = str_replace(',','',$this->request->getPost('salario_basico'));
         $porc_aportes = $this->request->getPost('porc_aportes');
         $valor_aportes = str_replace(',','',$this->request->getPost('valor_aportes'));
         $fecha_ini_solicitud = $this->request->getPost('fecha_ini_solicitud');
         //
         $tipo_boleteria = $this->request->getPost('tipo_boleteria');
         //Datos de Auxilios
         $aux_fondo = $this->request->getPost('aux_fondo');
         //Datos de QRSF's
         $qrsr = $this->request->getPost('qrsr');
         $asunto = $this->request->getPost('asunto');
         $fecha_suceso = $this->request->getPost('fecha_suceso');
         //
         $cuotas = null;
         if ($tipoSolicitud['cuotas'] == 'S'){
            $cuotas = $this->request->getPost('cuotas');
         }
         //
         //Realizar las Validaciones según el tipo de Solicitud
         if ($tipo == 'MAP'){
            //Modificacion de Aportes
            $aux_fondo = null;
            $qrsr = null;
            $tipo_boleteria=null;
         }
         //
         if ($tipo == 'AUX'){
            //Auxilios
            if ($aux_fondo == ""){
               $msg['error'] = 'Debe seleccionar un tipo de Auxilio';
               $error = 1;
            }
            $salario_basico = null;
            $porc_aportes = null;
            $valor_aportes = null;
            $fecha_ini_solicitud = null;
            //
            $qrsr = null;
            $tipo_boleteria=null;
         }
         //
         if ($tipo == 'PQR'){
            //PQRF's
            $salario_basico = null;
            $porc_aportes = null;
            $valor_aportes = null;
            $fecha_ini_solicitud = null;
            //
            $aux_fondo = null;
            $tipo_boleteria=null;
         }
         //
         if ($tipo == 'BOL'){
            //Boleteria
            if ($tipo_boleteria == ""){
               $msg['error'] = 'Debe seleccionar un tipo de Servicio';
               $error = 1;
            }
            $salario_basico = null;
            $porc_aportes = null;
            $valor_aportes = null;
            $fecha_ini_solicitud = null;
            //
            $qrsr = null;
            $aux_fondo = null;
         }
         //
         if ($tipo == 'GYM'){
            //Gimnasio
            $salario_basico = null;
            $porc_aportes = null;
            $valor_aportes = null;
            $fecha_ini_solicitud = null;
            //
            $qrsr = null;
            $aux_fondo = null;
            $tipo_boleteria=null;
         }

         if ($tipoSolicitud['cuotas'] == 'S' && ($cuotas == null || $cuotas == 0) ){
            //El tipo de Solicitud requiere especificar un número de cuotas
            $msg['error'] = 'Debe especificar el número de cuotas para descuento';
            $error = 1;
         }
         if ($error == 0){
            //Si no hay errores en la validación
            //Validacion del Archivo
            $validated = $this->validate([
               'archivo_adjunto'=>[
                  'uploaded[archivo_adjunto]',
                  'mime_in[archivo_adjunto,application/pdf,image/jpg,image/jpeg,image/png]',
                  'max_size[archivo_adjunto,4096]',
               ],
            ]);   
            if ($validated) {

               $avatar = $this->request->getFile('archivo_adjunto');
               $newName = $avatar->getRandomName();
               $avatar->move(ROOTPATH .'public/uploads/solicitud/',$newName);
               $file_adjunto = $newName;
            } else{
               if ($tipoSolicitud['requiere_archivo'] == 'S'){
                  $error=1;
                  $msg['error'] = 'Error: Debe adjuntar un archivo adjunto del formato solicitado';
               }
            }
         }
      
         if ($error == 0){
            $datos = [
               'tipo' => $idTipoSolicitud,
               //Modificacion de Aportes
               'salario_basico' => $salario_basico,
               'porc_aportes' => $porc_aportes,
               'valor_aportes' => $valor_aportes,
               'fecha_ini_solicitud' => $fecha_ini_solicitud,
               //Auxilios Fondo
               'aux_fondo' => $aux_fondo,
               //PQRs
               'qrsr' => $qrsr,
               'asunto' => $asunto,
               'fecha_suceso' => $fecha_suceso,
               //Campos comunes
               'descripcion' => $this->request->getPost('descripcion'),
               'af_num_doc' => session()->get('num_doc'),
               'archivo_adjunto'=>$file_adjunto,
               'estado' => 'P',
               //
               'cuotas' => $cuotas,
               //Boleteria
               'tipo_boleteria' => $tipo_boleteria,
               //Datos de log auditoria
               'usuario_id' => session('id')
            ];
            $solicitudModel->save($datos);
            if ($tipo == 'PQR'){
               $this->pqr_enviar(session()->get('num_doc'),$qrsr,$fecha_suceso,$asunto,$this->request->getPost('descripcion'),$file_adjunto);
            }
            $msg['success'] = 'Registro creado correctamente';
         }
         return json_encode($msg);
      }
   }

   public function editar()
   //Mostrar Vista para Ver o Editar una de Solicitud.
   {
      if ($this->request->isAJAX()) {
         $id = $this->request->getVar('id');
         $solicitudModel = new SolicitudModel();
         $tiposolicitudModel = new TiposolicitudModel();
         $data['auxilios'] = $this->aAuxilios;  
         $data['qrsr'] = $this->aQrsr;
         $data['boleteria'] = $this->aBoleteria;
         $data['solicitud'] = $solicitudModel->find($id);
         $data['tiposolicitud'] = $tiposolicitudModel->where('id = ',$data['solicitud']['tipo'])->first();
         $msg['success'] = view("Solicitud/solicitud_editar", $data);
         return json_encode($msg);
      }
   }

   public function update()
   //Actualizar datos de la Solicitud
   {
      if ($this->request->isAJAX()) {
         //
         $solicitudModel = new SolicitudModel();
         $tiposolicitudModel = new TiposolicitudModel();
         //
         $id = $this->request->getPost('id');
         //
         //Determinar parametros según el tipo de Solicitud 
         $tipoSolicitud = $tiposolicitudModel->find($this->request->getPost('tipo'));
         //
         //
         $datos = [
            'aux_fondo' => $this->request->getPost('aux_fondo'),
            'tipo_boleteria' => $this->request->getPost('tipo_boleteria'),
            'cuotas' => $this->request->getPost('cuotas'),
            'descripcion' => $this->request->getPost('descripcion'),
            //
            'estado' => 'P',
            'created_at' => date("Y-m-d H:i:s"),
            //Datos de log auditoria
            'usuario_id' => session('id')
         ];
         $solicitudModel->update($id,$datos);
         $msg['success'] = "Solicitud #{$id} modificada exitosamente";
      }
      return json_encode($msg);
   }
	
	public function borrar()
   //Mostrar Vista para Desactivar/Activar un registro de Solicitud.
   //Uso exclusivo del Administrador
	{
		if ($this->request->isAJAX()) {
			$id = $this->request->getVar('id');
			$solicitudModel = new SolicitudModel();
			$data = $solicitudModel->find($id);
			$msg['success'] = view("Solicitud/solicitud_borrar", $data);
			return json_encode($msg);
		}
	}

	public function delete()
   //Desactiva/Reactiva un Registro.
   //Uso exclusivo para el Administrador
	{
		if ($this->request->isAjax()) {
			$afiliacionModel = new AfiliacionModel();
			$id = $this->request->getVar('id');
			$afiliacion = $afiliacionModel->find($id);
			if ($afiliacion) {
				if ($afiliacion['deleted_at'] == null) {
               //Desactivar registro
					$afiliacionModel->delete($id);
					$msg['success'] = "Afiliación #{$id} desactivada";
				} else {
               //Reactivar registro
					$afiliacionModel->update($id, ['deleted_at' => null]);
					$msg['success'] = "Afiliación #{$id} activada";
				}
			} else {
				$msg['error'] = "Error al intentar modificar Solicitud #{$id}";
			}
			return json_encode($msg);
		}
	}

   public function aprobar()
   //Mostrar Vista para revisión de la Solicitud por parte del Administrador
   {
      if ($this->request->isAJAX()) {
         $data['id'] = $this->request->getVar('id');
         $msg['success'] = view("Solicitud/solicitud_aprobar", $data);
         return json_encode($msg);
      }
   }

   public function aprobar_solicitud()
   //Actualizar estado de la solicitud según revisión del Administrador.
   //Aprobar, Negar o Devolver una Solicitud y envíar email al Asociado con el resultado de la revisión
   //
   {
      if ($this->request->isAjax()) {
         //Id del registro 
         $id = $this->request->getPost('id');
         //
         $solicitudModel = new SolicitudModel();
         $afiliacionModel = new AfiliacionModel();
         //
         $resultadoRevision="";
         if ($this->request->getPost('estado') == 'A'){
            $resultadoRevision="APROBADA";
         } elseif($this->request->getPost('estado') == 'N'){
            $resultadoRevision="NEGADA";
         } elseif ($this->request->getPost('estado') == 'D'){
            $resultadoRevision="DEVUELTA";
         }
         //
         $solicitud = $solicitudModel->find($id);
         if ($solicitud){
            //Obtener datos de la Afiliación activa del Asociado
            $array = array(
               'af_num_doc' => $solicitud['af_num_doc'],
               'af_estado_solicitud' => 'A'
            );
            $afiliacion = $afiliacionModel->where($array)->first();
            if ($afiliacion){
               // Email de trabajo del Asociado
               $email=strtolower($afiliacion['af_email_oficina']);

               //Actualizar datos de la Solicitud
               $solicitudModel->update($id, [
                  'fecha_revision' => date("Y-m-d H:i:s"),
                  'obs_revision' => $this->request->getPost('obs_revision'),
                  'estado' => $this->request->getPost('estado'),
                  'usuario_id' => session('id'),
               ]);
               
               //Enviar mail al correo de trabajo informando del resultado de la revisión de la solicitud
               $to      = $email; //Destinatario
               $subject = 'Solicitudes de Asociados'; // Asunto 
               $message = "<h4><b>¡Su solicitud Número: " . $id . " ha sido " . $resultadoRevision . "! </b></h4>";
               $message .= "<p>Observaciones sobre la revisión: " . $this->request->getPost('obs_revision') . "</p>";
               $message .= "<p>Para obtener más detalles del resultado de la revisión de esta solicitud revise la opción Solicitud Auxilios y Convenios.</p>";                     
               $headers = 'From:gerencia@corporativo-s.com' . "\r\n"; // Set from headers
               //Envío del mensaje
               $email = \Config\Services::email();
               $email->setTo($to);
               $email->setFrom('gerencia@corporativo-s.com', 'Gerencia CORPORATIVO-S');
               //
               $email->setCC('gerentecorporativos@scare.org.co');

               $email->setSubject($subject);
               $email->setMessage($message);
               $email->send();
               $msg['success'] = "Estado de la solicitud Actualizado!";
            } else {
               $msg['error'] = "Error al intentar actualizar estado de la Solicitud #{$id}";
            }
         } else {
            $msg['error'] = "Error No se encontró Afiliación del Asociado";
         }
         return json_encode($msg);
      }
   }

   public function modificar_aportes()
   //Mostrar Formulario para Actualización de datos por parte del asociado
   {
      $data['vista'] = 'aportes_modificar';
      //Modelos
      $afiliacionModel = new AfiliacionModel();
      //Obtener datos del asociado

      $array = array(
         'af_num_doc' => session()->get('num_doc'),
         'af_estado_solicitud' => 'A'
         );
      $data['afiliacion'] = $afiliacionModel->where($array)->first();
      return view("Solicitud/aportes_modificar", $data);
   }

   public function pqrs_generar()
   //Mostrar Formulario para Actualización de datos por parte del asociado
   {
      $data['vista'] = 'pqrs_generar';
      //Modelos
      $data['qrsr'] = $this->aQrsr;
      $afiliacionModel = new AfiliacionModel();
      //Obtener datos del asociado
      $array = array(
         'af_num_doc' => session()->get('num_doc'),
         'af_estado_solicitud' => 'A'
         );
      $data['afiliacion'] = $afiliacionModel->where($array)->first();
      return view("Solicitud/pqrs_generar", $data);
   }

   public function imprimir($id)
   {
      //Generar PDF con datos de Solicitud
      $data['TipoDoc'] =  $this->aTipoDoc;
      $data['auxilios'] = $this->aAuxilios;
      $data['qrsr'] = $this->aQrsr;
      $data['Empresas'] =  $this->aEmpresas;
      //
      $solicitudModel = new SolicitudModel();
      $afiliacionModel = new AfiliacionModel();
      $tiposolicitudModel = new TiposolicitudModel();
      //Datos de la Solicitud
      $data['solicitud'] = $solicitudModel->find($id);
      $data['tiposolicitud'] = $tiposolicitudModel->find($data['solicitud']['tipo']);
      // Datos del solicitante
      $array = array(
         'af_num_doc' => $data['solicitud']['af_num_doc'],
         'af_estado_solicitud' => 'A'
      );
      $data['afiliacion'] = $afiliacionModel->where($array)->first();

      //Determinar parametros de tipo de Solicitud
      $html = view("Solicitud/solicitud_pdf", $data);
      $options = new Options();
      $options->set('isRemoteEnabled', TRUE);
      $dompdf = new Dompdf($options);
      $dompdf->loadHTML($html);
      $dompdf->setPaper('Letter', 'portrait');
      $dompdf->render();
      $dompdf->stream("solicitud.pdf", array("Attachment"=>1));

   }

   public function pqr_enviar($numDoc,$qrsr,$fecha_suceso,$asunto,$descripcion,$nomArchivo)
   {
      //Obtener el email del asociado
      $afiliacionModel = new AfiliacionModel();
      $array = array(
         'af_num_doc' => $numDoc,
         'af_estado_solicitud' => 'A'
      );
      $msg = "";
      $afiliacion = $afiliacionModel->where($array)->first();
      
      $email=strtolower($afiliacion['af_email_oficina']);

      //Enviar mail con la PQR
      $to      = $email . ",E.GALLO@SCARE.ORG.CO,R.GARCIA@SCARE.ORG.CO,DJ.LOPEZ@SCARE.ORG.CO";
      $subject = 'PQRs de Asociados'; // Give the email a subject 
      $message = "El Asociado : " . $afiliacion['af_nombre1'] . ' ' . $afiliacion['af_nombre2'] . ' ' . $afiliacion['af_apellido1'] . ' ' . $afiliacion['af_apellido2'] . ", con número de identificación: " . $afiliacion['af_num_doc'] . ", ha generado la siguiente PQR: 

         Fecha creación: " . date('Y-m-d H:m:s') . "
         Tipo: ";

      foreach ($this->aQrsr as $clave => $valor) {
         if ($clave == $qrsr) {
            $message .= $valor;
            break;
         }
      }
      
      $message .= "
         Asunto:        " . $asunto . "
         Descripción:   " . $descripcion . "

         Este mensaje fue generado automáticamente desde la Oficina Virtual de CORPORATIVO-S";
                        
      $headers = 'From:gerencia@corporativo-s.com' . "\r\n"; // Set from headers
      //Envío del mensaje
      $email = \Config\Services::email();
      $email->setTo($to);
      $email->setCC($dirEmail);

      $email->setFrom('gerencia@corporativo-s.com', 'Gerencia CORPORATIVO-S');

      $email->setSubject($subject);
      $email->setMessage($message);
      $email->attach(ROOTPATH . 'public/uploads/solicitud/',$nomArchivo);
      $email->send();
   }

   //Agregado 16-11-2023
   public function contabilizar()
   {
      if ($this->request->isAJAX()) {
         $data['id'] = $this->request->getVar('id');
         $msg['success'] = view("Solicitud/solicitud_contabilizar", $data);
         return json_encode($msg);
      }
   }

   public function contabilizar_solicitud()
   {
      if ($this->request->isAjax()) {

         $id = $this->request->getPost('id');

         $solicitudModel = new SolicitudModel();
         //Actualizar datos de la Solicitud
         $solicitudModel->update($id, [
            'fec_contabilizada' => date("Y-m-d"),
            'estado' => 'C',
            'usuario_id' => session('id'),
         ]);
         
         $msg['success'] = "Estado de la solicitud Actualizado!";
         return json_encode($msg);
      }
   }
}
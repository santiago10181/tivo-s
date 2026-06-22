<?php

namespace App\Controllers;

date_default_timezone_set('America/Bogota');
setlocale(LC_TIME, 'es_CO.UTF-8');

use App\Models\SolcreditoModel;
use App\Models\CodeudorModel;
use App\Models\AfiliacionModel;
use App\Models\DivipolaModel;
use App\Models\LineacreditoModel;
use App\Models\UsuarioModel;
use App\Models\AnexoModel;

use CodeIgniter\Files\File; 

use Mpdf\Mpdf;
use Mpdf\HTMLParserMode;
use CodeIgniter\Exceptions\PageNotFoundException;


class Solcredito extends BaseController
{

   public $aGarantia = [
      "A" => "Aportes",
      "F" => "Fondo Garantías",
      "P" => "Pagaré",
      "C" => "Codeudores",
   ];

	public function __construct()
	{
		helper(['form', 'url']);
	}

	public function index()
	{
		$lineacreditoModel = new LineacreditoModel();
      $data['vista'] = 'solcredito';
      return view('Solcredito/solcredito', $data);
	}

	public function obtenerData()
	{
      log_message('error', 'SESSION DATA: ' . json_encode(session()->get()));
      if ($this->request->isAJAX()) {
         $solcreditoModel = new SolcreditoModel();
         
         if (session()->get('admin') == 1) {
            //Ver todo
            $data['data'] = $solcreditoModel->select("solcredito.*, linea.lin_nombre,CONCAT(solcredito.sol_nombre1,' ',solcredito.sol_nombre2,' ',solcredito.sol_apellido1,' ',solcredito.sol_apellido2) AS nombre_asociado")
               ->join('lineacredito linea','solcredito.sol_id_linea_credito = linea.id')
               ->findAll();
         } else{
            $data['data'] = $solcreditoModel->select("solcredito.*, linea.lin_nombre,CONCAT(solcredito.sol_nombre1,' ',solcredito.sol_nombre2,' ',solcredito.sol_apellido1,' ',solcredito.sol_apellido2) AS nombre_asociado")
               ->join('lineacredito linea','solcredito.sol_id_linea_credito = linea.id')
               ->where('solcredito.sol_num_doc',session()->get('num_doc'))
               ->findAll();
         }

			foreach ($data['data'] as $i => $row) {
            $btnEditar = '<button type="button" class="btn btn-primary btn-sm" onclick="edit(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Editar"><i class="fas fa-edit"></i></button>';
            $btnAprobar = "";
            $url= "solcredito/imprimir/" . $row['id'];
            $btnImprimir = "<a class='btn btn-warning btn-sm' href='" . base_url($url) . "' data-toggle='tooltip' data-placement='top' title='Imprimir'><i class='fas fa-file-pdf'></i></a>";

				$btnBorrar = "";
            //Solo pueden borrarse las solicitudes DEVUELTAS o EN ELABORACIÓN
				if (session()->get('admin') != 1 && session()->get('af_activo')) {
               if ($row['sol_estado'] == 'D' || $row['sol_estado'] == 'E') {
					 $btnBorrar = '<button type="button" class="btn btn-danger btn-sm" onclick="eliminar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Eliminar"><i class="fas fa-trash-alt"></i></button>';
               }
            }
            //Habilitar Opciones para cambio de estado al Administrador
            if (session()->get('admin') == 1) {
               //1. Aprobar/Negar o Devolver 
               if (($row['sol_fecha_revision'] == null) || ($row['sol_fecha_revision'] != null && $row['sol_estado'] == 'P')) {
                  $btnAprobar = '<button type="button" class="btn btn-success btn-sm" onclick="aprobar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Aprobar"><i class="fas fa-check-circle"></i></button>'; 
               } elseif ($row['sol_estado'] == 'A'){
                  //Si está APROBADA se puede pasar a FIRMADA
                  $btnAprobar = '<button type="button" class="btn btn-success btn-sm" onclick="firmar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Firmar"><i class="fas fa-pen-nib"></i></button>';
               } elseif ($row['sol_estado'] == 'F'){
                  //Si está FIRMADA se puede pasar a DESEMBOLSADA
                  $btnAprobar = '<button type="button" class="btn btn-success btn-sm" onclick="desembolsar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Desembolsar"><i class="fas fa-dollar-sign"></i></button>';
               } elseif ($row['sol_estado'] == 'G'){
                  //Si está DESEMBOLSADA se puede pasar a CONTABILIZADA
                  $btnAprobar = '<button type="button" class="btn btn-success btn-sm" onclick="contabilizar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Contabilizar"><i class="fas fa-calculator"></i></button>';
               }
            }

				//Mostrar descripción del estado de la solicitud
            if ($data['data'][$i]['sol_estado'] == 'P'){
               $data['data'][$i]['sol_estado'] = 'PRESENTADA';
            }  elseif ($data['data'][$i]['sol_estado'] == 'D'){
               $data['data'][$i]['sol_estado'] = 'DEVUELTA';
            }  elseif ($data['data'][$i]['sol_estado'] == 'A'){
               $data['data'][$i]['sol_estado'] = 'APROBADA';
            } elseif ($data['data'][$i]['sol_estado'] == 'N'){
               $data['data'][$i]['sol_estado'] = 'NEGADA';
            } elseif ($data['data'][$i]['sol_estado'] == 'E'){
               $data['data'][$i]['sol_estado'] = 'EN ELABORACIÓN';
            //Agregar estados FIRMADA,DESEMBOLSADA y CONTABILIZADA 16-11-2023
            } elseif ($data['data'][$i]['sol_estado'] == 'F'){
               $data['data'][$i]['sol_estado'] = 'FIRMADA';
            }  elseif ($data['data'][$i]['sol_estado'] == 'G'){
               $data['data'][$i]['sol_estado'] = 'DESEMBOLSADA';
            }  elseif ($data['data'][$i]['sol_estado'] == 'C'){
               $data['data'][$i]['sol_estado'] = 'CONTABILIZADA';
            }

				$data['data'][$i]['opciones'] = '<div class="btn-group">' . $btnEditar . $btnAprobar . $btnImprimir . $btnBorrar . '</div>';
			}
			return json_encode($data);
		}
	}
	
	public function new()
   //Nueva Solicitud de Credito
   {
      if ($this->request->isAJAX()) {
         $lineacreditoModel = new LineacreditoModel();
         $afiliacionModel = new AfiliacionModel();
         $divipolaModel = new DivipolaModel();
         //
         $data['aGarantia'] =  $this->aGarantia;
         $data['TipoDoc'] =  $this->aTipoDoc;
         $data['Paises'] =  $this->aPaises;
         $data['EstCivil'] = $this->aEstCivil;
         $data['Vivienda'] = $this->aVivienda;
         $data['Empresas'] = $this->aEmpresas;
         $data['Parentesco'] = $this->aParentesco;
         $data['departamentos'] = $divipolaModel->select('cod_dpto,nom_dpto')
            ->groupby('cod_dpto,nom_dpto')
            ->findAll();
         $data['ciudades'] = $divipolaModel->select("cod_mun,CONCAT(nom_mun,' - ',nom_dpto) as nom_ciudad")
            ->orderBy('nom_mun,nom_dpto')->findAll();
         $data['lineacredito'] = $lineacreditoModel->findAll();
         //
         $data['afiliacion'] = $afiliacionModel->where('af_num_doc',session()->get('num_doc'))->where('af_estado_solicitud','A')->first();
         $msg['success'] = view("Solcredito/solcredito_agregar",$data);
         return json_encode($msg);
      }
   }

   public function editar()
   //Editar una Solicitud de Credito
   {
      if ($this->request->isAJAX()) {
         $lineacreditoModel = new LineacreditoModel();
         $afiliacionModel = new AfiliacionModel();
         $divipolaModel = new DivipolaModel();
         $solcreditoModel = new SolcreditoModel();
         $codeudorModel = new CodeudorModel();
         $anexoModel = new AnexoModel();

         $data['aGarantia'] = $this->aGarantia;
         $data['Parentesco'] = $this->aParentesco;
         $data['TipoDoc'] = $this->aTipoDoc;
         $data['EstCivil'] = $this->aEstCivil;
         $data['Paises'] = $this->aPaises;
         $data['Empresas'] = $this->aEmpresas;
         $data['Parentesco'] = $this->aParentesco;
         $data['Vivienda'] = $this->aVivienda;
         $data['departamentos'] = $divipolaModel->select('cod_dpto,nom_dpto')
            ->groupby('cod_dpto,nom_dpto')
            ->findAll();
         $data['ciudades'] = $divipolaModel->select("cod_mun,CONCAT(nom_mun,' - ',nom_dpto) as nom_ciudad")
            ->orderBy('nom_mun,nom_dpto')->findAll();

         $data['lineacredito'] = $lineacreditoModel->findAll();

         $data['afiliacion'] = $afiliacionModel->where('af_num_doc',session()->get('num_doc'))->where('af_estado_solicitud','A')->first();
         //Id de la solicitud
         $id = $this->request->getPost('id');
         //
         $data['solcredito'] = $solcreditoModel->find($id);
         $data['datoslineacredito'] = $lineacreditoModel->find($data['solcredito']['sol_id_linea_credito']);
         //Codeudores
         $data['codeudores'] = $codeudorModel->where('id_solcredito',$id)->findAll();
         //Anexos
         $data['anexos'] = $anexoModel->where('id_solcredito',$id)->findAll();
         //
         $msg['success'] = view("Solcredito/solcredito_editar",$data);
         return json_encode($msg);
      }
   }

   public function agregar()
   {
      //Grabar datos de Solicitud (Datos del Solicitante)
      if ($this->request->isAJAX()) {
         $error=0;
         $archivos_adjuntos = array();
         
         $msg['error'] = '';
         $sol_fecha_solicitud = null;
         //
         $solcreditoModel = new SolcreditoModel();
         $afiliacionModel = new AfiliacionModel();
         $anexoModel = new AnexoModel();
         //
         //Quitar decimales a numeros formateados
         //
         $sol_valor_credito = intval(str_replace(",", "", $this->request->getPost('sol_valor_credito')));
         $sol_salario = intval(str_replace(",", "", $this->request->getPost('sol_salario')));
         $sol_honorarios = intval(str_replace(",", "", $this->request->getPost('sol_honorarios')));
         $sol_otros_ingresos = intval(str_replace(",", "", $this->request->getPost('sol_otros_ingresos')));
         $sol_tot_ingresos = intval(str_replace(",", "", $this->request->getPost('sol_tot_ingresos')));
         $sol_gasto_familia = intval(str_replace(",", "", $this->request->getPost('sol_gasto_familia')));
         $sol_gasto_financiero = intval(str_replace(",", "", $this->request->getPost('sol_gasto_financiero')));
         $sol_otros_gastos = intval(str_replace(",", "", $this->request->getPost('sol_otros_gastos')));
         $sol_otros_gastos_concepto = intval(str_replace(",", "", $this->request->getPost('sol_otros_gastos_concepto')));
         $sol_tot_egresos = intval(str_replace(",", "", $this->request->getPost('sol_tot_egresos')));

         $sol_valor_inm = intval(str_replace(",", "", $this->request->getPost('sol_valor_inm')));
         $sol_hipoteca_inm = intval(str_replace(",", "", $this->request->getPost('sol_hipoteca_inm')));
         $sol_saldo_hipot_inm = intval(str_replace(",", "", $this->request->getPost('sol_saldo_hipot_inm')));

         $sol_valor_vehiculo = intval(str_replace(",", "", $this->request->getPost('sol_valor_vehiculo')));
         $sol_saldo_cred_vehiculo = intval(str_replace(",", "", $this->request->getPost('sol_saldo_cred_vehiculo')));
         $sol_cuota_cred_vehiculo = intval(str_replace(",", "", $this->request->getPost('sol_cuota_cred_vehiculo')));
         //
         //Tipo de Garantia
         $sol_tipo_garantia = $this->request->getPost('sol_tipo_garantia');
         if ($sol_tipo_garantia == 'C'){
            $estado='E';
         }else{
            $estado='P';
            $sol_fecha_solicitud = date('Y-m-d');
         }

         // Subir archivos adjuntos
         //Validacion de los Archivos
         $validated = $this->validate([
            'archivo_adjunto'=>[
               'uploaded[archivo_adjunto]',
               'mime_in[archivo_adjunto,application/pdf,image/jpg,image/jpeg]',
               'max_size[archivo_adjunto,4096]',
            ],
         ]);   
         if ($validated) {
            if ($adjuntos = $this->request->getFiles()) {
               foreach ($adjuntos['archivo_adjunto'] as $archivo) {
                  if ($archivo->isValid() && ! $archivo->hasMoved()) {
                     $newName = $archivo->getRandomName();
                     $archivo->move(ROOTPATH .'public/uploads/solcredito/',$newName);
                     $file_adjunto = $newName;
                     $archivos_adjuntos[] = $file_adjunto;
                  }
               }
            }
          } else{
            $error=1;
            $msg['error'] = 'Error: Debe adjuntar un archivo adjunto del formato solicitado';
         }
         
         if ($error == 0){
            //Obtener datos iniciales desde la afiliación
            $afiliacion = $afiliacionModel->where('af_num_doc',session()->get('num_doc'))->where('af_estado_solicitud','A')->first();
            $datos = [
               //Datos especificos de la solicitud
               'sol_tipo_garantia' => $sol_tipo_garantia,
               'sol_id_linea_credito' => $this->request->getPost('sol_id_linea_credito'),
               'sol_valor_credito' => $sol_valor_credito,
               'sol_plazo_credito' => $this->request->getPost('sol_plazo_credito'),
               'sol_tasa_credito' => $this->request->getPost('sol_tasa_credito'),
               'sol_creditos_recoge' => $this->request->getPost('sol_creditos_recoge'),
               // 
               'sol_estado' => $estado,
               'sol_fecha_solicitud' => $sol_fecha_solicitud,
               //
               //Identificacion del Asociado solicitante
               'sol_nombre1' => $this->request->getPost('sol_nombre1'),
               'sol_nombre2' => $this->request->getPost('sol_nombre2'),
               'sol_apellido1' => $this->request->getPost('sol_apellido1'),
               'sol_apellido2' => $this->request->getPost('sol_apellido2'),
               'sol_tipo_doc' => $afiliacion['af_tipo_doc'],
               'sol_num_doc' => $this->request->getPost('sol_num_doc'),
               //
               'sol_fecha_exp_doc' => $this->request->getPost('sol_fecha_exp_doc'),
               'sol_pais_exp_doc' => $this->request->getPost('sol_pais_exp_doc'),
               'sol_dpto_exp_doc' => $this->request->getPost('sol_dpto_exp_doc'),
               'sol_ciudad_exp_doc' => $this->request->getPost('sol_ciudad_exp_doc'),
               //
               'sol_fecha_nac' => $this->request->getPost('sol_fecha_nac'),
               'sol_ciudad_nac' => $this->request->getPost('sol_ciudad_nac'),
               //
               //Informacion Laboral
               'sol_empresa_id' => $this->request->getPost('sol_empresa_id'),
               'sol_fecha_ing_trabajo' => $this->request->getPost('sol_fecha_ing_trabajo'),
               'sol_ciudad_trabajo' => $this->request->getPost('sol_ciudad_trabajo'),
               'sol_dependencia' => $this->request->getPost('sol_dependencia'),
               'sol_profesion' => $this->request->getPost('sol_profesion'),
               'sol_cargo' => $this->request->getPost('sol_cargo'),
               'sol_tel_oficina' => $this->request->getPost('sol_tel_oficina'),
               'sol_ext_tel_oficina' => $this->request->getPost('sol_ext_tel_oficina'),
               'sol_email_oficina' => $this->request->getPost('sol_email_oficina'),
               //
               //Informacion Complementaria
               'sol_dir_casa' => $this->request->getPost('sol_dir_casa'),
               'sol_ciudad_casa' => $this->request->getPost('sol_ciudad_casa'),
               'sol_estado_civil' => $this->request->getPost('sol_estado_civil'),
               'sol_num_hijos' => $this->request->getPost('sol_num_hijos'),
               'sol_personas_cargo' => $this->request->getPost('sol_personas_cargo'),
               'sol_tel_casa' => $this->request->getPost('sol_tel_casa'),
               'sol_tipo_vivienda' => $this->request->getPost('sol_tipo_vivienda'),
               'sol_estrato' => $this->request->getPost('sol_estrato'),
               'sol_celular' => $this->request->getPost('sol_celular'),
               'sol_email' => $this->request->getPost('sol_email'),
               'sol_entrega_correo' => $this->request->getPost('sol_entrega_correo'),
               //
               //Informacion Financiera
               'sol_salario' => $sol_salario,
               'sol_honorarios' => $sol_honorarios,
               'sol_otros_ingresos' => $sol_otros_ingresos,
               'sol_otros_ingresos_concepto' => $this->request->getPost('sol_otros_ingresos_concepto'),
               'sol_tot_ingresos' => $sol_tot_ingresos,
               'sol_gasto_familia' => $sol_gasto_familia,
               'sol_gasto_financiero' => $sol_gasto_financiero,
               'sol_otros_gastos' => $sol_otros_gastos,
               'sol_otros_gastos_concepto' => $this->request->getPost('sol_otros_gastos_concepto'),
               'sol_tot_egresos' => $sol_tot_egresos,
               //
               //Patrimonio Inmuebles
               'sol_tipo_inm' => $this->request->getPost('sol_tipo_inm'),
               'sol_dir_inm' => $this->request->getPost('sol_dir_inm'),
               'sol_ciudad_inm' => $this->request->getPost('sol_ciudad_inm'),
               'sol_barrio_inm' => $this->request->getPost('sol_barrio_inm'),
               'sol_valor_inm' => $sol_valor_inm,
               'sol_hipoteca_inm' => $sol_hipoteca_inm,
               'sol_saldo_hipot_inm' => $sol_saldo_hipot_inm,
               'sol_entidad_hipot_inm' => $this->request->getPost('sol_entidad_hipot_inm'),
               //
               //Patrimonio Vehiculos
               'sol_placa_vehiculo' => $this->request->getPost('sol_placa_vehiculo'),
               'sol_tipo_vehiculo' => $this->request->getPost('sol_tipo_vehiculo'),
               'sol_marca_vehiculo' => $this->request->getPost('sol_marca_vehiculo'),
               'sol_linea_vehiculo' => $this->request->getPost('sol_linea_vehiculo'),
               'sol_modelo_vehiculo' => $this->request->getPost('sol_modelo_vehiculo'),
               'sol_valor_vehiculo' => $sol_valor_vehiculo,
               'sol_pignora_vehiculo' => $this->request->getPost('sol_pignora_vehiculo'),
               'sol_ent_pignora_vehiculo' => $this->request->getPost('sol_ent_pignora_vehiculo'),
               'sol_saldo_cred_vehiculo' => $sol_saldo_cred_vehiculo,
               'sol_cuota_cred_vehiculo' => $sol_cuota_cred_vehiculo,
               //
               //Referencia Personal
               'sol_refp_nombre' => $this->request->getPost('sol_refp_nombre'),
               'sol_refp_telefono' => $this->request->getPost('sol_refp_telefono'),
               'sol_refp_parentesco' => $this->request->getPost('sol_refp_parentesco'),
               'sol_refp_ciudad' => $this->request->getPost('sol_refp_ciudad'),
               'sol_refp_direccion' => $this->request->getPost('sol_refp_direccion'),
               //
               //Referencia Familiar
               'sol_reff_nombre' => $this->request->getPost('sol_reff_nombre'),
               'sol_reff_telefono' => $this->request->getPost('sol_reff_telefono'),
               'sol_reff_parentesco' => $this->request->getPost('sol_reff_parentesco'),
               'sol_reff_ciudad' => $this->request->getPost('sol_reff_ciudad'),
               'sol_reff_direccion' => $this->request->getPost('sol_reff_direccion'),
               //
               //Informacion Conyuge
               'sol_cony_tipo_doc' => $this->request->getPost('sol_cony_tipo_doc'),
               'sol_cony_num_doc' => $this->request->getPost('sol_cony_num_doc'),
               'sol_cony_nombres' => $this->request->getPost('sol_cony_nombres'),
               'sol_cony_apellido1' => $this->request->getPost('sol_cony_apellido1'),
               'sol_cony_apellido2' => $this->request->getPost('sol_cony_apellido2'),
               'sol_cony_celular' => $this->request->getPost('sol_cony_celular'),
               'sol_cony_telefono' => $this->request->getPost('sol_cony_telefono'),
               'sol_cony_email' => $this->request->getPost('sol_cony_email'),
               'sol_cony_empresa' => $this->request->getPost('sol_cony_empresa'),
               'sol_cony_dir_empresa' => $this->request->getPost('sol_cony_dir_empresa'),
               'sol_cony_cargo_empresa' => $this->request->getPost('sol_cony_cargo_empresa'),
               //
               //Origen de los Fondos
               'sol_origen_fondos' => $this->request->getPost('sol_origen_fondos'),
               //
               //Datos de log auditoria
               'usuario_id' => session('id')
            ];
            $solcreditoModel->save($datos);
            //
            //Guardar Archivos Adjuntos
            $id = $solcreditoModel->insertID;
            foreach ($archivos_adjuntos as $adjunto){
               $datos = [
                  'id_solcredito' => $id,
                  'archivo_adjunto' => $adjunto,
                  //Datos de log auditoria
                  'usuario_id' => session('id')
               ];
               $anexoModel->save($datos);
            }
            //
            $msg['success'] = 'Registro creado correctamente';
         }
         return json_encode($msg);
      }
   }

   public function new_codeudor()
   //Nuevo Codeudor en la Solicitud de Credito
   {
      if ($this->request->isAJAX()) {
         
         $divipolaModel = new DivipolaModel();
         $solcreditoModel = new SolcreditoModel();
         //
         $data['TipoDoc'] =  $this->aTipoDoc;
         $data['Paises'] =  $this->aPaises;
         $data['EstCivil'] = $this->aEstCivil;
         $data['Vivienda'] = $this->aVivienda;
         $data['Empresas'] = $this->aEmpresas;
         $data['Parentesco'] = $this->aParentesco;
         
         $data['departamentos'] = $divipolaModel->select('cod_dpto,nom_dpto')
            ->groupby('cod_dpto,nom_dpto')
            ->findAll();
         $data['ciudades'] = $divipolaModel->select("cod_mun,CONCAT(nom_mun,' - ',nom_dpto) as nom_ciudad")
            ->orderBy('nom_mun,nom_dpto')->findAll();
         
         $data['solcredito'] = $solcreditoModel->find($this->request->getVar('id'));
         $msg['success'] = view("Solcredito/codeudor_agregar",$data);
         return json_encode($msg);
      }
   }

   public function agregar_codeudor()
   {
      //Grabar datos del Codeudor
      if ($this->request->isAJAX()) {
         
         $error=0;
         $msg['error'] = '';
         $archivos_adjuntos = array();
      
         $codeudorModel = new CodeudorModel();
         $anexoModel = new AnexoModel();
         //Quitar decimales a numeros formateados
         $sol_salario = intval(str_replace(",", "", $this->request->getPost('sol_salario')));
         $sol_honorarios = intval(str_replace(",", "", $this->request->getPost('sol_honorarios')));
         $sol_otros_ingresos = intval(str_replace(",", "", $this->request->getPost('sol_otros_ingresos')));
         $sol_tot_ingresos = intval(str_replace(",", "", $this->request->getPost('sol_tot_ingresos')));
         $sol_gasto_familia = intval(str_replace(",", "", $this->request->getPost('sol_gasto_familia')));
         $sol_gasto_financiero = intval(str_replace(",", "", $this->request->getPost('sol_gasto_financiero')));
         $sol_otros_gastos = intval(str_replace(",", "", $this->request->getPost('sol_otros_gastos')));
         $sol_otros_gastos_concepto = intval(str_replace(",", "", $this->request->getPost('sol_otros_gastos_concepto')));
         $sol_tot_egresos = intval(str_replace(",", "", $this->request->getPost('sol_tot_egresos')));

         $sol_valor_inm = intval(str_replace(",", "", $this->request->getPost('sol_valor_inm')));
         $sol_hipoteca_inm = intval(str_replace(",", "", $this->request->getPost('sol_hipoteca_inm')));
         $sol_saldo_hipot_inm = intval(str_replace(",", "", $this->request->getPost('sol_saldo_hipot_inm')));

         $sol_valor_vehiculo = intval(str_replace(",", "", $this->request->getPost('sol_valor_vehiculo')));
         $sol_saldo_cred_vehiculo = intval(str_replace(",", "", $this->request->getPost('sol_saldo_cred_vehiculo')));
         $sol_cuota_cred_vehiculo = intval(str_replace(",", "", $this->request->getPost('sol_cuota_cred_vehiculo')));

         // Subir archivos adjuntos
         //Validacion de los Archivos
         $validated = $this->validate([
            'archivo_adjunto'=>[
               'uploaded[archivo_adjunto]',
               'mime_in[archivo_adjunto,application/pdf,image/jpg,image/jpeg]',
               'max_size[archivo_adjunto,4096]',
            ],
         ]);   
         if ($validated) {
            if ($adjuntos = $this->request->getFiles()) {
               foreach ($adjuntos['archivo_adjunto'] as $archivo) {
                  if ($archivo->isValid() && ! $archivo->hasMoved()) {
                     $newName = $archivo->getRandomName();
                     $archivo->move(ROOTPATH .'public/uploads/solcredito/',$newName);
                     $file_adjunto = $newName;
                     $archivos_adjuntos[] = $file_adjunto;
                  }
               }
            }
          } else{
            $error=1;
            $msg['error'] = 'Error: Debe adjuntar un archivo adjunto del formato solicitado';
         }

         if ($error == 0){
            $datos = [
               'id_solcredito' => $this->request->getPost('id_solcredito'),      
               //Identificacion del Codeudor 
               'sol_num_doc' => $this->request->getPost('sol_num_doc'),
               'sol_nombre1' => $this->request->getPost('sol_nombre1'),
               'sol_nombre2' => $this->request->getPost('sol_nombre2'),
               'sol_apellido1' => $this->request->getPost('sol_apellido1'),
               'sol_apellido2' => $this->request->getPost('sol_apellido2'),
               'sol_tipo_doc' => $this->request->getPost('sol_tipo_doc'),
                           
               'sol_fecha_exp_doc' => $this->request->getPost('sol_fecha_exp_doc'),
               'sol_pais_exp_doc' => $this->request->getPost('sol_pais_exp_doc'),
               'sol_dpto_exp_doc' => $this->request->getPost('sol_dpto_exp_doc'),
               'sol_ciudad_exp_doc' => $this->request->getPost('sol_ciudad_exp_doc'),
               'sol_fecha_nac' => $this->request->getPost('sol_fecha_nac'),
               'sol_ciudad_nac' => $this->request->getPost('sol_ciudad_nac'),
               //Informacion Complementaria
               'sol_estado_civil' => $this->request->getPost('sol_estado_civil'),
               'sol_num_hijos' => $this->request->getPost('sol_num_hijos'),
               'sol_personas_cargo' => $this->request->getPost('sol_personas_cargo'),
               'sol_ciudad_casa' => $this->request->getPost('sol_ciudad_casa'),
               'sol_dir_casa' => $this->request->getPost('sol_dir_casa'),
               'sol_tel_casa' => $this->request->getPost('sol_tel_casa'),
               'sol_tipo_vivienda' => $this->request->getPost('sol_tipo_vivienda'),
               'sol_estrato' => $this->request->getPost('sol_estrato'),
               'sol_celular' => $this->request->getPost('sol_celular'),
               'sol_email' => $this->request->getPost('sol_email'),
               'sol_entrega_correo' => $this->request->getPost('sol_entrega_correo'),
               //Informacion Laboral
               'sol_empresa_id' => $this->request->getPost('sol_empresa_id'),
               'sol_fecha_ing_trabajo' => $this->request->getPost('sol_fecha_ing_trabajo'),
               'sol_ciudad_trabajo' => $this->request->getPost('sol_ciudad_trabajo'),
               'sol_dependencia' => $this->request->getPost('sol_dependencia'),
               'sol_cargo' => $this->request->getPost('sol_cargo'),
               'sol_profesion' => $this->request->getPost('sol_profesion'),
               'sol_tel_oficina' => $this->request->getPost('sol_tel_oficina'),
               'sol_ext_tel_oficina' => $this->request->getPost('sol_ext_tel_oficina'),
               'sol_email_oficina' => $this->request->getPost('sol_email_oficina'),
               //Informacion Financiera
               'sol_salario' => $sol_salario,
               'sol_honorarios' => $sol_honorarios,
               'sol_otros_ingresos' => $sol_otros_ingresos,
               'sol_otros_ingresos_concepto' => $this->request->getPost('sol_otros_ingresos_concepto'),
               'sol_tot_ingresos' => $sol_tot_ingresos,
               'sol_gasto_familia' => $sol_gasto_familia,
               'sol_gasto_financiero' => $sol_gasto_financiero,
               'sol_otros_gastos' => $sol_otros_gastos,
               'sol_otros_gastos_concepto' => $this->request->getPost('sol_otros_gastos_concepto'),
               'sol_tot_egresos' => $sol_tot_egresos,
               //Patrimonio Inmuebles
               'sol_tipo_inm' => $this->request->getPost('sol_tipo_inm'),
               'sol_dir_inm' => $this->request->getPost('sol_dir_inm'),
               'sol_ciudad_inm' => $this->request->getPost('sol_ciudad_inm'),
               'sol_barrio_inm' => $this->request->getPost('sol_barrio_inm'),
               'sol_valor_inm' => $sol_valor_inm,
               'sol_hipoteca_inm' => $sol_hipoteca_inm,
               'sol_entidad_hipot_inm' => $this->request->getPost('sol_entidad_hipot_inm'),
               'sol_saldo_hipot_inm' => $sol_saldo_hipot_inm,
               
               //Patrimonio Vehiculos
               'sol_placa_vehiculo' => $this->request->getPost('sol_placa_vehiculo'),
               'sol_tipo_vehiculo' => $this->request->getPost('sol_tipo_vehiculo'),
               'sol_marca_vehiculo' => $this->request->getPost('sol_marca_vehiculo'),
               'sol_linea_vehiculo' => $this->request->getPost('sol_linea_vehiculo'),
               'sol_modelo_vehiculo' => $this->request->getPost('sol_modelo_vehiculo'),
               'sol_pignora_vehiculo' => $this->request->getPost('sol_pignora_vehiculo'),
               'sol_valor_vehiculo' => $sol_valor_vehiculo,
               'sol_ent_pignora_vehiculo' => $this->request->getPost('sol_ent_pignora_vehiculo'),
               'sol_saldo_cred_vehiculo' => $sol_saldo_cred_vehiculo,
               'sol_cuota_cred_vehiculo' => $sol_cuota_cred_vehiculo,
               //Referencia Personal
               'sol_refp_nombre' => $this->request->getPost('sol_refp_nombre'),
               'sol_refp_ciudad' => $this->request->getPost('sol_refp_ciudad'),
               'sol_refp_direccion' => $this->request->getPost('sol_refp_direccion'),
               'sol_refp_telefono' => $this->request->getPost('sol_refp_telefono'),
               'sol_refp_parentesco' => $this->request->getPost('sol_refp_parentesco'),
               
               //Referencia Familiar
               'sol_reff_nombre' => $this->request->getPost('sol_reff_nombre'),
               'sol_reff_ciudad' => $this->request->getPost('sol_reff_ciudad'),
               'sol_reff_direccion' => $this->request->getPost('sol_reff_direccion'),
               'sol_reff_telefono' => $this->request->getPost('sol_reff_telefono'),
               'sol_reff_parentesco' => $this->request->getPost('sol_reff_parentesco'),
               
               //Informacion Conyuge
               'sol_cony_tipo_doc' => $this->request->getPost('sol_cony_tipo_doc'),
               'sol_cony_num_doc' => $this->request->getPost('sol_cony_num_doc'),
               'sol_cony_nombres' => $this->request->getPost('sol_cony_nombres'),
               'sol_cony_apellido1' => $this->request->getPost('sol_cony_apellido1'),
               'sol_cony_apellido2' => $this->request->getPost('sol_cony_apellido2'),
               'sol_cony_celular' => $this->request->getPost('sol_cony_celular'),
               'sol_cony_telefono' => $this->request->getPost('sol_cony_telefono'),
               'sol_cony_email' => $this->request->getPost('sol_cony_email'),
               'sol_cony_empresa' => $this->request->getPost('sol_cony_empresa'),
               'sol_cony_dir_empresa' => $this->request->getPost('sol_cony_dir_empresa'),
               'sol_cony_cargo_empresa' => $this->request->getPost('sol_cony_cargo_empresa'),
               //Origen de los Fondos
               'sol_origen_fondos' => $this->request->getPost('sol_origen_fondos'),         
               //Datos de log auditoria
               'usuario_id' => session('id')
            ];
            $codeudorModel->save($datos);
            //
            //Guardar Archivos Adjuntos
            foreach ($archivos_adjuntos as $adjunto){
               $datos = [
                  'id_solcredito' => $this->request->getPost('id_solcredito'),
                  'archivo_adjunto' => $adjunto,
                  //Datos de log auditoria
                  'usuario_id' => session('id')
               ];
               $anexoModel->save($datos);
            }
            //
            $msg['success'] = 'Registro creado correctamente';
         }
         return json_encode($msg);
      }
   }

   public function editar_codeudor()
   //Editar un Codeudor del Credito
   {
      if ($this->request->isAJAX()) {
         $divipolaModel = new DivipolaModel();
         $codeudorModel = new CodeudorModel();
         $solcreditoModel = new SolcreditoModel();
         
         $data['Parentesco'] = $this->aParentesco;
         $data['TipoDoc'] = $this->aTipoDoc;
         $data['EstCivil'] = $this->aEstCivil;
         $data['Paises'] = $this->aPaises;
         $data['Empresas'] = $this->aEmpresas;
         $data['Parentesco'] = $this->aParentesco;
         $data['Vivienda'] = $this->aVivienda;
         $data['departamentos'] = $divipolaModel->select('cod_dpto,nom_dpto')
            ->groupby('cod_dpto,nom_dpto')
            ->findAll();
         $data['ciudades'] = $divipolaModel->select("cod_mun,CONCAT(nom_mun,' - ',nom_dpto) as nom_ciudad")
            ->orderBy('nom_mun,nom_dpto')->findAll();
         $id = $this->request->getPost('id');
         $data['codeudor'] = $codeudorModel->find($id);
         $data['solcredito'] = $solcreditoModel->find($data['codeudor']['id_solcredito']);
         $msg['success'] = view("Solcredito/codeudor_editar",$data);
         return json_encode($msg);
      }
   }

   public function update_codeudor()
   {
      //Grabar datos del Codeudor
      if ($this->request->isAJAX()) {
         
         $error=0;
         $msg['error'] = '';
         $codeudorModel = new CodeudorModel();
         //Quitar decimales a numeros formateados
         $sol_salario = intval(str_replace(",", "", $this->request->getPost('sol_salario')));
         $sol_honorarios = intval(str_replace(",", "", $this->request->getPost('sol_honorarios')));
         $sol_otros_ingresos = intval(str_replace(",", "", $this->request->getPost('sol_otros_ingresos')));
         $sol_tot_ingresos = intval(str_replace(",", "", $this->request->getPost('sol_tot_ingresos')));
         $sol_gasto_familia = intval(str_replace(",", "", $this->request->getPost('sol_gasto_familia')));
         $sol_gasto_financiero = intval(str_replace(",", "", $this->request->getPost('sol_gasto_financiero')));
         $sol_otros_gastos = intval(str_replace(",", "", $this->request->getPost('sol_otros_gastos')));
         $sol_otros_gastos_concepto = intval(str_replace(",", "", $this->request->getPost('sol_otros_gastos_concepto')));
         $sol_tot_egresos = intval(str_replace(",", "", $this->request->getPost('sol_tot_egresos')));

         $sol_valor_inm = intval(str_replace(",", "", $this->request->getPost('sol_valor_inm')));
         $sol_hipoteca_inm = intval(str_replace(",", "", $this->request->getPost('sol_hipoteca_inm')));
         $sol_saldo_hipot_inm = intval(str_replace(",", "", $this->request->getPost('sol_saldo_hipot_inm')));

         $sol_valor_vehiculo = intval(str_replace(",", "", $this->request->getPost('sol_valor_vehiculo')));
         $sol_saldo_cred_vehiculo = intval(str_replace(",", "", $this->request->getPost('sol_saldo_cred_vehiculo')));
         $sol_cuota_cred_vehiculo = intval(str_replace(",", "", $this->request->getPost('sol_cuota_cred_vehiculo')));

         $id = $this->request->getPost('id');

         $datos = [
            //Identificacion del Codeudor 
            'sol_num_doc' => $this->request->getPost('sol_num_doc'),
            'sol_nombre1' => $this->request->getPost('sol_nombre1'),
            'sol_nombre2' => $this->request->getPost('sol_nombre2'),
            'sol_apellido1' => $this->request->getPost('sol_apellido1'),
            'sol_apellido2' => $this->request->getPost('sol_apellido2'),
            'sol_tipo_doc' => $this->request->getPost('sol_tipo_doc'),
                        
            'sol_fecha_exp_doc' => $this->request->getPost('sol_fecha_exp_doc'),
            'sol_pais_exp_doc' => $this->request->getPost('sol_pais_exp_doc'),
            'sol_dpto_exp_doc' => $this->request->getPost('sol_dpto_exp_doc'),
            'sol_ciudad_exp_doc' => $this->request->getPost('sol_ciudad_exp_doc'),
            'sol_fecha_nac' => $this->request->getPost('sol_fecha_nac'),
            'sol_ciudad_nac' => $this->request->getPost('sol_ciudad_nac'),
            //Informacion Complementaria
            'sol_estado_civil' => $this->request->getPost('sol_estado_civil'),
            'sol_num_hijos' => $this->request->getPost('sol_num_hijos'),
            'sol_personas_cargo' => $this->request->getPost('sol_personas_cargo'),
            'sol_ciudad_casa' => $this->request->getPost('sol_ciudad_casa'),
            'sol_dir_casa' => $this->request->getPost('sol_dir_casa'),
            'sol_tel_casa' => $this->request->getPost('sol_tel_casa'),
            'sol_tipo_vivienda' => $this->request->getPost('sol_tipo_vivienda'),
            'sol_estrato' => $this->request->getPost('sol_estrato'),
            'sol_celular' => $this->request->getPost('sol_celular'),
            'sol_email' => $this->request->getPost('sol_email'),
            'sol_entrega_correo' => $this->request->getPost('sol_entrega_correo'),
            //Informacion Laboral
            'sol_empresa_id' => $this->request->getPost('sol_empresa_id'),
            'sol_fecha_ing_trabajo' => $this->request->getPost('sol_fecha_ing_trabajo'),
            'sol_ciudad_trabajo' => $this->request->getPost('sol_ciudad_trabajo'),
            'sol_dependencia' => $this->request->getPost('sol_dependencia'),
            'sol_cargo' => $this->request->getPost('sol_cargo'),
            'sol_profesion' => $this->request->getPost('sol_profesion'),
            'sol_tel_oficina' => $this->request->getPost('sol_tel_oficina'),
            'sol_ext_tel_oficina' => $this->request->getPost('sol_ext_tel_oficina'),
            'sol_email_oficina' => $this->request->getPost('sol_email_oficina'),
            //Informacion Financiera
            'sol_salario' => $sol_salario,
            'sol_honorarios' => $sol_honorarios,
            'sol_otros_ingresos' => $sol_otros_ingresos,
            'sol_otros_ingresos_concepto' => $this->request->getPost('sol_otros_ingresos_concepto'),
            'sol_tot_ingresos' => $sol_tot_ingresos,
            'sol_gasto_familia' => $sol_gasto_familia,
            'sol_gasto_financiero' => $sol_gasto_financiero,
            'sol_otros_gastos' => $sol_otros_gastos,
            'sol_otros_gastos_concepto' => $this->request->getPost('sol_otros_gastos_concepto'),
            'sol_tot_egresos' => $sol_tot_egresos,
            //Patrimonio Inmuebles
            'sol_tipo_inm' => $this->request->getPost('sol_tipo_inm'),
            'sol_dir_inm' => $this->request->getPost('sol_dir_inm'),
            'sol_ciudad_inm' => $this->request->getPost('sol_ciudad_inm'),
            'sol_barrio_inm' => $this->request->getPost('sol_barrio_inm'),
            'sol_valor_inm' => $sol_valor_inm,
            'sol_hipoteca_inm' => $sol_hipoteca_inm,
            'sol_entidad_hipot_inm' => $this->request->getPost('sol_entidad_hipot_inm'),
            'sol_saldo_hipot_inm' => $sol_saldo_hipot_inm,
            
            //Patrimonio Vehiculos
            'sol_placa_vehiculo' => $this->request->getPost('sol_placa_vehiculo'),
            'sol_tipo_vehiculo' => $this->request->getPost('sol_tipo_vehiculo'),
            'sol_marca_vehiculo' => $this->request->getPost('sol_marca_vehiculo'),
            'sol_linea_vehiculo' => $this->request->getPost('sol_linea_vehiculo'),
            'sol_modelo_vehiculo' => $this->request->getPost('sol_modelo_vehiculo'),
            'sol_pignora_vehiculo' => $this->request->getPost('sol_pignora_vehiculo'),
            'sol_valor_vehiculo' => $sol_valor_vehiculo,
            'sol_ent_pignora_vehiculo' => $this->request->getPost('sol_ent_pignora_vehiculo'),
            'sol_saldo_cred_vehiculo' => $sol_saldo_cred_vehiculo,
            'sol_cuota_cred_vehiculo' => $sol_cuota_cred_vehiculo,
            //Referencia Personal
            'sol_refp_nombre' => $this->request->getPost('sol_refp_nombre'),
            'sol_refp_ciudad' => $this->request->getPost('sol_refp_ciudad'),
            'sol_refp_direccion' => $this->request->getPost('sol_refp_direccion'),
            'sol_refp_telefono' => $this->request->getPost('sol_refp_telefono'),
            'sol_refp_parentesco' => $this->request->getPost('sol_refp_parentesco'),
            
            //Referencia Familiar
            'sol_reff_nombre' => $this->request->getPost('sol_reff_nombre'),
            'sol_reff_ciudad' => $this->request->getPost('sol_reff_ciudad'),
            'sol_reff_direccion' => $this->request->getPost('sol_reff_direccion'),
            'sol_reff_telefono' => $this->request->getPost('sol_reff_telefono'),
            'sol_reff_parentesco' => $this->request->getPost('sol_reff_parentesco'),
            
            //Informacion Conyuge
            'sol_cony_tipo_doc' => $this->request->getPost('sol_cony_tipo_doc'),
            'sol_cony_num_doc' => $this->request->getPost('sol_cony_num_doc'),
            'sol_cony_nombres' => $this->request->getPost('sol_cony_nombres'),
            'sol_cony_apellido1' => $this->request->getPost('sol_cony_apellido1'),
            'sol_cony_apellido2' => $this->request->getPost('sol_cony_apellido2'),
            'sol_cony_celular' => $this->request->getPost('sol_cony_celular'),
            'sol_cony_telefono' => $this->request->getPost('sol_cony_telefono'),
            'sol_cony_email' => $this->request->getPost('sol_cony_email'),
            'sol_cony_empresa' => $this->request->getPost('sol_cony_empresa'),
            'sol_cony_dir_empresa' => $this->request->getPost('sol_cony_dir_empresa'),
            'sol_cony_cargo_empresa' => $this->request->getPost('sol_cony_cargo_empresa'),
            //Origen de los Fondos
            'sol_origen_fondos' => $this->request->getPost('sol_origen_fondos'),
            //Datos de log auditoria
            'usuario_id' => session('id')
         ];
         $codeudorModel->update($id,$datos);
         $msg['success'] = 'Registro actualizado correctamente';
         
         return json_encode($msg);
      }
   }

   public function complementaria() {
      // Actualizar en BD los datos personales del Asociado
      if ($this->request->isAjax()) {
         $solcreditoModel = new SolcreditoModel();
         $id = $this->request->getVar('id_solcredito');
         $datos = [
            //Datos de identificacion del solicitante
            //Informacion Complementaria
            'sol_dir_casa' => $this->request->getPost('sol_dir_casa'),
            'sol_ciudad_casa' => $this->request->getPost('sol_ciudad_casa'),
            'sol_estado_civil' => $this->request->getPost('sol_estado_civil'),
            'sol_num_hijos' => $this->request->getPost('sol_num_hijos'),
            'sol_personas_cargo' => $this->request->getPost('sol_personas_cargo'),
            'sol_tel_casa' => $this->request->getPost('sol_tel_casa'),
            'sol_tipo_vivienda' => $this->request->getPost('sol_tipo_vivienda'),
            'sol_estrato' => $this->request->getPost('sol_estrato'),
            'sol_celular' => $this->request->getPost('sol_celular'),
            'sol_email' => $this->request->getPost('sol_email'),
            'sol_entrega_correo' => $this->request->getPost('sol_entrega_correo'),
            
            //Datos de log auditoria
            'usuario_id' => session('id'),
         ];
         $solcreditoModel->update($id,$datos);
         $msg['success'] = 'Datos actualizados correctamente';
      }
      return json_encode($msg);
   }

   public function laboral() {
      // Actualizar en BD los datos personales del Asociado
      if ($this->request->isAjax()) {
         $solcreditoModel = new SolcreditoModel();
         $id = $this->request->getVar('id_solcredito');
         $datos = [
            //Datos de identificacion del solicitante
            //Informacion Laboral
            'sol_empresa_id' => $this->request->getPost('sol_empresa_id'),
            'sol_fecha_ing_trabajo' => $this->request->getPost('sol_fecha_ing_trabajo'),
            'sol_ciudad_trabajo' => $this->request->getPost('sol_ciudad_trabajo'),
            'sol_dependencia' => $this->request->getPost('sol_dependencia'),
            'sol_profesion' => $this->request->getPost('sol_profesion'),
            'sol_cargo' => $this->request->getPost('sol_cargo'),
            'sol_tel_oficina' => $this->request->getPost('sol_tel_oficina'),
            'sol_ext_tel_oficina' => $this->request->getPost('sol_ext_tel_oficina'),
            'sol_email_oficina' => $this->request->getPost('sol_email_oficina'),
            
            //Datos de log auditoria
            'usuario_id' => session('id'),
         ];
         $solcreditoModel->update($id,$datos);
         $msg['success'] = 'Datos actualizados correctamente';
      }
      return json_encode($msg);
   }

   public function financiera() {
      // Actualizar en BD los datos personales del Asociado
      if ($this->request->isAjax()) {
         $solcreditoModel = new SolcreditoModel();
         $id = $this->request->getVar('id_solcredito');

         $sol_salario = intval(str_replace(",", "", $this->request->getPost('sol_salario')));
         $sol_honorarios = intval(str_replace(",", "", $this->request->getPost('sol_honorarios')));
         $sol_otros_ingresos = intval(str_replace(",", "", $this->request->getPost('sol_otros_ingresos')));
         $sol_tot_ingresos = intval(str_replace(",", "", $this->request->getPost('sol_tot_ingresos')));
         $sol_gasto_familia = intval(str_replace(",", "", $this->request->getPost('sol_gasto_familia')));
         $sol_gasto_financiero = intval(str_replace(",", "", $this->request->getPost('sol_gasto_financiero')));
         $sol_otros_gastos = intval(str_replace(",", "", $this->request->getPost('sol_otros_gastos')));
         $sol_tot_egresos = intval(str_replace(",", "", $this->request->getPost('sol_tot_egresos')));

         $datos = [
            //Informacion Financiera
            'sol_salario' => $sol_salario,
            'sol_honorarios' => $sol_honorarios,
            'sol_otros_ingresos' => $sol_otros_ingresos,
            'sol_otros_ingresos_concepto' => $this->request->getPost('sol_otros_ingresos_concepto'),
            'sol_tot_ingresos' => $sol_tot_ingresos,
            'sol_gasto_familia' => $sol_gasto_familia,
            'sol_gasto_financiero' => $sol_gasto_financiero,
            'sol_otros_gastos' => $sol_otros_gastos,
            'sol_otros_gastos_concepto' => $this->request->getPost('sol_otros_gastos_concepto'),
            'sol_tot_egresos' => $sol_tot_egresos,
            
            //Datos de log auditoria
            'usuario_id' => session('id'),
         ];
         $solcreditoModel->update($id,$datos);
         $msg['success'] = 'Datos actualizados correctamente';
      }
      return json_encode($msg);
   }

   public function inmuebles() {
      // Actualizar en BD los datos personales del Asociado
      if ($this->request->isAjax()) {
         $solcreditoModel = new SolcreditoModel();
         $id = $this->request->getVar('id_solcredito');

         $sol_valor_inm = intval(str_replace(",", "", $this->request->getPost('sol_valor_inm')));
         $sol_hipoteca_inm = intval(str_replace(",", "", $this->request->getPost('sol_hipoteca_inm')));
         $sol_saldo_hipot_inm = intval(str_replace(",", "", $this->request->getPost('sol_saldo_hipot_inm')));

         $datos = [
            //Patrimonio Inmuebles
            'sol_tipo_inm' => $this->request->getPost('sol_tipo_inm'),
            'sol_dir_inm' => $this->request->getPost('sol_dir_inm'),
            'sol_ciudad_inm' => $this->request->getPost('sol_ciudad_inm'),
            'sol_barrio_inm' => $this->request->getPost('sol_barrio_inm'),
            'sol_valor_inm' => $sol_valor_inm,
            'sol_hipoteca_inm' => $sol_hipoteca_inm,
            'sol_saldo_hipot_inm' => $sol_saldo_hipot_inm,
            'sol_entidad_hipot_inm' => $this->request->getPost('sol_entidad_hipot_inm'),
            
            //Datos de log auditoria
            'usuario_id' => session('id'),
         ];
         $solcreditoModel->update($id,$datos);
         $msg['success'] = 'Datos actualizados correctamente';
      }
      return json_encode($msg);
   }

   public function vehiculos() {
      // Actualizar en BD los datos personales del Asociado
      if ($this->request->isAjax()) {
         $solcreditoModel = new SolcreditoModel();
         $id = $this->request->getVar('id_solcredito');

         $sol_valor_vehiculo = intval(str_replace(",", "", $this->request->getPost('sol_valor_vehiculo')));
         $sol_saldo_cred_vehiculo = intval(str_replace(",", "", $this->request->getPost('sol_saldo_cred_vehiculo')));
         $sol_cuota_cred_vehiculo = intval(str_replace(",", "", $this->request->getPost('sol_cuota_cred_vehiculo')));
         
         $datos = [
            //Patrimonio Vehiculos
            'sol_placa_vehiculo' => $this->request->getPost('sol_placa_vehiculo'),
            'sol_tipo_vehiculo' => $this->request->getPost('sol_tipo_vehiculo'),
            'sol_marca_vehiculo' => $this->request->getPost('sol_marca_vehiculo'),
            'sol_linea_vehiculo' => $this->request->getPost('sol_linea_vehiculo'),
            'sol_modelo_vehiculo' => $this->request->getPost('sol_modelo_vehiculo'),
            'sol_valor_vehiculo' => $sol_valor_vehiculo,
            'sol_pignora_vehiculo' => $this->request->getPost('sol_pignora_vehiculo'),
            'sol_ent_pignora_vehiculo' => $this->request->getPost('sol_ent_pignora_vehiculo'),
            'sol_saldo_cred_vehiculo' => $sol_saldo_cred_vehiculo,
            'sol_cuota_cred_vehiculo' => $sol_cuota_cred_vehiculo,
            
            //Datos de log auditoria
            'usuario_id' => session('id'),
         ];
         $solcreditoModel->update($id,$datos);
         $msg['success'] = 'Datos actualizados correctamente';
      }
      return json_encode($msg);
   }

   public function referencias() {
      // Actualizar en BD los datos personales del Asociado
      if ($this->request->isAjax()) {
         $solcreditoModel = new SolcreditoModel();
         $id = $this->request->getVar('id_solcredito');
         $datos = [
            //Referencia Personal
            'sol_refp_nombre' => $this->request->getPost('sol_refp_nombre'),
            'sol_refp_telefono' => $this->request->getPost('sol_refp_telefono'),
            'sol_refp_parentesco' => $this->request->getPost('sol_refp_parentesco'),
            'sol_refp_ciudad' => $this->request->getPost('sol_refp_ciudad'),
            'sol_refp_direccion' => $this->request->getPost('sol_refp_direccion'),
            //Referencia Familiar
            'sol_reff_nombre' => $this->request->getPost('sol_reff_nombre'),
            'sol_reff_telefono' => $this->request->getPost('sol_reff_telefono'),
            'sol_reff_parentesco' => $this->request->getPost('sol_reff_parentesco'),
            'sol_reff_ciudad' => $this->request->getPost('sol_reff_ciudad'),
            'sol_reff_direccion' => $this->request->getPost('sol_reff_direccion'),
            
            //Datos de log auditoria
            'usuario_id' => session('id'),
         ];
         $solcreditoModel->update($id,$datos);
         $msg['success'] = 'Datos actualizados correctamente';
      }
      return json_encode($msg);
   }

   public function conyuge() {
      // Actualizar en BD los datos personales del Asociado
      if ($this->request->isAjax()) {
         $solcreditoModel = new SolcreditoModel();
         $id = $this->request->getVar('id_solcredito');
         $datos = [
               //Informacion Conyuge
            'sol_cony_tipo_doc' => $this->request->getPost('sol_cony_tipo_doc'),
            'sol_cony_num_doc' => $this->request->getPost('sol_cony_num_doc'),
            'sol_cony_nombres' => $this->request->getPost('sol_cony_nombres'),
            'sol_cony_apellido1' => $this->request->getPost('sol_cony_apellido1'),
            'sol_cony_apellido2' => $this->request->getPost('sol_cony_apellido2'),
            'sol_cony_celular' => $this->request->getPost('sol_cony_celular'),
            'sol_cony_telefono' => $this->request->getPost('sol_cony_telefono'),
            'sol_cony_email' => $this->request->getPost('sol_cony_email'),
            'sol_cony_empresa' => $this->request->getPost('sol_cony_empresa'),
            'sol_cony_dir_empresa' => $this->request->getPost('sol_cony_dir_empresa'),
            'sol_cony_cargo_empresa' => $this->request->getPost('sol_cony_cargo_empresa'),
         
            //Datos de log auditoria
            'usuario_id' => session('id'),
         ];
         $solcreditoModel->update($id,$datos);
         $msg['success'] = 'Datos actualizados correctamente';
      }
      return json_encode($msg);
   }

   public function borrar()
	{
		if ($this->request->isAJAX()) {
			$data['id'] = $this->request->getVar('id');
			$msg['success'] = view("Solcredito/solcredito_borrar", $data);
			return json_encode($msg);
		}
	}

   public function delete() {
      //Eliminar Solicitud de Credito (aún no ha sido presentada)
      if ($this->request->isAjax()) {
         $solcreditoModel = new SolcreditoModel();
         $id = $this->request->getVar('id');
         $solcreditoModel->delete($id);
         $msg['success'] = "Solicitud de Crédito #{$id} eliminada";
         return json_encode($msg);
      }
   }

   public function update()
   //Actualizar datos de Solicitud de Credito y Marcarla comp Presentada cuando es con garantia CODEUDORES
   {
      if ($this->request->isAjax()) {
         //
         $idSolcredito = $this->request->getPost('id');
         $solcreditoModel = new SolcreditoModel();
         $codeudorModel = new CodeudorModel();
         //
         $Presentar = true;
         //Quitar decimales a numeros formateados
         $sol_valor_credito = intval(str_replace(",", "", $this->request->getPost('sol_valor_credito')));
         //
         //1. Actualizar datos de la Solicitud
         //
         $datos = [
            //Datos especificos de la solicitud
            'sol_tipo_garantia' => $this->request->getPost('sol_tipo_garantia'),
            'sol_id_linea_credito' => $this->request->getPost('sol_id_linea_credito'),
            'sol_valor_credito' => $sol_valor_credito,
            'sol_plazo_credito' => $this->request->getPost('sol_plazo_credito'),
            'sol_tasa_credito' => $this->request->getPost('sol_tasa_credito'),
            'sol_creditos_recoge' => $this->request->getPost('sol_creditos_recoge'),

            'sol_fecha_exp_doc' => $this->request->getPost('sol_fecha_exp_doc'),
            'sol_pais_exp_doc' => $this->request->getPost('sol_pais_exp_doc'),
            'sol_dpto_exp_doc' => $this->request->getPost('sol_dpto_exp_doc'),
            'sol_ciudad_exp_doc' => $this->request->getPost('sol_ciudad_exp_doc'),
            'sol_fecha_nac' => $this->request->getPost('sol_fecha_nac'),
            'sol_ciudad_nac' => $this->request->getPost('sol_ciudad_nac'),
            //Datos de log auditoria
            'usuario_id' => session('id')
         ];
         $solcreditoModel->update($idSolcredito,$datos);
         //
         //2. Verificar por Tipo de Garantia. Si es por Codeudores debe tener por lo menos uno 
         //
         $solcredito = $solcreditoModel->find($idSolcredito);
         if ($solcredito['sol_tipo_garantia'] == 'C'){
            //Codeudores
            $codeudores = $codeudorModel->where('id_solcredito',$idSolcredito)->findAll();
            if ($codeudores){
               $Presentar = true;
            }else{
               $Presentar = false;
               $msg['error'] = 'No se han agregado Codeudores a la Solicitud';
            }
         }
         if ($Presentar){
            $datos = [
               //Datos para actualización
               'sol_fecha_solicitud' => date('Y-m-d'),
               'sol_estado' => 'P',
               //Datos de log auditoria
               'usuario_id' => session('id'),
            ];
            $solcreditoModel->update($idSolcredito,$datos);
            $msg['success'] = 'La Solicitud de Crédito fue presentada';
         }
         return json_encode($msg);
      }
   }

public function imprimir($id)
{
    $data['Parentesco'] = $this->aParentesco;
    $data['TipoDoc']    = $this->aTipoDoc;
    $data['EstCivil']   = $this->aEstCivil;
    $data['Paises']     = $this->aPaises;
    $data['Empresas']   = $this->aEmpresas;
    $data['aGarantia']  = $this->aGarantia;
    $data['aVivienda']  = $this->aVivienda;

    // Modelos
    $afiliacionModel   = new AfiliacionModel();
    $divipolaModel     = new DivipolaModel();
    $solcreditoModel   = new SolcreditoModel();
    $lineacreditoModel = new LineacreditoModel();
    $codeudorModel     = new CodeudorModel();

    $data['solcredito'] = $solcreditoModel->find($id);

    if (!$data['solcredito']) {
        throw PageNotFoundException::forPageNotFound('Solicitud no encontrada');
    }

    if (($data['solcredito']['sol_tipo_garantia'] ?? null) === 'C') {
        $data['codeudores'] = $codeudorModel->where('id_solcredito', $id)->findAll();
    } else {
        $data['codeudores'] = [];
    }

    $data['lineacredito'] = null;
    if (!empty($data['solcredito']['sol_id_linea_credito'])) {
        $data['lineacredito'] = $lineacreditoModel->find($data['solcredito']['sol_id_linea_credito']);
    }

    $data['departamentos'] = $divipolaModel->select('cod_dpto, nom_dpto')
        ->groupBy('cod_dpto, nom_dpto')
        ->findAll();

    $data['ciudades'] = $divipolaModel->select("cod_mun, CONCAT(nom_mun,' - ',nom_dpto) as nom_ciudad")
        ->orderBy('nom_mun, nom_dpto')
        ->findAll();

    $html = view('Solcredito/solcredito_pdf', $data);

    // Limpiar cualquier salida previa
    if (ob_get_length()) {
        ob_end_clean();
    }

    // Asegurar carpeta temporal escribible para mPDF
    $tempDir = WRITEPATH . 'mpdf';
    if (!is_dir($tempDir)) {
        mkdir($tempDir, 0775, true);
    }

    try {
        $mpdf = new Mpdf([
            'mode'          => 'utf-8',
            'format'        => 'Letter',
            'orientation'   => 'P',
            'margin_left'   => 10,
            'margin_right'  => 10,
            'margin_top'    => 15,
            'margin_bottom' => 12,
            'margin_header' => 5,
            'margin_footer' => 5,
            'default_font'  => 'verdana',
            'tempDir'       => $tempDir,
        ]);

        $mpdf->SetTitle('Solicitud de Crédito');
        $mpdf->SetAuthor('Corporativo-S');
        $mpdf->SetDisplayMode('fullpage');
        $mpdf->shrink_tables_to_fit = 1;

        // Si luego quieres pie de página con numeración, descomenta:
        // $mpdf->SetHTMLFooter('<div style="text-align:center; font-size:8pt;">Página {PAGENO} de {nbpg}</div>');

        $mpdf->WriteHTML($html);

        $pdfContent = $mpdf->Output('', 'S');

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="solcredito_' . $id . '.pdf"')
            ->setBody($pdfContent);

    } catch (\Mpdf\MpdfException $e) {
        log_message('error', 'Error generando PDF con mPDF: ' . $e->getMessage());
        throw new \RuntimeException('No fue posible generar el PDF.');
    }
}


/*
   public function imprimir($id)
   {
      //Generar PDF con datos de Solicitud de Crédito
      $data['Parentesco'] =  $this->aParentesco;
      $data['TipoDoc'] =  $this->aTipoDoc;
      $data['EstCivil'] =  $this->aEstCivil;
      $data['Paises'] =  $this->aPaises;
      $data['Empresas'] =  $this->aEmpresas;
      $data['aGarantia'] =  $this->aGarantia;
      $data['aVivienda'] =  $this->aVivienda;

      $afiliacionModel = new AfiliacionModel();
      $divipolaModel = new DivipolaModel();
      $solcreditoModel = new SolcreditoModel();
      $lineacreditoModel = new LineacreditoModel();
      $codeudorModel = new CodeudorModel();
      
      $data['solcredito'] = $solcreditoModel->find($id);
      if ($data['solcredito']['sol_tipo_garantia'] == 'C'){
         $data['codeudores'] = $codeudorModel->where("id_solcredito",$id)->findAll();
      } 

      $data['lineacredito'] = $lineacreditoModel->find($data['solcredito']['sol_id_linea_credito']);
      $data['departamentos'] = $divipolaModel->select('cod_dpto,nom_dpto')
         ->groupby('cod_dpto,nom_dpto')
         ->findAll();
      $data['ciudades'] = $divipolaModel->select("cod_mun,CONCAT(nom_mun,' - ',nom_dpto) as nom_ciudad")
         ->orderBy('nom_mun,nom_dpto')->findAll();

      $html = view("Solcredito/solcredito_pdf", $data);
      $options = new Options();
      $options->set('isRemoteEnabled', TRUE);
      $dompdf = new Dompdf($options);
      $dompdf->loadHTML($html);
      $dompdf->setPaper('Letter', 'portrait');
      $dompdf->render();
      $dompdf->stream("solcredito.pdf", array("Attachment"=>1));
   }
*/
   public function consciudad()
	{
		//Obtener las ciudades de un departamento
      $idDpto = $this->request->getVar('idDpto');
		$divipolaModel = new DivipolaModel();
		$ciudades = $divipolaModel->where('cod_dpto', $idDpto)->findAll();

		$txt = "<option value='0'>Seleccione...</option>";
		foreach ($ciudades as $ciudad){
			$txt .= "<option value='" . $ciudad['cod_mun'] . "'>" . $ciudad['nom_mun'] . "</option>";
      }
		$msg['success'] = $txt;
		return json_encode($msg);
	}

   public function verlincredito()
   {
      //Obtener las ciudades de un departamento
      $lineacreditoModel = new LineacreditoModel();
      $idLinea = $this->request->getVar('idLinea');

      $linea = $lineacreditoModel->find($idLinea);
      if ($linea){
         $data['max_valor'] = $linea['lin_max_valor'];
         $data['max_plazo'] = $linea['lin_max_plazo'];
         $data['tasa_int'] = $linea['lin_tasa_int'];
      }
      return json_encode($data);
   }

   public function aprobar()
   {
      if ($this->request->isAJAX()) {
         $data['id'] = $this->request->getVar('id');
         $msg['success'] = view("Solcredito/solcredito_aprobar", $data);
         return json_encode($msg);
      }
   }

   public function aprobar_solicitud()
   {
      if ($this->request->isAjax()) {
         $id = $this->request->getPost('id');
         $sol_num_dev = 0;
         //Quitar decimales a numeros formateados
         $sol_valor_aprobado = intval(str_replace(",", "", $this->request->getPost('sol_valor_aprobado')));
         //
         $solcreditoModel = new SolcreditoModel();
         $afiliacionModel = new AfiliacionModel();
         
         $solcredito = $solcreditoModel->find($id);
         if ($solcredito){
            $array = array(
               'af_num_doc' => $solcredito['sol_num_doc'],
               'af_estado_solicitud' => 'A'
            );
            
            $afiliacion = $afiliacionModel->where($array)->first();
            if ($afiliacion){
               //Obtener el email del asociado
               $email = strtolower($afiliacion['af_email_oficina']);
               //Actualizar datos de la Solicitud
               //Si la Solicitud es devuelta, actualizar el número de devolución
               if ($this->request->getPost('sol_estado') == 'D'){
                  $sol_num_dev = $solcredito['sol_num_dev'] + 1;
               }
               $datos = [
                  'sol_fecha_revision' => date("Y-m-d H:i:s"),
                  'sol_valor_aprobado' => $sol_valor_aprobado,
                  'sol_observacion' => $this->request->getPost('sol_observacion'),
                  'sol_estado' => $this->request->getPost('sol_estado'),
                  'sol_num_dev' => $sol_num_dev,
                  'usuario_id' => session('id')
               ];

               $solcreditoModel->update($id, $datos);
               
               //Enviar mail informando del resultado de la revisión de la solicitud
               // Email Personal del Afiliado
               $to      = $email;
               //Asunto
               $subject = 'Solicitudes de Crédito de Asociados'; // Give the email a subject 
               //Cuerpo del Mensaje
               $message = "<h4>¡Su Solicitud de Crédito Número " . $id . " ha sido ";
               if ($this->request->getPost('sol_estado') == 'A'){
                  $message .= "APROBADA";
               }elseif ($this->request->getPost('sol_estado') == 'N'){
                  $message .= "NEGADA";
               }elseif ($this->request->getPost('sol_estado') == 'D'){
                  $message .= "DEVUELTA";                  
               }
               $message .= "!</h4><p>";
               $message .= (($this->request->getPost('sol_estado') == 'A')? 'Valor Aprobado: $ ' . number_format($sol_valor_aprobado,0) : '') . "</p>";
               $message .= "<p>Observaciones sobre la revisión: <b>" . $this->request->getPost('sol_observacion') . "</b></p>";

               $headers = 'From:gerencia@corporativo-s.com' . "\r\n"; // Set from headers
               //Envío del mensaje
               $email = \Config\Services::email();
               //Destinatario
               $email->setTo($to);
               //Remitente
               $email->setFrom('gerencia@corporativo-s.com', 'Gerencia CORPORATIVO-S');
               //Con Copia a:
               $email->setCC('gerentecorporativos@scare.org.co');
               //Asunto
               $email->setSubject($subject);
               //Cuerpo del mensaje
               $email->setMessage($message);
               //Enviar mensaje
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


   public function verCodeudor()
   {
      //Verificar que un Nuevo Codeudor No sea el mismo solicitante o que ya haya sido Agregado a la solicitud
      $codeudorModel = new CodeudorModel();
      $solcreditoModel = new SolcreditoModel();
      $idCodeudor = $this->request->getVar('idCodeudor');
      $idSolcredito = $this->request->getVar('idSolcredito');
      //1. Verificar que no sea el Solicitante
      $solcredito = $solcreditoModel->find($idSolcredito);
      $Error = 0;
      if ($solcredito){
         if ($solcredito['sol_num_doc'] == $idCodeudor) {
            $Error = 1;
            $msg['error'] = 'El Codeudor no puede ser el mismo Solicitante';      
         }
      }
      if ($Error == 0){
         //2. Verificar que no exista el Codeudor en la Solicitud
         $codeudor = $codeudorModel->where('id_solcredito',$idSolcredito)->where('sol_num_doc',$idCodeudor)->findAll();
         if ($codeudor){
            $Error = 1;
            $msg['error'] = 'El Codeudor ya existe en la Solicitud';        
         }
      }
      return json_encode($msg);
   }

   public function verAnexo()
   //Ver un anexo de la solicitud de Credito
   {
      if ($this->request->isAJAX()) {
         $anexoModel = new anexoModel();
         $id = $this->request->getVar('id');
         //
         $anexo = $anexoModel->find($id);
         $msg['success'] = base_url('/uploads/solcredito/' . $anexo['archivo_adjunto']);
         return json_encode($msg);
      }
   }

   public function delAnexo(){
      //Eliminar un anexo de la Solicitud de Crédito
      $anexoModel = new AnexoModel();
      $id = $this->request->getVar('id');
      $anexo = $anexoModel->find($id);
      $nom_archivo = $anexo['archivo_adjunto'];
      //Borrar registro de anexo
      $anexoModel->delete($id);
      //Borrar el archivo del directorio
      if (unlink(ROOTPATH .'public/uploads/solcredito/' . $nom_archivo)){
         $msg['success'] = "Registro borrado correctamente";
      } else{
         $msg['error'] = "No se pudo eliminar el archivo del directorio de anexos";
      }
      return json_encode($msg);
   }

   public function addAnexo(){
      //Agregar archivos Adjuntos durante la edición de la Solicitud
      $anexoModel = new AnexoModel();
      $archivos_adjuntos = array();
      $id_solcredito = $this->request->getVar('id_solcredito');
      $error=0;

      //Validacion del Archivo
      $validated = $this->validate([
         'archivo_adjunto'=>[
            'uploaded[archivo_adjunto]',
            'mime_in[archivo_adjunto,application/pdf,image/jpg,image/jpeg,image/png]',
            'max_size[archivo_adjunto,4096]',
         ],
      ]);   
      if ($validated) {
         if ($adjuntos = $this->request->getFiles()) {
            foreach ($adjuntos['archivo_adjunto'] as $archivo) {
               if ($archivo->isValid() && ! $archivo->hasMoved()) {
                  $newName = $archivo->getRandomName();
                  $archivo->move(ROOTPATH .'public/uploads/solcredito/',$newName);
                  $file_adjunto = $newName;
                  $archivos_adjuntos[] = $file_adjunto;
               }
            }
         }
      } else{
         $error=1;
         $msg['error'] = 'Error: Debe adjuntar un archivo adjunto del formato solicitado';
      }
      if ($error == 0){
         //Guardar Archivos Adjuntos
         foreach ($archivos_adjuntos as $adjunto){
            $datos = [
               'id_solcredito' => $id_solcredito,
               'archivo_adjunto' => $adjunto,
               //Datos de log auditoria
               'usuario_id' => session('id')
            ];
            $anexoModel->save($datos);
         }
         //
         $msg['success'] = 'Registro creado correctamente';
      }
      return json_encode($msg);
   }

//Agregado: 16-11-2023 Nuevos estados de la Solicitud
   //Actualizar Estado y Fecha de Firma Electrónica
   public function firmar()
   {
      if ($this->request->isAJAX()) {
         $data['id'] = $this->request->getVar('id');
         $msg['success'] = view("Solcredito/solcredito_firmar", $data);
         return json_encode($msg);
      }
   }

   public function firmar_solicitud()
   {
      if ($this->request->isAjax()) {
         $id = $this->request->getPost('id');
         $solcreditoModel = new SolcreditoModel();
         //Actualizar datos de la Solicitud
         $datos = [
            'sol_estado' => 'F',
            'sol_fec_firmada' => date('Y-m-d'),
            'usuario_id' => session('id')
         ];
         $solcreditoModel->update($id, $datos);
         $msg['success'] = "Estado de la solicitud Actualizado!";
         return json_encode($msg);
      }
   }

   //Actualizar estado a DESEMBOLSADA
   public function desembolsar()
   {
      if ($this->request->isAJAX()) {
         $data['id'] = $this->request->getVar('id');
         $msg['success'] = view("Solcredito/solcredito_desembolsar", $data);
         return json_encode($msg);
      }
   }

   public function desembolsar_solicitud()
   {
      if ($this->request->isAjax()) {
         $id = $this->request->getPost('id');
         $solcreditoModel = new SolcreditoModel();
         //Actualizar datos de la Solicitud
         $datos = [
            'sol_estado' => 'G',
            'sol_fec_desembolsada' => date('Y-m-d'),
            'usuario_id' => session('id')
         ];
         $solcreditoModel->update($id, $datos);
         $msg['success'] = "Estado de la solicitud Actualizado!";
         return json_encode($msg);
      }
   }

   //Actualizar estado a CONTABILIZADA
   public function contabilizar()
   {
      if ($this->request->isAJAX()) {
         $data['id'] = $this->request->getVar('id');
         $msg['success'] = view("Solcredito/solcredito_contabilizar", $data);
         return json_encode($msg);
      }
   }

   public function contabilizar_solicitud()
   {
      if ($this->request->isAjax()) {
         $id = $this->request->getPost('id');
         $solcreditoModel = new SolcreditoModel();
         //Actualizar datos de la Solicitud
         $datos = [
            'sol_estado' => 'C',
            'sol_fec_contabilizada' => date('Y-m-d'),
            'usuario_id' => session('id')
         ];
         $solcreditoModel->update($id, $datos);
         $msg['success'] = "Estado de la solicitud Actualizado!";
         return json_encode($msg);
      }
   }
}
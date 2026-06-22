<?php
namespace App\Controllers;

use App\Models\AfiliacionModel;
use App\Models\SolcreditoModel;
use App\Models\VsolicitudModel;
class Home extends BaseController
{
	public function index()
	{
        //Calcular indicadores principales para mostrar en Dashboard
        //var_dump(phpinfo());
        $data['vista'] = 'home';
	    $afiliacionModel = new AfiliacionModel();
        $solcreditoModel = new SolcreditoModel();
        $solicitudModel = new VsolicitudModel();
		
        //1. Afiliados Activos
        $Where="af_estado_solicitud = 'A'";
        $afTotal=count($afiliacionModel->where($Where)->findAll());
      
        //2. Solicitudes de Afiliación Pendientes de aprobación
        $Where = "( ((af_estado_solicitud = 'P') AND (af_fecha_aprobacion IS null)) OR ((af_estado_solicitud = 'R') AND af_fecha_reingreso_aut <= NOW()))";
      
        //3. Solicitudes de Afiliación Pendientes de aprobación Reintegro Automatico
        $afPorAprobar=count($afiliacionModel->where($Where)->findAll());
		
        //4. Afiliaciones pendientes Por confirmar por el usuario
        $Where = "af_estado_solicitud = 'P' AND (af_fecha_aprobacion IS NOT null) AND (af_fecha_confirmacion IS null)";
        $afPorConfirmar=count($afiliacionModel->where($Where)->findAll());
      
        //5. Solicitudes de Retiro por Aprobar
        $Where = "af_estado_solicitud = 'A' AND (af_fecha_retiro IS NOT null) AND (af_fecha_aprobacion_retiro IS null)";
        $afPorRetirar=count($afiliacionModel->where($Where)->findAll());

        //6. Retirados
        $Where = "af_estado_solicitud = 'R' AND (af_fecha_retiro IS NOT null) AND (af_fecha_aprobacion_retiro IS NOT null)";
        $afRetirados=count($afiliacionModel->where($Where)->findAll());

        $data['afiliaciones'] = (isset($afTotal)) ? $afTotal : 0;  
        $data['por_aprobar'] = (isset($afPorAprobar)) ? $afPorAprobar : 0;
        $data['por_confirmar'] = (isset($afPorConfirmar)) ? $afPorConfirmar : 0;
		$data['por_retirar'] = (isset($afPorRetirar)) ? $afPorRetirar : 0;
		$data['retirados'] = (isset($afRetirados)) ? $afRetirados : 0;

        //7. Solicitudes de Crédito
        //7.1 Solicitudes de Crédito Por Aprobar
        $Where="sol_estado = 'P'";
        $SolicTotal=count($solcreditoModel->where($Where)->findAll());
        $data['solcredito_presentada'] = (isset($SolicTotal)) ? $SolicTotal : 0;

        //7.2 Solicitudes de Crédito Aprobadas
        $Where="sol_estado = 'A'";
        $SolicTotal=count($solcreditoModel->where($Where)->findAll());
        $data['solcredito_aprobada'] = (isset($SolicTotal)) ? $SolicTotal : 0;

        //8. Solicitudes de Auxilios y Convenios
        //8.1 Solicitudes Por Aprobar
        $Where="estado = 'P'";
        $SolicTotal=count($solicitudModel->where($Where)->findAll());
        $data['solicitud_por_aprobar'] = (isset($SolicTotal)) ? $SolicTotal : 0;

        //8.2 Solicitudes Por Aprobar
        $Where="estado = 'A'";
        $SolicTotal=count($solicitudModel->where($Where)->findAll());
        $data['solicitud_aprobada'] = (isset($SolicTotal)) ? $SolicTotal : 0;

		return view('home', $data);
	}

	public function datosHome()
	{
		if ($this->request->isAJAX()) {
			$afiliacionModel = new AfiliacionModel();
         
            //Afiliados Activos
            $Where="af_estado_solicitud = 'A'";
            $afTotal=count($afiliacionModel->where($Where)->findAll());

            //Pendientes de aprobación
            $Where = "(af_estado_solicitud = 'P') AND (af_fecha_aprobacion IS null)";
            $afPorAprobar=count($afiliacionModel->where($Where)->findAll());

            //Por confirmar por el usuario
            $Where = "af_estado_solicitud = 'P' AND (af_fecha_aprobacion IS NOT null) AND (af_fecha_confirmacion IS null)";
            $afPorConfirmar=count($afiliacionModel->where($Where)->findAll());

            //Solicitudes de Retiro por Aprobar
            $Where = "af_estado_solicitud = 'A' AND (af_fecha_retiro IS NOT null) AND (af_fecha_aprobacion_retiro IS null)";
            $afPorRetirar=count($afiliacionModel->where($Where)->findAll());

            //Retirados
            $Where = "af_estado_solicitud = 'R' AND (af_fecha_retiro IS NOT null) AND (af_fecha_aprobacion_retiro IS NOT null)";
            $afRetirados=count($afiliacionModel->where($Where)->findAll());

            $data['afiliaciones'] = (isset($afTotal)) ? $afTotal : 0;  
			$data['por_aprobar'] = (isset($afPorAprobar)) ? $afPorAprobar : 0;
			$data['por_confirmar'] = (isset($afPorConfirmar)) ? $afPorConfirmar : 0;
            $data['por_retirar'] = (isset($afPorRetirar)) ? $afPorRetirar : 0;
            $data['retirados'] = (isset($afRetirados)) ? $afRetirados : 0;
			return json_encode($data);
		}
	}

	private function inicioMesActual()
	{
		$data = date('Y-m-d H:i:s', mktime(0, 0, 0, date("m"), 1, date("Y")));
		return $data;
	}
}
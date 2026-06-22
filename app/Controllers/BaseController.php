<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */

class BaseController extends Controller
{
	/**
	 * An array of helpers to be loaded automatically upon
	 * class instantiation. These helpers will be available
	 * to all other controllers that extend BaseController.
	 *
	 * @var array
	 */
	protected $helpers = ['form', 'url','funciones_generales'];
	/*
	//Definidas para uso general por la APP
	//
	*/
	//Tipos de Documento de Identificación
	protected $aTipoDoc = [
      "1" => "Cédula de Ciudadanía",
      "2" => "Registro Civil",
      "3" => "Cédula de Extranjeria",
      "4" => "Pasaporte",
      "5" => "Tarjeta de Identidad",
      "6" => "Tarjeta de Extranjería"
   ];
   //Empresas del Grupo SCARE
   protected $aEmpresas = [
      "1" => "S.C.A.R.E.",
      "2" => "VITARTIS AGENCIA DE SEGUROS",
      "3" => "CORE SERVICIOS S.A.S",
      "4" => "CORPORATIVO-S",
      "5" => "PENSIONADOS",
      "6" => "INCATEC",
      "9" => "OTRAS"
   ];
	//Paises de Origen de los Asociados
   protected $aPaises = [
      "123" => "ARGENTINA",
      "125" => "BOLIVIA",
      "124" => "CHILE",
      "1"   => "COLOMBIA",
      "122" => "COSTA RICA",
      "81"  => "ECUADOR",
      "141" => "EL SALVADOR",
      "101" => "GUATEMALA",
      "61"  => "HONDURAS",
      "21"  => "MÉXICO",
      "42"  => "NICARAGUA",
      "128" => "PANAMA",
      "126" => "PARAGUAY",
      "121" => "PERÚ",
      "127" => "URUGUAY",
      "41"  => "VENEZUELA"
   ];
   //Parentesco entre personas
   protected $aParentesco =  [
		"0" => "Ninguno",
      "1" => "Cónyuge",
		"2" => "Hermano",
		"3" => "Hijo",
		"4" => "Madre",
		"5" => "Padre"
	];
	//Tipo de Vivienda
	protected $aVivienda = [
      "P" => "Propia",
      "F" => "Familiar",
      "A" => "Arrendada",
   ];
   //Estado civil de las personas
   protected $aEstCivil = [
		"1" => "Soltero",
		"2" => "Casado",
		"3" => "Unión Libre",
		"4" => "Divorciado",
		"5" => "Separado",
		"6" => "Viudo"
	];

	//Tipos de Asociado a la Cooperativa
	protected $aTipoAsociado =  [
      "1" =>"Asociado Grupo SCARE",
      "2" =>"Pensionado SCARE",
      "3" =>"Familiares de Asociados"
   ];
   //Tipos de Trabajador
   protected $aTipoTrabajador =  [
      "1" =>"Empleado",
      "2" =>"Independiente",
      "3" =>"Pensionado"
   ];
   //Niveles de escolaridad
	protected $aEscolaridad = [
		"1" => "Ninguna",
		"2" => "Pre-escolar",
		"3" => "Primaria",
		"4" => "Bachillerato",
		"5" => "Técnico",
		"6" => "Tecnología",
		"7" => "Universitario",
		"8" => "Especialización",
		"9" => "Maestría",
		"10" => "Doctorado",
		"11" => "Postdoctorado"
	];

	/**
	 * Constructor.
	 *
	 * @param RequestInterface  $request
	 * @param ResponseInterface $response
	 * @param LoggerInterface   $logger
	 */
	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		// Do Not Edit This Line
		parent::initController($request, $response, $logger);

		//--------------------------------------------------------------------
		// Preload any models, libraries, etc, here.
		//--------------------------------------------------------------------
		// E.g.: $this->session = \Config\Services::session();
	}
}

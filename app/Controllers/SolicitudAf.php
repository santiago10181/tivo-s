<?php

namespace App\Controllers;

use App\Models\AfiliacionModel;
use App\Models\DivipolaModel;

use CodeIgniter\Files\File;

class SolicitudAf extends BaseController
{
	
	public $aParentesco =  [
		"1" => "Cónyuge",
		"2" => "Hermano",
		"3" => "Hijo",
		"4" => "Madre",
		"5" => "Padre"
	];

	public $aEscolaridad = [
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

	public $aTipoDoc = [
		"1" => "Cédula de Ciudadanía",
		"2" => "Registro Civil",
		"3" => "Cédula de Extranjeria",
		"4" => "Pasaporte",
		"5" => "Tarjeta de Identidad",
		"6" => "Tarjeta de Extranjería"
	];

	public $aEstCivil = [
		"1" => "Soltero",
		"2" => "Casado",
		"3" => "Unión Libre",
		"4" => "Divorciado",
		"5" => "Separado",
		"6" => "Viudo"
	];

	public $aPaises = [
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

	public $aEmpresas = [
		"1" => "S.C.A.R.E.",
		"2" => "VITARTIS AGENCIA DE SEGUROS",
		"3" => "CORE SERVICIOS S.A.S",
		"4" => "CORPORATIVO-S",
      	"5" => "PENSIONADOS S.C.A.R.E.",
      	"6" => "INCATEC",
      	"9" => "OTRAS"
	];

	public function __construct()
   {
   	helper(['form', 'url']);
   }

	public function index()
	{
		$data['Parentesco'] =  $this->aParentesco;
		$data['Escolaridad'] =  $this->aEscolaridad;
		$data['TipoDoc'] =  $this->aTipoDoc;
		$data['EstCivil'] =  $this->aEstCivil;
		$data['Paises'] =  $this->aPaises;
		$data['Empresas'] =  $this->aEmpresas;
		
		$data['vista'] = 'afiliacion';
		$divipolaModel = new DivipolaModel();
		$data['departamentos'] = $divipolaModel->select('cod_dpto,nom_dpto')
				->groupby('cod_dpto,nom_dpto')
				->findAll();
		$data['ciudades'] = $divipolaModel->select("cod_mun,CONCAT(nom_mun,' - ',nom_dpto) as nom_ciudad")
				->orderBy('nom_mun,nom_dpto')->findAll();
		return view('Afiliacion/afiliacion_agregar', $data);	
	}
}

<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
	require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */
// We get a performance increase by specifying the default
// route since we don't have to scan directories.
/* Usuarios */

$routes->get('/', 'Usuario::login');
$routes->get('login', 'Usuario::login',     ['as' => 'login', 'filter' => 'noauth']);
$routes->post('login', 'Usuario::login',                    ['filter' => 'noauth']);
$routes->get('logout', 				'Usuario::logout',		['as' => 'logout']);
$routes->get('usuario', 			'Usuario::index', 		['filter' => 'super']);
$routes->post('usuario/lista', 		'Usuario::obtenerData', ['filter' => 'auth']);
$routes->post('usuario/agregar', 	'Usuario::agregar', 	['filter' => 'super']);
$routes->post('usuario/editar', 	'Usuario::editar', 		['filter' => 'auth']);
$routes->put('usuario/update', 		'Usuario::update', 		['filter' => 'auth']);
$routes->post('usuario/borrar', 	'Usuario::borrar', 		['filter' => 'super']);
$routes->delete('usuario/delete',	'Usuario::delete', 		['filter' => 'super']);
/* Home */
$routes->get('home', 		'Home::index', 		['filter' => 'auth']);
$routes->post('datosHome', 	'Home::datosHome', 	['filter' => 'auth']);

/* Afiliaciones al Fondo */
$routes->get('afiliacion',       'Afiliacion::index/0',                 ['filter' => 'auth']);
$routes->get('por_aprobar',      'Afiliacion::index/1',                 ['filter' => 'auth']);
$routes->get('por_confirmar',    'Afiliacion::index/2',                 ['filter' => 'auth']);
$routes->get('por_retirar',      'Afiliacion::index/3',                 ['filter' => 'auth']);
$routes->get('retirados',        'Afiliacion::index/4',                 ['filter' => 'auth']);

$routes->get('afiliacion/imprimir/(:num)', 'Afiliacion::imprimir/$1',   ['filter' => 'auth']);

$routes->get('afiliacion/pdf_retiro/(:num)', 'Afiliacion::pdf_retiro/$1',   ['filter' => 'auth']);

$routes->post('afiliacion/lista','Afiliacion::obtenerData',              ['filter' => 'auth']);
$routes->get('actdatos','Afiliacion::actdatos',                          ['filter' => 'auth']);
$routes->get('simulador','Utilidades::simulador_credito',                ['filter' => 'auth']);
$routes->get('utilidades/conLineaCredito','Utilidades::conLineaCredito', ['filter' => 'auth']);
$routes->get('utilidades/calcularCredito','Utilidades::calcularCredito', ['filter' => 'auth']);
$routes->get('retirar','Afiliacion::retirar',                            ['filter' => 'auth']);
$routes->post('afiliacion/retirar_af', 'Afiliacion::retirar_af',         ['filter' => 'auth']);
$routes->post('afiliacion/ap_retiro_af', 'Afiliacion::ap_retiro_af',     ['filter' => 'auth']);
$routes->post('afiliacion/reversar_retiro_af','Afiliacion::reversar_retiro_af',['filter' => 'super']);
$routes->post('afiliacion/agregar',   'Afiliacion::agregar',             ['filter' => 'super']);
$routes->post('afiliacion/aprob_retiro',   'Afiliacion::aprob_retiro',   ['filter' => 'super']);
$routes->post('afiliacion/editar',   'Afiliacion::editar',               ['filter' => 'auth']);
$routes->post('afiliacion/verAfiliacion',   'Afiliacion::verAfiliacion', ['filter' => 'super']);
$routes->post('afiliacion/update',   'Afiliacion::update',               ['filter' => 'super']);
$routes->post('afiliacion/borrar',   'Afiliacion::borrar',               ['filter' => 'super']);
$routes->delete('afiliacion/delete', 'Afiliacion::delete',               ['filter' => 'super']);
$routes->post('afiliacion/aprobar',   'Afiliacion::aprobar',             ['filter' => 'super']);
$routes->post('afiliacion/reversar_retiro','Afiliacion::reversar_retiro',['filter' => 'super']);
$routes->post('afiliacion/accept', 'Afiliacion::accept',                 ['filter' => 'super']);
$routes->get('afiliacion/consciudad','Afiliacion::consciudad',           ['filter' => 'auth']);
$routes->get('verifmail','Afiliacion::verifmail');
$routes->post('afiliacion/confirmar','Afiliacion::confirmar');
$routes->get('verifPasswd','Afiliacion::VerifPasswd');
$routes->post('afiliacion/recupera_passwd','Afiliacion::recupera_passwd');
$routes->post('afiliacion/recuperar','Afiliacion::recuperar');
$routes->get('solicitudaf', 'SolicitudAf::index',                           ['filter' => 'super']);
//Solicitud de credito
$routes->get('solcredito',                  'Solcredito::index',            ['filter' => 'auth']);
$routes->post('solcredito/lista',           'Solcredito::obtenerData',      ['filter' => 'auth']);
$routes->post('solcredito/new',             'Solcredito::new',              ['filter' => 'auth']);
$routes->post('solcredito/agregar',         'Solcredito::agregar',          ['filter' => 'auth']);
$routes->post('solcredito/editar',          'Solcredito::editar',           ['filter' => 'auth']);
$routes->put('solcredito/update',           'Solcredito::update',           ['filter' => 'auth']);
$routes->post('solcredito/borrar',          'Solcredito::borrar',           ['filter' => 'auth']);
$routes->delete('solcredito/delete',        'Solcredito::delete',           ['filter' => 'auth']);
$routes->get('solcredito/verlincredito',    'Solcredito::verlincredito',    ['filter' => 'auth']);
//
$routes->put('solcredito/complementaria',   'Solcredito::complementaria',   ['filter' => 'auth']);
$routes->put('solcredito/laboral',          'Solcredito::laboral',          ['filter' => 'auth']);
$routes->put('solcredito/financiera',       'Solcredito::financiera',       ['filter' => 'auth']);
$routes->put('solcredito/inmuebles',        'Solcredito::inmuebles',        ['filter' => 'auth']);
$routes->put('solcredito/vehiculos',        'Solcredito::vehiculos',        ['filter' => 'auth']);
$routes->put('solcredito/referencias',      'Solcredito::referencias',      ['filter' => 'auth']);
$routes->put('solcredito/conyuge',          'Solcredito::conyuge',          ['filter' => 'auth']);
$routes->put('solcredito/presentar',        'Solcredito::presentar',        ['filter' => 'auth']);
//Aprobacion
$routes->post('solcredito/aprobar',             'Solcredito::aprobar',              ['filter' => 'auth']);
$routes->put('solcredito/aprobar_solicitud',    'Solcredito::aprobar_solicitud',    ['filter' => 'auth']);
//Firma de Solicitudes
$routes->post('solcredito/firmar',             'Solcredito::firmar',              ['filter' => 'auth']);
$routes->put('solcredito/firmar_solicitud',    'Solcredito::firmar_solicitud',    ['filter' => 'auth']);
//Desembolso de Solicitudes
$routes->post('solcredito/desembolsar',             'Solcredito::desembolsar',              ['filter' => 'auth']);
$routes->put('solcredito/desembolsar_solicitud',    'Solcredito::desembolsar_solicitud',    ['filter' => 'auth']);
//Contabilización de Solicitudes de Crédito
$routes->post('solcredito/contabilizar',             'Solcredito::contabilizar',              ['filter' => 'auth']);
$routes->put('solcredito/contabilizar_solicitud',    'Solcredito::contabilizar_solicitud',    ['filter' => 'auth']);
//Generar PDF
$routes->get('solcredito/imprimir/(:num)',      'Solcredito::imprimir/$1',          ['filter' => 'auth']);
//
//Agregar Codeudor
$routes->post('solcredito/new_codeudor','Solcredito::new_codeudor',                 ['filter' => 'auth']);
$routes->post('solcredito/agregar_codeudor','Solcredito::agregar_codeudor',         ['filter' => 'auth']);
//Editar Codeudor
$routes->post('solcredito/editar_codeudor', 'Solcredito::editar_codeudor',          ['filter' => 'auth']);
$routes->put('solcredito/update_codeudor',  'Solcredito::update_codeudor',          ['filter' => 'auth']);
//
$routes->get('solcredito/verCodeudor',      'Solcredito::verCodeudor',              ['filter' => 'auth']);
//
$routes->get('solcredito/verAnexo',         'Solcredito::verAnexo',                 ['filter' => 'auth']);
$routes->post('solcredito/delAnexo',        'Solcredito::delAnexo',                 ['filter' => 'auth']);
$routes->put('solcredito/addAnexo',         'Solcredito::addAnexo',                 ['filter' => 'auth']);

//Linea de Crédito
$routes->get('lineacredito', 'Lineacredito::index',                                 ['filter' => 'auth']);
$routes->post('lineacredito/lista', 'Lineacredito::obtenerData',                    ['filter' => 'auth']);
$routes->post('lineacredito/new',      'Lineacredito::new',                         ['filter' => 'super']);
$routes->post('lineacredito/agregar', 'Lineacredito::agregar',                      ['filter' => 'super']);
$routes->post('lineacredito/editar', 'Lineacredito::editar',                        ['filter' => 'auth']);
$routes->put('lineacredito/update', 'Lineacredito::update',                         ['filter' => 'auth']);
$routes->post('lineacredito/borrar', 'Lineacredito::borrar',                        ['filter' => 'super']);
$routes->delete('lineacredito/delete', 'Lineacredito::delete',                      ['filter' => 'super']);
//tipos de Solicitud
$routes->get('tiposolicitud', 'Tiposolicitud::index',                               ['filter' => 'auth']);
$routes->post('tiposolicitud/lista', 'Tiposolicitud::obtenerData',                  ['filter' => 'auth']);
$routes->post('tiposolicitud/new',      'Tiposolicitud::new',                       ['filter' => 'super']);
$routes->post('tiposolicitud/agregar', 'Tiposolicitud::agregar',                    ['filter' => 'super']);
$routes->post('tiposolicitud/editar', 'Tiposolicitud::editar',                      ['filter' => 'auth']);
$routes->put('tiposolicitud/update', 'Tiposolicitud::update',                       ['filter' => 'auth']);
$routes->post('tiposolicitud/borrar', 'Tiposolicitud::borrar',                      ['filter' => 'super']);
$routes->delete('tiposolicitud/delete', 'Tiposolicitud::delete',                    ['filter' => 'super']);

//Carga de archivos de saldos de asociados
$routes->get('saldos', 'Utilidades::saldos',                                        ['filter' => 'super']);
$routes->post('saldos/lista',      'Utilidades::dataSaldos',                        ['filter' => 'super']);
$routes->post('cargar_saldos', 'Utilidades::cargar_saldos',                         ['filter' => 'super']);
$routes->post('agregar_saldos', 'Utilidades::agregar_saldos',                       ['filter' => 'super']);
$routes->post('desactivar_saldos', 'Utilidades::desactivar_saldos',                 ['filter' => 'super']);
$routes->delete('borrar_saldos', 'Utilidades::borrar_saldos',                       ['filter' => 'super']);
//Estado de Cuenta de asociados
$routes->get('estado_cuenta', 'Utilidades::estado_cuenta',                          ['filter' => 'auth']);
//Reporte de Renta de Asociados
$routes->get('certificado_renta', 'Utilidades::certificado_renta',                  ['filter' => 'auth']);

//Generar Usuarios
$routes->get('generar_usuarios', 'Usuario::generar_usuarios',                       ['filter' => 'super']);
//
//Solicitudes de Servicios
//
$routes->get('solicitud', 'Solicitud::index',                                       ['filter' => 'auth']);
$routes->post('solicitud/lista', 'Solicitud::obtenerData',                          ['filter' => 'auth']);
$routes->post('solicitud/new',  'Solicitud::new',                                   ['filter' => 'auth']);
$routes->post('solicitud/agregar', 'Solicitud::agregar',                            ['filter' => 'auth']);
$routes->post('solicitud/editar', 'Solicitud::editar',                              ['filter' => 'auth']);
$routes->put('solicitud/update', 'Solicitud::update',                               ['filter' => 'auth']);
$routes->post('solicitud/borrar', 'Solicitud::borrar',                              ['filter' => 'super']);
$routes->delete('solicitud/delete', 'Solicitud::delete',                            ['filter' => 'super']);
//Modificacion de Aportes
$routes->get('solicitud/modificar_aportes',     'Solicitud::modificar_aportes',     ['filter' => 'auth']);
//Generar PQRS
$routes->get('solicitud/pqrs_generar',          'Solicitud::pqrs_generar',          ['filter' => 'auth']);
//Aprobacion de Solicitudes
$routes->post('solicitud/aprobar',              'Solicitud::aprobar',               ['filter' => 'auth']);
$routes->put('solicitud/aprobar_solicitud',     'Solicitud::aprobar_solicitud',     ['filter' => 'auth']);
//Contabilización de Solicitudes
$routes->post('solicitud/contabilizar',         'Solicitud::contabilizar',          ['filter' => 'auth']);
$routes->put('solicitud/contabilizar_solicitud','Solicitud::contabilizar_solicitud',['filter' => 'auth']);
//Imprimir
$routes->get('solicitud/imprimir/(:num)',       'Solicitud::imprimir/$1',           ['filter' => 'auth']);
//Llamadas a la API
$routes->get('api/afiliacionnumdoc/(:num)', 'API\Afiliacionnumdoc::revisar_af/$1');


/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}

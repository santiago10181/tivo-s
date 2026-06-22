<?php

namespace App\Controllers;

date_default_timezone_set('America/Bogota');
setlocale(LC_TIME, 'es_CO.UTF-8');

use App\Models\UsuarioModel;
use App\Models\LineacreditoModel;
use App\Models\SaldosModel;
use CodeIgniter\Files\File;
//Esta linea es para servidor de ingenial. En Pruebas localmente comentar
require_once APPPATH . '/ThirdParty/dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;
use CodeIgniter\I18n\Time;

class Utilidades extends BaseController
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
            $data['texto']='';
            break;
         case 1:
            $data['texto']='Por Aprobar';
            break;
         case 2:
            $data['texto']='Por Confirmar';
            break;
         case 3:
            $data['texto']='Por Retirar';
            break;
      }
      return view('Afiliacion/afiliacion', $data);
	}

   public function simulador_credito()
   //Obtener valor de cuotas por Línea de crédito
   {
      $data['vista'] = 'simulador-credito';   
      $LineacreditoModel = new LineacreditoModel();

      $data['lineacredito'] = $LineacreditoModel->orderBy('lin_nombre')->findAll();
      return view("Utilidades/simulador_credito", $data);
   }

   public function conLineaCredito()
   {
      $idLinea = $this->request->getVar('idLinea');
      $LineacreditoModel = new LineacreditoModel();
      $parametros = $LineacreditoModel->select('*')
      ->where('id', $idLinea)
      ->findAll();
      $msg['success']= $parametros;
      return json_encode($msg);
   }

   public function calcularCredito()
   {
      $idLinea = $this->request->getVar('idLinea');
      $vlrCredito = $this->request->getVar('vlrCredito');
      $plazo = $this->request->getVar('plazo');
      
      $LineacreditoModel = new LineacreditoModel();
      $parametros = $LineacreditoModel->select('*')
      ->where('id', $idLinea)
      ->findAll();
      $tasa = $parametros[0]['lin_tasa_int'];
      $tasa = $tasa/100;
      //Html para tabla
      $txt="";
      //Calcula la Cuota Mensual y muestra la liquidacion
      $SumTotCuotas=0;
      $SumTotCapital=0;
      $SumTotInteres=0;
      //Encabezado de la tabla
      $txt .= "<table id='tCuotas' class='table table-sm table-hover text-nowrap table-striped table-responsive table-bordered'>
         <thead>
            <tr>
               <th colspan='6'>Tabla de amortización</th>
            </tr>
            <tr>
               <th>Cuota</th>
               <th>Saldo Inicial</th>
               <th>Vr. Cuota</th>
               <th>Vr. Interés</th>
               <th>Abono a Capital</th>
               <th>Saldo Final</th>
            </tr>
         </thead>
            <tbody>"; 
      // Mostrar las cuotas
      $txt .= "<tr>";
      //$FechaCuota = date('Y-m-d',strtotime($data['fec_ini_credito']));
      $FechaCuota = date('Y-m-d');
               
      setlocale(LC_MONETARY, 'en_US');
      $txt .= "<td></td><td></td><td></td><td></td><td></td><td align='right'>" . "$".number_format($vlrCredito,0) . "</td>
         </tr>";
      
      $ValCuota = $vlrCredito*(($tasa)/ (  1 - pow((1+$tasa) , ($plazo)*-1) )); // Calcular Amortizacion
      $ValCuota = number_format($ValCuota,0,".",""); // Formatear numero a 0 decimales
      $saldo_inicial = $vlrCredito;
      $saldo_inicial = number_format((float)$saldo_inicial,0,".",""); // Formatear numero a 0 decimales
      for($ix=1; $ix<=$plazo; $ix++){
         $interes = $saldo_inicial*$tasa; // se calcula el interes para este ciclo
         $interes = number_format((float)$interes,0,".",""); // Formatear numero a 0 decimales
         $abono_capital = $ValCuota - $interes; // el abono a capital es la amortizacion menos el interes del ciclo
         $abono_capital = number_format((float)$abono_capital,0,".",""); // Formatear numero a 0 decimales
         $saldo_final = $saldo_inicial - $abono_capital;
         $saldo_final = number_format((float)$saldo_final,0,".",""); // Formatear numero a 0 decimales
         if ($ix == $plazo){
            $abono_capital += $saldo_final;
            $ValCuota = $abono_capital + $interes;
            $saldo_final=0;
         }
         $txt .= "<tr>
            <td align='right'>".$ix."</td>
            <td align='right'>" . "$" . number_format($saldo_inicial,0) . "</td>
            <td align='right'>" . "$" . number_format($ValCuota,0) . "</td>
            <td align='right'>" . "$" . number_format($interes,0) . "</td>
            <td align='right'>" . "$" . number_format($abono_capital,0) . "</td>
            <td align='right'>" . "$" . number_format($saldo_final,0) . "</td>
            </tr>";
         $saldo_inicial = $saldo_final;
         $saldo_inicial = number_format((float)$saldo_inicial,0,".",""); // Formatear numero a 0 decimales
         $SumTotCuotas += $ValCuota;
         $SumTotCapital += $abono_capital;
         $SumTotInteres += $interes;
      }
      //Mostrar totales
      $txt .= "<tr style='font-weight:bold;'>
         <td align='right' colspan='2'>TOTALES</td>
         <td align='right'>" . "$" . number_format($SumTotCuotas,0) . "</td>
         <td align='right'>" . "$" . number_format($SumTotInteres,0) . "</td>
         <td align='right'>" . "$" . number_format($SumTotCapital,0) . "</td>
         <td align='right'></td>
         </tr>";
      $txt .= "</tbody>
         </table>";
      $msg['success']= $txt;
      return json_encode($msg);
   }

   public function saldos()
   {
      //Ver Listado de archivos de saldos cargados
      $data['vista'] = 'saldos';
      return view('Utilidades/saldos', $data);
   }
   public function dataSaldos()
   {
      //Obtener datos de archivos de Saldos cargados
      if ($this->request->isAJAX()) {
         $saldosModel = new SaldosModel();
         //Afiliados Activos
         $data['data'] = $saldosModel->withDeleted()->findAll();

         foreach ($data['data'] as $i => $row) {
            $btnBorrar = "";
            if (session()->get('admin') == 1) {
               if ($row['deleted_at'] == null) {
                  $btnBorrar = '<button type="button" class="btn btn-danger btn-sm" onclick="activar_desactivar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Desactivar"><i class="fas fa-trash-alt"></i></button>';   
               } else {
                  $btnBorrar = '<button type="button" class="btn btn-warning btn-sm" onclick="activar_desactivar(' . $row['id'] . ')" data-toggle="tooltip" data-placement="top" title="Activar"><i class="fas fa-recycle"></i></button>';
               }
            }

            $data['data'][$i]['deleted_at'] = $data['data'][$i]['deleted_at'] == null ? 'Activo' : 'Desactivado';
            $data['data'][$i]['opciones'] = '<div class="btn-group">' . $btnBorrar . '</div>';
         }
         return json_encode($data);
      }
   }

   public function cargar_saldos()
   {
      //Ver Formulario para cargar un nuevo archivo de Saldos de Asociados
      if ($this->request->isAJAX()) {
         $data['mes']= date('m');
         $data['anno']= date('Y');
         if ($data['mes'] == 1){
            $data['anno'] = date('Y') - 1;
            $data['mes'] = '12';
         }else{
            $data['mes'] = date('m') - 1;
         }
         $msg['success'] = view("Utilidades/saldos_agregar", $data);
         return json_encode($msg);
      }
   }

   public function agregar_saldos()
   {
      //Agregar un registro de Carga de Archivos de Saldos y Sube el Archivo JAR 
      if ($this->request->isAJAX()) {
         $anno=$this->request->getPost('anno');
         $mes=$this->request->getPost('mes');
         $saldosModel = new SaldosModel();
         $Error=0;
         $file_saldos=null;
         //Validar el tipo de archivo
         $validated = $this->validate([
            'file_saldos'=>[
               'uploaded[file_saldos]',
               'mime_in[file_saldos,application/java-archive]',
               'max_size[file_saldos,4096]',
            ],
         ]);   
         if ($validated) {
            $avatar = $this->request->getFile('file_saldos');
            $avatar->move(ROOTPATH .'public/uploads');
            $file_saldos=$avatar->getClientName();

         } else{
            $Error=1;
            $msg['error'] = 'Error validando Archivo de Saldos';
            return json_encode($msg);
         }
         //Descomprimir el archivo
         // Zip file name
         $filename = ROOTPATH . 'public/uploads/'.$file_saldos;
         $zip = new \ZipArchive;
         if ($zip->open($filename) === true) {
            // Unzip path
            $path = ROOTPATH . 'public/uploads/saldos'. $anno . $mes ;
            // Extract file
            $zip->extractTo($path);
            $zip->close();
         } else {
            $msg['error'] = 'Error Descomprimiendo Archivo de Saldos';
            return json_encode($msg);
         }

         $datos = [
            'anno' => $this->request->getPost('anno'),
            'mes' => $this->request->getPost('mes'),
            'archivo' => $file_saldos,
            //Datos de log auditoria
            'usuario_id' => session('id')
         ];
         $saldosModel->save($datos);
         
         $msg['success'] = 'Registro creado correctamente';
         return json_encode($msg);
      }
   }

   public function desactivar_saldos()
   {
      if ($this->request->isAJAX()) {
         $id = $this->request->getVar('id');
         $saldosModel = new SaldosModel();

         $data = $saldosModel->withDeleted()->find($id);
         $msg['success'] = view("Utilidades/saldos_borrar", $data);
         return json_encode($msg);
      }
   }

   public function borrar_saldos()
   {
      if ($this->request->isAJAX()) {
         $saldosModel = new SaldosModel();
         $id = $this->request->getVar('id');
         $saldos = $saldosModel->withDeleted()->find($id);
         if ($saldos) {
            if ($saldos['deleted_at'] === null) {
               $saldosModel->delete($id);
               $msg['success'] = "Registro de Saldos #{$id} desactivado";
            } else {
               $saldosModel->update($id, ['deleted_at' => null]);
               $msg['success'] = "Registro de Saldos #{$id} activado";
            }
         } else {
            $msg['error'] = "Error al intentar modificar Registro de Saldos #{$id}";
         }
         return json_encode($msg);
      }
   }

   public function estado_cuenta()
   {
      //Generar PDF con datos de Saldos del último mes
      
      $mes_actual = date('m');
      $anno_saldo= date('Y');
      if ($mes_actual == 1){
         $anno_saldo = date('Y') - 1;
         $mes_saldo = '12';
      }else{
         $mes_saldo = date('m') - 1;
      }
      $mes_saldo = str_pad($mes_saldo, 2, "0", STR_PAD_LEFT) ;

      $saldosModel = new SaldosModel();
      $saldos=$saldosModel->where(['anno' => $anno_saldo,'mes' => $mes_saldo])->first();
      if ($saldos){
         $num_doc= session()->get('num_doc');
         //Abrir y leer el archivo XML con los datos de la persona
         
         $path = ROOTPATH.'public/uploads/saldos'. $anno_saldo . $mes_saldo ;

         //$path = WRITEPATH.'/uploads/saldos'. $anno_saldo . $mes_saldo ;
         if (file_exists($path.'/'.$num_doc . '.XML')) {
            $xml = simplexml_load_file($path.'/'.$num_doc . '.XML');
            
            //Datos Personales
            $datos_personales = $xml->datos_personales;
            $txt = "<table id='tDatosPersonales' class='gridtable table table-sm table-striped table-bordered' style='width: 100%'>
               <tbody>";
            $txt .="<tr>
                  <th colspan='9' align='center'>". $datos_personales->nominaempresa ."</th>
               </tr>
               <tr>
                  <th colspan='9' align='center'>Nombre: ". $datos_personales->nombrecliente ." Nit.: " . $datos_personales->nitcliente . "</th>
               </tr>
               <tr>
                  <th colspan='9' align='center'>Empresa: ". $datos_personales->empresa ." Dependencia: " . $datos_personales->sede . " Ciudad: " . $datos_personales->ciudad . "</th>
               </tr>";
            $txt.="</tbody>
            </table>";
            //Aportes
            $tot1=0;
            $tot2=0;
            $tot3=0;
            $tot4=0;
            $tot5=0;
            $aportes = $xml->aportes;
            $txt .= "<table id='tAportes' class='gridtable table table-striped table-bordered' style='width: 100%'>
               <thead>
                  <tr>
                     <th colspan='9'>APORTES</th>
                  </tr>
                  <tr>
                     <th colspan='2'>CONCEPTO SALDO</th>
                     <th>SALDO ANTERIOR</th>
                     <th>PAGOS</th>
                     <th>RETIROS</th>
                     <th colspan='2'>FECHA ULTIMO MOV</th>
                     <th>SALDO ACTUAL</th>
                     <th>CUOTA</th>
                  </tr>
               </thead>
               <tbody>"; 
            foreach($aportes as $aporte) {
               if ($aporte->nombre_subaux == 'APORTES SOCIALES'){
                  $txt .= "<tr>
                     <td colspan='2' align='left'>". $aporte->nombre_subaux ."</td>
                     <td align='right'>$" . number_format(intval($aporte->saldo_ant),0) . "</td>
                     <td align='right'>$" . number_format(intval($aporte->consignaciones),0) . "</td>
                     <td align='right'>$" . number_format(intval($aporte->retiros),0) . "</td>
                     <td colspan='2' align='center'>" . $aporte->fecha_ultmov . "</td>
                     <td align='right'>$" . number_format(intval($aporte->saldo_actual),0) . "</td>
                     <td align='right'>" . number_format(intval($aporte->cuota),0) . "</td>
                     </tr>";
                     //Totales
                     $tot1 += intval($aporte->saldo_ant);
                     $tot2 += intval($aporte->consignaciones);
                     $tot3 += intval($aporte->retiros);
                     $tot4 += intval($aporte->saldo_actual);
                     $tot5 += intval($aporte->cuota);
                  
                  //$credito->intereses_otros;
                  //$credito->pagos;
               }
            }
            $txt .="<tr>
                     <th colspan='2'>TOTALES</th>
                     <th align='right'>$" . number_format($tot1,0) . "</th>
                     <th align='right'>$" . number_format($tot2,0) . "</th>
                     <th align='right'>$" . number_format($tot3,0) . "</th>
                     <th colspan='2'></th>
                     <th align='right'>$" . number_format($tot4,0) . "</th>
                     <th align='right'>$" . number_format($tot5,0) . "</th>
                  </tr>";
            $txt .= "</tbody>
               </table>";

            //Creditos del Asociado
            $tot1=0;
            $tot2=0;
            $tot3=0;
            $tot4=0;
            $tot5=0;
            $creditos = $xml->creditos;
            //Encabezado de la tabla
            $txt .= "<table id='tCreditos' class='gridtable table table-striped table-bordered' style='width: 100%'>
               <thead>
                  <tr>
                     <th colspan='9'>CRÉDITOS</th>
                  </tr>
                  <tr>
                     <th width='20%'>CONCEPTO</th>
                     <th>No. SUBCBTE</th>
                     <th>FECHA INICIAL</th>
                     <th>SALDO ANTERIOR</th>
                     <th>ABONOS A CAPITAL</th>
                     <th>SALDO ACTUAL</th>
                     <th>CUOTA</th>
                     <th>CUOTAS X PAGAR</th>
                     <th>CUOTAS MORA</th>
                  </tr>
               </thead>
               <tbody>"; 

            foreach($creditos as $credito) {
               $txt .= "<tr>
                  <td align='left'>". $credito->nombre_subaux ."</td>
                  <td align='left'>". $credito->nsubcbte ."</td>
                  <td align='left'>". $credito->fecha_inicial ."</td>
                  <td align='right'>$" . number_format(intval($credito->saldo_ant),0) . "</td>
                  <td align='right'>$" . number_format(intval($credito->abono_capital),0) . "</td>
                  <td align='right'>$" . number_format(intval($credito->saldo_actual),0) . "</td>
                  <td align='right'>$" . number_format(intval($credito->cuota),0) . "</td>
                  <td align='right'>" . number_format(intval($credito->cuotasxpagar),0) . "</td>
                  <td align='right'>" . number_format(intval($credito->cuotasmora),0) . "</td>
                  </tr>";
                  //Totales
                  $tot1 += intval($credito->saldo_ant);
                  $tot2 += intval($credito->abono_capital);
                  $tot4 += intval($credito->saldo_actual);
                  $tot5 += intval($credito->cuota);

               
               //$credito->intereses_otros;
               //$credito->pagos;
            }
            $txt .="<tr>
               <th align ='center'>TOTALES</th>
               <th></th>
               <th></th>
               <th align='right'>$" . number_format($tot1,0) . "</th>
               <th align='right'>$" . number_format($tot2,0) . "</th>
               <th align='right'>$" . number_format($tot4,0) . "</th>
               <th align='right'>$" . number_format($tot5,0) . "</th>
               <th></th>
               <th></th>
               </tr>";
            $txt .= "</tbody>
               </table>";
         } else {
            exit('Error: No existe el archivo de saldos (' . $path.'/'.$num_doc . '.xml' . ')');
         }
      }else{
         exit('No se han cargado saldos del periodo: Año ' .$anno_saldo . ' Mes: ' . $mes_saldo );
      }
      $data['txt']=$txt;
      $html = view("Utilidades/estadocuenta_pdf", $data);
      $options = new Options();
      $options->set('isRemoteEnabled', TRUE);
      $dompdf = new Dompdf($options);
      $dompdf->loadHTML($html);
      $dompdf->setPaper('Letter', 'portrait');
      $dompdf->render();
      $dompdf->stream("estado_cuenta.pdf", array("Attachment"=>1));
   }

   /*********************************************************************************
   / Función ya no se usa más. Cambiaron la estructura del archivo XML el 17/05/2025.
   / Solicitado por la Gerente de CORPORATIVO-S
   /*********************************************************************************
   public function certificado_renta()
   {
      //Generar PDF con datos de Certificado de Renta del año anterior
      
      $anno_saldo= date('Y') - 1;
      $num_doc= session()->get('num_doc');
      $txt="";
      //Abrir y leer el archivo XML con los datos de la persona
      $path = ROOTPATH.'public/uploads/renta'. $anno_saldo ;
      if (file_exists($path.'/'.$num_doc . '.xml')) {
         $xml = simplexml_load_file($path.'/'.$num_doc . '.xml');
         //Datos Personales/encabezado
         $registros=$xml->xpath("entidad/D0067620/subtitulo");
         $txt .= "<table id='tsubtitulos' class='gridtable table table-striped table-bordered' style='width: 100%'>
            <tbody>";
            
         foreach ($registros as $fila) {
            $txt .="<tr>
               <th colspan='9' align='center'>". $fila ."</th>
               </tr>";
         }
         
         $txt.="</tbody>
            </table>";

         //Detalle de totales por cada Cuenta
         $registros=$xml->xpath("entidad/D0067620/registro");
         $txt .= "<table id='tAportes' class='gridtable table table-striped table-bordered' style='width: 100%'>
            <thead>
               <tr>
                  <th colspan='9'></th>
               </tr>
               <tr>
                  <th>LINEA</th>
                  <th>VALOR INICIAL</th>
                  <th>MOVIMIENTOS</th>
                  <th>INTERÉS RECIBIDO</th>
                  <th>RETENCIONES</th>
                  <th>INTERÉS PAGADO</th>
                  <th>OTROS PAGOS</th>
                  <th>ABONOS - PAGOS</th>
                  <th>SALDO  DICIEMBRE</th>
               </tr>
            </thead>
            <tbody>"; 
         foreach($registros as $fila) {
            $txt .= "<tr>
               <td align='left'>". $fila->LINEA ."</td>
               <td align='right'>$" . number_format(intval($fila->VALORINICIAL),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->MOVIMIENTOS),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->INTERESRECIBIDO),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->RETENCIONES),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->INTERESPAGADO),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->OTROSPAGOS),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->ABONOSPAGOS),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->SALDOADIC),0) . "</td>
               </tr>";
         }

         $txt .= "</tbody>
            </table>";

         //Notas al final
         $registros=$xml->xpath("entidad/D0067620/texto");
         $txt .= "<table id='ttextos' class='gridtable table table-striped table-bordered' style='width: 100%'>
            <tbody>";
            
         foreach ($registros as $fila) {
            if (($fila != "Convenios") & ($fila != "Obligaciones")){
               $txt .="<tr>
                  <th colspan='9' align='center'>". $fila ."</th>
                  </tr>";
            }
         }
         
         $txt.="</tbody>
            </table>";

      } else {
         exit('Error: No existe el archivo de datos (' . $path .'/'. $num_doc . '.xml' . ')');
      }
   
      $data['txt']=$txt;
      $html = view("Utilidades/certificadorenta_pdf", $data);
      $options = new Options();
      $options->set('isRemoteEnabled', TRUE);
      $dompdf = new Dompdf($options);
      $dompdf->loadHTML($html);
      $dompdf->setPaper('Letter', 'portrait');
      $dompdf->render();
      $dompdf->stream("certificado_renta.pdf", array("Attachment"=>1));
   }
   */

   public function certificado_renta()
   {
      //Generar PDF con datos de Certificado de Renta del año anterior.
      //Usa nueva estructura de archivo desde el 17/05/2025
      
      $anno_saldo= date('Y') - 1;
      $num_doc= session()->get('num_doc');
      $fecha = Time::now('America/Bogota', 'es');
      $numeroMes = date('n');
      $txt="";
      //Abrir y leer el archivo XML con los datos de la persona
      $path = ROOTPATH.'public/uploads/renta'. $anno_saldo ;
      if (file_exists($path.'/'.$num_doc . '.xml')) {
         //Leer archivo
         $xml = simplexml_load_file($path.'/'.$num_doc . '.xml');
         //Datos Personales/encabezado
         $registros=$xml->xpath("datos_personales");
         $registro = $registros[0];
         $txt .= "<table id='tsubtitulos' class='gridtable table table-striped table-bordered' style='width: 100%'>
            <tbody>
               <tr>
                  <th colspan='9' align='center'>COOPERATIVA DE TRABAJADORES DEL GRUPO CORPORATIVO SCARE CORPORATIVO-S NIT 830.513.137, certifica que:</th>
               </tr>
               <tr>
                  <th colspan='9'>El(La) señor(a): " . $registro->nombrecliente . ", identificado(a) con la cédula de ciudadanía No. ";
         $txt .= $registro->nitcliente . " es asociado(a) nuestro(a) presentó los siguientes movimientos en el periodo correspondiente de: ENERO a DICIEMBRE 31 de ";
         $txt .= $anno_saldo . "</th></tr></tbody></table>";

         //Detalle de totales por cada Cuenta
         //Encabezado
         $txt .= "<table id='tAportes' class='gridtable table table-striped table-bordered' style='width: 100%'>
            <thead>
               <tr>
                  <th colspan='9'></th>
               </tr>
               <tr>
                  <th>LINEA</th>
                  <th>VALOR INICIAL</th>
                  <th>MOVIMIENTOS</th>
                  <th>INTERÉS RECIBIDO</th>
                  <th>RETENCIONES</th>
                  <th>INTERÉS PAGADO</th>
                  <th>OTROS PAGOS</th>
                  <th>ABONOS - PAGOS</th>
                  <th>SALDO  DICIEMBRE</th>
               </tr>
            </thead>
            <tbody>"; 
         $registros=$xml->xpath("aportes_ahorros");
         foreach($registros as $fila) {
            $txt .= "<tr>
               <td align='left'>". $fila->nombre_subaux ."</td>
               <td align='right'>$" . number_format(intval($fila->saldo_ini),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->movimientos),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->interes_recibido),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->retencion),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->interes_pagado),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->otros_pagos),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->abonos_pagos),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->saldo_final),0) . "</td>
               </tr>";
         }

         $registros=$xml->xpath("creditos");
         foreach($registros as $fila) {
            $txt .= "<tr>
               <td align='left'>". $fila->nombre_subaux ."</td>
               <td align='right'>$" . number_format(intval($fila->saldo_ini),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->movimientos),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->interes_recibido),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->retencion),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->interes_pagado),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->otros_pagos),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->abonos_pagos),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->saldo_final),0) . "</td>
               </tr>";
         }
         $registros=$xml->xpath("convenios");
         foreach($registros as $fila) {
            $txt .= "<tr>
               <td align='left'>". $fila->nombre_subaux ."</td>
               <td align='right'>$" . number_format(intval($fila->saldo_ini),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->movimientos),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->interes_recibido),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->retencion),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->interes_pagado),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->otros_pagos),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->abonos_pagos),0) . "</td>
               <td align='right'>$" . number_format(intval($fila->saldo_final),0) . "</td>
               </tr>";
         }

         //Texto del Pie de Página
         $txt .= "</tbody>
            </table>";

         //Notas al final
         $txt .= "<table id='tPiePagina' class='gridtable table table-striped table-bordered' style='width: 100%'>
            <tbody>";
         $txt .= "<tr>
                  <th colspan='9' align='center'>La presente certificación se expide a solicitud de la parte interesada el día ";
         $txt .= strftime('%e de %B de %Y', $fecha->getTimestamp()). "</th>";
         $txt .= "<tr></tr>
                  <tr></tr>
                  <tr></tr>
                  <tr></tr>
                  <tr>
                  <th colspan='9' align='center'>Observaciones: Forma Continua impresa por computador no necesita firma (Art. 10 D.R. 836/91)</th>
                  </tr>";
         $txt .= "</tbody></table>";
      } else {
         exit('Error: No existe el archivo de datos (' . $path .'/'. $num_doc . '.xml' . ')');
      }
   
      $data['txt']=$txt;
      $html = view("Utilidades/certificadorenta_pdf", $data);
      $options = new Options();
      $options->set('isRemoteEnabled', TRUE);
      $dompdf = new Dompdf($options);
      $dompdf->loadHTML($html);
      $dompdf->setPaper('Letter', 'portrait');
      $dompdf->render();
      $dompdf->stream("certificado_renta.pdf", array("Attachment"=>1));
   }

}
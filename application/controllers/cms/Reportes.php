<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Reportes extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	reportes.php
	 * Descripción:	Controlador de reportes del cms
	 */

	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/reportes";
	var $modulo			= "reportes";

	public function __construct()
	{
		parent::__construct();

		//MODELOS
		$this->load->model('sliders_model');
		$this->load->model('upload_model');
		$this->load->model('usuarios_model');
		$this->load->model('depositos_model');
		$this->load->model('galerias_model');
		$this->load->model('reportes_model');
		$this->load->model('carrito_model');
		$this->load->model('seguimientos_estados_model');

		//LIBRERIAS
		$this->load->library('class_upload');

		// VARIABLES
		$this->data['assets']		    = $this->admin_model->assets_cms;
		$this->data['media']		    = $this->admin_model->assets.'media/';
		$this->data['title'] 		    = "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		    = "Módulo de Reportes";
		$this->data['current']		    = 'reportes';
		$this->data['modulo']		    = "reportes";
		$this->data['base_modulo']	    = $this->base_modulo;
		$this->data['tipos']		    = $this->galerias_model->get_tipos_galerias();
		$this->data['estados']		    = $this->seguimientos_estados_model->get_estados();
        $this->data['instituciones']    = $this->usuarios_model->get_usuarios_by_type('instituciones');
        $this->data['depositos']    	= $this->depositos_model->get_depositos();
        $this->data['pacientes']        = $this->usuarios_model->get_usuarios_by_type('pacientes');
		$this->data['cols_pedidos']	    = array( 'id','creado el','nombre','apellido','procesado el','total','items','estado','pedido','acciones' );
		$this->data['cols_news']	    = array( 'id','correo electrónico','activo' );
		$this->data['cols_promo']	    = array( 'id','empresa','rubro','contacto','teléfono','email','dirección' );
		$this->data['cols_pedido']	    = array( 'id','img','codigo','nombre','descripcion','precio','cantidad','subtotal' );
		$this->data['misc'] 		    = $this->load->view('backend/inc/miscelaneos',null,true);
		$this->data['permisos'] 	    = unserialize(PERMISOS);
        $this->data['tInstitucion'] 	= unserialize(TIPOS_INSTITUCIONES);
        $this->data['tProdFacturacion'] = unserialize(TIPOS_PRODUCCION_FACTURACION);
        $this->data['tUsrTrazabilidad'] = unserialize(TIPOS_USUARIOS_TRAZABILIDAD);
        $this->data['tRepSeguimiento']  = unserialize(TIPOS_REPORTE_SEGUIMIENTO);
		$this->data['medidas']		    = unserialize(MEDIDAS);
        $this->js['edit']			    = false;
		$this->js['ajax_url']		    = base_url().$this->base_modulo.'/listar';

		checkPermiso($this->data['current']);
		
	}

    public function index()
    {
        $this->admin_model->checkLogin();
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/'.$this->modulo.'/index');
        $this->load->view('backend/inc/footer');
    }

    public function diario()
    {
        $this->admin_model->checkLogin();
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/'.$this->modulo.'/diario');
        $this->load->view('backend/inc/footer');
    }

    public function produccion_diaria()
    {
        $this->admin_model->checkLogin();
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/'.$this->modulo.'/produccion_diaria');
        $this->load->view('backend/inc/footer');
    }

    public function produccion_facturacion()
    {
        $this->admin_model->checkLogin();
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/'.$this->modulo.'/produccion_facturacion');
        $this->load->view('backend/inc/footer');
    }

    public function trazabilidad()
    {
        $this->admin_model->checkLogin();
        $this->data['header']   = "Reporte de trazabilidad";
        $this->data['modals']   = $this->load->view('backend/inc/modals', null, true);
        $this->data['js']       = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar']  = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/'.$this->modulo.'/trazabilidad');
        $this->load->view('backend/inc/footer');
    }

    public function seguimiento()
    {
        $this->admin_model->checkLogin();
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/'.$this->modulo.'/seguimiento-pacientes');
        $this->load->view('backend/inc/footer');
    }


    public function entradas()
    {
        $this->admin_model->checkLogin();
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/'.$this->modulo.'/entradas');
        $this->load->view('backend/inc/footer');
    }

    public function salidas()
    {
        $this->admin_model->checkLogin();
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/'.$this->modulo.'/salidas');
        $this->load->view('backend/inc/footer');
    }

    public function pedidospacientes()
    {
        $this->admin_model->checkLogin();
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/'.$this->modulo.'/pedidospacientes');
        $this->load->view('backend/inc/footer');
    }

    public function depositos()
    {
        $this->admin_model->checkLogin();
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/'.$this->modulo.'/depositos');
        $this->load->view('backend/inc/footer');
    }

    public function institucion()
    {
        $this->admin_model->checkLogin();
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/'.$this->modulo.'/institucion');
        $this->load->view('backend/inc/footer');
    }

	public function listar_pedidos()
	{
		$this->admin_model->checkLogin();
		echo $this->reportes_model->get_pedidos();
	}

	public function listar_bancard()
	{
		$this->admin_model->checkLogin();
		echo $this->reportes_model->get_bancard();
	}

	public function pedidos()
	{
		$this->admin_model->checkLogin();
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
		$this->load->view('backend/inc/header', $this->data);
		$this->load->view('backend/'.$this->modulo.'/pedidos');
		$this->load->view('backend/inc/footer');
	}

	public function pacientes()
	{
		$this->admin_model->checkLogin();
		$this->js['ajax_url']	= base_url().$this->base_modulo.'/listar_pedidos';
		$this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/reportes', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
		$this->load->view('backend/'.$this->modulo.'/pacientes');
		$this->load->view('backend/inc/footer');
	}

	public function bancard()
	{
		$this->admin_model->checkLogin();
		echo base_url().$this->base_modulo.'/listar_bancard';
    }

    public function updatePedido()
    {

		if($this->input->post())
		{
			// PROCESAMOS LOS DATOS DEL FORM
			$debug		= array();
			$ex_fields	= array('submit');
			foreach($this->input->post() as $key => $var){
				if(!in_array($key,$ex_fields)){
					switch($key){
						case 'id'	: $cid = $var; break;
						default		: $debug[$key] = $var; break;
					}
				}
			}
			$q = $this->reportes_model->update_pedido($cid,$debug);
			if($q['status']){

				// AGREGAMOS SEGUIMIENTOS
				if(strlen($debug['texto'])){
					$debug['id'] = $cid;
					$this->reportes_model->add_seguimiento($debug);
				}

				// AGREGAMOS CHEQUES
				/*
				$nros_cheques = $this->input->post('nro_cheque');
				$cheques = $this->input->post('cheques');
				foreach($nros_cheques as $idx => $value){
					if(strlen($value) > 0){
						$pd = array(
							'pid'		=> $cheques[$idx],
							'cid'		=> $cid,
							'nro_cheque'=> $value,
							'uid'		=> $debug['uid_update']
						);
						$this->reportes_model->add_cheque($pd);
					}
				}
				*/

				$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
				$this->session->set_flashdata($this->data['output']);
				redirect($this->agent->referrer());

			}else{

				$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
				$this->session->set_flashdata($this->data['output']);
				redirect($this->agent->referrer());

			}

		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
			redirect($this->agent->referrer());
		}
	}

    public function detalle_carrito($cid)
    {
		$this->admin_model->checkLogin();
		echo $this->reportes_model->get_pedido($cid);
	}

    public function pedido($cid)
    {
		$this->admin_model->checkLogin();
		$this->data['carrito']	= $this->carrito_model->get_carrito($cid);
		$this->js['carrito']	= $this->data['carrito'];
		$this->js['ajax_url']	= base_url().$this->base_modulo.'/detalle_carrito/'.$cid;
		echo $this->js['ajax_url'];
	}

    public function detalleBancard($bid)
    {
		$this->admin_model->checkLogin();
		$this->data['detalle'] = $this->reportes_model->get_detalle_bancard($bid);
		var_dump($this->data['detalle']);
	}

	public function listar_promo()
	{
		$this->admin_model->checkLogin();
		echo $this->reportes_model->get_promo();
	}

	public function promocion()
	{
		$this->admin_model->checkLogin();
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar_promo';
		echo $this->js['ajax_url'];
	}

	public function listar_newsletter()
	{
		$this->admin_model->checkLogin();
		echo $this->reportes_model->get_newsletter();
	}

	public function newsletter()
	{
		$this->admin_model->checkLogin();
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar_newsletter';
		echo $this->js['ajax_url'];
	}

    function debug($fecha)
    {
		var_dump($this->reportes_model->get_produccion_by_fecha($fecha));
	}

	function validacion_reporte($tipo){
	    switch ($tipo){
            case 'trazabilidad':
                if(!$this->input->post('uid') ){
                    $this->data['output'] = array('tipo' => 1, 'msg' => ('No se enviaron datos!'));
                    $this->session->set_flashdata($this->data['output']);
                    redirect($this->agent->referrer());
                }
                break;
            case 'diario':
            case 'produccion':
            case 'produccion-facturacion':
            default:
                if(!$this->input->post('from') ){
                    $this->data['output'] = array('tipo' => 1, 'msg' => ('No se enviaron datos!'));
                    $this->session->set_flashdata($this->data['output']);
                    redirect($this->agent->referrer());
                }
                break;
        }
    }

    function exportar()
    {

	    if($this->input->post('tipo')):

            $this->load->library('excel');
	        $this->validacion_reporte($this->input->post('tipo'));
            $tipo           = $this->input->post('tipo');
	        $fromDate       = $this->input->post('from');
            $toDate         = $this->input->post('to');
            $tsFrom         = strtotime(formatoFechaDB($fromDate));
            $tsTo           = strtotime(formatoFechaDB($toDate));
            $meses          = unserialize(MESES);
            $fechaLarga     = sprintf('Asunción, %s de %s de %s',date('d',$tsFrom),$meses[date('m',$tsFrom)],date('Y',$tsFrom));
            $path           = realpath(str_replace("\\", "/", APPPATH).'../assets/media/reportes/');
            $imgPath        = realpath(str_replace("\\", "/", APPPATH).'../tpl/img/');
            $style          = array('font' => array('size' => 13,'bold' => true,'color' => array('rgb' => '000000')));
            $styleBgGrey    = array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => 'DDDDDD')));
            $styleRight     = array('horizontal'=>PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
            $styleCenter    = array('horizontal'=>PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $rHeaderLimit   = 0;

            switch($tipo){

                case 'diario':
                    $tipo_institucion = $this->input->post('tipo_institucion');
                    $output = strtolower($path."/presupuesto-diario-$tipo_institucion.xls");
                    if($tipo_institucion == 'FUNDACION'):
                        $data = $this->reportes_model->get_presupuesto_diario($tipo_institucion,formatoFechaDB($fromDate));
                    elseif($tipo_institucion == 'MILITAR'):
                        $data = $this->reportes_model->get_presupuesto_diario($tipo_institucion,formatoFechaDB($fromDate));
                    else:
                        $iid = $this->input->post('iid');
                        $pid = $this->input->post('pid');
                        $institucion = $this->usuarios_model->get_user_by_id($iid,true);
                        $paciente = $this->usuarios_model->get_user_by_id($pid);
                        $data = $this->reportes_model->get_presupuesto_diario_privado($iid,$pid,formatoFechaDB($fromDate));
                    endif;
                    break;

                case 'produccion':
                    $output = strtolower($path."/planilla-produccion-diaria.xls");
                    $data_details = $this->reportes_model->get_detalle_produccion_by_fecha(formatoFechaDB($fromDate));
                    $data = $this->reportes_model->get_produccion_by_fecha(formatoFechaDB($fromDate));
                    break;

                case 'produccion-facturacion':
                    $tipo_reporte = $this->input->post('tipo-reporte');
                    if($tipo_reporte === "RANGO"):
                        $output = strtolower($path."/resumen-produccion-facturacion-rango.xls");
                        $data = $this->reportes_model->get_resumen_rango_precio(formatoFechaDB($fromDate),formatoFechaDB($toDate));
                    else:
                        $output = strtolower($path."/resumen-produccion-facturacion-fundacion.xls");
                        $data = $this->reportes_model->get_resumen_por_institucion(formatoFechaDB($fromDate),formatoFechaDB($toDate));
                    endif;
                    break;

                case 'trazabilidad':
                    $uid = $this->input->post('uid');
                    $user = $this->usuarios_model->get_user_by_id($uid);
                    $user = $user[0];
                    $tipo_reporte = $this->input->post('tipo_trazabilidad');
                    if($tipo_reporte === "CLIENTE"):
                        $output = strtolower($path."/trazabilidad-cliente.xls");
                        $data = $this->reportes_model->get_trazabilidad_cliente($uid);
                    else:
                        $output = strtolower($path."/trazabilidad-paciente.xls");
                        $data = $this->reportes_model->get_trazabilidad_paciente($uid);
                    endif;
                    break;

                case 'seguimiento':
                    $tipo_institucion = $this->input->post('tipo_institucion');
                    $output = strtolower($path."/seguimiento-pacientes-$tipo_institucion.xls");
                    if($tipo_institucion == 'FUNDACION'):
                        $data = $this->reportes_model->get_seguimiento_pacientes_fundacion(formatoFechaDB($fromDate),formatoFechaDB($toDate));
                    elseif ($tipo_institucion == 'PACIENTE'):
                        $pid = $this->input->post('pid');
                        $paciente = $this->usuarios_model->get_user_by_id($pid,true);
                        $data = $this->reportes_model->get_seguimiento_paciente($pid,formatoFechaDB($fromDate),formatoFechaDB($toDate));
                    else:
                        $iid = $this->input->post('iid');
                        $institucion = $this->usuarios_model->get_user_by_id($iid,true);
                        $data = $this->reportes_model->get_seguimiento_pacientes_privado($institucion,formatoFechaDB($fromDate),formatoFechaDB($toDate));
                    endif;
                    break;

                default:
                    $output = $path.'/inventario.xls';
                    $data = $this->productos_model->get_productos_data();
                    break;

            }

            $objPHPExcel = new PHPExcel();
            $objPHPExcel->getProperties()->setTitle("title")->setDescription("description");
            $objPHPExcel->setActiveSheetIndex(0);
            $cidx       = 0;
            $lastRidx   = 7;

            /***************************************
             * Quitamos los bordes
             ***************************************/
            $defaultBorder = array(
                'borders' => array(
                    'allborders' => array(
                        'style' => PHPExcel_Style_Border::BORDER_THIN,
                        'color' => array('rgb' => 'ffffff')
                    )
                )
            );
            $objPHPExcel->getDefaultStyle()->applyFromArray($defaultBorder);
            $sheet = 0;

            /***************************************
             * Estilos
             ***************************************/
            $dataBorder = array(
                'borders' => array(
                    'allborders' => array(
                        'style' => PHPExcel_Style_Border::BORDER_THIN,
                        'color' => array('rgb' => '000000')
                    )
                )
            );

            if ( $tipo == 'diario' ) {

                $ridx = 7;
                $fechaLarga = sprintf('Asunción, %s de %s de %s',date('d',$tsFrom),$meses[date('m',$tsFrom)],date('Y',$tsFrom));
                $objPHPExcel->setActiveSheetIndex($sheet);

                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,1,'Nutrilab S.R.L.');
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx+1,1)->applyFromArray($style);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,2,'Rca. Dominicana 133 c/ Mcal. López');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,3,'Teléfono: (595 21) 223·103');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,4,'Email: nutrilab14@hotmail.com');

                switch ($tipo_institucion):
                    case 'MILITAR':
                    case 'FUNDACION':
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,6,$fechaLarga);
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,7,'SRES');
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,8,'FUNDACION SANTA LIBRADA');
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,9,'Presente');
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->getAlignment()->applyFromArray($styleRight);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,7)->applyFromArray($style);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,8)->applyFromArray($style);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,9)->applyFromArray($style);
                        $rHeaderLimit = 11;
                        $ridx = $rHeaderLimit;
                        break;
                    case 'PRIVADA':
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,6,$fechaLarga);
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,7,'SRES');
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,8,$institucion[0]->nombre);
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,9,'Presente');
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,11,'PRESUPUESTO DE NUTRICION PARENTERAL');
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,12,'Paciente:'.$paciente[0]->nombre);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->getAlignment()->applyFromArray($styleRight);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,7)->applyFromArray($style);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,8)->applyFromArray($style);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,9)->applyFromArray($style);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,11)->applyFromArray($style);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,11)->getAlignment()->applyFromArray($styleCenter);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,12)->applyFromArray($style);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,12)->getAlignment()->applyFromArray($styleCenter);
                        $rHeaderLimit = 14;
                        $ridx = $rHeaderLimit;
                        break;

                endswitch;

                /***************************************
                 * Generamos la cabecera
                 ***************************************/
                foreach($data[0] as $col => $value):
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,excel_data_header($col));
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($style);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($styleBgGrey);
                    $cidx++;
                endforeach;

                for($ridx=1;$ridx<7;$ridx++){
                    if($ridx<6):
                        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(1,$ridx,$cidx-1,$ridx);
                    else:
                        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,$ridx,$cidx-1,$ridx);
                    endif;
                }
                $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,1,0,5);

                $lastCidx = $cidx;
                $ridx   = $rHeaderLimit+1;
                $cidx   = 0;
                $total  = 0;
                foreach($data as $row):
                    foreach ($row as $key => $cell):
                        switch($key):
                            case 'total (gs)'   : $total += $cell; $val =(is_numeric($cell))?formatoMoneda($cell):$cell; break;
                            default             : $val = (is_numeric($cell))?formatoMoneda($cell):$cell; break ;
                        endswitch;
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,$val);
                        if($cidx == $lastCidx-1):
                            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->getAlignment()->applyFromArray($styleRight);
                        endif;
                        $cidx++;
                    endforeach;
                    $lastCidx   = $cidx;
                    $cidx       = 0;
                    $ridx++;
                endforeach;
                $lastRidx = $ridx;
                $ridx     = 11;

                if($lastCidx > 3):
                    $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,$lastRidx,$lastCidx-3,$lastRidx);
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,$lastRidx,'TOTAL GENERAL');
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$lastRidx)->applyFromArray($style);
                    $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow($lastCidx-2,$lastRidx,$lastCidx-1,$lastRidx);
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(($lastCidx-2),$lastRidx,formatoMoneda($total));
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-2),$lastRidx)->applyFromArray($style);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-2),$lastRidx)->getAlignment()->applyFromArray($styleRight);
                else:
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$lastRidx-1)->applyFromArray($style);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-1),$lastRidx-1)->applyFromArray($style);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$lastRidx-1)->applyFromArray($styleBgGrey);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-1),$lastRidx-1)->applyFromArray($styleBgGrey);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-1),$lastRidx-1)->getAlignment()->applyFromArray($styleRight);
                endif;


                $fromDataCell   = PHPExcel_Cell::stringFromColumnIndex(0).$ridx;
                $toDataCell     = PHPExcel_Cell::stringFromColumnIndex(($lastCidx-1)).($lastRidx);
                $objPHPExcel->getActiveSheet()->getStyle(($fromDataCell.':'.$toDataCell))->applyFromArray($dataBorder);

            }

            if ( $tipo == 'produccion' ) {

                /***************************************
                 * HOJA 1
                 ***************************************/
                $objPHPExcel->setActiveSheetIndex($sheet);
                $objPHPExcel->getActiveSheet()->setTitle('Datos');

                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,1,'Nutrilab S.R.L.');
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx+1,1)->applyFromArray($style);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,2,'Rca. Dominicana 133 c/ Mcal. López');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,3,'Teléfono: (595 21) 223·103');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,4,'Email: nutrilab14@hotmail.com');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,6,'PLANILLA DE PRODUCCION DIARIA');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,7,'NTL-PL-011,2');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,8,'Lote de produccion:');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,8,$fromDate);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,9,'Vencimiento:');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,9,$fromDate);
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->getAlignment()->applyFromArray($styleCenter);
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->applyFromArray($style);
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,7)->getAlignment()->applyFromArray($styleCenter);
                $rHeaderLimit = 11;
                $ridx = $rHeaderLimit;

                /***************************************
                 * Generamos la cabecera
                 ***************************************/
                foreach($data[0] as $col => $value):
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,excel_data_header($col));
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($style);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($styleBgGrey);
                    if($cidx > 1):
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->getAlignment()->setTextRotation(90);
                    endif;  
                    $cidx++;
                endforeach;

                for($ridx=1;$ridx<7;$ridx++){
                    if($ridx<6):
                        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(1,$ridx,$cidx-1,$ridx);
                    else:
                        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,$ridx,$cidx-1,$ridx);
                    endif;
                }
                $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,1,0,5);

                /***************************************
                 * Cargamos los datos
                 ***************************************/
                $lastCidx   = $cidx;
                $ridx       = 12;
                $cidx       = 0;
                $total      = 0;
                foreach($data as $row):
                    foreach ($row as $key => $cell):
                        switch($key):
                            case 'total (gs)'   : $total += $cell; $val =(is_numeric($cell))?formatoMoneda($cell):$cell; break;
                            default             : $val = (is_numeric($cell))?formatoMoneda($cell):$cell; break ;
                        endswitch;
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,$val);
                        if($cidx == $lastCidx-1):
                            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->getAlignment()->applyFromArray($styleRight);
                        endif;
                        $cidx++;
                    endforeach;
                    $lastCidx   = $cidx;
                    $cidx       = 0;
                    $ridx++;
                endforeach;
                $lastRidx = $ridx;
                $ridx     = 12;

                $fromDataCell   = PHPExcel_Cell::stringFromColumnIndex(0).$ridx;
                $toDataCell     = PHPExcel_Cell::stringFromColumnIndex(($lastCidx-1)).($lastRidx-1);
                $objPHPExcel->getActiveSheet()->getStyle(($fromDataCell.':'.$toDataCell))->applyFromArray($dataBorder);

                /***************************************
                 * HOJA 2
                 ***************************************/
                $cidx = 0;
                $sheet++;
                $objPHPExcel->setActiveSheetIndex($sheet);
                $objPHPExcel->getActiveSheet()->setTitle('Detalles');

                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,1,'Nutrilab S.R.L.');
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx+1,1)->applyFromArray($style);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,2,'Rca. Dominicana 133 c/ Mcal. López');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,3,'Teléfono: (595 21) 223·103');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,4,'Email: nutrilab14@hotmail.com');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,6,'PLANILLA DE PRODUCCION DIARIA');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,7,'NTL-PL-011,2');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,8,'Lote de produccion:');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,8,$fromDate);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,9,'Vencimiento:');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,9,$fromDate);
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->getAlignment()->applyFromArray($styleCenter);
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->applyFromArray($style);
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,7)->getAlignment()->applyFromArray($styleCenter);
                $rHeaderLimit = 11;
                $ridx = $rHeaderLimit;

                /***************************************
                 * Generamos la cabecera
                 ***************************************/

                foreach($data_details[0] as $col => $value):
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,excel_data_header($col));
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($style);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($styleBgGrey);
                    $cidx++;
                endforeach;

                for($ridx=1;$ridx<7;$ridx++){
                    if($ridx<6):
                        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(1,$ridx,$cidx-1,$ridx);
                    else:
                        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,$ridx,$cidx-1,$ridx);
                    endif;
                }
                $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,1,0,5);

                /***************************************
                 * Cargamos los datos
                 ***************************************/
                $ridx       = 12;
                $lastCidx   = $cidx;
                $cidx       = 0;
                $total      = 0;
                foreach($data_details as $row):
                    foreach ($row as $key => $cell):
                        switch($key):
                            case 'total (gs)'   : $total += $cell; $val =(is_numeric($cell))?formatoMoneda($cell):$cell; break;
                            default             : $val = (is_numeric($cell))?formatoMoneda($cell):$cell; break ;
                        endswitch;
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,$val);
                        if($cidx == $lastCidx-1):
                            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->getAlignment()->applyFromArray($styleRight);
                        endif;
                        $cidx++;
                    endforeach;
                    $lastCidx   = $cidx;
                    $cidx       = 0;
                    $ridx++;
                endforeach;
                $lastRidx = $ridx;
                $ridx     = 12;

                $fromDataCell   = PHPExcel_Cell::stringFromColumnIndex(0).$ridx;
                $toDataCell     = PHPExcel_Cell::stringFromColumnIndex(($lastCidx-1)).($lastRidx-1);
                $objPHPExcel->getActiveSheet()->getStyle(($fromDataCell.':'.$toDataCell))->applyFromArray($dataBorder);

            }

            if ( $tipo == 'produccion-facturacion' ) {

                /***************************************
                 * HOJA 1
                 ***************************************/
                $objPHPExcel->setActiveSheetIndex($sheet);
                $objPHPExcel->getActiveSheet()->setTitle('Datos');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,1,'Nutrilab S.R.L.');
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx+1,1)->applyFromArray($style);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,2,'Rca. Dominicana 133 c/ Mcal. López');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,3,'Teléfono: (595 21) 223·103');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,4,'Email: nutrilab14@hotmail.com');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,6,'RESUMEN POR INSTITUCION');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,7,'Desde:');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,7,$fromDate);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,8,'Hasta:');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,8,$toDate);
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->getAlignment()->applyFromArray($styleCenter);
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->applyFromArray($style);
                $rHeaderLimit = 10;



                if($tipo_reporte === "RANGO"):

                    $maxColsData = count(get_object_vars($data[0]))-1;
                    for($ridx=1;$ridx<7;$ridx++){
                        if($ridx<6):
                            $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(1,$ridx,$maxColsData,$ridx);
                        else:
                            $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,$ridx,$maxColsData,$ridx);
                        endif;
                    }
                    $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,1,0,5);

                    $ridx = $rHeaderLimit;
                    /***************************************
                     * Generamos la cabecera
                     ***************************************/
                    foreach($data[0] as $col => $value):
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,excel_data_header($col));
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($style);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($styleBgGrey);
                        $cidx++;
                    endforeach;

                    /***************************************
                     * Cargamos los datos
                     ***************************************/
                    $lastCidx   = $cidx;
                    $ridx       = 11;
                    $cidx       = 0;
                    $total      = 0;
                    foreach($data as $row):
                        foreach ($row as $key => $cell):
                            switch($key):
                                case 'total'   : $total += $cell; $val =(is_numeric($cell))?formatoMoneda($cell):$cell; break;
                                default        : $val = (is_numeric($cell))?formatoMoneda($cell):$cell; break ;
                            endswitch;
                            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,$val);
                            if($cidx == $lastCidx-1):
                                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->getAlignment()->applyFromArray($styleRight);
                            endif;
                            $cidx++;
                        endforeach;
                        $lastCidx   = $cidx;
                        $cidx       = 0;
                        $ridx++;
                    endforeach;
                    $lastRidx = $ridx;
                    $ridx     = 11;

                    if($lastCidx > 3):
                        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,$lastRidx,$lastCidx-3,$lastRidx);
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,$lastRidx,'TOTAL GENERAL');
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$lastRidx)->applyFromArray($style);
                        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow($lastCidx-2,$lastRidx,$lastCidx-1,$lastRidx);
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(($lastCidx-2),$lastRidx,formatoMoneda($total));
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-2),$lastRidx)->applyFromArray($style);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-2),$lastRidx)->getAlignment()->applyFromArray($styleRight);
                    else:
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$lastRidx-1)->applyFromArray($style);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-1),$lastRidx-1)->applyFromArray($style);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$lastRidx-1)->applyFromArray($styleBgGrey);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-1),$lastRidx-1)->applyFromArray($styleBgGrey);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-1),$lastRidx-1)->getAlignment()->applyFromArray($styleRight);
                    endif;

                else:

                    $cidx = 0;

                    foreach($data as $institucion => $row):
                        $maxColsData = count($row); break;
                    endforeach;

                    for($ridx=1;$ridx<7;$ridx++){
                        if($ridx<6):
                            $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(1,$ridx,$maxColsData,$ridx);
                        else:
                            $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,$ridx,$maxColsData,$ridx);
                        endif;
                    }
                    $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,1,0,5);

                    /***************************************
                     * Cargamos los datos
                     ***************************************/
                    $lastCidx   = $cidx;
                    $ridx       = 11;
                    $cidx       = 0;

                    foreach($data as $institucion => $datos):

                        /***************************************
                         * Generamos la cabecera
                         ***************************************/
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx-1,excel_data_header($institucion));
                        foreach($datos as $row):
                            foreach($row as $col => $value):
                                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,excel_data_header($col));
                                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($style);
                                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($styleBgGrey);
                                $cidx++;
                            endforeach;
                            break;
                        endforeach;

                        $cidx = 0;
                        $total = 0;
                        $ridx++;

                        foreach($datos as $row):
                            foreach ($row as $key => $cell):
                                switch($key):
                                    case 'subtotal'     : $total += $cell; $val =(is_numeric($cell))?($cell):$cell; break;
                                    default             : $val = (is_numeric($cell))?($cell):$cell; break ;
                                endswitch;
                                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,$val);
                                if($cidx == $lastCidx-1):
                                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->getAlignment()->applyFromArray($styleRight);
                                endif;
                                $cidx++;
                            endforeach;
                            $lastCidx   = $cidx;
                            $cidx       = 0;
                            $ridx++;
                        endforeach;
                        $lastRidx = $ridx;
                        $ridx += 3;

                        if($lastCidx > 3):
                            $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,$lastRidx,$lastCidx-3,$lastRidx);
                            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0,$lastRidx,'TOTAL GENERAL');
                            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$lastRidx)->applyFromArray($style);
                            $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow($lastCidx-2,$lastRidx,$lastCidx-1,$lastRidx);
                            $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(($lastCidx-2),$lastRidx,formatoMoneda($total));
                            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-2),$lastRidx)->applyFromArray($style);
                            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-2),$lastRidx)->getAlignment()->applyFromArray($styleRight);
                        else:
                            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$lastRidx-1)->applyFromArray($style);
                            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-1),$lastRidx-1)->applyFromArray($style);
                            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(0,$lastRidx-1)->applyFromArray($styleBgGrey);
                            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-1),$lastRidx-1)->applyFromArray($styleBgGrey);
                            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow(($lastCidx-1),$lastRidx-1)->getAlignment()->applyFromArray($styleRight);
                        endif;

                    endforeach;

                endif;

                $fromDataCell   = PHPExcel_Cell::stringFromColumnIndex(0).$ridx;
                $toDataCell     = PHPExcel_Cell::stringFromColumnIndex(($lastCidx-1)).($lastRidx-1);
                $objPHPExcel->getActiveSheet()->getStyle(($fromDataCell.':'.$toDataCell))->applyFromArray($dataBorder);

            }

            if ( $tipo == 'trazabilidad' ) {

                /***************************************
                 * HOJA 1
                 ***************************************/
                $objPHPExcel->setActiveSheetIndex($sheet);
                $objPHPExcel->getActiveSheet()->setTitle('Datos');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,1,'Nutrilab S.R.L.');
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx+1,1)->applyFromArray($style);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,2,'Rca. Dominicana 133 c/ Mcal. López');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,3,'Teléfono: (595 21) 223·103');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,4,'Email: nutrilab14@hotmail.com');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,6,'TRAZABILIDAD DE DISTRIBUCION PRIMARIA DE NUTRICION PARENTERAL');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,7,'Nombre del paciente:');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,7,$user->nombre);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,8,'Edad:');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,8,$user->direccion);
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,9,'Continuación:');
                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,9,$user->telefono);
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->getAlignment()->applyFromArray($styleCenter);
                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->applyFromArray($style);
                $rHeaderLimit = 10;

                $maxColsData = count(get_object_vars($data[0]))-1;
                for($ridx=1;$ridx<7;$ridx++){
                    if($ridx<6):
                        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(1,$ridx,$maxColsData,$ridx);
                    else:
                        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,$ridx,$maxColsData,$ridx);
                    endif;
                }
                $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,1,0,5);

                $ridx = $rHeaderLimit;
                /***************************************
                 * Generamos la cabecera
                 ***************************************/
                foreach($data[0] as $col => $value):
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,excel_data_header($col));
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($style);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($styleBgGrey);
                    $cidx++;
                endforeach;

                /***************************************
                 * Cargamos los datos
                 ***************************************/
                $lastCidx   = $cidx;
                $ridx       = 11;
                $cidx       = 0;
                $total      = 0;
                foreach($data as $row):
                    foreach ($row as $key => $cell):
                        switch($key):
                            case 'total'   : $total += $cell; $val =(is_numeric($cell))?formatoMoneda($cell):$cell; break;
                            default        : $val = (is_numeric($cell))?formatoMoneda($cell):$cell; break ;
                        endswitch;
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,$val);
                        if($cidx == $lastCidx-1):
                            $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->getAlignment()->applyFromArray($styleRight);
                        endif;
                        $cidx++;
                    endforeach;
                    $lastCidx   = $cidx;
                    $cidx       = 0;
                    $ridx++;
                endforeach;
                $lastRidx = $ridx;
                $ridx     = 11;

                $fromDataCell   = PHPExcel_Cell::stringFromColumnIndex(0).$ridx;
                $toDataCell     = PHPExcel_Cell::stringFromColumnIndex(($lastCidx-1)).($lastRidx-1);
                $objPHPExcel->getActiveSheet()->getStyle(($fromDataCell.':'.$toDataCell))->applyFromArray($dataBorder);

            }

            if ( $tipo == 'seguimiento' ) {

                if($tipo_institucion == 'FUNDACION'):

                    /***************************************
                     * HOJA 1
                     ***************************************/
                    $objPHPExcel->setActiveSheetIndex($sheet);
                    $objPHPExcel->getActiveSheet()->setTitle('Datos');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,1,'Nutrilab S.R.L.');
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx+1,1)->applyFromArray($style);
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,2,'Rca. Dominicana 133 c/ Mcal. López');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,3,'Teléfono: (595 21) 223·103');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,4,'Email: nutrilab14@hotmail.com');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,6,'SEGUIMIENTO DE PACIENTES DE FUNDACION');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,7,'Desde:');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,7,$fromDate);
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,8,'Hasta:');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,8,$toDate);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->getAlignment()->applyFromArray($styleCenter);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->applyFromArray($style);

                    $cidx = 0;
                    $maxColsData = 0;

                    foreach($data as $institucion => $row):
                        $maxColsData=count($row[0])-1;
                        break;
                    endforeach;

                    for($ridx=1;$ridx<7;$ridx++){
                        if($ridx<6):
                            $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(1,$ridx,$maxColsData,$ridx);
                        else:
                            $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,$ridx,$maxColsData,$ridx);
                        endif;
                    }
                    $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,1,0,5);

                    /***************************************
                     * Cargamos los datos
                     ***************************************/
                    $lastCidx   = $cidx;
                    $ridx       = 11;
                    $cidx       = 0;

                    foreach($data as $institucion => $datos):

                        /***************************************
                         * Generamos la cabecera
                         ***************************************/
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx-1,excel_data_header($institucion));
                        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow($cidx,$ridx-1,$maxColsData,$ridx-1);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx-1)->getAlignment()->applyFromArray($styleCenter);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx-1)->applyFromArray($style);

                        foreach($datos as $row):
                            foreach($row as $col => $value):
                                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,excel_data_header($col));
                                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($style);
                                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($styleBgGrey);
                                $cidx++;
                            endforeach;
                            break;
                        endforeach;

                        $cidx = 0;
                        $total = 0;
                        $ridx++;
                        $firstRidx = $ridx-1;

                        foreach($datos as $row):
                            foreach ($row as $key => $cell):
                                switch($key):
                                    case 'subtotal'     : $total += $cell; $val =(is_numeric($cell))?($cell):$cell; break;
                                    default             : $val = (is_numeric($cell))?($cell):$cell; break ;
                                endswitch;
                                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,$val);
                                if($cidx == $lastCidx-1):
                                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->getAlignment()->applyFromArray($styleRight);
                                endif;
                                $cidx++;
                            endforeach;
                            $lastCidx   = $cidx;
                            $cidx       = 0;
                            $ridx++;
                        endforeach;
                        $lastRidx = $ridx;
                        $ridx += 3;

                        $fromDataCell   = PHPExcel_Cell::stringFromColumnIndex(0).($firstRidx-1);
                        $toDataCell     = PHPExcel_Cell::stringFromColumnIndex(($lastCidx-1)).($lastRidx-1);
                        $objPHPExcel->getActiveSheet()->getStyle(($fromDataCell.':'.$toDataCell))->applyFromArray($dataBorder);

                    endforeach;

                elseif ($tipo_institucion == 'PACIENTE'):

                    /***************************************
                     * HOJA 1
                     ***************************************/
                    $objPHPExcel->setActiveSheetIndex($sheet);
                    $objPHPExcel->getActiveSheet()->setTitle('Datos');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,1,'Nutrilab S.R.L.');
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx+1,1)->applyFromArray($style);
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,2,'Rca. Dominicana 133 c/ Mcal. López');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,3,'Teléfono: (595 21) 223·103');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,4,'Email: nutrilab14@hotmail.com');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,6,'SEGUIMIENTO DE PACIENTE');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,7,'Desde:');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,7,$fromDate);
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,8,'Hasta:');
                    $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx+1,8,$toDate);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->getAlignment()->applyFromArray($styleCenter);
                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,6)->applyFromArray($style);

                    $cidx = 0;
                    $maxColsData = 0;

                    foreach($data as $institucion => $row):
                        $maxColsData=count($row[0])-1;
                        break;
                    endforeach;

                    for($ridx=1;$ridx<7;$ridx++){
                        if($ridx<6):
                            $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(1,$ridx,$maxColsData,$ridx);
                        else:
                            $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,$ridx,$maxColsData,$ridx);
                        endif;
                    }
                    $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow(0,1,0,5);

                    /***************************************
                     * Cargamos los datos
                     ***************************************/
                    $lastCidx   = $cidx;
                    $ridx       = 11;
                    $cidx       = 0;

                    foreach($data as $institucion => $datos):

                        /***************************************
                         * Generamos la cabecera
                         ***************************************/
                        $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx-1,excel_data_header($institucion));
                        $objPHPExcel->getActiveSheet()->mergeCellsByColumnAndRow($cidx,$ridx-1,$maxColsData,$ridx-1);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx-1)->getAlignment()->applyFromArray($styleCenter);
                        $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx-1)->applyFromArray($style);

                        foreach($datos as $row):
                            foreach($row as $col => $value):
                                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,excel_data_header($col));
                                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($style);
                                $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->applyFromArray($styleBgGrey);
                                $cidx++;
                            endforeach;
                            break;
                        endforeach;

                        $cidx = 0;
                        $total = 0;
                        $ridx++;

                        foreach($datos as $row):
                            foreach ($row as $key => $cell):
                                switch($key):
                                    case 'subtotal'     : $total += $cell; $val =(is_numeric($cell))?($cell):$cell; break;
                                    default             : $val = (is_numeric($cell))?($cell):$cell; break ;
                                endswitch;
                                $objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow($cidx,$ridx,$val);
                                if($cidx == $lastCidx-1):
                                    $objPHPExcel->getActiveSheet()->getStyleByColumnAndRow($cidx,$ridx)->getAlignment()->applyFromArray($styleRight);
                                endif;
                                $cidx++;
                            endforeach;
                            $lastCidx   = $cidx;
                            $cidx       = 0;
                            $ridx++;
                        endforeach;
                        $lastRidx = $ridx;
                        $ridx += 3;

                        $fromDataCell   = PHPExcel_Cell::stringFromColumnIndex(0).$ridx;
                        $toDataCell     = PHPExcel_Cell::stringFromColumnIndex(($lastCidx-1)).($lastRidx-1);
                        $objPHPExcel->getActiveSheet()->getStyle(($fromDataCell.':'.$toDataCell))->applyFromArray($dataBorder);

                    endforeach;

                endif;


            }

            /***************************************
             * Generamos la cabecera
             ***************************************/

	        if($tipo == 'produccion'){
                
                // HOJA DATOS
                $objDrawing = new PHPExcel_Worksheet_Drawing();
	            $objDrawing->setName('LogoNutrilab');
	            $objDrawing->setDescription('Logo Nutrilab');
	            $objDrawing->setPath($imgPath. '/logo-reportes.png');
	            $objDrawing->setWidth(79);
	            $objDrawing->setHeight(78);
                $objDrawing->setOffsetX(25);
                $objDrawing->setOffsetY(10);
	            $objDrawing->setResizeProportional(true);
                $objPHPExcel->setActiveSheetIndex(0);
                $objDrawing->setCoordinates(PHPExcel_Cell::stringFromColumnIndex(count(get_object_vars($data[0]))-1).'2');
                $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
                // HOJA DETALLES    
                $objDrawing = new PHPExcel_Worksheet_Drawing();
                $objDrawing->setName('LogoNutrilab');
                $objDrawing->setDescription('Logo Nutrilab');
                $objDrawing->setPath($imgPath. '/logo-reportes.png');
                $objDrawing->setWidth(79);
                $objDrawing->setHeight(78);
                $objDrawing->setOffsetX(25);
                $objDrawing->setOffsetY(10);
                $objDrawing->setResizeProportional(true);
                $objPHPExcel->setActiveSheetIndex(1);
                $objDrawing->setCoordinates(PHPExcel_Cell::stringFromColumnIndex(count(get_object_vars($data_details[0]))-1).'2');
                $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());

            }else{
                $objDrawing = new PHPExcel_Worksheet_Drawing();
                $objDrawing->setName('LogoNutrilab');
                $objDrawing->setDescription('Logo Nutrilab');
                $objDrawing->setPath($imgPath. '/logo-reportes.png');
                $objDrawing->setWidth(79);
                $objDrawing->setHeight(78);
                $objDrawing->setOffsetX(25);
                $objDrawing->setOffsetY(10);
                $objDrawing->setResizeProportional(true);
                $objPHPExcel->setActiveSheetIndex(0);
                $objDrawing->setCoordinates(PHPExcel_Cell::stringFromColumnIndex(0).'1');
                $objDrawing->setWorksheet($objPHPExcel->getActiveSheet());
            }

            /***************************************
             * Seteamos el auto size para cada hoja
             ***************************************/

            PHPExcel_Shared_Font::setAutoSizeMethod(PHPExcel_Shared_Font::AUTOSIZE_METHOD_EXACT);
            foreach ($objPHPExcel->getAllSheets() as $sheet) {
                for ($col = 0; $col <= PHPExcel_Cell::columnIndexFromString($sheet->getHighestDataColumn())-1; $col++) {
                    $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
                    $sheet->calculateColumnWidths();
                }
            }

	        $objPHPExcel->setActiveSheetIndex(0);

            $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
            $objWriter->save($output);

            header("Content-Disposition: attachment; filename=" . basename($output));
            header("Content-Length: " . filesize($output));
            header("Content-Type: application/octet-stream;");
            readfile($output);

        else:
            $this->data['output'] = array('tipo' => 1, 'msg' => ('No se enviaron datos!'));
            $this->session->set_flashdata($this->data['output']);
            redirect($this->agent->referrer());
        endif;

	}

	function test(){
        $data = $this->reportes_model->get_resumen_por_institucion(formatoFechaDB('01/03/2019'),formatoFechaDB('31/03/2019'));

        foreach($data as $instituciones => $datos):
            var_dump($datos[0]);
            break;
        endforeach;
	    echo print_r($data);
    }

}
/* End of file reportes.php */
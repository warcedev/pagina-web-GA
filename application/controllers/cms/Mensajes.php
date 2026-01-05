<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Mensajes extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	mensajes.php
	 * Descripción:	Controlador de mensajes del cms
	 */

	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/mensajes";
	var $modulo			= "mensajes";

	public function __construct()
	{
    	parent::__construct();
		
		// MODELOS
		$this->load->model('articulos_model');
		$this->load->model('usuarios_model');
		$this->load->model('mensajes_model');
		$this->load->model('tags_model');
		$this->load->model('upload_model');
		$this->load->model('galerias_model');
		
		// LIBRERIAS

		// VARIABLES
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Mensajes";
		$this->data['current']		= 'mensajes';
		$this->data['modulo']		= "mensajes";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['tipos']		= $this->articulos_model->get_articulos_type();
		$this->data['cols']			= array( 'id','titulo','fecha','tipo','acciones' );
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['edit']			= false;
		$this->js['view'] 			= false;
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';
		$this->js['base_modulo']	= $this->base_modulo;

		checkPermiso($this->data['current']);
    }

	public function index()
	{
		$this->admin_model->checkLogin();
		$this->data['mensajes'] = $this->mensajes_model->get_mensajes_usuario_bandeja($this->session->userdata('uid'));

		$this->data['js'] = $this->load->view('backend/js/mensajes',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}

	public function enviados()
	{
		$this->admin_model->checkLogin();
		$this->data['mensajes'] = $this->mensajes_model->get_mensajes_usuario_enviados($this->session->userdata('uid'));
		$this->data['js'] = $this->load->view('backend/js/mensajes',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/enviados');
		$this->load->view('backend/inc/footer');
	}

	public function mensajenuevo()
	{
		$this->admin_model->checkLogin();
		$this->data['js'] = $this->load->view('backend/js/mensajes',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/new');
		$this->load->view('backend/inc/footer');
	}

	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->articulos_model->get_data();
	}

	public function enviarmensaje()
	{
		// INICIO SESSION?

		$this->carga_validacion();
		if($this->input->post())
		{

			// PROCESAMOS LOS DATOS DEL FORM
			$debug		= array(
				'fecha_hora_envio' => date('Y-m-d H:i:s'),
				'uid_sender'=>$this->session->userdata('uid'),
			);
			$ex_fields	= array('img-articulo','files','archivos','hour','minute','submit');
			foreach($this->input->post() as $key => $var){
				if(!in_array($key,$ex_fields)){
					switch ($key) {
						case 'tags'			: break;
						case 'to'			: break;
						case 'cc'			: break;
						case 'bcc'			: break;
						default				: $debug[$key]	= $var; break;
					}
				}
			}

			// CREAMOS EL MENSAJE
			$q = $this->mensajes_model->add($debug);

			// PROCESAMOS LOS DESTINATARIOS
			$destinatarios['to'] = $this->get_contactos('to');
			$destinatarios['cc'] = $this->get_contactos('cc');
			$destinatarios['bcc'] = $this->get_contactos('bcc');

			if($q['status']){

				$debug['id'] = $q['id'];

				// CARGAMOS LOS DESTINATARIOS ASOCIADOS AL MENSAJE
				$sender = $this->usuarios_model->get_contacts_by_id($this->session->userdata('uid'));
				$urlMensaje = base_url().$this->base_modulo.'/ver/'.$q['id']; 
				$n = new Notificacion(
					'Nuevo mensaje',
					NULL,
					date('Y-m-d H:i:s'),
					NOTI_MENSAJE,
					NULL,
					$urlMensaje
				);

				foreach($destinatarios as $key => $value):
					foreach($value as $row):
						$contact = array2Object($row);
						$this->mensajes_model->add_usuario_mensaje($q['id'],$contact->id,strtoupper($key));

						// AGREGAMOS LA ENTRADA AL PULL DE NOTIFICACIONES
						$n->setMensaje('Tienes un nuevo mensaje de '.$sender->nombre);
						$n->setUid($contact->id);
						$this->admin_model->add_notificacion($n);

						
					endforeach;
				endforeach;
				
				// CARGA DE ARCHIVOS ADJUNTOS
				$size = array('thumb'=>unserialize(ART_THUMB),'big'=>unserialize(ART_IMG));
				$this->galerias_model->set_galeria($this->modulo,$q['id'],array2Object($size));

				// ENVIAMOS LA NOTIFICACIÓN POR MAIL
				// $this->notificar($destinatarios,$debug);

				$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));

			}else{

				$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));

			}
			$this->session->set_flashdata($this->data['output']);
			redirect($this->agent->referrer());

		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
			$this->index();
		}
	}

	public function nuevo()
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->carga_validacion();
		if($this->input->post())
		{
			if($this->form_validation->run() == FALSE){
				if(cleanMessage(validation_errors())){
					$this->data['output'] = array('tipo'=>1,'msg'=>(cleanMessage(validation_errors())));
				}
				$this->session->set_flashdata($this->data['output']);
				$this->index();
			}else{

				// PROCESAMOS LOS DATOS DEL FORM
				$debug		= array();
				$ex_fields	= array('img-articulo','files','archivos','submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch ($key) {
							case 'tags'			: break;
							case 'to'			: break;
							case 'cc'			: break;
							case 'bcc'			: break;
							default				: $debug[$key]	= $var; break;
						}
					}
				}
				$debug['uid_sender'] = $this->session->userdata('uid');				
				// CREAMOS EL ARTICULO
				$q = $this->articulos_model->add($debug);

				// PROCESAMOS LOS DESTINATARIOS
				
				$destinatarios['to'] = $this->get_contactos('to');
				$destinatarios['cc'] = $this->get_contactos('cc');
				$destinatarios['bcc'] = $this->get_contactos('bcc');

				if($q['status']){

					$debug['id'] = $q['id'];
					
					$size = array('thumb'=>unserialize(ART_THUMB),'big'=>unserialize(ART_IMG));
					$this->galerias_model->set_galeria($this->modulo,$q['id'],array2Object($size));
					
					// ENVIAMOS LA NOTIFICACIÓN POR MAIL
					$this->notificar($destinatarios,$debug);

					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
					$this->session->set_flashdata($this->data['output']);

				}else{

					$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
					$this->session->set_flashdata($this->data['output']);

				}
				// redirect($this->agent->referrer());
				
			}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
			$this->index();
		}
	}

	function carga_validacion()
	{
		// VALIDACION
		$this->form_validation->set_rules('asunto', 'Asunto', 'trim|required');
		$this->form_validation->set_rules('to','Para','trim|required');
		$this->form_validation->set_rules('texto', 'Texto', 'trim|required');
		// FIN VALIDACION
	}

	public function editar($id)
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Mensaje";
		$this->carga_validacion();
		if($this->input->post())
		{
			if($this->form_validation->run() == FALSE){
				if(cleanMessage(validation_errors())){
					$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode(cleanMessage(validation_errors())));
					$this->data['id'] = $id;
			  	}
				$this->session->set_flashdata($this->data['output']);
				$this->load_edit_view();
			}else{
				// PROCESAMOS LOS DATOS DEL FORM
				$debug		= array();
				$meta		= array();
				$ex_fields	= array('submit','hour','minute');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							case 'from'         : $from = $var; break;
							case 'from-when'    : $fromWhen = $var; break;
							case 'to'           : $to = $var; break;
							case 'to-when'      : $toWhen = $var; break;
							case 'tags'					: break;
							case 'tag'					: break;
							case 'titulo'				: $debug[$key]	= ($var); break;
							case 'fecha'				: $debug[$key]	= formatoFechaDB($var); break;
							default							: $debug[$key]	= $var; break;
						}
					}
				}

				// SETEAMOS FECHA DE VALIDADEZ
				$debug['activo_desde'] = formatoFechaDB($from)." ".$fromWhen;
				$debug['activo_hasta'] = formatoFechaDB($to)." ".$toWhen;

				$q = $this->articulos_model->edit($debug,$id);

				// GUARDAMOS LOS DATOS
				if($q['status']){

					// PROCESAMOS LOS TAGS
					$this->tags_model->delete_tags_articulo($id);
					if($this->input->post('tag')){
						foreach($this->input->post('tag') as $tid){
							$this->tags_model->add_tag_articulo($id,$tid);
						}
					}

					$size = array('thumb'=>unserialize(ART_THUMB),'big'=>unserialize(ART_IMG));
					$this->galerias_model->set_galeria($this->modulo,$id,array2Object($size));

					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));

				}else{

					$this->data['output'] = array('tipo'=>1,'msg'=>('Ocurrió un error al actualizar los datos!'));

				}
				$this->session->set_flashdata($this->data['output']);
				redirect($this->agent->referrer());
			}
		}else{
			if(isset($id)){ $this->load_form_data($id); }
			$this->load_edit_view();
		}
	}

	public function load_form_data($id)
	{
		// OBTENEMOS LOS DATOS DEL ITEM A EDITAR
		$q = $this->mensajes_model->get($id);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					switch($key){
						default: $post[$key] = $value; break;
					}
				}
			}
		}
		// OBTENEMOS LOS ITEMS DE LA GALERIA
		$items = $this->galerias_model->get_galeria_tipo($id,$this->modulo);

		$this->js['media']			= $this->data['media'];
		$this->js['base_modulo']	= $this->base_modulo;
		$this->js['archivos']		= $items;
		$this->data['tags']			= $this->tags_model->get_tags_by_articulo($id);
		$this->data['data']			= $post;
		$this->data['items']		= $items;
		$this->data['id'] 			= $id;
	}

	function load_edit_view()
	{
		$this->js['edit'] = true;
		$this->data['js'] = $this->load->view('backend/js/mensajes',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar');
		$this->load->view('backend/inc/footer');
	}

	function load_view()
	{
		$this->js['edit'] = true;
		$this->js['view'] = true;
		$this->data['js'] = $this->load->view('backend/js/mensajes',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/ver');
		$this->load->view('backend/inc/footer');
	}

	function activar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->mensajes_model->set_status($id,1);
		redirect(base_url().$this->base_modulo);
	}

	function desactivar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->mensajes_model->set_status($id,0);
		redirect(base_url().$this->base_modulo);
	}

	function eliminar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		if($this->mensajes_Model->delete($id))
		{
			redirect(base_url().$this->base_modulo);
		}else{
			redirect(base_url().$this->base_modulo);
		}
	}

	//MISCELANEOS

	function ver($id){

		$this->admin_model->checkLogin();
		if($this->mensajes_model->check_mensaje($id)):

			/*************************
			 * marcamos como leido
			 *************************/
			$this->marcarMensajeLeido($id);			

			$this->data['mensaje'] = $this->mensajes_model->get_mensaje($id);
			$this->js['view'] = true;
			$this->js['archivos'] = $this->data['mensaje']->adjuntos;
			$this->data['js'] = $this->load->view('backend/js/mensajes',$this->js,true);
			$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
			$this->load->view('backend/inc/header',$this->data);
			$this->load->view('backend/'.$this->modulo.'/ver');
			$this->load->view('backend/inc/footer');
		else:
			redirect(base_url().$this->base_modulo);
		endif;
	}
	
	function marcarMensajeLeido($mid){
		$pd = array( 'leido'=>'S', 'fecha_hora_lectura'=>date('Y-m-d H:i:s') );
		$this->mensajes_model->edit($pd,$mid);
	}

	function eliminarArchivo(){
		
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		if($this->galerias_model->removeObjeto($this->input->post('key'),'articulos')){
			$output = array('tipo' => 2, 'msg' => ('Elemento correctamente eliminado!'));
		}else{
			$output = array('tipo' => 1, 'msg' => ('Ocurrió un error al eliminar el elemento!'));
		}
		echo json_encode($output);
	}

	function notificar($dest,$postdata)
	{
		if(count($dest) > 0 && count($postdata) > 0 ){

			$params = array2Object($postdata);
			$dest = array2Object($dest);
			$senderUser = $this->usuarios_model->get_contacts_by_id($this->session->userdata('uid'));
			$data = array(
				'name' 		=> NOTI_MSG_NAME,
				'from' 		=> NOTI_FROM,
				'subject' 	=> NOTI_MSG_SUBJECT,
				'title' 	=> NOTI_MSG_TITLE." de ".$senderUser->nombre,
				'body'		=> 'Sigue el siguiente enlace para ver tu bandeja de entrada',
				'action' 	=> array2Object(
					array(
						'url'	=> base_url().'cms/mensajes/view/'.$params->id,
						'label'	=>'Nuevo mensaje'
					)
				)
			);
			$body = $this->load->view('mail/tpl',$data,true);
			$data = array2Object($data);
			$notificado = $this->email_model->send_mail_intranet($dest,$data,$body);
			
			// ---> FIN-MENSAJE
			if($notificado->status){
				$this->data['output'] = array( 'tipo' => 2, 'msg' => NOTI_MSG_OK );
			}else{
				$this->data['output'] = array('tipo' => 1, 'msg' => (NOTI_MSG_ERROR.' '.$notificado->msg));
			}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode(GENERIC_NO_POST));
		}
		
	}

	function get_contactos($field)
	{
		$result = array();
		if ($this->input->post($field)):
			foreach ($this->input->post($field) as $tid) {
				if (strpos($tid, '_') === 0) {
					$tid = substr($tid, 1, strlen($tid) - 1);
					$contacts = $this->usuarios_model->get_contacts_by_dpto($tid);
					foreach ($contacts as $contact) {
						$result[] = array(
							'id' => $contact->id,
							'name' => $contact->nombre,
							'email' => $contact->email
						);
					}
				} else {
					if (strpos($tid, '-') === 0) {
						$tid = substr($tid, 1, strlen($tid) - 1);
						$contacts = $this->usuarios_model->get_contacts_by_grupo($tid);
						foreach ($contacts as $contact) {
							$result[] = array(
								'id' => $contact->id,
								'name' => $contact->nombre,
								'email' => $contact->email
							);
						}
					} else {
						$tid = (int)$tid;
						$user = $this->usuarios_model->get_contacts_by_id($tid);
						$result[] = wrapUser($user);
					}
				}
			}
		endif;
		return $result;
	}
	
	function editarBandeja(){
		if($this->input->post('mid')) {
			$mid = $this->input->post('mid');
			$this->mensajes_model->desactivar_mensajes($mid);
			$this->data['output'] = array('tipo' => 2, 'msg' => utf8_encode(MSG_EDITAR_OK));
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode(GENERIC_NO_POST));
		}
		$this->session->set_flashdata($this->data['output']);
		redirect($this->agent->referrer());
	}

}
/* End of file mensajes.php */

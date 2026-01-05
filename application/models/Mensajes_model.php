<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Mensajes_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	mensajes_model.php
	 * Descripción:	Modelo del modulo de mensajes
	 */

	var $data			= array();
	var $tabla			= "";
	var $base_modulo 	= "";
	var $modulo			= "";

	function __construct()
    {
        parent::__construct();
		
		$this->load->database();
		$this->load->model('galerias_model');
		
		$this->tabla 		= 'mensajes';
		$this->base_modulo	= 'cms/mensajes';
		$this->modulo		= 'mensajes';
    }

	function get_data()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		//'id','codigo','nombre','Imágen','destacado','acciones'
		$sql = sprintf("
			select
				*
			from
				mensajes a
			where
				1
		");
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				foreach($user as $key => $value){
					switch($key){
						case 'acciones':
							if($value == 'S'){
								$value = setActionButtons(base_url().$this->base_modulo,'desactivar',$id,'fa-toggle-off','Desactivar');
							}else{
								$value = setActionButtons(base_url().$this->base_modulo,'activar',$id,'fa-toggle-on','Activar');
							}
							$value .= setActionButtons(base_url().$this->base_modulo,'editar',$id,'fa-pencil','Editar');
							$value .= setActionButtons(base_url().$this->base_modulo,'eliminar',$id,'fa-remove','Eliminar');
							$value = '<div class="center-block">'.$value.'</div>';
							break;
						case 'tipo':
							$value = $this->tags_articulos($id); break;
						default:
							break;
					}
					$valores[]=($value);
					if(!$sw){$columnas[] = array('sTitle'=>$key,'sClass'=>'center');}
				}
				if(!$sw){$sw = true;}
				$data[] = $valores;
			}
		}else{
			$data = array();
		}
		$result_data = array(
			'aaData'=>$data
		);
		return json_encode($result_data);
	}

	function add($postdata)
	{
		$query = $this->db->insert($this->tabla,$postdata);
		return array(
			'id'=>$this->db->insert_id(),
			'status'=>$query
		);
	}

	function get($id)
	{
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla);
		return $query;
	}

	function edit($postdata,$id)
	{
		$this->db->where('id',$id);
		$query = $this->db->update($this->tabla, $postdata);
		return array('status'=>$query);
	}

	function delete($id)
	{
		$this->db->select('id');
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			// ELIMINAMOS LAS GALERIAS ASOCIADAS AL EVENTO
			$ge = $this->galerias_model->check_galeria($id,'mensajes');
			if($ge['status']){
				$this->galerias_model->delete_galeria_asoc($ge['id'],'mensajes');
				$this->galerias_model->delete($ge['id']);
			}
			$this->db->where('id',$id);
			$query = $this->db->delete($this->tabla);
			return $query;
		}else{
			return false;
		}
	}

	function set_status($id,$value)
	{
		$this->db->where('id',$id);
		$data = array( 'activo' => ($value == 0)?'N':'S' );
		$query = $this->db->update($this->tabla,$data);
		return $query;
	}

	// ---> MISCELANEOS - INTEGRACIÓN

	function check_mensaje($id){
		$this->db->where('id',$id);
		$q = $this->db->get($this->tabla);
		return ($q->num_rows() > 0)?true:false;
	}

	function get_mensajes_usuario_enviados($uid){
		$result = array();
		$sql = sprintf("
		select
			*
		from
			mensajes m
		where
			m.activo = 'S'
			and m.uid_sender = %s
		",$uid);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			$result = $this->wrapper_mensajes($q->result());
		}
		return array2Object($result);
	}

	function get_mensajes_usuario_bandeja($uid){
		$result = array();
		$sql = sprintf("
		select
			m.*
		from
			mensajes m,
			mensajes_usuarios mu,
			usuarios u
		where
			m.id = mu.mensajes_id
			and mu.usuarios_id = %s
			and m.activo = 'S'
		group by mu.mensajes_id
			",$uid);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			$result = $this->wrapper_mensajes($q->result());
		}
		return array2Object($result);
	}

	function get_mensajes_no_leidos($uid){
		$result = array();
		$sql = sprintf("
		select
			m.*
		from
			mensajes m,
			mensajes_usuarios mu,
			usuarios u
		where
			m.id = mu.mensajes_id
			and mu.usuarios_id = %s
			and m.activo = 'S'
			and m.leido = 'N'
		group by mu.mensajes_id
			",$uid);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			$result = $this->wrapper_mensajes($q->result());
		}
		return array2Object($result);
	}

	function get_mensaje($id){
		$result = array();
		$sql = sprintf("
		select
			*
		from
			mensajes m
		where
			m.id = %s
			and m.activo = 'S'"
		,$id);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			$result = $this->wrapper_mensajes($q->result(),true);
		}
		return array2Object($result);
	}

	function add_usuario_mensaje($mid,$id,$tipo){
		$data = array(
			'usuarios_id'=>$id,
			'mensajes_id'=>$mid,
			'tipo'=>$tipo
		);
		$q = $this->db->insert('mensajes_usuarios',$data);
		return $q;
	}

	function get_sender($uid){
		return $this->usuarios_model->get_contacts_by_id($uid);
	}

	function get_contacts_by_mid($mid){
		$result = array();
		$this->db->where('mensajes_id',$mid);
		$query = $this->db->get('mensajes_usuarios');
		foreach($query->result() as $contacto):
			$result[strtolower($contacto->tipo)][]=$this->usuarios_model->get_contacts_by_id($contacto->usuarios_id);
		endforeach;
		return $result;
	}

	function desactivar_mensajes($data){
		foreach($data as $mid){
			$this->set_status($mid,'0');
		}
	}

	function wrapper_mensajes($rs,$checkSingle = false){
		$result = array();
		foreach($rs as $m):
			$tse = strtotime($m->fecha_hora_envio);
			$tsl = strtotime($m->fecha_hora_lectura);
			$result[] = array(
				'id'		=> $m->id,
				'asunto'	=> $m->asunto,
				'fecha'		=> date('d/m/Y',$tse),
				'hora'		=> date('H:i:s',$tse),
				'texto'		=> $m->text,
				'today'		=> isToday($m->fecha_hora_envio),
				'leido'		=> ($m->leido === 'S')?date('d/m/Y H:i:s',$tsl):NULL,
				'de'		=> $this->get_sender($m->uid_sender),
				'para'		=> $this->get_contacts_by_mid($m->id),
				'adjuntos'	=> $this->galerias_model->get_galeria_tipo($m->id,$this->modulo)
			);
		endforeach;
		if($checkSingle):
			$result = (count($result)>1)?$result:$result[count($result)-1];
		endif;
		return $result;
	}

	function delete_mensajes_usuario($uid){
	    $this->db->where('usuarios_id',$uid);
	    $query = $this->db->delete('mensajes_usuarios');
	    return $query;
    }

}

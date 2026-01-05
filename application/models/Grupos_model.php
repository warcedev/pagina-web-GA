<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Grupos_model extends CI_Model {
	
	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	departamentos_model.php
	 * Descripción:	Modelo del modulo de departamentos
	 */

	var $data			= array();
	var $tabla			= "";
	var $base_modulo 	= "";
	var $base_modulo_l	= "";
	var $assets			= "";
	var $modulo			= "";
	
	function __construct()
    {
        parent::__construct();
		$this->load->database();
		// MODELOS
		
		// VARIABLES
		$this->tabla 			= 'grupos';
		$this->tabla_secciones 	= "dptos_secciones";
		$this->modulo			= 'grupos';
		$this->base_modulo		= 'cms/grupos';
		$this->base_modulo_l	= 'cms/secciones';
		$this->assets			= $this->admin_model->assets;
    }
	
	function get_data($uid)
	{	
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		$sql = sprintf("
			select 
				
				o.nombre,
				o.id as acciones
			from
				%s as o
			where
				o.id_usuario = %s
		",$this->tabla,$uid);
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['acciones'];
				foreach($user as $key => $value){
					switch($key){
						case 'acciones':
							
							$value .= setActionButtons(base_url().$this->base_modulo,'editar',$id,'fa-pencil','Editar');
							$value .= setActionButtons(base_url().$this->base_modulo,'eliminar',$id,'fa-remove','Eliminar');
							$value = '<div class="center-block">'.$value.'</div>';		
							break;
						case 'logo':
							$file 	= (strlen($value) > 0)?$value:'default.jpg'; 
							$path 	= sprintf('%smedia/%s/%s',$this->assets,$this->modulo,$file);
							$value 	= sprintf('<img src="%s" />',$path);
							break;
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

	function get_users($id)
	{
		
		$sql = sprintf("
		select 
		  t.id_usuarios,
		  u.nombre,
		  u.apellido
		from 
		  grupos_usuarios t, 
		  usuarios u  
	  	where 
	  		t.id_usuarios = u.id and t.id_grupos = %s",
			$id
		);
		$query = $this->db->query($sql);
		return $query->result();
	}
	
	function edit($postdata,$id)
	{	
		$this->db->where('id',$id);
		$query = $this->db->update($this->tabla, $postdata); 
		return $query;
	}
	
	function delete($id)
	{
		$this->db->select('id');
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			$this->db->where('id',$id);
			$query = $this->db->delete($this->tabla);
			return $query;
		}else{
			return false;		
		}
	}

	function delete_users($id)
	{
		$this->db->select('id_grupos');
		$this->db->where('id_grupos',$id);
		$query = $this->db->get('grupos_usuarios');
		if($query->num_rows() > 0){
			$this->db->where('id_grupos',$id);
			$query = $this->db->delete('grupos_usuarios');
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

	function clean_dpto_img($id,$field)
	{
		$sql = sprintf("select %s as file from %s where id = %s", $field, $this->tabla, $id );
		$q = $this->db->query($sql);
		$q = $q->result();
		$q[0]->file;	
	}

	function get_total_items(){
		$result = 0;
		$sql = "select count(*) total from dptos";
		$query = $this->db->query($sql);
		foreach($query->result() as $row){
			$result = $row->total;
		}
		return $result;
	}

	function get_dptos_by_search($squery)
	{
		$data = array();
		$sql = " select d.* from ".$this->tabla." d where d.activo = 'S' and ( d.descripcion like '%".$squery."%' or d.nombre like '%".$squery."%' ) order by d.nombre, d.descripcion asc";
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$data[]=array(
					'id'=>$row->id,
					'descripcion'=>$row->descripcion,
					'name'=>$row->nombre
				);
			}
		}
		return array('items'=>$data,'total_count'=>$this->get_total_items());
	}
	
	function get_departamentos(){
		$data = array();
		$this->db->where('activo','S');
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$data[]=array(
					'id'=>$row->id,
					'descripcion'=>$row->descripcion,
					'name'=>$row->nombre
				);
			}
		}
		return array2Object($data);
	}

	function get_departamentos_user($uid)
	{
		$data = array();
		$sql = sprintf("select d.* from dptos d, usuarios_departamentos ud where d.id = ud.dptos_id and ud.usuarios_id = %s",$uid);
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$data[] = array(
					'id' => $row->id,
					'descripcion' => $row->descripcion,
					'name' => $row->nombre
				);
			}
		}
		return array2Object($data);
	}

	function delete_grupos_usuario($uid)
	{
		$this->db->where('usuarios_id',$uid);
		$q = $this->db->delete('grupos_usuarios');
		return $q;
	}

	function add_users($mid,$uid)
	{
		
			$pd = array(
				'id_usuarios'=>$uid,
				'id_grupos'=>$mid
			);
			$q = $this->db->insert('grupos_usuarios',$pd);
		
	}

	function check_departamento_usuario($uid,$mid)
	{
		$this->db->where('usuarios_id',$uid);
		$this->db->where('dptos_id',$mid);
		$q = $this->db->get('usuarios_departamentos');
		return ($q->num_rows() > 0)?true:false;
	}
	
}
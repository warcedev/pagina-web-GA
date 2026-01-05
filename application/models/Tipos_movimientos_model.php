<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Tipos_movimientos_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	tipos_movimientos_model.php
	 * Descripción:	Modelo del modulo de tipos de movimientos de stock
	 */

	var $data			= array();
	var $tabla			= "";
	var $base_modulo 	= "";

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->tabla 		= 'tipos_movimientos';
		$this->base_modulo	= 'cms/tipos_movimientos';
	}

	function get_data()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		$sql = sprintf("
			select 
				c.id,
				c.descripcion,
				c.activo as acciones
			from
				%s as c
			where
				1
				
		",$this->tabla);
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
		return $query;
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

	function set_status($id,$value)
	{
		$this->db->where('id',$id);
		$data = array( 'activo' => ($value == 0)?'N':'S' );
		$query = $this->db->update($this->tabla,$data);
		return $query;
	}

	// ---> MISCELANEOS - INTEGRACIÓN

	function get_tipos_movimientos()
	{
		$this->db->where('activo','S');
		$this->db->order_by('descripcion','asc');
		$query = $this->db->get($this->tabla);
		return $query->result();
	}

    function get_nombre_tipo_movimiento($id){
        $this->db->select('descripcion');
        $this->db->where('id',$id);
        $query = $this->db->get($this->tabla);
        $query = $query->result();
        return $query[0]->descripcion;
    }

    function get_tipo_movimiento($nombre){
        $this->db->select('id');
        $this->db->where('descripcion',$nombre);
        $query = $this->db->get($this->tabla);
        $query = $query->result();
        return $query[0]->id;
    }

}
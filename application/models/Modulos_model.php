<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @property $db
 * @property $load
 */
class Modulos_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	modulos_model.php
	 * Descripción:	Modelo del modulo de modulos
	 */

	var $data			= array();
	var $tabla			= "";
	var $base_modulo 	= "";

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->tabla 		= 'modulos';
		$this->base_modulo	= 'cms/modulos';
	}

	function get_data()
	{
		//inicializamos las variables
		$data = array();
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
							$value .= setActionButtons(base_url().$this->base_modulo,'editar',$id,'fa-pen','Editar');
							$value .= setActionButtons(base_url().$this->base_modulo,'eliminar',$id,'fa-trash','Eliminar');
							$value = '<div class="center-block">'.$value.'</div>';
							break;
						default:
							break;
					}
					$valores[]=($value);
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
        return $this->db->insert($this->tabla,$postdata);
	}

	function get($id)
	{
		$this->db->where('id',$id);
        return $this->db->get($this->tabla);
	}

	function edit($postdata,$id)
	{
		$this->db->where('id',$id);
        return $this->db->update($this->tabla, $postdata);
	}

	function delete($id)
	{
		$this->db->select('id');
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			$this->db->where('id',$id);
            return $this->db->delete($this->tabla);
		}else{
			return false;
		}
	}

	function set_status($id,$value)
	{
		$this->db->where('id',$id);
		$data = array( 'activo' => ($value == 0)?'N':'S' );
        return $this->db->update($this->tabla,$data);
	}

	function add_modulo_usuario($uid,$mid)
	{
		if(!$this->check_modulo_usuario($uid,$mid)){
			$pd = array(
				'usuarios_id'=>$uid,
				'modulos_id'=>$mid
			);
			$q = $this->db->insert('usuarios_modulos',$pd);
		}
	}

	function delete_modulos_usuario($uid)
	{
	    $this->db->where('usuarios_id',$uid);
        return $this->db->delete('usuarios_modulos');
	}

	function delete_usuarios_($tid)
	{
		$this->db->where('tipos_articulos_id',$tid);
        return $this->db->delete('tags_articulos');
	}

	function check_modulo_usuario($uid,$mid)
	{
		$this->db->where('usuarios_id',$uid);
		$this->db->where('modulos_id',$mid);
		$q = $this->db->get('usuarios_modulos');
		return $q->num_rows() > 0;
	}

	// ---> MISCELANEOS - INTEGRACIÓN

    function get_total_items(){
        $result = 0;
        $sql = "select count(*) total from $this->tabla";
        $query = $this->db->query($sql);
        foreach($query->result() as $row){
            $result = $row->total;
        }
        return $result;
    }

	function get_modulos()
	{
		$this->db->where('activo','S');
		$this->db->order_by('descripcion','asc');
		$query = $this->db->get($this->tabla);
		return $query->result();
	}

	function set_permiso_usuario($uid,$mid)
	{
		$this->db->where('usuarios_id',$uid);
		$this->db->where('modulos_id',$mid);
		$data = array(
			'leer' => 'S',
			'borrar' => 'N',
			'crear' => 'N'
		);
        return $this->db->update('usuarios_modulos',$data);
	}

	function set_permisos_modulo_usuario($uid,$mid,$data)
	{
		$this->db->where('usuarios_id',$uid);
		$this->db->where('modulos_id',$mid);
        return $this->db->update('usuarios_modulos',$data);
	}

	function get_modulos_by_usuario($uid)
	{
		$sql = sprintf("
		select 
		  t.id,
		  t.descripcion,
		  ta.leer,
		  ta.crear,
		  ta.borrar 
		from 
		  modulos t, 
		  usuarios_modulos ta 
	  	where 
	  		t.id = ta.modulos_id and ta.usuarios_id = %s",
			$uid
		);
		$query = $this->db->query($sql);
		return $query->result();
	}

	function get_modulos_by_usuario_array($uid)
	{
		$data = array();
		$sql = sprintf("
		select 
		  t.id,
		  t.descripcion 
		from 
		  modulos t, 
		  usuarios_modulos ta 
	  	where 
	  		t.id = ta.modulos_id and ta.usuarios_id = %s",
			$uid
		);
		$query = $this->db->query($sql);
		foreach($query->result() as $row):
			$data[]=$row->id;
		endforeach;
		return $data;
	}

	function get_modulos_usuario($uid)
	{
		$data = array();
		$sql = sprintf("
		select 
		  t.id,
		  t.nombre,
		  t.descripcion,
		  ta.leer,
		  ta.borrar,
		  ta.crear 
		from 
		  modulos t, 
		  usuarios_modulos ta 
	  	where 
	  		t.id = ta.modulos_id and ta.usuarios_id = %s",
			$uid
		);
		$query = $this->db->query($sql);
		foreach($query->result() as $row):
			$data[$row->nombre]= array(	'leer' => $row->leer, 
										'borrar' => $row->borrar,
										'crear' => $row->crear);
		endforeach;
		return $data;
	}

    function get_modulos_by_search($squery)
    {
        $data = array();
        $this->db->like('descripcion',$squery);
        $this->db->where('activo','S');
        $this->db->order_by('descripcion','asc');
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
        return array('items'=>$data,'total_count'=>$this->get_total_items());
    }

}
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Marcas_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	Marcas_model.php
	 * Descripción:	Modelo del modulo de marcas
	 */

	var $data			= array();
	var $tabla			= "";
	var $base_modulo 	= "";

	function __construct()
	{
		parent::__construct();
		$this->load->database();
        $this->load->model('galerias_model');
		$this->tabla 		= 'marcas';
		$this->base_modulo	= 'cms/marcas';
	}

	function get_data()
	{
		$columnas = array();
		$sw = false;
		$sql = sprintf("
			select 
				c.id,
				c.nombre,
				c.descripcion,
				c.activo as acciones
			from
				%s c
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
            // ELIMINAMOS LAS GALERIAS ASOCIADAS AL EVENTO
            $ge = $this->galerias_model->check_galeria($id,'marcas');
            if($ge['status']){
                $this->galerias_model->delete_galeria_asoc($ge['id'],'marcas');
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

	function add_marca_producto($idMarca,$idProducto)
	{
		if(!$this->check_marca_producto($idMarca,$idProducto)){
			$pd = array(
				'marcas_id'=>$idMarca,
				'productos_id'=>$idProducto
			);
			$q = $this->db->insert('productos_marcas',$pd);
		}
	}

    function add_marca_usuario($idMarca,$idUsuario)
    {
        if(!$this->check_marca_usuario($idMarca,$idUsuario)){
            $pd = array(
                'marcas_id'=>$idMarca,
                'usuarios_id'=>$idUsuario
            );
            $q = $this->db->insert('marcas_usuarios',$pd);
        }
    }

	function delete_productos_marca($idMarca)
	{
		$this->db->where('marcas_id',$idMarca);
		$q = $this->db->delete('productos_marcas');
		return $q;
	}

    function delete_marcas_producto($idProducto)
    {
        $this->db->where('productos_id',$idProducto);
        $q = $this->db->delete('productos_marcas');
        return $q;
    }

    function delete_marcas_usuario($idUsuario)
    {
        $this->db->where('usuarios_id',$idUsuario);
        $q = $this->db->delete('marcas_usuarios');
        return $q;
    }

	function check_marca_producto($idMarca,$idProducto)
	{
		$this->db->where('marcas_id',$idMarca);
		$this->db->where('productos_id',$idProducto);
		$q = $this->db->get('productos_marcas');
		return ($q->num_rows() > 0)?true:false;
	}

    function check_marca_usuario($idMarca,$idUsuario)
    {
        $this->db->where('marcas_id',$idMarca);
        $this->db->where('usuarios_id',$idUsuario);
        $q = $this->db->get('marcas_usuarios');
        return ($q->num_rows() > 0)?true:false;
    }

	// ---> MISCELANEOS - INTEGRACIÓN

	function get_marcas()
	{
		$this->db->where('activo','S');
		$this->db->order_by('nombre','asc');
		$query = $this->db->get($this->tabla);
		return $query->result();
	}

	function get_marcas_by_producto($idProducto)
	{
		$sql = sprintf("
		select 
		  m.id,
		  m.nombre,
		  m.descripcion
		from 
		  marcas m, 
		  productos_marcas pm 
	  	where 
	  		m.id = pm.marcas_id and pm.productos_id = %s",
			$idProducto
		);
		$query = $this->db->query($sql);
		return $query->result();
	}

    function get_marcas_by_usuario($idUsuario)
    {
        $sql = sprintf("
		select 
		  m.id,
		  m.nombre,
		  m.descripcion
		from 
		  marcas m, 
		  marcas_usuarios mu 
	  	where 
	  		m.id = mu.marcas_id and mu.usuarios_id = %s",
            $idUsuario
        );
        $query = $this->db->query($sql);
        return $query->result();
    }

    function get_marcas_producto($idProducto)
    {
        $r = array();
        $sql = sprintf("
		select 
		  m.id 
		from 
		  marcas m, 
		  productos_marcas pm
	  	where 
	  		m.id = pm.marcas_id and pm.productos_id = %s",
            $idProducto
        );
        $query = $this->db->query($sql);
        foreach($query->result() as $row):
            $r[] = $row->id;
        endforeach;
        return $r;
    }

	function get_marcas_by_search($squery)
	{
		$data = array();
		$this->db->like('nombre',$squery);
		$this->db->where('activo','S');
		$this->db->order_by('nombre','asc');
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$data[]=array(
					'id'=>$row->id,
					'descripcion'=>$row->nombre,
                    'name'=>$row->nombre
				);
			}
		}
        return array('items'=>$data,'total_count'=>$this->get_total_items());
	}

    function get_total_items(){
        $result = 0;
        $sql = "select count(*) total from $this->tabla";
        $query = $this->db->query($sql);
        foreach($query->result() as $row){
            $result = $row->total;
        }
        return $result;
    }

}
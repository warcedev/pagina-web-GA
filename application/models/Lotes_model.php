<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Lotes_model extends CI_Model {
	
	/**
	 * Autor: 		Sebastian Rojas para KANVAS
	 * Archivo: 	lotes_model.php
	 * Descripción:	Modelo del modulo de lotes
	 */
	
	var $data			= array();
	var $tabla			= "";
	var $tabla_p		= "";
	var $base_modulo 	= "";
	var $base_modulo_l	= "";
	var $assets			= "";
	var $modulo			= "";
	
	function __construct()
    {
        parent::__construct();
		$this->load->database();

		//MODELOS

		//VARIABLES
		$this->tabla 			= 'lotes_productos';
		$this->tabla_p 			= 'lotes_pedidos';
		$this->modulo			= 'lotes';
		$this->base_modulo		= 'cms/lotes';
		$this->assets			= $this->admin_model->assets;
    }
	
	function get_data()
	{	
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		// 'id','descripcion','telefono','apertura','cierre','servicios','acciones'
		$sql = sprintf("
			select 
				o.id,
				o.lote,
				(select nombre from productos p where p.id = o.productos_id) as producto,
				o.productos_id,
				o.cantidad,
				o.vencimiento,
				o.activo as acciones
			from
				%s o
		",$this->tabla);

		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				$pid = $user['productos_id'];
				foreach($user as $name => $value){
					switch($name){
						case 'acciones':
							if($value == 'S'){
								$value = setActionButtons(base_url().$this->base_modulo,'desactivar',$id,'fa-toggle-off','Desactivar');
							}else{
								$value = setActionButtons(base_url().$this->base_modulo,'activar',$id,'fa-toggle-on','Activar');
							}
							//$value .= setActionButtons(base_url().$this->base_modulo,'editar',$id,'fa-pencil','Editar');
							$value .= setActionButtons(base_url().$this->base_modulo,'eliminar',$id,'fa-remove','Eliminar');
							$value = '<div class="center_btn">'.$value.'</div>';		
							break;
						case 'producto':
							$value = sprintf('<a href="%sproductos/ver/%s" >%s</a>',base_url(),$pid,$value);
							break;
						case 'productos_id':
							$value = null;
							break;
						case 'value':
							$value = sprintf('<span class="editable" data-mode="inline" data-type="text" id="opcion[%s]" data-pk="%s">%s</span>',$id,$id,$value);
						default:							
							break;
					}
					if ($value!=null) {
						$valores[]=$value;
					}
					

					if(!$sw){$columnas[] = array('sTitle'=>$name,'sClass'=>'center');}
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
	
	function get_datap()
	{	
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		// 'id','descripcion','telefono','apertura','cierre','servicios','acciones'
		$sql = sprintf("
			select 
				o.id,
				o.lote,
				o.pedidos_cab_id,
				o.cantidad,
				o.vencimiento,
				o.activo as acciones
			from
				%s o
		",$this->tabla_p);

		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				$pid = $user['productos_id'];
				foreach($user as $name => $value){
					switch($name){
						case 'acciones':
							if($value == 'S'){
								$value = setActionButtons(base_url().$this->base_modulo,'desactivar',$id,'fa-toggle-off','Desactivar');
							}else{
								$value = setActionButtons(base_url().$this->base_modulo,'activar',$id,'fa-toggle-on','Activar');
							}
							//$value .= setActionButtons(base_url().$this->base_modulo,'editar',$id,'fa-pencil','Editar');
							$value .= setActionButtons(base_url().$this->base_modulo,'eliminar',$id,'fa-remove','Eliminar');
							$value = '<div class="center_btn">'.$value.'</div>';		
							break;
						case 'producto':
							$value = sprintf('<a href="%sproductos/ver/%s" >%s</a>',base_url(),$pid,$value);
							break;
						case 'pedidos_cab_id':
							$value = null;
							break;
						case 'value':
							$value = sprintf('<span class="editable" data-mode="inline" data-type="text" id="opcion[%s]" data-pk="%s">%s</span>',$id,$id,$value);
						default:							
							break;
					}
					if ($value!=null) {
						$valores[]=$value;
					}
					

					if(!$sw){$columnas[] = array('sTitle'=>$name,'sClass'=>'center');}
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
            'status'=>$query,
            'id'=>$this->db->insert_id()
        );
	}

	function get($id)
	{
		$sql = sprintf("
		  SELECT 
			id, 
			name, 
			value, 
			activo 
		  FROM 
		  	opciones 
		  WHERE 
		  	id = %s", 
			$id
		);
		$query = $this->db->query($sql);

		return $query;
	}
	
	function edit($postdata,$id)
	{	
		$this->db->where('id',$id);
		$sql = sprintf("
			update opciones set 
				name = '%s', 
				value = '%s'
			WHERE 
				id = %s
			",
			$postdata['name'],
			$postdata['value'],
			$id
		);
		$query = $this->db->query($sql);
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
	
	// INTEGRACION

	function get_lote($oid){
		$r = [];
		$sql = sprintf("SELECT id, name, value FROM %s WHERE id = %s",$this->tabla,$oid);
		$query = $this->db->query($sql);
		foreach($query->result() as $row){
			foreach($row as $name => $val){
				$r[$name]=$val;
			}
		}
		return $r;
	}

	function get_cantidad_lote($lote,$pid){
        $r = 0;
	    $this->db->where('lote',$lote);
        $this->db->where('productos_id',$pid);
        $q = $this->db->get($this->tabla);
        if($q->num_rows() > 0){
            $q = $q->result();
            $r = $q[0]->cantidad;
        }
        return $r;
    }

    function check_lote($lote,$pid){
	    $this->db->where('lote',$lote);
	    $this->db->where('productos_id',$pid);
	    $q = $this->db->get($this->tabla);
	    $r = $q->result();
	    return ($q->num_rows() > 0)?$r[0]->id:false;
    }

	function add_lote($postdata)
    {
        $pd = array2Object($postdata);
        $data_lote = $this->check_lote($pd->lote,$pd->productos_id);
        if(!$data_lote){
            $query = $this->db->insert($this->tabla,$postdata);
            $r = array(
                'status'=>$query,
                'id'=>$this->db->insert_id()
            );
        }else{
            $cantidad_lote = $this->get_cantidad_lote($pd->lote,$pd->productos_id);
            $this->db->where('lote',$pd->lote);
            $this->db->where('productos_id',$pd->productos_id);
            $data = array(
                'cantidad'=>$cantidad_lote+$pd->cantidad
            );
            $query = $this->db->update($this->tabla,$data);
            $r = array(
                'status'=>$query,
                'id'=>$data_lote
            );
        }
        return $r;
    }

    function get_lotes_producto($pid)
    {
        $this->db->where('productos_id', $pid);
        $this->db->where('activo', 'S');
        $query = $this->db->get($this->tabla);
        $r = array();
        foreach ($query->result() as $row):
            $r[] = $row;
        endforeach;
        return $r;
    }

}
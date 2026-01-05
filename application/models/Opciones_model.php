<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Opciones_model extends CI_Model {
	
	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	opciones_model.php
	 * Descripción:	Modelo del modulo de opciones
	 */
	
	var $data			= array();
	var $tabla			= "";
	var $tabla_lineas	= "";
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
		$this->tabla 			= 'opciones';
		$this->modulo			= 'opciones';
		$this->base_modulo		= 'cms/opciones';
		$this->assets			= $this->admin_model->assets;
    }
	
	function action_icon($a,$b,$c,$d,$e)
	{
		// a:base_url
		// b:action
		// c:id
		// d:icon
		$result = sprintf('
		<a class="ui-boton ui-button ui-widget ui-state-default ui-corner-all ui-button-icon-only" href="%s/%s/%s" role="button" title="%s">
		<span class="ui-button-icon-primary ui-icon %s"></span>
		<span class="ui-button-text">%s</span>
		</a>			   
		',$a,$b,$c,$e,$d,$e);
		return $result;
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
				o.name,
				o.value,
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
						case 'value':
							$value = sprintf('<span class="editable" data-mode="inline" data-type="text" id="opcion[%s]" data-pk="%s">%s</span>',$id,$id,$value);
						default:							
							break;
					}
					$valores[]=($value);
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
		//$query = $this->db->insert($this->tabla,$postdata);
		$sql = sprintf("insert into opciones (name, value) values(
			'%s',
			'%s'
			)",
			$postdata['name'],
			$postdata['value']
		);
		$query = $this->db->query($sql);
		return array('status'=>$query);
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

	function get_opcion($oid){
		$r = [];
		$sql = sprintf("
		  SELECT 
			id, 
			name, 
			value
		  FROM 
		  	opciones 
		  WHERE 
		  	id = %s",
			$oid
		);
		$query = $this->db->query($sql);
		foreach($query->result() as $row){
			foreach($row as $name => $val){
				$r[$name]=$val;
			}
		}
		return $r;
	}

	function get_opcion_by_name($name){
		$r = [];
		$sql = sprintf("
		  SELECT 
			id, 
			name, 
			value
		  FROM 
		  	opciones 
		  WHERE 
		  	name = '%s'",
			$name
		);
		$query = $this->db->query($sql);
		foreach($query->result() as $row){
			$r = $row;
		}
		return $r;
	}

    function get_opciones_grupo($group){
        $r = [];
        $sql = "
		  SELECT 
			id, 
			name, 
			value
		  FROM 
		  	opciones 
		  WHERE 
		  	name like '%$group%'
        ";
        $query = $this->db->query($sql);
        return $query->result();
    }
	
	function get_opciones(){
		$result = [];
		$this->db->where('activo','S');
		$query = $this->db->get('opciones');
		foreach($query->result() as $row):
			$result[$row->name] = $row->value;
		endforeach;
		return array2Object($result);
	}

	function set_opcion($oid,$value){
		$result = array(
			'status'=>false,
			'msg'=>'Opción no actualizada'
		);
		$sql = sprintf("
		  UPDATE opciones SET 
			value = '%s'
		  WHERE 
		  	id = %s",
			$value,
			$oid
		);
		$query = $this->db->query($sql);
		if($query){
			$result = array(
				'status'=>true,
				'msg'=>'Opción actualizada'
			);
		}
		return $result;
	}

}
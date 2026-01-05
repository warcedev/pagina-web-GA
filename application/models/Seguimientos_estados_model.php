<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Seguimientos_estados_model extends CI_Model {
	
	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	seguimientos_estados_model.php
	 * Descripción:	Modelo del modulo de estados de seguimientos
	 */

	var $data			= array();
	var $tabla			= "";
    var $tabla_pedidos	= "";
    var $tabla_estado	= "";
	var $base_modulo 	= "";
	var $assets			= "";
	var $modulo			= "";
	
	function __construct()
    {
        parent::__construct();
		$this->load->database();
		// MODELOS
		
		// VARIABLES
		$this->tabla 			= 'seguimientos_estados';
        $this->tabla_pedidos	= 'seguimientos_pedidos';
        $this->tabla_estados	= 'estados';
		$this->modulo			= 'seguimientos_estados';
		$this->base_modulo		= 'cms/seguimientos_estados';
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
		$sql = sprintf("
			select 
				o.id,
				o.descripcion,
				o.activo as acciones
			from
				%s as o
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
								$value = $this->action_icon(base_url().$this->base_modulo,'desactivar',$id,'ui-icon-cancel','Desactivar');
							}else{
								$value = $this->action_icon(base_url().$this->base_modulo,'activar',$id,'ui-icon-check','Activar');
							}
							$value .= $this->action_icon(base_url().$this->base_modulo,'editar',$id,'ui-icon-pencil','Editar');
							$value .= $this->action_icon(base_url().$this->base_modulo,'eliminar',$id,'ui-icon-minus','Eliminar');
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

    /*********************************
     * SEGUIMIENTO ESTADOS PEDIDOS
     *********************************/

    function addSeguimientoPedido($postdata)
    {
        $query = $this->db->insert($this->tabla_pedidos,$postdata);
        return array(
            'id'=>$this->db->insert_id(),
            'status'=>$query
        );
    }

    function deleteSeguimientosPedido($pid)
    {
        $this->db->where('pid',$pid);
        $query = $this->db->delete($this->tabla_pedidos);
        return $query;
    }

    function getSeguimientoPedido($pid)
    {
        $sql = sprintf("select s.*,e.nombre as tag from seguimientos_pedidos s, estados e where s.id_estados_nuevo = e.id and s.pid = %s", $pid);
        $query = $this->db->query($sql);
        return $query->result();
    }

    function getEstadoPedido($pid)
    {
        $sql = sprintf("select s.id,s.id_estados_nuevo as estado_actual from seguimientos_pedidos s where s.pid = %s order by s.id desc limit 1", $pid);
        $query = $this->db->query($sql);
        $r = $query->result();
        return ($query->num_rows() > 0)?$r[0]->estado_actual:DEFAULT_STATUS_ID;
    }

    /*********************************
     * INTEGRACION
     *********************************/

    function get_estados()
	{
		$this->db->where('activo','S');
		$query = $this->db->get($this->tabla);
		return $query->result();	
	}

	function get_nombre_estado($id){
        $this->db->where('activo','S');
        $this->db->where('id',$id);
        $query = $this->db->get($this->tabla_estados);
        $r = $query->result();
        return $r[0]->nombre;
    }

	
}

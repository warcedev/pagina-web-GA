<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Sliders_model extends CI_Model {
	
	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	sliders_model.php
	 * Descripción:	Modelo del modulo de sliders
	 */
	var $data			= array();
	var $tabla			= ""; 
	var $base_modulo 	= "";
	var $modulo			= "";
	var $media			= "";
	
	function __construct()
    {
        parent::__construct();
		$this->load->database();
		$this->tabla 		= 'galerias';
		$this->base_modulo	= 'cms/sliders'; 
		$this->modulo		= 'sliders';
		$this->media		= base_url().'assets/media/';
    }
	
	function get_data()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		//'id','codigo','nombre','Imágen','destacado','acciones'
		$sql = sprintf("
			select 
				g.id as id,
				g.orden as orden,
				g.titulo as titulo,
				g.descripcion as descripcion,
				( select count(*) from galerias_objetos go where go.galerias_id = g.id ) as items,
				g.activo as acciones
			from 
				galerias g, 
				tipos_galerias tg
			where
				g.tipos_galerias_id = tg.id and
				tg.descripcion = 'SLIDERS'
			order by g.orden ASC 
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
						case 'orden':
							$value = sprintf('<input type="number" name="orden[%s]" id="orden_%s" value="%s">',$id,$id,$value);
							break;
						case 'items':
							$url = base_url().$this->base_modulo.'/editar';
							$value = sprintf('<a href="%s/%s">%s</a>',$url,$id,$value);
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
		return array('status'=>$query);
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
	
	function get_categorias_type($type)
	{
		$r = array();
		$this->db->where('parent',$type);
		$this->db->where('activo','S');
		$query = $this->db->get($this->tabla);
		foreach($query->result() as $row){
			$r[] = array('cat'=> $row, 'subs'=> $this->get_categorias_childs($row->id));
		}
		return $r;
	}
	
	function get_categorias_childs($parent)
	{
		$this->db->where('parent',$parent);
		$this->db->where('activo','S');
		$query = $this->db->get($this->tabla);
		return ($query->num_rows() > 0)?$query->result():NULL;
	}
	
	// ---> MISCELANEOS - INTEGRACIÓN
	
	function get_slider_by_title($title)
	{
		$r = array();
		$sql = sprintf("
			select 
				o.* 
			from 
				objetos o, 
				galerias g, 
				galerias_objetos go 
			where 
				g.id = go.galerias_id and
				o.id = go.objetos_id and
				upper(g.titulo) = upper('%s') 
		",$title);
		$q = $this->db->query($sql);
		foreach($q->result() as $row){
			$item = array();
			foreach($row as $key => $val){
				switch($key){
					case 'meta'	: $item[$key]=json_decode($val,true); break;
					case 'src'	: $item[$key]=$this->media.'sliders/'.$val; break;
					default		: $item[$key]=$val;break;
				}
			}
			$r[] = $item;
		}
		return $r;
	}

	function get_slider_by_type($type)
	{
		$r = array();
		$sql = sprintf("
			select
				g.id,
				g.titulo as nombre
			from
				galerias g,
				tipos_galerias tg
			where
				g.tipos_galerias_id = tg.id and
				g.activo = 'S' and
				lower(tg.descripcion) = lower('%s')
			order by g.orden asc
		",$type);
		$q = $this->db->query($sql);
		foreach($q->result() as $row){
			$r[$row->nombre]=$this->get_slider_by_title($row->nombre);
		}
		return $r;
	}
	
}
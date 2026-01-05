<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Calendarios_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	calendarios_model.php
	 * Descripción:	Modelo del modulo de calendarios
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
		$this->tabla 		= 'calendarios';
		$this->base_modulo	= 'cms/calendarios';
		$this->modulo		= 'calendarios';
    }

	function get_data()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		//'id','codigo','nombre','Imágen','destacado','acciones'
		$sql = ("
			select
				a.id,
				a.titulo,
				DATE_FORMAT(a.activo_desde,'%d/%m/%Y') as desde,
				DATE_FORMAT(a.activo_hasta,'%d/%m/%Y') as hasta,
				a.activo as tipo,
				a.activo as acciones
			from
				calendarios a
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
							$value .= setActionButtons(base_url().$this->base_modulo,'ver',$id,'fa-eye','Ver');
							$value = '<div class="center-block">'.$value.'</div>';
							break;
						case 'tipo':
							$value = $this->tags_calendarios($id); break;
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
			$this->tags_model->delete_tags_articulo($id);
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

	function get_calendarios_type()
	{
		$r = array();
		$this->db->where('activo','S');
		$query = $this->db->get('tipos_articulos');
		return $query->result();
	}

	// ---> MISCELANEOS - INTEGRACIÓN

	function get_calendario($id)
	{
		$r = array();
		$sql = sprintf("select * from calendarios where id = %s",$id);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			$q 			= $q->result();
			$r['cal']	= $q[0];
		}
		return $r;
	}

	function get_calendarios_tipo($tipo)
	{
		$r = array();
		$sql = sprintf("
		select
			a.id
		from
			calendarios a,
			tipos_articulos t
		where
			a.tipos_articulos_id = t.id
			and t.descripcion = '%s'
		",$tipo);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$r[] = $this->get_calendario($row->id);
			}
		}
		return $r;
	}

	function get_calendarios_by_tag($tag)
	{
		$r = array();
		$sql = sprintf("
		select
			a.*
		from
			calendarios a,
			tipos_articulos b
		where
			upper(b.descripcion) = upper('%s')
			and a.id in (select c.calendarios_id from tags_calendarios c where c.tipos_articulos_id = b.id)
		",$tag);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$fecha = explode('-',$row->activo_desde);
				$r[] = array(
					'fecha'=>$row->fecha,
					'dia'=>$fecha[2],
					'mes'=>$fecha[1],
					'anho'=>$fecha[0],
					'titulo'=>$row->titulo,
					'texto'=>$row->texto
				);
			}
		}
		return array2Object($r);
	}

	function get_calendarios_by_type($tipo = 0,$limite = 0)
	{
		$r = array();
		$str_limite = ($limite > 0)?sprintf(' limit %s',$limite):'';
		$sql = "
		select
			p.id,
			p.titulo,
			p.texto,
			DATE_FORMAT(p.activo_desde,'%d/%m/%Y') as desde,
			DATE_FORMAT(p.activo_hasta,'%d/%m/%Y') as hasta,
		from
			calendarios p,
			tipos_articulos t
		where
			p.tipos_articulos_id = t.id and p.activo = 'S' and p.tipos_articulos_id = '".$tipo."'
		order by p.id desc ".$str_limite;
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$r[] = $row;
			}
		}
		return $r;
	}

	function get_calendarios()
	{
		$this->db->where('activo','S');
		$q = $this->db->get($this->tabla);
		return $q->result();
	}

	function tags_calendarios($aid){
		$output = "";
		$tags = $this->tags_model->get_tags_by_calendario($aid);
		foreach($tags as $tag){
			$output .= '<span class="ticket ticket-info">'.$tag->descripcion.'</span>';
		}
		return $output;
	}

	function desactivarCaducos(){
		$output = ">>>>>> Inicio de proceso ".date('d/m/Y H:i:s').PHP_EOL;
		$sql = "select * from calendarios where activo_desde < now() or activo_hasta ";
		$query = $this->db->query($sql);
		foreach($query->result() as $row):
				$output.="desactivado: calendarioID ".$row->id." ".$this->set_status($row->id,0).PHP_EOL;
		endforeach;
		$output .= "<<<<<<< Fin de proceso ".date('d/m/Y H:i:s').PHP_EOL;
		return $output;
	}

}

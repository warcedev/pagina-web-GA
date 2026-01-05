<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @property  $db
 * @property  $load
 */
class Tags_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	tags_model.php
	 * Descripción:	Modelo del modulo de tags
	 */

	var $data			= array();
	var $tabla			= "";
	var $base_modulo 	= "";

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->tabla 		= 'tipos_articulos';
		$this->base_modulo	= 'cms/tags';
	}

	function get_data()
	{
		//inicializamos las variables
		$data = array();
		$sw = false;
		$sql = ("
			select 
				c.id,
				c.descripcion,
				c.activo as acciones
			from
				$this->tabla as c
		");
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				$baseUrl = base_url($this->base_modulo);
				foreach($user as $key => $value){
					switch($key){
						case 'acciones':
							if($value == 'S'){
								$value = setActionButtons($baseUrl,'desactivar',$id,'fa-toggle-off','Desactivar');
							}else{
								$value = setActionButtons($baseUrl,'activar',$id,'fa-toggle-on','Activar');
							}
							$value .= setActionButtons($baseUrl,'editar',$id,'fa-pencil-alt','Editar');
							$value .= setActionButtons($baseUrl,'eliminar',$id,'fa-trash-alt','Eliminar');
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

	function add_tag_articulo($aid,$tid)
	{
		if(!$this->check_tag_articulo($aid,$tid)){
			$pd = array(
				'articulos_id'=>$aid,
				'tipos_articulos_id'=>$tid
			);
			$q = $this->db->insert('tags_articulos',$pd);
		}
	}

	function add_tag_objeto($id,$tid,$objeto)
	{
		if(!$this->check_tag_objeto($id,$tid,$objeto)){
			$pd = array(
				$objeto.'_id'=>$id,
				'tipos_articulos_id'=>$tid
			);
			$q = $this->db->insert('tags_'.$objeto,$pd);
		}
	}

	function add_tag_galeria($id,$tid)
	{
		if(!$this->check_tag_galeria($id,$tid)){
			$pd = array(
				'galerias_id'=>$id,
				'tipos_articulos_id'=>$tid
			);
			$this->db->insert('tags_galerias',$pd);
		}
	}

	function add_tag_evento($id,$tid)
	{
		if(!$this->check_tag_evento($id,$tid)){
			$pd = array(
				'eventos_id'=>$id,
				'tipos_articulos_id'=>$tid
			);
			$this->db->insert('tags_eventos',$pd);
		}
	}

	function add_tag_calendario($id,$tid)
	{
		if(!$this->check_tag_evento($id,$tid)){
			$pd = array(
				'calendarios_id'=>$id,
				'tipos_articulos_id'=>$tid
			);
			$this->db->insert('tags_calendarios',$pd);
		}
	}

	function delete_tags_articulo($aid)
	{
		$this->db->where('articulos_id',$aid);
        return $this->db->delete('tags_articulos');
	}

	function delete_tags_galeria($id)
	{
		$this->db->where('galerias_id',$id);
        return $this->db->delete('tags_galerias');
	}

	function delete_tags_evento($id)
	{
		$this->db->where('eventos_id',$id);
        return $this->db->delete('tags_eventos');
	}

	function delete_tags_objeto($id,$objeto)
	{
		$this->db->where($objeto.'_id',$id);
        return $this->db->delete('tags_'.$objeto);
	}

	function delete_tags_calendario($id)
	{
		$this->db->where('calendarios_id',$id);
        return $this->db->delete('tags_calendarios');
	}

	function delete_articulos_tag($tid)
	{
		$this->db->where('tipos_articulos_id',$tid);
        return $this->db->delete('tags_articulos');
	}

	function check_tag_articulo($aid,$tid)
	{
		$this->db->where('articulos_id',$aid);
		$this->db->where('tipos_articulos_id',$tid);
		$q = $this->db->get('tags_articulos');
		return $q->num_rows() > 0;
	}

	function check_tag_galeria($id,$tid)
	{
		$this->db->where('galerias_id',$id);
		$this->db->where('tipos_articulos_id',$tid);
		$q = $this->db->get('tags_galerias');
		return $q->num_rows() > 0;
	}

	function check_tag_evento($aid,$tid)
	{
		$this->db->where('eventos_id',$aid);
		$this->db->where('tipos_articulos_id',$tid);
		$q = $this->db->get('tags_eventos');
		return $q->num_rows() > 0;
	}

	function check_tag_calendario($aid,$tid)
	{
		$this->db->where('calendarios_id',$aid);
		$this->db->where('tipos_articulos_id',$tid);
		$q = $this->db->get('tags_calendarios');
		return $q->num_rows() > 0;
	}

	function check_tag_objeto($aid,$tid,$objeto)
	{
		$this->db->where($objeto.'_id',$aid);
		$this->db->where('tipos_articulos_id',$tid);
		$q = $this->db->get('tags_'.$objeto);
		return $q->num_rows() > 0;
	}

	// ---> MISCELANEOS - INTEGRACIÓN

	function get_tags()
	{
		$this->db->where('activo','S');
		$this->db->order_by('descripcion','asc');
		$query = $this->db->get($this->tabla);
		return $query->result();
	}

	function get_tags_by_articulo($aid)
	{
		$sql = sprintf("
		select 
		  t.id,
		  t.descripcion 
		from 
		  tipos_articulos t, 
		  tags_articulos ta 
	  	where 
	  		t.id = ta.tipos_articulos_id and ta.articulos_id = %s",
			$aid
		);
		$query = $this->db->query($sql);
		return $query->result();
	}

	function get_tag_list_articulo($aid){
	    $tags = $this->get_tags_by_articulo($aid);
	    $r = [];
	    foreach($tags as $tag):
            $r[] = strtolower($tag->descripcion);
        endforeach;
        return $r;
    }

    function get_tags_by_articulo_arr($aid)
    {
        $r = [];
        $sql = sprintf("
		select 
		  t.id,
		  t.descripcion,
		  t.slug
		from 
		  tipos_articulos t, 
		  tags_articulos ta 
	  	where 
	  		t.id = ta.tipos_articulos_id and ta.articulos_id = %s",
            $aid
        );
        $query = $this->db->query($sql);
        foreach($query->result() as $tag):
            $r[]=$tag->slug;
        endforeach;
        return $r;
    }

	function get_tags_by_objeto($aid,$objeto)
	{
		$sql = sprintf("
		select 
		  t.id,
		  t.descripcion 
		from 
		  tipos_articulos t, 
		  tags_%s ta 
	  	where 
	  		t.id = ta.tipos_articulos_id and ta.%s_id = %s",
			$objeto,
			$objeto,
			$aid
		);
		$query = $this->db->query($sql);

		return $query->result();
	}
	
	function get_tags_by_evento($id)
	{
		$sql = sprintf("
		select 
		  t.id,
		  t.descripcion 
		from 
		  tipos_articulos t, 
		  tags_eventos ta 
	  	where 
	  		t.id = ta.tipos_articulos_id and ta.eventos_id = %s",
			$id
		);
		$query = $this->db->query($sql);

		return $query->result();
	}
	
	function get_tags_by_galeria($id)
	{
		$sql = sprintf("
		select 
		  t.id,
		  t.descripcion 
		from 
		  tipos_articulos t, 
		  tags_galerias ta 
	  	where 
	  		t.id = ta.tipos_articulos_id and ta.galerias_id = %s",
			$id
		);
		$query = $this->db->query($sql);

		return $query->result();
	}

	function get_tags_by_calendario($id)
	{
		$sql = sprintf("
		select 
		  t.id,
		  t.descripcion 
		from 
		  tipos_articulos t, 
		  tags_calendarios ta 
	  	where 
	  		t.id = ta.tipos_articulos_id and ta.calendarios_id = %s",
			$id
		);
		$query = $this->db->query($sql);

		return $query->result();
	}

	function get_tags_by_search($squery)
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
					'descripcion'=>$row->descripcion
				);
			}
		}
		return $data;
	}

    function get_total_items(){
        $result = 0;
        $sql = "select count(*) total from tipos_articulos";
        $query = $this->db->query($sql);
        foreach($query->result() as $row){
            $result = $row->total;
        }
        return $result;
    }

    function get_tags_list_by_search($squery)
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
                    'name'=>$row->slug
                );
            }
        }
        return array('items'=>$data,'total_count'=>$this->get_total_items());
    }

}
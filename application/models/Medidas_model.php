<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Medidas_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	medidas_model.php
	 * Descripción:	Modelo del modulo de medidas
	 */

	var $data			= array();
	var $tabla			= "";
	var $base_modulo 	= "";
    var $modulo			= "";

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->tabla 		= 'medidas';
		$this->base_modulo	= 'cms/medidas';
		$this->modulo		= 'medidas';
	}

	function get_data()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		//'id','codigo','nombre','Imágen','destacado','acciones'
		$sql = sprintf("
			select 
				c.id,
				c.descripcion,
				c.valor as cantidad_medida,
				c.factor as escala,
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
                        case 'cantidad_medida':
                            $value = formatoDecimal($value,3);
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
        return array('status'=>$query,'id'=>$this->db->insert_id());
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
        // ELIMINAMOS LAS MEDIDAS ASOCIADAS A PRODUCTOS
        $this->db->where('medidas_id',$id);
        $this->db->delete('medidas_productos');
        // ELIMINAMOS LA MEDIDA
        $this->db->where('id',$id);
        $query = $this->db->delete($this->tabla);
        return $query;
        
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

	function add_medida_producto($pid,$cid)
	{
		if(!$this->check_medida_producto($pid,$cid)){
			$pd = array(
				'productos_id'=>$pid,
				'medidas_id'=>$cid
			);
			$q = $this->db->insert('medidas_productos',$pd);
		}
	}

	function delete_medida_producto($pid)
	{
		$this->db->where('productos_id',$pid);
		$q = $this->db->delete('medidas_productos');
		return $q;
	}

	function check_medida_producto($pid,$cid)
	{
		$this->db->where('productos_id',$pid);
		$this->db->where('medidas_id',$cid);
		$q = $this->db->get('medidas_productos');
		return ($q->num_rows() > 0)?true:false;
	}

	// ---> MISCELANEOS - INTEGRACIÓN

	function get_categorias()
	{
		$this->db->where('activo','S');
		$this->db->where('parent',0);
		$this->db->order_by('descripcion','asc');
		$query = $this->db->get($this->tabla);
		return $query->result();
	}

	function get_categorias_sitio()
	{
		$r = array();
		$data = $this->get_categorias();

		foreach($data as $cat){
			$r[] = array(
				'id'			=> $cat->id,
				'descripcion'	=> $cat->descripcion,
				'img'			=> $cat->img,
				'childs'		=> $this->get_cats_childs($cat->id)
			);
		}
		return $r;
	}

	function get_cats_childs($parent)
	{
		$r = NULL;
		$this->db->where('parent',$parent);
		$this->db->where('activo','S');
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$r[] = array(
					'id'			=> $row->id,
					'descripcion'	=> $row->descripcion,
					'img'			=> $row->img,
					'childs'		=> $this->get_cats_childs($row->id)
				);
			}
		}
		return $r;
	}

	function get_medidas_producto($pid)
	{
		$this->db->where('productos_id',$pid);
		$q = $this->db->get('medidas_productos');
		$r = array();
		foreach($q->result() as $row){
			$r[]=$row->medidas_id;
		}
		return $r;
	}

	function get_medidas_by_producto($aid)
	{
		$sql = sprintf("
		select 
		  t.id,
		  t.descripcion 
		from 
		  medidas t, 
		  medidas_productos ta 
	  	where 
	  		t.id = ta.medidas_id and ta.productos_id = %s",
			$aid
		);
		$query = $this->db->query($sql);

		return $query->result();
	}

	function get_categorias_desc_producto($pid)
	{
		$sql = sprintf("
			select
				c.id,
				c.descripcion
			from
				categorias c,
				productos_categorias oc
			where
				c.id = oc.categorias_id
				and oc.productos_id = %s
		",$pid);
		$q = $this->db->query($sql);
		$r = array();
		foreach($q->result() as $row){
			$r[]=array('id'=>$row->id,'descripcion'=>$row->descripcion);
		}
		return $r;
	}

	function get_nombre_categoria($cid)
	{
		$c = $this->get($cid);
		if($c->num_rows() > 0){
			$c=$c->result();
			return $c[0]->descripcion;
		}else{
			return false;
		}
	}

	function get_img_categoria($cid)
	{
		$r = false;
		$sql = sprintf("
		select 
			* 
		from 
			categorias 
		where 
			activo = 'S' 
			and img is not null 
			and id = '%s'
		",$cid);
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$query	= $query->result();
			$r		= $query[0];
		}
		return $r;
	}

	function get_parents($cid){
		$r = array();
		$parent = $this->get_parent($cid);
		while($parent){
			$r[]=(int)$parent;
			$parent = $this->get_parent($parent);
		}
		return $r;
	}

	function get_parent($cid){
		$r = false;
		$this->db->where('id',$cid);
		$this->db->where('activo','S');
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			$row = $query->result()[0];
			if($row->parent > 0){
				$r = $row->parent;
			}
		}
		return $r;
	}

    function get_medidas_by_search($squery)
    {
        $res = array();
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

    function get_medida($mid){
	    $result = [];
	    $this->db->where('id',$mid);
	    $query = $this->db->get($this->tabla);
	    if($query->num_rows() > 0):
            $query = $query->result();
	        $result = $query[0];
        endif;
        return $result;
    }

    function get_medidas($array = false){
        $result = [];
        $this->db->where('activo','S');
        $query = $this->db->get($this->tabla);
        if($query->num_rows() > 0):
            $result = $query->result();
            if($array):
                foreach($query->result() as $row):
                    $result[$row->id] = $row;
                endforeach;
            endif;
        endif;
        return $result;
    }

    function get_factor_medida($mid,$standarMeasure = false){
        $factor = 1;
        if ($mid != null) {
            $medida = $this->get_medida($mid);
            if($standarMeasure):
                $factor = DEFAULT_ML_FACTOR;
            else:
                $factor = $medida->factor;
            endif;
        }
        return $factor;
    }

}

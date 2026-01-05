<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @property  $load
 * @property  $db
 * @property  Galerias_model $galerias_model
 * @property  Tags_model $tags_model
 */

class Articulos_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	articulos_model.php
	 * Descripción:	Modelo del modulo de articulos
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

		$this->tabla 		= 'articulos';
		$this->base_modulo	= 'cms/articulos';
		$this->modulo		= 'articulos';
    }

	function get_data()
	{
		$data = [];
		$tags_filtered = ['obras'];
		$sw = false;
		$sql = ("
			select
				a.id,
				a.titulo,
				a.fecha,
				a.activo as tipo,
				a.activo as acciones
			from
				articulos a
			where
				1
		");
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				$baseUrl = base_url($this->base_modulo);
                $tags = $this->tags_model->get_tags_by_articulo_arr($id);
                $filtrados = array_intersect($tags,$tags_filtered);
                if(count($filtrados) == 0){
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
                                $value .= setActionButtons($baseUrl,'ver',$id,'fa-eye','Ver');
                                $value = '<div class="center-block">'.$value.'</div>';
                                break;
                            case 'tipo':
                                $value = $this->tags_articulos($id); break;
                            default:
                                break;
                        }
                        $valores[]=($value);
                    }
                    if(!$sw){$sw = true;}
                    $data[] = $valores;
                }
			}
		}else{
			$data = array();
		}
		$result_data = array(
			'aaData'=>$data
		);
		return json_encode($result_data);
	}

	function get_data_filtered($tag)
	{
		$data = array();
		$sw = false;
		$sql = sprintf("
			select
				a.id,
				a.titulo,
				a.fecha,
				a.activo as tipo,
				a.activo as acciones
			from
				articulos a,
				tags_articulos ta,
				tipos_articulos t
			where
				ta.articulos_id = a.id
				and ta.tipos_articulos_id = t.id
				and t.slug = '%s'
		",$tag);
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
                            if($value == 'S'):
                                $value = setActionButtons($baseUrl,'desactivar',$id,'fa-toggle-off','Desactivar');
                            else:
                                $value = setActionButtons($baseUrl,'activar',$id,'fa-toggle-on','Activar');
                            endif;
                            if($tag == 'obras'):
                                $value .= setActionButtons($baseUrl,'obra',$id,'fa-pencil-alt','Editar');
                            else:
                                $value .= setActionButtons($baseUrl,'editar',$id,'fa-pencil-alt','Editar');
                            endif;
                            $value .= setActionButtons($baseUrl,'eliminar',$id,'fa-trash-alt','Eliminar');
                            $value .= setActionButtons($baseUrl,'ver',$id,'fa-eye','Ver');
                            $value = '<div class="center-block">'.$value.'</div>';
                            break;
						case 'tipo':
							$value = $this->tags_articulos($id); break;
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
		$query = $this->db->insert($this->tabla,$postdata);
		return array(
			'id'=>$this->db->insert_id(),
			'status'=>$query
		);
	}

	function get($id)
	{
		$this->db->where('id',$id);
        return $this->db->get($this->tabla);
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
			// ELIMINAMOS LAS GALERIAS ASOCIADAS AL EVENTO
			$this->tags_model->delete_tags_articulo($id);
			$ge = $this->check_galeria_articulo($id);
			if($ge['status']){
				$this->galerias_model->delete_galeria_asoc($ge['id'],'articulos');
				$this->galerias_model->delete($ge['id']);
			}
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

	function get_articulos_type()
	{
		$this->db->where('activo','S');
		$query = $this->db->get('tipos_articulos');
		return $query->result();
	}

	function check_galeria_articulo($id)
	{
		$sql = sprintf("select * from articulos_galerias where articulos_id = %s",$id);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			$q = $q->result();
			$r = array(
				'status' => true,
				'id'	 => $q[0]->galerias_id
			);
		}else{
			$r = array(
				'status'=>false
			);
		}
		return $r;
	}

	// ---> MISCELANEOS - INTEGRACIÓN

	function get_articulo_site($id)
	{
		$r = array();
		$sql = sprintf("select * from articulos where id = %s",$id);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			$q 			= $q->result();
			$r['art']	= $q[0];
			$galeria	= $this->galerias_model->get_galeria_articulos($id);
			$galeria_art = array();
			foreach($galeria as $obj){
				$aux = array();
				foreach($obj as $f => $v){
					switch($f){
						case 'meta'	: $aux[$f] = json_decode($v,true);break;
						default		: $aux[$f] = $v;break;
					}
				}
				$galeria_art[] = $aux;
			}
			$r['gal']	= $galeria_art;
		}
		return $r;
	}

	function galeria_articulo($id,$limit = 0){
        $galeria	= $this->galerias_model->get_galeria_articulos($id);
        $galeria_art = array();
        if($limit == 0):
        foreach($galeria as $obj){
            $aux = array();
            foreach($obj as $f => $v){
                switch($f){
                    case 'meta'	: $aux[$f] = json_decode($v,true);break;
                    default		: $aux[$f] = $v;break;
                }
            }
            $galeria_art[] = $aux;
        }
        else:
            $count = 0;
            foreach($galeria as $obj){
                if($count < $limit):
                    $aux = array();
                    foreach($obj as $f => $v){
                        switch($f){
                            case 'meta'	: $aux[$f] = json_decode($v,true);break;
                            default		: $aux[$f] = $v;break;
                        }
                    }
                    $galeria_art[] = $aux;
                else:
                    break;
                endif;
            }
        endif;
        return $galeria_art;
    }

	function get_articulos_tipo($tipo)
	{
		$r = array();
		$sql = sprintf("
		select a.*
            from articulos a,
                 tipos_articulos b
            where upper(b.descripcion) = upper('%s')
              and a.id in (select c.articulos_id from tags_articulos c where c.tipos_articulos_id = b.id)
		",$tipo);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$r[] = $this->get_articulo_site($row->id);
			}
		}
		return $r;
	}

    function get_articulo_by_id($id)
    {
        $r = array();
        $sql = "select a.*,fn_nombre_usuario(a.cid) as cliente from articulos a where a.id = $id";
        $q = $this->db->query($sql);
        if($q->num_rows() > 0){
            foreach($q->result() as $row){
                $baseMedia = media()."articulos/";
                $fecha = explode('-',$row->fecha);
                $galeria = $this->galeria_articulo($row->id);
                $imgUrl = $baseMedia."default.jpg";
                if(count($galeria)>0):
                    $objGaleria = array2Object($galeria[0]);
                    $imgUrl = $baseMedia.$objGaleria->src;
                endif;
                $tags = $this->tags_model->get_tag_list_articulo($row->id);
                $r = array(
                    'id'=>$row->id,
                    'fecha'=>$row->fecha,
                    'dia'=>$fecha[2],
                    'mes'=>$fecha[1],
                    'anho'=>$fecha[0],
                    'titulo'=>$row->titulo,
                    'tags'=>$tags,
                    'cliente'=>$row->cliente,
                    'proyectista'=>$row->proyectista,
                    'ubicacion'=>$row->ubicacion,
                    'area'=>formatoMoneda($row->area),
                    'texto'=>$row->texto,
                    'url'=>base_url("$this->base_modulo/var/$row->id"),
                    'galeria'=>$galeria
                );
            }
        }
        return array2Object($r);
    }

	function get_articulos_by_tag($tag, $did = false,$limit = 0,$fullContent = false, $order = false)
	{
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

		$d = ($did) ? sprintf("and (a.did = %s or a.did = 0)",(int)$did[0]->id) : '' ;
		$str_order = ($order)?"order by a.id $order":"";
		$str_limit = ($limit > 0)?"limit $limit":"";
		$r = array();
		$sql = ("
            select a.*
            from articulos a, tipos_articulos b
            where upper(b.descripcion) = upper('$tag')
              and a.id in (select c.articulos_id from tags_articulos c where c.tipos_articulos_id = b.id)
              $d
              $str_order
              $str_limit
        ");
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$baseMedia = media()."articulos/";
				$fecha = explode('-',$row->fecha);
				$galeria = $this->galeria_articulo($row->id,1);
				$imgUrl = $baseMedia."default.jpg";
				if(count($galeria)>0):
				    $objGaleria = array2Object($galeria[0]);
				    $imgUrl = $baseMedia.$objGaleria->src;
				endif;
				$tags = $this->tags_model->get_tag_list_articulo($row->id);
				$r[] = array(
					'id'=>$row->id,
					'fecha'=>$row->fecha,
					'dia'=>$fecha[2],
					'mes'=>$fecha[1],
					'anho'=>$fecha[0],
					'titulo'=>$row->titulo,
					'tags'=>$tags,
					'texto'=>($fullContent)?$row->texto:'---',
					'url'=>base_url("$this->base_modulo/var/$row->id"),
                    'img'=>$imgUrl
				);
			}
		}
		return array2Object($r);
	}

	function get_articulos_tipos_obras(){
	    $tags_obras = ['edificios','comerciales'];
	    $data = $galeria = $r = [];
	    foreach($tags_obras as $tag):
            $artData = $this->get_articulos_by_tag($tag,null,1);
	        foreach($artData as $articulo):
                $data = $articulo;
                $galeria = $this->galerias_model->get_galeria_tipo($articulo->id,$this->modulo);
            endforeach;
            $r[$tag] = [
                'data'=>$data,
                'galeria'=>$galeria[0]
            ];
        endforeach;
        return $r;
    }

	function get_articulos_by_type($tipo = 0,$limite = 0)
	{
		$r = array();
		$str_limite = ($limite > 0)?sprintf(' limit %s',$limite):'';
		$sql = "
		select
			p.id,
			p.titulo,
			p.texto,
			DATE_FORMAT(p.fecha,'%d/%m/%Y') as fecha,
			ifnull((select
							o.src
						from
							objetos o,
							galerias_objetos go,
							articulos_galerias pg
						where
							o.id = go.objetos_id
								and go.galerias_id = pg.galerias_id
								and pg.articulos_id = p.id
						limit 1),
					'default.jpg') as img
		from
			articulos p,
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

	function get_articulos()
	{
		$this->db->where('activo','S');
		$q = $this->db->get($this->tabla);
		return $q->result();
	}

	function tags_articulos($aid){
		$output = "";
		$tags = $this->tags_model->get_tags_by_articulo($aid);
		foreach($tags as $tag){
            $output .= '<span class="label label-default m-r-5">'.$tag->descripcion.'</span>';
		}
		return $output;
	}

	function test(){
		$sql = "select
				a.id,
				a.titulo,
				a.fecha,
				a.activo as tipo,
				a.activo as acciones
			from
				articulos a
			where
				1";
		$q = $this->db->query($sql);
		return $q->result();
	}

	function desactivarCaducos(){
		$output = ">>>>>> Inicio de proceso ".date('d/m/Y H:i:s').PHP_EOL;
		$sql = "select * from articulos where activo_desde < now() or activo_hasta > now()";
		$query = $this->db->query($sql);
		foreach($query->result() as $row):
				$output.="activado: articuloID ".$row->id." ".$this->set_status($row->id,1).PHP_EOL;
		endforeach;
		$output .= "<<<<<<< Fin de proceso ".date('d/m/Y H:i:s').PHP_EOL;
		return $output;
	}

}

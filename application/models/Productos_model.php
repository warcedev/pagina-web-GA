<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Productos_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	productos_model.php
	 * Descripción:	Modelo del modulo de productos
	 */

	var $data			= array();
	var $tabla			= "";
	var $tabla_lotes	= "";
	var $base_modulo 	= "";
	var $modulo			= "";

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('galerias_model');
		$this->load->model('categorias_model');
		$this->tabla 		= 'productos';
        $this->tabla_lotes 	= 'lotes_productos';
		$this->base_modulo	= 'cms/productos';
		$this->modulo		= 'productos';
	}

	function get_data()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		$sql = "
		    select
			    a.id,
			    a.orden,
			    a.codigo,
			    a.nombre,
			    a.precio,
			    (select sum(l.cantidad) from lotes_productos l where l.productos_id = a.id and l.activo = 'S') as cantidad,
			    ifnull((
				select
					o.src
				from
					objetos o,
					galerias_objetos go,
					productos_galerias pg
				where
					o.id = go.objetos_id and
					go.galerias_id = pg.galerias_id and
					pg.productos_id = a.id and
					( o.meta not like '%pdf%' or o.meta is null)
				limit 1
				),'default.jpg') as img,
			    a.activo as acciones
		    from
			    productos a
            order by a.orden asc
		";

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
						case 'img':
							$value = sprintf('<img src="%s">',base_url().'assets/media/productos/thumbs/'.$value);break;
						case 'vendidos':
							$value = $this->get_vendidos($id);
							break;
                        case 'orden':
                            $value = sprintf('<input type="number" class="form-control orden" name="orden[]" id="%s" value="%s" />',$id,$value);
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

	function agregarLote($postdata)
	{
		$query = $this->db->insert($this->tabla_lotes,$postdata);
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
			// ELIMINAMOS LAS CATEGORIAS
			$this->categorias_model->delete_categorias_producto($id);
			// ELIMINAMOS LAS GALERIAS ASOCIADAS AL EVENTO
			$ge = $this->check_galeria_producto($id);
			if($ge['status']){
				$this->galerias_model->delete_galeria_asoc($ge['id'],'productos');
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

	function check_galeria_producto($id)
	{
		$sql = sprintf("select * from productos_galerias where productos_id = %s",$id);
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

	function get_nombre_moneda($mid)
	{
		$r = '';
		$this->db->where('activo','S');
		$this->db->where('id',$mid);
		$q = $this->db->get('monedas');
		if($q->num_rows()){
			$q = $q->result();
			$r = $q[0]->codigo;
		}
		return $r;
	}

	function get_productos()
	{
		$this->db->where('activo','S');
		$q = $this->db->get('productos');
		return $q->result();
	}

	function get_productos_site($limit = false)
	{
		$add_limit = ($limit)?'limit '.$limit:'';
		$sql = "
		select
			p.id,
			p.codigo,
			p.nombre,
			p.descripcion,
			p.precio,
			m.codigo as moneda,
			p.finaliza_oferta finaliza,
			p.descuento,
			p.destacado,
			p.en_promo as promo,
			p.premium,
			p.cantidad cupones,
			ifnull((
			select
				o.src
			from
				objetos o,
				galerias_objetos go,
				productos_galerias pg
			where
				o.id = go.objetos_id and
				go.galerias_id = pg.galerias_id and
				pg.productos_id = p.id and
				( o.meta not like '%pdf%' or o.meta is null)
			limit 1
			),'default.jpg') as img
		from
			productos p,
			monedas m
		where
			p.monedas_id = m.id
			and p.premium = 'N'
			and p.activo = 'S'
		order by p.id desc
		".$add_limit;
		$q = $this->db->query($sql);
		return $q->result();
	}

	function get_productos_by_type($type = false,$limit = false)
	{
		$add_limit = ($limit)?'limit '.$limit:'';
		$str_type = ($type)?sprintf("and %s = 'S'",$type):'';
		$sql = "
		select
			p.id,
			p.codigo,
			p.nombre,
			p.descripcion,
			p.precio,
			m.codigo as moneda,
			p.finaliza_oferta finaliza,
			p.descuento,
			p.cantidad cupones,
			ifnull((
			select
				o.src
			from
				objetos o,
				galerias_objetos go,
				productos_galerias pg
			where
				o.id = go.objetos_id and
				go.galerias_id = pg.galerias_id and
				pg.productos_id = p.id and
				( o.meta not like '%pdf%' or o.meta is null)
			limit 1
			),'default.jpg') as img
		from
			productos p,
			monedas m
		where
			p.monedas_id = m.id and
			p.premium = 'N' and
			p.activo = 'S'
			".$str_type."
		order by p.id desc
		".$add_limit;
		$q = $this->db->query($sql);
		return $q->result();
	}

	function get_productos_by_uid($uid,$limit = false)
	{
		$add_limit = ($limit)?'limit '.$limit:'';

		$sql = "
		select
			u.id,
			u.nombre as nombre_usuario,
			u.apellido,
			p.id,
			p.codigo,
			p.nombre,
			p.activo,
			p.aprobado,
			p.descripcion,
			p.fecha,
			p.precio,
			m.codigo as moneda,
			p.finaliza_oferta finaliza,
			p.descuento,
			p.cantidad cupones,
			ifnull((
			select
				o.src
			from
				objetos o,
				galerias_objetos go,
				productos_galerias pg
			where
				o.id = go.objetos_id and
				go.galerias_id = pg.galerias_id and
				pg.productos_id = p.id and
				o.meta not like '%pdf%'
			limit 1
			),'default.jpg') as img
		from
			usuarios u,
			productos p,
			monedas m
		where

			u.id = ".$uid." and
			p.uid = ".$uid." and
			p.activo = 'S' and
			p.monedas_id = m.id


		order by p.id desc
		".$add_limit;
		$q = $this->db->query($sql);
		return $q->result();}

	function get_producto_by_id($id = false,$limit = false)
	{
		$add_limit = ($limit)?'limit '.$limit:'';
		$str_pid = ($id)?sprintf("and p.id = %s",$id):'';
		$sql = "
		select
			p.id,
			p.codigo,
			p.nombre,

			p.descripcion,
			p.precio,
			m.codigo as moneda,
			p.finaliza_oferta finaliza,
			p.descuento,
			p.cantidad cupones,
			ifnull((

			select
				o.src
			from
				objetos o,
				galerias_objetos go,
				productos_galerias pg
			where
				o.id = go.objetos_id and
				go.galerias_id = pg.galerias_id and
				pg.productos_id = p.id and
				o.meta not like '%pdf%'
			limit 1
			),'default.jpg') as img

		from
			productos p,
			monedas m
		where
			p.monedas_id = m.id and
			p.premium = 'N' and
			p.activo = 'S'
			".$str_pid."
		order by p.id desc
		".$add_limit;
		$q = $this->db->query($sql);
		return $q->result();
	}

	function get_productos_site_by_cat($cid,$limit = false)
	{
		$add_limit = ($limit)?'limit '.$limit:'';
		$sql = "
		select
			p.id,
			p.codigo,
			p.nombre,
			p.descripcion,
			p.precio,
			m.codigo as moneda,
			ifnull((
			select
				o.src
			from
				objetos o,
				galerias_objetos go,
				productos_galerias pg
			where
				o.id = go.objetos_id and
				go.galerias_id = pg.galerias_id and
				pg.productos_id = p.id and
				o.meta not like '%pdf%'
			limit 1
			),'default.jpg') as img
		from
			productos p,
			productos_categorias pc,
			monedas m
		where
			p.monedas_id = m.id and
			pc.productos_id = p.id and
			pc.categorias_id = ".$cid." and
			p.premium = 'N' and
			p.activo = 'S' and
			p.finaliza_oferta >= date(now())
		order by p.id desc
		".$add_limit;
		$q = $this->db->query($sql);
		return $q->result();
	}

	function get_productos_by_search($p)
	{
		$data	= $p['search'];
		$cat	= $p['cat'];
		$sql	= "
		select
			p.id,
			p.codigo,
			p.nombre,
			p.descripcion,
			p.precio,
			m.codigo as moneda,
			p.finaliza_oferta finaliza,
			p.descuento,
			p.cantidad cupones,
			ifnull((
			select
				o.src
			from
				objetos o,
				galerias_objetos go,
				productos_galerias pg
			where
				o.id = go.objetos_id and
				go.galerias_id = pg.galerias_id and
				pg.productos_id = p.id and
				o.meta not like '%pdf%'
			limit 1
			),'default.jpg') as img

		from
			productos p,
			productos_categorias pc,
			monedas m
		where
			p.monedas_id = m.id
			and pc.productos_id = p.id
			and p.activo = 'S'
	";

		if($cat){
			$sql .= "and pc.categorias_id = ".$cat." ";
		}

		if($data){
			$sql .= "and (
					p.nombre like '%".$data."%' or
					p.codigo like '%".$data."%' or
					p.descripcion like '%".$data."%'
				)";
		}

		$sql .= "group by pc.productos_id order by p.id desc";
		$q = $this->db->query($sql);

		return $q->result();
	}

	function get_productos_page($limit = -1, $offset = -1, $cat = NULL, $sort = 0)
	{
		$r = array();
		$categoria	= ($cat != NULL)?sprintf('pc.productos_id = p.id and pc.categorias_id = %s and',$cat):'';
		$from_cat	= ($cat != NULL)?'productos_categorias pc,':'';
		$limite		= ($limit >= 0)?($offset >= 0)?sprintf('limit %s,%s',$offset,$limit):sprintf('limit %s',$limit):'';
		$sort		= ($sort == 0)?'order by p.id desc':'order by p.precio desc';
		$sql = ("
		select
			p.id,
			p.codigo,
			p.nombre,
			p.descripcion,
			p.precio,
			m.codigo as moneda,
			p.finaliza_oferta finaliza,
			p.descuento,
			p.descuento,
			p.destacado,
			p.en_promo as promo,
			p.premium,
			p.cantidad cupones,
			ifnull((
			select
				o.src
			from
				objetos o,
				galerias_objetos go,
				productos_galerias pg
			where
				o.id = go.objetos_id and
				go.galerias_id = pg.galerias_id and
				pg.productos_id = p.id and
				o.meta not like '%pdf%'
			limit 1
			),'default.jpg') as img
		from
			productos p,
			$from_cat
			monedas m
		where
			p.monedas_id = m.id and
			$categoria
			p.activo = 'S'
		$sort
		$limite
		");
		//echo $sql;
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					switch($key){
						case 'precio'		: $post['precio'] = $value; break;
						case 'monedas_id'	: $post['moneda'] = $this->get_nombre_moneda($value); break;
						default : $post[$key] = $value; break;
					}
				}
				$post['rate'] = $this->rate_producto($row->id);
				$r[] = array(
					'data' => $post,
					'categorias' 	=> $this->categorias_model->get_categorias_desc_producto($row->id)
				);$post;
			}
		}
		return $r;
	}

	function get_num_productos($cid = 0)
	{
		if($cid == 0){
			$sql = "select count(*) as total from productos where activo = 'S'";
		}else{
			$sql = sprintf("
			select
				count(*) as total
			from
				productos p,
				productos_categorias pc
			where
				pc.productos_id = p.id and
				pc.categorias_id = %s and
				p.activo = 'S'
			",$cid);
		}
		$q = $this->db->query($sql);
		$q = $q->result();
		return $q[0]->total;
	}

	function get_productos_page_brand($limit = -1, $offset = -1, $marca = NULL, $sort=0)
	{
		$r = array();
		$sort		= ($sort == 0)?'order by p.id desc':'order by p.precio -((p.precio*p.descuento)/100) desc';
		$limite		= ($limit >= 0)?($offset >= 0)?sprintf('limit %s,%s',$offset,$limit):sprintf('limit %s',$limit):'';
		$sql = ("
		select
			p.id,
			p.codigo,
			p.nombre,
			p.descripcion,
			p.precio,
			m.codigo as moneda,
			p.finaliza_oferta finaliza,
			p.descuento,
			p.descuento,
			p.destacado,
			p.en_promo as promo,
			p.premium,
			p.cantidad cupones,
			ifnull((
			select
				o.src
			from
				objetos o,
				galerias_objetos go,
				productos_galerias pg
			where
				o.id = go.objetos_id and
				go.galerias_id = pg.galerias_id and
				pg.productos_id = p.id and
				o.meta not like '%pdf%'
			limit 1
			),'default.jpg') as img
		from
			productos p,
			monedas m
		where
			p.monedas_id = m.id and
			p.marcas_id = $marca and
			p.activo = 'S'
		$sort
		$limite
		");
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					switch($key){
						case 'precio'		: $post['precio'] = $value; break;
						case 'monedas_id'	: $post['moneda'] = $this->get_nombre_moneda($value); break;
						default : $post[$key] = $value; break;
					}
				}
				$post['rate'] = $this->rate_producto($row->id);
				$r[] = array(
					'data' => $post,
					'categorias' 	=> $this->categorias_model->get_categorias_desc_producto($row->id)
				);$post;
			}
		}
		return $r;
	}

	function get_num_productos_brand($mid = 0)
	{
		if($mid == 0){
			$sql = "select count(*) as total from productos where activo = 'S'";
		}else{
			$sql = sprintf("
			select
				count(*) as total
			from
				productos p

			where
				p.marcas_id = %s and
				p.activo = 'S'
			",$mid);
		}
		$q = $this->db->query($sql);
		$q = $q->result();
		return $q[0]->total;
	}

	function get_producto_site($pid)
	{
		$r = false;
		$q = $this->get($pid);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					switch($key){
						case 'costo_envio'		: $post['costo_envio'] = number_format($value,0,',',''); break;
						case 'precio'			: $post['precio'] = number_format($value,0,',',''); break;
						case 'monedas_id'		: $post['moneda'] = $this->get_nombre_moneda($value); break;
						case 'finaliza_oferta'	: $post['finaliza'] = $value; break;
						case 'marcas_id'		: $post['marca'] = $this->get_nombre_marca($value); break;
						default : $post[$key] = $value; break;
					}
				}
			}
			// OBTENEMOS LOS ITEMS DE LA GALERIA
			$items = $this->galerias_model->get_galeria_productos($pid);
			$r = array(
				'data'	=> $post,
				'gal'	=> $items,
				'rate'	=> $this->rate_producto($pid)
			);
		}
		return $r;
	}

	function get_producto_site_premium()
	{
		$r = array();
		$this->db->where('finaliza_oferta >= ','date(now())');
		$this->db->where('activo','S');
		$this->db->where('premium','S');
		$q = $this->db->get($this->tabla);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					switch($key){
						case 'monedas_id': $post['moneda'] = $this->get_nombre_moneda($value);break;
						default : $post[$key] = $value; break;
					}
				}
				// OBTENEMOS LOS ITEMS DE LA GALERIA
				$items = $this->galerias_model->get_galeria_productos($row->id);
				$r[] = array(
					'data'=>$post,
					'gal'=>$items
				);
			}
		}
		return $r;
	}

	function limpia_inline_style($text)
	{
		$r = preg_replace('#(<[a-z ]*)(style=("|\')(.*?)("|\'))([a-z ]*>)#', '\\1\\6', $text);
		$r = str_replace('<tabl');

	}

	function update_stock_articulos($cid)
	{
		$this->db->where("carritos_id",$cid);
		$q = $this->db->get("productos_carritos");
		foreach($q->result() as $p){
			$disponible = $this->get_cant_dispon($p->productos_id);
			if($p->cantidad >= $disponible){
				$pd = array('cantidad' => 0, 'activo'=>'N');
			}else{
				$pd = array('cantidad'=>($disponible - $p->cantidad));
			}
			$this->edit($pd,$p->productos_id);
		}
	}

	function get_cant_dispon($pid)
	{
		$this->db->where('id',$pid);
		$q = $this->db->get('productos');
		$q = $q->result();
		return $q[0]->cantidad;
	}

	function get_vendidos($pid)
	{
		$sql = sprintf("
			SELECT
				ifnull(sum(pc.cantidad),0) as vendidos
			FROM
				productos_carritos pc,
				carritos c
			WHERE
				pc.carritos_id = c.id
				and c.fecha_proceso is not null
				and pc.productos_id = %s
		",$pid);
		$q = $this->db->query($sql);
		$q = $q->result();
		return $q[0]->vendidos;
	}

	function get_productos_by_brand($mid){
		$sql = "
		select
			p.id,
			p.codigo,
			p.nombre,
			p.descripcion,
			p.precio,
			m.codigo as moneda,
			p.finaliza_oferta finaliza,
			p.descuento,
			p.cantidad cupones,
			ifnull((
			select
				o.src
			from
				objetos o,
				galerias_objetos go,
				productos_galerias pg
			where
				o.id = go.objetos_id and
				go.galerias_id = pg.galerias_id and
				pg.productos_id = p.id and
				o.meta not like '%pdf%'
			limit 1
			),'default.jpg') as img

		from
			productos p,
			monedas m
		where
			p.monedas_id = m.id and
			p.premium = 'N' and
			p.activo = 'S'AND
			p.marcas_id = $mid
		order by p.id desc

		";
		$q = $this->db->query($sql);
		return $q->result();
	}

	function get_productos_by_brand_site(){
		$marcas = $this->get_marcas();
		$r = array();
		foreach($marcas as $m){
			$r[$m->nombre] = array(
				'id'=>$m->id,
				'productos'=>$this->get_productos_by_brand($m->id)
			);
		}
		return $r;
	}

	function get_marcas()
	{
		$this->db->where('activo','S');
		$query = $this->db->get('marcas');
		return $query->result();
	}

	function get_nombre_marca($id)
	{
		$this->db->where('id',$id);
		$c = $this->db->get('marcas');
		if($c->num_rows() > 0){
			$c=$c->result();
			return $c[0]->nombre;
		}else{
			return false;
		}
	}

	// ---> RATING

	function rated_item($pd)
	{
		$this->db->where('usuarios_id',$pd['usuarios_id']);
		$this->db->where('productos_id',$pd['productos_id']);
		$this->db->where('ip',$pd['ip']);
		$q = $this->db->get('productos_rating');
		return ($q->num_rows() > 0)?true:false;
	}

	function rate_item($pd)
	{
		$q = $this->db->insert('productos_rating',$pd);
		return $q;
	}

	function rate_producto($pid)
	{
		$sql = sprintf("select ifnull(avg(valor),0) as promedio from productos_rating where productos_id = %s",$pid);
		$q = $this->db->query($sql);
		$q = $q->result();
		return $q[0]->promedio;
	}

	function get_productos_search($search = null)
	{
		$r = array();
		if($search != null){
			$sql = ("
            select 
              o.id, 
              o.nombre, 
              o.precio,
              o.tipo
            from 
              productos o 
            where 
              o.activo = 'S' 
              and upper(o.nombre) like upper('".$search."%') 
            order by o.nombre asc");
		}else{
			$sql = sprintf("select o.id as id, o.nombre from productos o where o.activo = 'S' order by o.nombre asc limit 10");
		}
		$q = $this->db->query($sql);
		$q = $q->result();
		foreach($q as $row){
			$r[] = array(
				'id'			=> $row->id,
				'descripcion'	=> $row->nombre,
				'precio'		=> formatoMoneda($row->precio),
                'lotes'         => $this->get_lotes_producto($row->id),
                'tipo'          => $row->tipo
			);
		}
		return $r;
	}

	function get_productos_proveedor_search($search = null,$pid)
	{
		$r = array();
		if($search != null){
			$sql = ("
              select 
                o.id, 
                o.nombre, 
                o.precio 
              from 
                productos o 
              where 
                o.proveedor_id = ".$pid." 
                and o.activo = 'S' 
                and upper(o.nombre) like upper('".$search."%') 
                order by o.nombre asc
            ");
		}else{
			$sql = sprintf("select o.id as id, o.nombre from productos o where o.activo = 'S' order by o.nombre asc limit 10");
		}
		$q = $this->db->query($sql);
		$q = $q->result();
		foreach($q as $row){
			$r[] = array(
				'id'			=> $row->id,
				'descripcion'	=> $row->nombre,
				'precio'		=> formatoMoneda($row->precio),
                'lotes'         => $this->get_lotes_producto($row->id)
			);
		}
		return $r;
	}

    function get_productos_default()
    {
        $r = array();
        $sql = ("
            select 
              o.id, 
              o.nombre, 
              o.precio,
              o.tipo
            from 
              productos o 
            where 
              o.activo = 'S' 
              and o.precargar = 'S' 
            order by o.orden asc"
        );
        $q = $this->db->query($sql);
        $q = $q->result();
        foreach($q as $row){
            $r[] = array(
                'id'			=> $row->id,
                'descripcion'	=> $row->nombre,
                'precio'		=> formatoMoneda($row->precio),
                'lotes'         => $this->get_lotes_producto($row->id),
                'tipo'          => $row->tipo
            );
        }
        return array2Object($r);
    }

    function get_medidas_productos_default(){
        $sql = ("
            select 
              o.id
            from 
              productos o 
            where 
              o.activo = 'S' 
              and o.precargar = 'S' 
            order by o.orden asc"
        );
        $q = $this->db->query($sql);
        $q = $q->result();
        $r = [];
        foreach($q as $row){
            $r[$row->id] = $this->get_medidas_producto($row->id);
        }
        return json_encode($r);
    }

	function get_productos_search_usuario($search = null)
	{
		$uid = $this->session->userdata('uid');
		$r = array();
		if($search != null){
			$sql = ("
			select
				o.id,
				o.nombre
			from
				productos o
			where
				o.uid = $uid and
				upper(o.nombre) like upper('%".$search."%')
			order by o.nombre asc");
		}else{
			$sql = sprintf("select o.id as id, o.nombre from productos o where 1 limit 10 order by o.nombre asc");
		}
		$q = $this->db->query($sql);
		$q = $q->result();
		foreach($q as $row){
			$r[] = array(
				'id'				=> $row->id,
				'nombre_completo'	=> $row->nombre,
				'data'				=> $this->get_producto_by_id($row->id)
			);
		}
		return $r;
	}

    function get_lotes_producto($plid){
        $r = [];
        $sql = sprintf("
		  SELECT
			id,
			lote
		  FROM
		  	lotes_productos lp
		  WHERE
		  	productos_id = %s",
            $plid
        );
        $query = $this->db->query($sql);
        foreach($query->result() as $row){
            $r[]=$row;
        }
        return $r;
    }

    function get_medidas_producto($pid){
    	$r = [];
        $sql = sprintf("
		  SELECT
			m.id,
			m.descripcion,
			m.factor,
			m.valor
		  FROM
		  	medidas m,
		  	medidas_productos mp
		  WHERE
		  	m.id = mp.medidas_id
		  	and mp.productos_id = %s",
            $pid
        );
        $query = $this->db->query($sql);
        foreach($query->result() as $row){
            $r[]=$row;
        }
        return $r;
    }

    function get_lotes_producto_by_hash($hash){
        $r = [];
        $sql = sprintf("
		  SELECT
			id,
			lote,
			vencimiento
		  FROM
		  	lotes_productos lp
		  WHERE
		  	hash = %s",
            $hash
        );
        $query = $this->db->query($sql);
        foreach($query->result() as $row){
            $r[]=$row;
        }
        return array2Object($r);
    }

    function update_cantidad_producto($pid){
        $sql = sprintf("select ifnull(sum(cantidad),0) as cantidad from depositos_existencias where productos_id = %s",$pid);
        $q = $this->db->query($sql);
        $q = $q->result();
        $existencia_depositos = $q[0]->cantidad;
        $this->db->where('id',$pid);
        $this->db->set('cantidad',$existencia_depositos);
        $q = $this->db->update($this->tabla);
        return $q;
    }

}
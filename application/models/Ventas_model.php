<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Ventas_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	ventas_model.php
	 * Descripción:	Modelo del modulo de ventas
	 */

	var $data			= array();
	var $tabla			= "";
	var $tabla_det		= "";
	var $base_modulo 	= "";
	var $modulo			= "";

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('galerias_model');
		$this->load->model('categorias_model');
        $this->load->model('usuarios_model');
        $this->load->model('productos_model');
        
		$this->tabla 		= 'ventas_cab';
		$this->tabla_det	= 'ventas_det';
		$this->base_modulo	= 'cms/ventas';
		$this->modulo		= 'ventas';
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
		$sql = "
		    select 
			    a.id, 
			    a.fecha,
			    concat(a.tipo_comprobante,'-',a.serie_comprobante,'-',lpad(a.nro_comprobante,7,'0')) as comprobante,
			    a.cid as cliente,
			    a.total,
			    a.activo as acciones
		    from
			    ventas_cab a 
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
							$value .= setActionButtons(base_url().$this->base_modulo,'editar',$id,'fa-eye','Ver datos de la venta');
							$value .= setActionButtons(base_url().$this->base_modulo,'eliminar',$id,'fa-remove','Eliminar');
							$value = '<div class="center-block">'.$value.'</div>';
							break;
						case 'img':
							$value = sprintf('<img src="%s">',media().$this->modulo.'/thumbs/'.$value);break;
                        case 'total':
                            $value = formatoMoneda($value); break;
						case 'cliente':
						    $cliente = $this->usuarios_model->get_user_by_id($value);
							$value = $cliente[0]->nombre;
							break;
                        case 'id':
                            $value = sprintf('<input type="checkbox" class="pid" name="id[%s]" value="%s" />',$value,$value);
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

    function addCabecera($postdata)
    {
        $query = $this->db->insert($this->tabla,$postdata);
        return array('id'=>$this->db->insert_id(),'status'=>$query);
    }

    function updateCabecera($pid,$postdata)
    {
        $this->db->where('id',$pid);
        $query = $this->db->update($this->tabla,$postdata);
        return array('id'=>$pid,'status'=>$query);
    }

    function addDetalle($parent,$pid,$quantity,$subtotal,$pos,$price,$iva5,$iva10,$mid)
    {
        $postdata = array(
            'ventas_cab_id'=>$parent,
            'productos_id'=>$pid,
            'cantidad'=>$quantity,
            'subtotal'=>$subtotal,
            'iva_5'=>$iva5,
            'iva_10'=>$iva10,
            'orden'=>$pos,
            'precio'=>$price,
            'medidas_id'=>$mid
        );
        $query = $this->db->insert($this->tabla_det,$postdata);
        return array('id'=>$this->db->insert_id(),'status'=>$query);
    }

    function get($id)
	{
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla);
		return $query;
	}

    function get_cabecera($id)
    {
        $this->db->where('id',$id);
        $query = $this->db->get($this->tabla);
        return $query;
    }

    function get_detalle($id)
    {
        $sql = sprintf("
          select 
            p.productos_id as pid,
            o.nombre as descripcion,
            p.precio,
            p.cantidad,
            p.iva_5,
            p.iva_10,
            ifnull( (select concat(m.id,'|',m.descripcion,'|',m.factor) from medidas m where m.id = p.medidas_id),'0|SIN MEDIDA' ) as mid,
            p.subtotal 
          from 
            %s p, 
            productos o 
          where 
            p.productos_id = o.id 
            and p.ventas_cab_id = %s
        ", $this->tabla_det, $id);
        $query = $this->db->query($sql);
        return $query->result();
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
			$this->deleteDetalle($id);
			$this->db->where('id',$id);
			$query = $this->db->delete($this->tabla);
			return $query;
		}else{
			return false;
		}
	}

	function deleteDetalle($parent){
        $this->db->where('ventas_cab_id',$parent);
        $query = $this->db->delete($this->tabla_det);
        return $query;
    }

	function set_status($id,$value)
	{
		$this->db->where('id',$id);
		$data = array( 'activo' => ($value == 0)?'N':'S' );
		$query = $this->db->update($this->tabla,$data);
		return $query;
	}

    /***************************************
     * MISCELANEOS - INTEGRACION
     ***************************************/

	function get_productos_search($search = null)
	{
		$r = array();
		if($search != null){
			$sql = ("select o.id, o.nombre from productos o where upper(o.nombre) like upper('".$search."%') order by o.nombre asc");
		}else{
			$sql = sprintf("select o.id as id, o.nombre from productos o where 1 limit 10 order by o.nombre asc");
		}
		$q = $this->db->query($sql);
		$q = $q->result();
		foreach($q as $row){
			$r[] = array(
				'id'				=> $row->id,
				'nombre_completo'	=> $row->nombre,
				'data'				=> $row
			);
		}
		return $r;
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

	function get_next_id(){
	    $r = [];
	    $sql = sprintf("select ifnull(max(id)+1,1) as id from %s",$this->tabla);
	    $query = $this->db->query($sql);
	    $r = $query->result();
	    return $r[0]->id;
    }

    function get_next_nro_comprobante($data){
        $r = [];
        $sql = sprintf("
          select 
            ifnull(max(nro_comprobante)+1,1) as nro_comprobante 
          from 
            %s v 
          where 
            v.tipo_comprobante = '%s' 
            and v.serie_comprobante = '%s'
        ",$this->tabla,$data['tipo_comprobante'],$data['serie_comprobante']);
        $query = $this->db->query($sql);
        $r = $query->result();
        return $r[0]->nro_comprobante;
    }

    function is_valid_id($pid){
	    $this->where('id',$pid);
	    $query = $this->db->get($this->tabla);
	    return ($query->num_rows() > 0)?false:true;
    }

    function get_pedidos($params){
        $r = [];
        foreach($params as $pedido):
            $cabecera = $this->get_cabecera($pedido);
            $cabecera = $cabecera->result();
            $r[]=array(
                'cab'=>$cabecera[0],
                'det'=>$this->get_detalle($pedido)
            );
        endforeach;
        return array2Object($r);
    }

    function genera_lote(){
        $r = "";
        $chars = strtoupper("abcdefghijklmnopqrstuvwxyz");
        $numPedidos = $this->get_num_pedidos_mes(date("m"));
        $serie = substr($chars,($numPedidos>0)?$numPedidos-1:$numPedidos,1);
        $nro = $this->get_nro_pedido_fecha(date('Y-m-d'))+1;
        return $serie.$nro.date('dmY');
    }

    function get_num_pedidos_mes($mes){
        $sql = sprintf("
          select 
            count(*) as pedidos 
          from (
            SELECT 
              fecha_pedido 
            FROM 
              pedidos_cab 
            where 
              month(fecha_pedido) = %s 
            group by fecha_pedido) as t
        ",$mes);
        $query = $this->db->query($sql);
        $query = $query->result();
        return $query[0]->pedidos;
    }

    function get_nro_pedido_fecha($fecha){
        $sql = sprintf("
            select 
              count(*) as pedidos
            from 
              pedidos_cab c
            where
              c.fecha_pedido = '%s'
        ",$fecha);
        $query = $this->db->query($sql);
        $query = $query->result();
        return $query[0]->pedidos;
    }

    function get_ventas($params){
        $r = [];
        foreach($params as $venta):
            $cabecera = $this->get_cabecera($venta);
            $cabecera = $cabecera->result();
            $r[]=array(
                'cab'=>$cabecera[0],
                'det'=>$this->get_detalle($venta)
            );
        endforeach;
        return array2Object($r);
    }

}

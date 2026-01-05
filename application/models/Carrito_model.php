<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Carrito_model extends CI_Model {
	
	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	carrito_model.php
	 * Descripción:	Modelo del Carrito de Compras
	 */
	var $dias	= array();
	var $meses	= array();
	var $assets	= "";
	var $base	= "";
	var $media	= "";
	var $table	= "";
	var $uid	= NULL;
	
	function __construct()
    {
        parent::__construct();
		$this->load->database();
		// MODELOS
		$this->load->model('articulos_model');
		$this->load->model('categorias_model');
		$this->load->model('productos_model');
		// VARIABLES
		$this->table = "carritos";
		$this->dias 	= unserialize(DIAS);
		$this->meses 	= unserialize(MESES);
		$this->assets 	= str_replace('index.php/','',base_url()).'assets/';
		$this->media 	= str_replace('index.php/','',base_url()).'assets/media/';
		$this->uid		= $this->session->userdata('uid');
    }
	
	function get_carrito_usuario($uid)
	{
		$r = false;
		$this->db->where('usuarios_id',$uid);
		$this->db->where('activo','S');
		$this->db->order_by('fecha_alta','desc');
		$q = $this->db->get($this->table);
		if($q->num_rows() > 0){
			$q = $q->result();
			$r = $q[0]->id;
		}
		return $r;
	}
	
	function add_carrito($user_id)
	{
		$uid = uniqid();
		$this->db->trans_start();
		$data = array(
			'fecha_alta'	=> date('Y-m-m H:i:s'),
			'uid' 			=> $uid,
			'usuarios_id' 	=> $user_id
		);
		$q = $this->db->insert($this->table,$data);
		$cid = $this->db->insert_id();
		$this->db->trans_complete();
		return  $cid;
	}
	
	function add_item_carrito($pd)
	{
		// ---> AGREGAMOS EL ITEM AL CARRITO
		$q = $this->db->insert('productos_carritos',$pd);
		// ---> SUMAMOS EL TOTAL DEL DETALLE
		$this->db->select('sum(subtotal) as total');
		$this->db->where('carritos_id',$pd['carritos_id']);
		$total = $this->db->get('productos_carritos');
		$total = $total->result();
		$total = $total[0]->total;
		// ---> UPDATEAMOS EL TOTAL EN LA CABECERA DEL CARRITO
		$data = array( 'total'=>$total );
		$this->db->where('id',$pd['carritos_id']);
		$this->db->where('usuarios_id',$this->uid);
		$u = $this->db->update($this->table,$data);
		return $q;
	}
	
	function del_item_carrito($pd)
	{
		$this->db->where('carritos_id',$pd['carritos_id']);
		$this->db->where('productos_id',$pd['productos_id']);
		return $this->db->delete('productos_carritos');
	}
	
	function upd_item_carrito($pd)
	{
		$this->db->where('carritos_id',$pd['carritos_id']);
		$this->db->where('productos_id',$pd['productos_id']);
		$q = $this->db->update('productos_carritos',$pd);
		if($q){
			// ---> SUMAMOS EL TOTAL DEL DETALLE
			$this->db->select('sum(subtotal) as total');
			$this->db->where('carritos_id',$pd['carritos_id']);
			$total = $this->db->get('productos_carritos');
			$total = $total->result();
			$total = $total[0]->total;
			// ---> UPDATEAMOS EL TOTAL EN LA CABECERA DEL CARRITO
			$data = array( 'total'=>$total );
			$this->db->where('id',$pd['carritos_id']);
			$this->db->where('usuarios_id',$this->uid);
			$u = $this->db->update($this->table,$data);	
		}
		return $q;
	}
	
	function existe_item($pd)
	{
		$this->db->where('productos_id',$pd['productos_id']);
		$this->db->where('carritos_id',$pd['carritos_id']);	
		$q = $this->db->get('productos_carritos');
		return ($q->num_rows() > 0)?true:false;
	}
	
	function get_carrito($cid)
	{
		$sql = sprintf("
		SELECT 
			p.id,
			p.codigo,
			p.nombre,
			p.descripcion,
			p.precio,
			pc.cantidad,
			pc.subtotal,
			m.codigo AS moneda,
			p.costo_envio as envio,
			pc.carritos_id as cid,
			IFNULL((SELECT 
							o.src
						FROM
							objetos o,
							galerias_objetos go,
							productos_galerias pg
						WHERE
							o.id = go.objetos_id
								AND go.galerias_id = pg.galerias_id
								AND pg.productos_id = p.id
						LIMIT 1),
					'default.jpg') as img
		FROM
			productos p,
			productos_carritos pc,
			monedas m
		WHERE
			p.id = pc.productos_id AND
			p.monedas_id = m.id AND
			pc.carritos_id = %s		
		",$cid);
		$q = $this->db->query($sql);
		return $q->result();
	}
	
	function procesar_carrito($cid,$pd)
	{
		$this->db->where('id',$cid);
		$q = $this->db->update($this->table,$pd);
		return $q;	
	}
	
	function check_disponible($pid,$solicitado){
		$sql = sprintf("select p.cantidad from productos p where p.id = %s",$pid);
		$q = $this->db->query($sql);
		$q = $q->result();
		$q = $q[0];
		if($q->cantidad >= $solicitado){
			$r = array(
				'status'=>true,
				'disponible'=>$q->cantidad,
				'cantidad'=>$solicitado
			);
		}else{
			$r = array(
				'status'=>false,
				'disponible'=>$q->cantidad,
				'cantidad'=>$solicitado
			);
		}
		return $r;
	}

	// ---> HISTORICO PEDIDOS

	function get_pedidos_usuario($uid){
		$sql = sprintf("
			select 
				c.id, 
				c.fecha_alta creado, 
				c.nombre, 
				c.apellido, 
				c.fecha_proceso procesado, 
				c.total, 
				(select count(*) from productos_carritos pc where pc.carritos_id = c.id) as items,
				c.activo as acciones
			from 
				carritos c
			where 
				c.usuarios_id = %s
				and c.fecha_proceso is not NULL
		",$uid);
		$query = $this->db->query($sql);
		$r = array();
		if($query->num_rows() > 0):
			foreach($query->result() as $row):
				$r[] = $row;
			endforeach;
		endif;
		return $r;
	}

}

?>

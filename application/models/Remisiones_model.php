<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Remisiones_model extends CI_Model {
	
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
        $this->load->model('movimientos_model');
        $this->load->model('medidas_model');

		//VARIABLES
		$this->tabla 			= 'remisiones_cab';
		$this->tabla_det 		= 'remisiones_det';
		$this->modulo			= 'remisiones';
		$this->base_modulo		= 'cms/remisiones';
		$this->assets			= $this->admin_model->assets;
    }
	
	function get_data()
	{
		$columnas = array();
		$sw = false;
		$sql = sprintf("
			select 
				o.id,
				o.fecha_comprobante,
				concat(o.tipo_comprobante,'-',o.serie_comprobante,'-',o.nro_comprobante) as comprobante,
				o.tipo_remision as tipo,
				fn_nombre_usuario(o.clientes_id) as cliente,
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
							/*if($value == 'S'){
								$value = setActionButtons(base_url().$this->base_modulo,'desactivar',$id,'fa-toggle-off','Desactivar');
							}else{
								$value = setActionButtons(base_url().$this->base_modulo,'activar',$id,'fa-toggle-on','Activar');
							}*/
                            $value = setActionButtons(base_url().$this->base_modulo,'editar',$id,'fa-pencil','Editar');
                            $value .= setActionButtons(base_url().$this->base_modulo,'cancelar',$id,'fa-ban','Eliminar');
							$value = '<div class="center_btn">'.$value.'</div>';		
							break;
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

    function addDetalle($parent,$pid,$qtty,$pos,$lote,$mid,$eid_source,$eid_target)
    {
        $factor = $this->medidas_model->get_factor_medida($mid);
        $postdata = array(
            'remisiones_cab_id' => $parent,
            'productos_id' => $pid,
            'cantidad' => $qtty,
            'cantidad_medida' => ($qtty * $factor),
            'orden' => $pos,
            'lote_id' => $lote,
            'medidas_id' => $mid,
            'eid_origen' => $eid_source,
            'eid_destino' => $eid_target
        );
        $query = $this->db->insert($this->tabla_det, $postdata);
        return array('id' => $this->db->insert_id(), 'status' => $query);
    }

    function get($id)
    {
        $this->db->where('id',$id);
        $query = $this->db->get($this->tabla);
        return $query;
    }

    function get_next_nro_comprobante($data){
        $r = [];
        $sql = sprintf("
          select 
            ifnull(max(nro_comprobante)+1,1) as nro_comprobante 
          from 
            %s r 
          where 
            r.tipo_comprobante = '%s' 
            and r.serie_comprobante = '%s'
        ",$this->tabla,$data['tipo_comprobante'],$data['serie_comprobante']);
        $query = $this->db->query($sql);
        $r = $query->result();
        return $r[0]->nro_comprobante;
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
          p.cantidad,
          p.cantidad_medida,
          (select lp.lote from lotes_productos lp where p.lote_id = lp.id) as lote,
          (select lp.vencimiento from lotes_productos lp where p.lote_id = lp.id) as vencimiento,
          ifnull( (select concat(m.id,'|',m.descripcion,'|',m.factor) from medidas m where m.id = p.medidas_id),'0|SIN MEDIDA' ) as mid,
          p.eid_origen,
          p.eid_destino
        from
          %s p,
          productos o
        where
          p.productos_id = o.id
          and p.remisiones_cab_id = %s
        ", $this->tabla_det, $id);
        $query = $this->db->query($sql);
        $r = array();
        foreach($query->result() as $row):
            $item = array();
            foreach($row as $field => $data):
                $item[$field] = $data;
            endforeach;
            $item['eid'] = 0;
            $r[]=$item;
        endforeach;
        return array2Object($r);
    }

}
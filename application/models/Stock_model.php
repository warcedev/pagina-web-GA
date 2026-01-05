<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Stock_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	stock_model.php
	 * Descripción:	Modelo del modulo de stock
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

		$this->load->model('movimientos_model');
        $this->load->model('usuarios_model');
        $this->load->model('medidas_model');

		$this->tabla 		= 'compras_cab';
		$this->tabla_det	= 'compras_det';
		$this->base_modulo	= 'cms/stock';
		$this->modulo		= 'pedidos';
	}

	function get_data()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		$sql = "
		    SELECT
			    a.id,
			    a.fecha_pedido as fecha,
			    a.pid as paciente,
			    a.iid as institucion,
			    a.total,
			    a.activo as acciones
		    FROM
			    pedidos_cab a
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
							$value = sprintf('<img src="%s">',media().$this->modulo.'/thumbs/'.$value);break;
						case 'paciente':
						    $paciente = $this->usuarios_model->get_user_by_id($value);
							$value = $paciente[0]->nombre;
							break;
                        case 'institucion':
                            $institucion = $this->usuarios_model->get_user_by_id($value);
                            $value = $institucion[0];
                            $value = $value->nombre;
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

    function get_data_filtered($filter)
    {
        //inicializamos las variables
        $columnas = array();
        $sw = false;
        switch($filter){
            case 'compras':
                $sql = "
                    SELECT
                        a.id,
                        a.fecha_hora as fecha,
                        a.proveedor_id as proveedor,
                        concat(a.tipo_comprobante,' ',a.serie_comprobante,'-',a.nro_comprobante) as comprobante,
                        a.total,
                        a.activo as acciones
                    FROM
                        compras_cab a
                    WHERE
			            a.activo = 'S'
                ";
                break;
            default:
                $sql = "
                    SELECT
                        a.id,
                        a.fecha_hora as fecha,
                        a.proveedor_id as proveedor,
                        concat(a.tipo_comprobante,'-',a.serie_comprobante,'-',a.nro_comprobante) as comprobante,
                        a.total,
                        a.activo as acciones
                    FROM
                        compras_cab a
                    WHERE
                        a.activo = 'S'
                ";
                break;
        }

        $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            $results = $query->result_array();
            foreach($results as $user){
                $valores = array();
                $id = $user['id'];
                foreach($user as $key => $value){
                    switch($key){
                        case 'acciones':
                            /*if($value == 'S'){
                                $value = setActionButtons(base_url().$this->base_modulo,'desactivar',$id,'fa-toggle-off','Desactivar');
                            }else{
                                $value = setActionButtons(base_url().$this->base_modulo,'activar',$id,'fa-toggle-on','Activar');
                            }*/
                            $value = setActionButtons(base_url().$this->base_modulo,'editar',$id,'fa-pencil','Editar');
                            $value .= setActionButtons(base_url().$this->base_modulo,'cancelar',$id,'fa-ban','Eliminar');
                            $value = '<div class="center-block">'.$value.'</div>';
                            break;
                        case 'img':
                            $value = sprintf('<img src="%s">',media().$this->modulo.'/thumbs/'.$value);break;
                        case 'proveedor':
                            $proveedor = $this->usuarios_model->get_user_by_id($value);
                            $value = (count($proveedor)>0)?$proveedor[0]->nombre:'---';
                            break;
                        case 'total':
                            $value = formatoMoneda($value);
                            break;
                        case 'id':
                            // $value = sprintf('<input type="checkbox" class="pid" name="id[%s]" value="%s" />',$value,$value);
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

    function addDetalle($parent,$pid,$price,$qtty,$qttyDoc,$subtotal,$pos,$lote,$mid)
    {
        $factor = $this->medidas_model->get_factor_medida($mid);
        $postdata = array(
            'compras_cab_id' => $parent,
            'productos_id' => $pid,
            'cantidad' => $qtty,
            'cantidad_medida' => ($qtty * $factor),
            'cantidad_declarada' => $qttyDoc,
            'precio' => formatoNumeroDB($price),
            'subtotal' => formatoNumeroDB($subtotal),
            'orden' => $pos,
            'lote_id' => $lote,
            'medidas_id' => $mid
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

    function get_cabecera($id)
    {
        $this->db->where('id',$id);
        $query = $this->db->get($this->tabla);
        return $query;
    }

    function get_detalle($id)
    {
        $movimientos_id = $this->movimientos_model->getMovimientoID($id,'COMPRA');
        $sql = sprintf("
        select
          p.productos_id as pid,
          o.nombre as descripcion,
          p.precio,
          p.cantidad,
          p.cantidad_medida,
          p.cantidad_declarada,
          (select lp.lote from lotes_productos lp where p.lote_id = lp.id) as lote,
          (select lp.vencimiento from lotes_productos lp where p.lote_id = lp.id) as vencimiento,
          ifnull( (select concat(m.id,'|',m.descripcion,'|',m.factor) from medidas m where m.id = p.medidas_id),'0|SIN MEDIDA' ) as mid,
          p.subtotal
        from
          %s p,
          productos o
        where
          p.productos_id = o.id
          and p.compras_cab_id = %s
        ", $this->tabla_det, $id);
        $query = $this->db->query($sql);
        $r = array();
        foreach($query->result() as $row):
            $item = array();
            foreach($row as $field => $data):
                $item[$field] = $data;
            endforeach;
            $item['eid'] = $this->movimientos_model->getUbicacionExistencia($row->pid,$movimientos_id);
            $r[]=$item;
        endforeach;
        return array2Object($r);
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
			$this->seguimientos_estados_model->deleteSeguimientosPedido($id);
            $this->deleteDetalle($id);
			$this->db->where('id',$id);
			$query = $this->db->delete($this->tabla);
			return $query;
		}else{
			return false;
		}
	}

	function cancel($id){

    }

	function deleteDetalle($parent){
        $this->db->where('pedido_nro',$parent);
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

}

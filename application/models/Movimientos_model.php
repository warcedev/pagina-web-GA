<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Movimientos_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	movimientos_model.php
	 * Descripción:	Modelo del modulo de movimientos de stock
	 */

	var $data			= array();
	var $tabla			= "";
    var $tabla_det		= "";
    var $tabla_exs		= "";
	var $base_modulo 	= "";

	function __construct()
	{
		parent::__construct();
		$this->load->database();

        $this->load->model('depositos_model');
        $this->load->model('tipos_movimientos_model');
        $this->load->model('medidas_model');
        $this->load->model('productos_model');

		$this->tabla 		= 'depositos_movimientos_cab';
        $this->tabla_det	= 'depositos_movimientos_det';
        $this->tabla_exs	= 'depositos_existencias';
        $this->base_modulo	= 'cms/movimientos';

	}

	function get_data()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		$sql = sprintf("
			select 
				c.id,
				c.fecha_hora,
                ifnull((c.depositos_id), '1' ) as depositos_id,
				(select count(*) from depositos_movimientos_det d where d.movimientos_id = c.id) as items,
				c.tipos_movimientos_id,
				c.id as acciones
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
                            $value = setActionButtons(base_url().$this->base_modulo,'ver',$id,'fa-eye','Ver');
							$value = '<div class="center-block">'.$value.'</div>';
							break;
                        case 'depositos_id':
                            $value = $this->depositos_model->get_nombre_deposito($value);
                            break;
                        case 'tipos_movimientos_id':
                            $value = $this->tipos_movimientos_model->get_nombre_tipo_movimiento($value);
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
		return $query;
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
          p.pid,
          o.nombre as descripcion,
          p.cantidad_medida,
          p.cantidad_declarada,
          p.medidas_id,
          p.lote_id
        from
          %s p,
          productos o
        where
          p.pid = o.id
          and p.movimientos_id = %s
        ", $this->tabla_det, $id);
        $query = $this->db->query($sql);
        $r = [];
        foreach($query->result() as $row):
            $item = array();
            foreach ($row as $key => $value):
                $item[$key]=$value;
            endforeach;
            $item['medidas']=$this->productos_model->get_medidas_producto($row->pid);
            $item['lotes']=$this->productos_model->get_lotes_producto($row->pid);
            $r[] = $item;
        endforeach;
        return array2Object($r);
    }

	function edit($postdata,$id)
	{
		$this->db->where('id',$id);
		$query = $this->db->update($this->tabla, $postdata);
		return $query;
	}

	function delete($id)
	{
		$this->db->select('id');
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
		    $this->deleteDetalle($id);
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

    /*******************************
     * MISCELANEOS - INTEGRACION
     *******************************/

    function addCabecera($postdata)
    {
        $query = $this->db->insert($this->tabla,$postdata);
        return array('id'=>$this->db->insert_id(),'status'=>$query);
    }

    function addDetalle($parent,$pid,$quantity,$quantity_doc,$pos,$mid,$standarMeasure=false,$lote = false)
    {
        $factor = $this->medidas_model->get_factor_medida($mid,$standarMeasure);
        $postdata = array(
            'movimientos_id'=>$parent,
            'pid'=>$pid,
            'cantidad'=>$quantity,
            'cantidad_medida'=>($quantity*$factor),
            'cantidad_declarada'=>($quantity_doc*$factor),
            'medidas_id'=>$mid,
            'orden'=>$pos
        );
        if($lote){
            $postdata['lote_id'] = $lote;
        }
        $query = $this->db->insert($this->tabla_det,$postdata);
        return array('id'=>$this->db->insert_id(),'status'=>$query);
    }

    function updateCabecera($pid,$postdata)
    {
        $this->db->where('id',$pid);
        $query = $this->db->update($this->tabla,$postdata);
        return array('id'=>$pid,'status'=>$query);
    }

    function getDepositoMovimiento($id,$tipo){
        $this->db->select('depositos_id');
        if($tipo == 1):
            $this->db->where('compras_cab_id',$id);
        else:
            $this->db->where('pedidos_cab_id',$id);
        endif;
        $this->db->where('tipos_movimientos_id',$tipo);
        $query = $this->db->get($this->tabla);
        $r = $query->result();
        return $r[0]->depositos_id;
    }

    function getMovimientoID($id_operacion,$tipo){
        switch($tipo):
            case 'COMPRA'       : $sql = sprintf("select id from %s where compras_cab_id = %s",$this->tabla,$id_operacion); break;
            case 'VENTA'        : $sql = sprintf("select id from %s where ventas_cab_id = %s",$this->tabla,$id_operacion); break;
            case 'PEDIDO'       : $sql = sprintf("select id from %s where pedidos_cab_id = %s",$this->tabla,$id_operacion); break;
            case 'REMISION'     : $sql = sprintf("select id from %s where remisiones_cab_id = %s",$this->tabla,$id_operacion); break;
        endswitch;
        $query = $this->db->query($sql);
        $r = 0;
        foreach($query->result() as $row):
            $r = $row->id;
        endforeach;
        return $r;
    }

    function addExistenciaDeposito($did,$qtty,$pid,$mid,$contenedor,$movimiento_id,$standarMeasure = false){

        $factor = $this->medidas_model->get_factor_medida($mid,$standarMeasure);
        /*********************************
         * DEBUG
         ********************************
        echo "***** addExistenciaDeposito *****".PHP_EOL;
        echo "cantidad: ".$qtty.PHP_EOL;
        echo "medidas_id: ".$mid.PHP_EOL;
        echo "factor: ".$factor.PHP_EOL;
        echo "productos_id: ".$pid.PHP_EOL;
        echo "depositos_id: ".$did.PHP_EOL;
        echo "contenedor: ".$contenedor.PHP_EOL;
        */

        /*********************************
         * CANTIDAD ACTUAL
         *********************************/
        $filter = array('depositos_id' => $did, 'productos_id' => $pid);
        $currentQtty = 0;
        $this->db->select('cantidad,cantidad_medida');
        $this->db->where($filter);
        $query = $this->db->get($this->tabla_exs);
        if ($qtty > 0 || $qtty < 0):
            if ($query->num_rows() > 0) :
                $query = $query->result();
                $currentQtty = $query[0]->cantidad;
                $currentMeasuredQtty = $query[0]->cantidad_medida;
                $cantidad = ($currentQtty + $qtty);
                $cantidadMedida = $currentMeasuredQtty + ($qtty * $factor);
                $this->db->set('cantidad', $cantidad);
                $this->db->set('cantidad_medida', $cantidadMedida);
                $this->db->where($filter);
                $query = $this->db->update($this->tabla_exs);
            else:
                $postdata = array(
                    'cantidad' => ($currentQtty + $qtty),
                    'cantidad_medida' => ($currentQtty + ($qtty * $factor)),
                    'productos_id' => $pid,
                    'depositos_id' => $did,
                    'estantes_det_id' => $contenedor,
                    'movimientos_id' => $movimiento_id
                );
                $query = $this->db->insert($this->tabla_exs, $postdata);
            endif;
            $this->updateUbicacionesStock($qtty, $contenedor, $mid, $standarMeasure);
        endif;
        return array('status' => $query);
    }

    function removeExistenciaDeposito($did,$qtty,$pid,$mid,$contenedor){
        $factor = 1;
        if ($mid != null) {
            $medida = $this->medidas_model->get_medida($mid);
            $factor = $medida->factor;
        }
        /*********************************
         * CANTIDAD ACTUAL
         *********************************/
        $filter = array('depositos_id' => $did, 'productos_id' => $pid);
        $current = 0;
        $this->db->select('cantidad');
        $this->db->where($filter);
        $query = $this->db->get($this->tabla_exs);
        $postdata = array(
            'cantidad' => $current + ($qtty * $factor),
            'productos_id' => $pid,
            'depositos_id' => $did,
            'estantes_det_id' => $contenedor
        );
        if ($query->num_rows() > 0) {
            $query = $query->result();
            $current = $query[0]->cantidad;
            $this->db->set('cantidad', $current + ($qtty * $factor));
            $this->db->where($filter);
            $query = $this->db->update($this->tabla_exs);
        } else {
            $query = $this->db->insert($this->tabla_exs, $postdata);
            $this->updateUbicacionesStock($postdata['cantidad'],$contenedor,$mid);
        }
        return array('status' => $query);
    }

    function updateUbicacionesStock($qtty, $contenedor, $mid,$standarMeasure = false){
        $factor = $this->medidas_model->get_factor_medida($mid,$standarMeasure);
        /*********************************
         * DEBUG
         ********************************
        echo "***** updateUbicacionesStock *****".PHP_EOL;
        echo "medidas_id: ".$mid.PHP_EOL;
        echo "factor: ".$factor.PHP_EOL;
        echo "contenedor: ".$contenedor.PHP_EOL;
        */

        /*********************************
         * CANTIDAD ACTUAL
         *********************************/
        $filter = array('id' => $contenedor);
        $current = 0;
        $this->db->select('items');
        $this->db->where($filter);
        $query = $this->db->get('estantes_det');
        if ($query->num_rows() > 0) {
            $query = $query->result();
            $current = $query[0]->items;
        }
        $pd_contenedor_estante = array('items' => $current + ($qtty * $factor));
        /*********************************
         * UPDATE DE ITEMS CONTENEDOR
         *********************************/
        $this->db->where('id', $contenedor);
        $query = $this->db->update('estantes_det', $pd_contenedor_estante);
        return $query;
    }

    function hasUbicacionStock($pid, $did, $movimientos_id)
    {
        $this->db->where('productos_id', $pid);
        $this->db->where('depositos_id', $did);
        $this->db->where('movimientos_id', $movimientos_id);
        $query = $this->db->get($this->tabla_exs);
        $r = false;
        foreach ($query->result() as $row):
            if ($row->estantes_det_id > 0):
                $r = true;
                break;
            endif;
        endforeach;
        return $r;
    }

    function updateExistenciaUbicacion($pid, $did, $movimientos_id, $contenedor)
    {
        $this->db->where('productos_id', $pid);
        $this->db->where('depositos_id', $did);
        $this->db->where('movimientos_id', $movimientos_id);
        $postdata = array('estantes_det_id'=>$contenedor);
        $query = $this->db->update($this->tabla_exs, $postdata);
        return array('status' => $query);
    }

    function getUbicacionExistencia($pid,$movimientos_id){
        $this->db->where('productos_id', $pid);
        $this->db->where('movimientos_id', $movimientos_id);
        $query = $this->db->get($this->tabla_exs);
        $r = 0;
        foreach($query->result() as $row):
            $r = ($row->estantes_det_id != null)?$row->estantes_det_id:0;
        endforeach;
        return $r;
    }

    function getContenedorProductoDeposito($pid,$did){
        $sql = sprintf("
        select estantes_det_id
        from %s e
        where e.productos_id = %s
          and e.depositos_id = %s
        order by id desc
        limit 1;
        ",$this->tabla_exs,$pid,$did);
        $query = $this->db->query($sql);
        $r = null;
        foreach($query->result() as $row):
            $r = ($row->estantes_det_id != null) ? $row->estantes_det_id : null;
        endforeach;
        return $r;
    }

    function deleteDetalle($parent){
        $this->db->where('movimientos_id',$parent);
        $query = $this->db->delete($this->tabla_det);
        return $query;
    }

    function deleteMovimientoPedido($pedido){
        $result = [];
        $this->db->where('pedidos_cab_id',$pedido);
        $query = $this->db->get($this->tabla);
        foreach($query->result() as $row):
            $result[]=$this->delete($row->id);
        endforeach;
        return $result;
    }

}
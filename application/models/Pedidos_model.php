<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Pedidos_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	pedidos_model.php
	 * Descripción:	Modelo del modulo de pedidos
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
		$this->tabla 		= 'pedidos_cab';
		$this->tabla_det	= 'pedidos_det';
		$this->base_modulo	= 'cms/pedidos';
		$this->modulo		= 'pedidos';
	}

	function get_data()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		$sql = "
        select 
            a.id, 
            a.id as pid,
            date_format(a.fecha_pedido,'%d-%m-%Y') as fecha,
            a.lote,
            a.pid as paciente,
            a.iid as institucion,
            a.tipo_institucion as tipo,
            a.total,
            ifnull((select e.nombre from seguimientos_pedidos sp, estados e where sp.pid = a.id and sp.id_estados_nuevo = e.id order by sp.id desc limit 1),'---') as estado,
            a.activo as acciones
        from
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
                            $value = '---';
                            if(count($paciente)):
                                $value = $paciente[0];
                                $value = $value->nombre;
                            endif;
							break;
                        case 'institucion':
                            $institucion = $this->usuarios_model->get_user_by_id($value);
                            $value = '---';
                            if(count($institucion)):
                                $value = $institucion[0];
                                $value = $value->nombre;
                            endif;
                            break;
                        case 'id':
                            $value = sprintf('<input type="checkbox" class="pid" name="id[%s]" value="%s" />',$value,$value);
                            break;
                        case 'total':
                            $value = formatoMoneda($value);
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

    function addDetalle($parent,$pid,$quantity,$quantity_adj,$subtotal,$pos,$price,$price_ml,$mid)
    {
        $postdata = array(
            'pedido_nro'=>$parent,
            'pid'=>$pid,
            'cantidad'=>$quantity,
            'cantidad_medida'=>$quantity_adj,
            'subtotal'=>$subtotal,
            'orden'=>$pos,
            'precio'=>$price,
            'precio_ml'=>$price_ml,
            'medidas_id'=>($mid==0)?NULL:$mid
        );
        $query = $this->db->insert($this->tabla_det,$postdata);
        return array('id'=>$this->db->insert_id(),'status'=>$query);
    }

    function updateCabecera($pid,$postdata)
    {
        $this->db->where('id',$pid);
        $query = $this->db->update($this->tabla,$postdata);
        return array('id'=>$pid,'status'=>$query);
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
        $result = [];
        $sql = sprintf("
            select 
              p.pid,
              o.nombre as descripcion,
              o.tipo,
              p.precio,
              p.cantidad,
              p.cantidad_medida, 
              (ifnull((select concat(m.id,'|',m.descripcion,'|',m.factor) from medidas m, medidas_productos mp where m.id = mp.medidas_id and mp.productos_id = o.id and p.medidas_id = m.id),0)) as medida,
              p.subtotal 
            from 
              %s p, 
              productos o 
            where 
              p.pid = o.id 
              and p.pedido_nro = %s
            order by o.orden asc
        ", $this->tabla_det, $id);
        $query = $this->db->query($sql);
        foreach($query->result() as $row):
            $dataMedida = explode('|',$row->medida);
            $medida = array(
                'id'=>0,
                'descripcion'=>'###',
                'factor'=>1
            );
            if(count($dataMedida)>1):
                $medida = array(
                    'id'=>$dataMedida[0],
                    'descripcion'=>$dataMedida[1],
                    'factor'=>$dataMedida[2]
                );
            endif;
            $result[] = array(
                'pid' => $row->pid,
                'descripcion' => $row->descripcion,
                'precio' => $row->precio,
                'cantidad' => $row->cantidad,
                'cantidad_medida' => $row->cantidad_medida,
                'medida' => $medida,
                'subtotal' => $row->subtotal,
                'tipo' => $row->tipo
            );
        endforeach;
        return array2Object($result);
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
		    /*****************************************
             * ELIMINAMOS EL SEGUIMIENTO DEL PEDIDO
             *****************************************/
			$this->seguimientos_estados_model->deleteSeguimientosPedido($id);

			/*****************************************************
             * ELIMINAMOS EL MOVIMIENTO GENERADO POR EL PEDIDO
             *****************************************************/
			$this->movimientos_model->deleteMovimientoPedido($id);
            $this->updateExistenciaPedido($id);
            /*****************************************************
             * ELIMINAMOS EL DETALLE Y LA CABECERA
             *****************************************************/
            $this->deleteDetalle($id);
			$this->db->where('id',$id);
			$query = $this->db->delete($this->tabla);
			return $query;
		}else{
			return false;
		}
	}

    function deleteDetalle($parent)
    {
        $this->db->where('pedido_nro',$parent);
        $query = $this->db->delete($this->tabla_det);
        return $query;
    }

    function updateExistenciaPedido($id)
    {
        $depositos_id = $this->depositos_model->get_id_deposito('PRODUCCION');
        /*****************************************************
         * DETALLE PEDIDO
         *****************************************************/
	    $this->db->where('pedido_nro',$id);
	    $query = $this->db->get($this->tabla_det);
	    foreach($query->result() as $item):
            $this->movimientos_model->removeExistenciaDeposito($depositos_id,-$item->cantidad_medida,$item->id,$item->medidas_id,null);
            $this->productos_model->update_cantidad_producto($item->id);
        endforeach;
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

    function get_next_id()
    {
	    $r = [];
	    $sql = sprintf("select ifnull(max(id)+1,1) as id from %s",$this->tabla);
	    $query = $this->db->query($sql);
	    $r = $query->result();
	    return $r[0]->id;
    }

    function is_valid_id($pid)
    {
	    $this->db->where('id',$pid);
	    $query = $this->db->get($this->tabla);
	    return ($query->num_rows() > 0)?false:true;
    }

    function get_pedidos($params)
    {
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

    function genera_lote($fecha=false,$paciente=false,$dia=false)
    {
        $nro        = $this->get_nro_pedido_fecha(date('Y-m-d'))+1;
        $serie      = $this->get_serie_fecha(date('Y-m-d'));
        if($fecha):
            $fecha      = formatoFechaDB($fecha);
	        $ts         = strtotime($fecha);
            $nro        = $this->get_nro_pedido_fecha(date('Y-m-d',$ts))+1;
            $serie      = $this->get_serie_fecha(date('Y-m-d',$ts));
	        $strfecha   = date('dmY',$ts);
	        if($paciente || $dia):
                $output = $serie.$dia.$paciente->iniciales.$paciente->id.$nro.$strfecha;
	        else:
                $output = $serie.$nro.date('dmY',$ts);
            endif;
        else:
            $output = $serie.$nro.date('dmY');
        endif;
        return $output;
    }

    function genera_lote_old($fecha=false,$paciente=false,$dia=false)
    {

        $numPedidos = $this->get_num_pedidos_mes(date('Y-m-d'));
        $nro        = $this->get_nro_pedido_fecha(date('Y-m-d'))+1;
        $numSeries  = $this->get_num_series_mes(date('Y-m-d'));
        $serie      = $this->get_serie_fecha(date('Y-m-d'));

        if(!$numPedidos):
            $serie = $this->get_serie_numero(1);
        else:
            if($nro == 0):
                $serie = $this->get_serie_numero($numSeries+1);
            else:
                $serie = $this->get_serie_numero($numSeries);
            endif;
        endif;

        if($fecha):

            $fecha  = formatoFechaDB($fecha);
            $ts     = strtotime($fecha);

            $numPedidos = $this->get_num_pedidos_mes(date("Y-m-d",$ts));
            $nro        = $this->get_nro_pedido_fecha(date('Y-m-d',$ts))+1;
            $numSeries  = $this->get_num_series_mes(date('Y-m-d',$ts));

            if(!$numPedidos):
                $serie = $this->get_serie_numero(1);
            else:
                if($nro == 1):
                    $serie = $this->get_serie_numero($numSeries+1);
                else:
                    $serie = $this->get_serie_numero($numSeries);
                endif;
            endif;

            $serie    = $this->get_serie_fecha(date('Y-m-d'));
            $strfecha = date('dmY',$ts);

            if($paciente || $dia):
                $output = $serie.$dia.$paciente->iniciales.$paciente->id.$nro.$strfecha;
            else:
                $output = $serie.$nro.date('dmY',$ts);
            endif;
        else:
            $output = $serie.$nro.date('dmY');
        endif;
        return $output;
    }

    function get_num_pedidos_mes($fecha)
    {
        $sql = sprintf("
          SELECT 
            COUNT(*) AS pedidos 
          FROM ( SELECT fecha_pedido FROM pedidos_cab WHERE MONTH(fecha_pedido) = MONTH('%s') GROUP BY fecha_pedido) AS t
        ",$fecha);
        $query = $this->db->query($sql);
        $query = $query->result();
        return $query[0]->pedidos;
    }

    function get_nro_pedido_fecha($fecha)
    {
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

    function get_num_series_mes($fecha)
    {
        $sql = sprintf("
        select count(*), p.lote, p.fecha_pedido, month(p.fecha_pedido) as mes
        from %s p
        where month(p.fecha_pedido) = month('%s')
        group by p.fecha_pedido
        order by p.fecha_pedido asc;
        ",$this->tabla,$fecha);
        $q = $this->db->query($sql);
        return $q->num_rows();
    }

    function set_vencimiento($pid)
    {
        $result = false;
        $this->db->where('id',$pid);
        $q = $this->db->get($this->tabla);
        if($q->num_rows() > 0):
            $pData = $q->result(); $pData = $pData[0];
            $fechaElaboracion = new DateTime($pData->fecha_hora_elaboracion);
            $fechaElaboracion->add(new DateInterval('P3D'));
            $updateData = array(
                'fecha_vencimiento' => $fechaElaboracion->format('Y-m-d H:i:s')
            );
            $this->db->where('id',$pid);
            $result=$this->db->update($this->tabla,$updateData);
        endif;
        return $result;
    }

    function get_vencimiento($pid)
    {
        $this->db->where('id',$pid);
        $q = $this->db->get($this->tabla);
        if($q->num_rows() > 0):
            $pData = $q->result(); $pData = $pData[0];
            $fechaElaboracion = new DateTime($pData->fecha_hora_elaboracion);
            $fechaElaboracion->add(new DateInterval('P3D'));
            $updateData = array(
                'fecha_vencimiento' => $fechaElaboracion->format('Y-m-d H:i:s')
            );
        endif;
        return $updateData['fecha_vencimiento'];
    }

    function get_ultimo_lote($fecha)
    {
	    $data = [];
	    $sql = sprintf("select p.lote,p.fecha_pedido from %s p where p.id in (select max(a.id) from %s a )",$this->tabla,$this->tabla);
	    $q = $this->db->query($sql);
	    foreach($q->result as $row):
            $data = $row;
        endforeach;
        return $data;
    }

    function get_num_series_lotes($fecha)
    {

    }

    function get_serie_numero($num)
    {
        $numeric = ($num - 1) % 26;
        $letter = chr(65 + $numeric);
        $num2 = intval(($num - 1) / 26);
        if ($num2 > 0) {
            return $this->getNameFromNumber($num2) . $letter;
        } else {
            return $letter;
        }
    }

    function get_numero_serie($name)
    {
        $sum = 0;
        for ($i = 0; $i < strlen($name); $i++) {
            $sum *= 26;
            $sum += ($name[$i] - 'A' + 1);
        }
        return $sum;
    }

    function get_ultimos_pedidos_fecha(){
	    $sql = "select p.fecha_pedido from pedidos_cab p group by p.fecha_pedido order by p.fecha_pedido desc limit 10";
	    $q = $this->db->query($sql);
	    $r = [];
	    foreach($q->result() as $row):
            $fecha = explode('-',$row->fecha_pedido);
            $r[]=implode('-',array_reverse($fecha));
        endforeach;
        return $r;
    }

    function get_full_cabecera($pid){
	    $r = [];
	    $this->db->where('id',$pid);
	    $q = $this->db->get($this->tabla);
	    foreach($q->result() as $row):
            foreach($row as $key => $val):
                $r[$key] = $val;
            endforeach;
        endforeach;
        unset($r['id']);
        return $r;
    }

    function get_full_detalle($pid){
        $r = [];
        $this->db->where('pedido_nro',$pid);
        $q = $this->db->get($this->tabla_det);
        foreach($q->result() as $row):
            $r[] = $row;
        endforeach;
        unset($r['id']);
        return $r;
    }

    function get_serie_fecha($fecha)
    {
        mb_internal_encoding("UTF-8");
        $letras = ('ABCDEFGHIJKLMNÑOPQRSTUVWXYZ');
        $ts = strtotime($fecha);
        $year = date('Y', $ts);
        $month = date('m', $ts);
        $lastDate = date('d', $ts);
        $idx = 0;
        $serie = "A";
        for ($i = 1; $i <= $lastDate; $i++):
            $date = sprintf('%s-%s-%s', $year, $month, $i);
            $tsDate = strtotime($date);
            $day = date('w', $tsDate);
            if ($day == 0):
                if ($i > 1):
                    $serie = mb_substr($letras, $idx - 1, 1);
                else:
                    $serie = mb_substr($letras, $idx, 1); $idx++;
                endif;
            elseif ($day == 1):
                $serie = mb_substr($letras, $idx, 1); $idx++;
            else:
                $serie = mb_substr($letras, $idx, 1); $idx++;
            endif;
        endfor;
        return ($serie);
    }

    function get_pacientes_uid($params){
	    $r = [];
	    $ids = implode(',',$params);
	    $sql = sprintf("select c.pid from %s c where c.id in (%s)",$this->tabla,$ids);
	    $q = $this->db->query($sql);
	    foreach($q->result() as $row):
            $r[]=$row->pid;
        endforeach;
        return $r;
    }

}

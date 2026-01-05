<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Reportes_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	reportes_model.php
	 * Descripción:	Modelo del modulo de reportes
	 */

	var $data			= array();
	var $tabla			= "";
	var $base_modulo 	= "";
	var $modulo			= "";

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->tabla 		= 'galerias';
		$this->base_modulo	= 'cms/reportes';
		$this->modulo		= 'repoartes';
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

	function get_pedidos()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		//'id','codigo','nombre','Imágen','destacado','acciones'
		$sql = sprintf("
			select 
				c.id, 
				c.fecha_alta creado, 
				c.nombre, 
				c.apellido, 
				c.fecha_proceso procesado, 
				c.total, 
				(select count(*) from productos_carritos pc where pc.carritos_id = c.id) as items,
				c.estado,
				if(c.activo='S','PENDIENTE','COMPLETO') as activo,
				c.activo as acciones
			from 
				carritos c
		");
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				foreach($user as $key => $value){
					switch($key){
						case 'acciones':
							$value = $this->action_icon(
								base_url().$this->base_modulo,
								'pedido',
								$id,
								'ui-icon-pencil','Ver Detalle'
							);
							$value = '<div class="center-block">'.$value.'</div>';
							break;
						case 'total':
							$value = number_format($value,0,",",".");
							break;
						case 'estado':
							switch($value){
								case 'P': $value = 'EN PROCESO'; break;
								case 'A': $value = 'ANULADO'; break;
								case 'C': $value = 'CONFIRMADO'; break;
								case 'E': $value = 'ENTREGADO'; break;
							}
							break;
						case 'items':
							$url = base_url().$this->base_modulo.'/pedido';
							$value = sprintf('<a href="%s/%s">%s</a>',$url,$id,$value);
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

	function get_bancard()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		// 'spid','respuesta','monto','moneda','autorización','ticket','descripcion','rollback','fecha_reg','acciones'
		$sql = sprintf("
			select
				b.shop_process_id as id,
				b.response_details as respuesta,
				b.amount as monto,
				b.currency as moneda,
				b.authorization_number as autorizacion,
				b.ticket_number as ticket,
				b.response_description as descripcion,
				b.rollback,
				b.fecha_reg,
				b.id as acciones
			from
				bancard_log b
		");
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['acciones'];
				foreach($user as $key => $value){
					switch($key){
						case 'acciones':
							$value = $this->action_icon(
								base_url().$this->base_modulo,
								'detalleBancard',
								$id,
								'ui-icon-pencil','Ver Detalle'
							);
							$value = '<div class="center-block">'.$value.'</div>';
							break;
						case 'monto':
							$value = number_format($value,0,",",".");
							break;
						case 'fecha_reg':
							$fecha = explode(' ',$value);
							$value = implode('/',array_reverse(explode('-',$fecha[0])))." ".$fecha[1];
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

	function get_promo()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		//'id','codigo','nombre','Imágen','destacado','acciones'
		$sql = sprintf("
			select 
				p.id,
				p.empresa,
				p.rubro,
				p.nombre_contacto contacto,
				p.telefono,
				p.email,
				p.direccion
			from 
				registro_promocion p
		");
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				foreach($user as $key => $value){
					switch($key){
						case 'acciones':
							$value = $this->action_icon(
								base_url().$this->base_modulo,
								'pedido',
								$id,
								'ui-icon-pencil','Ver Detalle'
							);
							$value = '<div class="center-block">'.$value.'</div>';
							break;
						case 'total':
							$value = number_format($value,0,",",".");
							break;
						case 'items':
							$url = base_url().$this->base_modulo.'/pedido';
							$value = sprintf('<a href="%s/%s">%s</a>',$url,$id,$value);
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

	function get_newsletter()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		//'id','codigo','nombre','Imágen','destacado','acciones'
		$sql = sprintf("
			select 
				n.id, 
				n.email,
				if(n.activo = 'S','SI','NO') activo
			from 
				registro_newsletter n
			where 
				1
		");
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				foreach($user as $key => $value){
					switch($key){
						case 'acciones':
							$value = $this->action_icon(
								base_url().$this->base_modulo,
								'pedido',
								$id,
								'ui-icon-pencil','Ver Detalle'
							);
							$value = '<div class="center-block">'.$value.'</div>';
							break;
						case 'total':
							$value = number_format($value,0,",",".");
							break;
						case 'items':
							$url = base_url().$this->base_modulo.'/pedido';
							$value = sprintf('<a href="%s/%s">%s</a>',$url,$id,$value);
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

	function get_pedido($cid)
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		$sql = sprintf("
		SELECT 
			p.id,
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
					'default.jpg') as img,
			p.codigo as codigo,
			p.nombre,
			p.descripcion,
			p.precio,
			pc.cantidad,
			pc.subtotal,
			m.codigo AS moneda,
			p.costo_envio as envio,
			pc.carritos_id as cid
		FROM
			productos p,
			productos_carritos pc,
			monedas m
		WHERE
			p.id = pc.productos_id AND
			p.monedas_id = m.id AND
			pc.carritos_id = %s		
		",$cid);
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				foreach($user as $key => $value){
					switch($key){
						case 'acciones':
							$value = $this->action_icon(
								base_url().$this->base_modulo,
								'pedido',
								$id,
								'ui-icon-pencil','Ver Detalle'
							);
							$value = '<div class="center-block">'.$value.'</div>';
							break;
						case 'precio':
						case 'subtotal':
							$value = number_format($value,0,",",".");
							break;
						case 'img':
							$url = base_url().'assets/media/productos/thumbs/'.$value;
							$value = sprintf('<img src="%s" />',$url);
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

	function get_detalle_carrito($cid){
		$sql = sprintf("select * from carritos where id = %s",$cid);
		$q = $this->db->query($sql);
		$q = $q->result();
		return $q[0];
	}

	function get_detalle_bancard($bid){
		$r = false;
		$this->db->where('id',$bid);
		$q = $this->db->get('bancard_log');
		if($q->num_rows() > 0){
			$r = $q->result()[0];
		}
		return $r;
	}

	function update_pedido($id,$pd){
		$fecha = date('Y-m-d H:i:s');
		switch($pd['estado']){
			case 'P':
				$sql = sprintf("
					update
						carritos
					set
						fecha_proceso = '%s',
						estado = '%s',
						uid_procesado = %s
					where
						id = $id
						and fecha_proceso is not null
				",$fecha,$pd['estado'],$pd['uid_update']);
				break;
			case 'E':
				$sql = sprintf("
					update
						carritos
					set
						fecha_entregado = '%s',
						estado = '%s',
						uid_entregado = %s
					where
						id = $id
						and fecha_entregado is not null
				",$fecha,$pd['estado'],$pd['uid_update']);
				break;
			case 'A':
				$sql = sprintf("
					update
						carritos
					set
						fecha_anulado = '%s',
						estado = '%s',
						uid_anulado = %s
					where
						id = $id
						and fecha_anulado is not null
				",$fecha,$pd['estado'],$pd['uid_update']);
				break;
			case 'C':
				$sql = sprintf("
					update
						carritos
					set
						fecha_confirmado = '%s',
						estado = '%s',
						uid_confirmado = %s
					where
						id = $id
						and fecha_confirmado is not null
				",$fecha,$pd['estado'],$pd['uid_update']);
				break;
		}
		$q = $this->db->query($sql);
		return array('status'=>$q);
	}

	function add_seguimiento($data)
	{
		$postdata = array(
			'cid' 	=> $data['id'],
			'cseid'	=> $data['seid'],
			'texto'	=> $data['texto'],
			'uid'	=> $data['uid_update']
		);
		$query = $this->db->insert('seguimientos',$postdata);
		return array(
			'id'=>$this->db->insert_id(),
			'status'=>$query
		);
	}

	function get_seguimiento($pid){
		$r = array();
		$sql = sprintf("
			select
				s.*,
				se.descripcion as estado,
				u.login as usuario
			from
				seguimientos s,
				seguimientos_estados se,
				usuarios u
			where
				u.id = s.uid
			 	and s.cseid = se.id
				and cid = %s
		",$pid);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			$r = $q->result();
		}
		return $r;
	}

	function add_cheque($data){
		$query = false;
		if(!$this->chequeCargado($data['nro_cheque'])):
			$query = $this->db->insert('carritos_cheques',$data);
		endif;
		return $query;
	}

	function chequeCargado($nro_cheque){
		$sql = sprintf("select * from carritos_cheques where nro_cheque = %s",$nro_cheque);
		$q = $this->db->query($sql);
		return ($q->num_rows() > 0)?true:false;
	}

	function get_cheques($cid){
		$r = array();
		$sql = sprintf("
		select
			c.id,
			p.nombre,
			c.cid,
			c.nro_cheque,
			c.fecha_reg as fecha,
			u.login as usuario
		from
			carritos_cheques c,
			productos p,
			usuarios u
		where
			c.pid = p.id
			and c.uid = u.id
			and c.cid = %s
		",$cid);
		$q = $this->db->query($sql);
		foreach($q->result() as $item):
			$r[]=$item;
		endforeach;
		return $r;
	}

	function get_pedidos_institucion($iid){
	    $sql = "
        select 
            concat (date_format(min(p.fecha_pedido),'%d/%l/%Y'),' - ',date_format(max(p.fecha_pedido),'%d/%l/%Y')) as periodo_de_la_nutricion,
            concat(u.nombre,' ',u.apellido) as nombre, 
            sum(p.volumen_total) as volumen_total, 
            count(*) as cantidad,
            p.total as precio,
            sum(p.total) as total 
        from 
            pedidos_cab p, 
            usuarios u 
        where 
            u.id = p.pid
            and p.iid = $iid
        group by p.pid";
	    $q = $this->db->query($sql);
	    return $q->result();
    }

   	function get_pedidos_paciente($pid){
	    $sql = "
        select 
            p.fecha_pedido as fecha,
            concat(u.nombre,' ',u.apellido) as nombre, 
            p.volumen_total as volumen_total,
            p.total as precio
        from 
            pedidos_cab p, 
            usuarios u 
        where 
            u.id = p.pid
            and p.pid = $pid";
	    $q = $this->db->query($sql);
	    return $q->result();
    }

    function get_pedidos_institucion_fecha($iid,$date){
        $sql = "
        select 
            concat(u.nombre,' ',u.apellido) as nombre, 
            ifnull(( select i.nombre from usuarios i where i.id = p.iid),'S/V') as institucion, 
            p.volumen_total as volumen,
            p.total as 'precio con iva (unidad)(Gs)',
            count(*) as cantidad,
            p.total as 'total(Gs)'
        from 
            pedidos_cab p, 
            usuarios u 
        where 
            u.id = p.pid
            and p.iid = $iid
            and p.fecha_pedido = '$date'
        group by p.pid";
        $q = $this->db->query($sql);
        return $q->result();
    }

    function get_pedidos_fecha($date){
        $sql = "
        select 
        	p.id,
            concat(u.nombre,' ',u.apellido) as nombre, 
            ifnull(( select i.nombre from usuarios i where i.id = p.iid),'S/V') as institucion,
            p.lote, 
            p.volumen_total as volumen,
            p.total as 'precio con iva (unidad)(Gs)',
            count(*) as cantidad,
            p.total as 'total(Gs)'
        from 
            pedidos_cab p, 
            usuarios u 
        where 
            u.id = p.pid
            and p.fecha_pedido = '$date'
        group by p.pid
        order by p.id asc";
        $q = $this->db->query($sql);
        return $q->result();
    }

    function get_detalle($id){
        $sql = "
        SELECT 
        	(select 
        		p.nombre 
        		from 
        		productos p 
        		where p.id = pd.pid) as producto ,
			pd.cantidad_medida 
		FROM 
			pedidos_det pd 
        WHERE 
        	pd.pedido_nro = $id
        ";
        $q = $this->db->query($sql);
        return $q->result();
    }

    function get_stock_deposito($did){
    	$sql="
    	select 
    		p.id,
    		p.codigo,
    		p.nombre,
    		p.descripcion,
    		p.cantidad

    	FROM 
    		productos p,
    		depositos d,
    		depositos_existencias de 
    	WHERE 
    		p.id = de.productos_id 
    		and d.id = de.depositos_id
    		and d.id =$did 
    	";
    	$q = $this->db->query($sql);
        return $q->result();
    }

    function get_movimientos_by_tipo($did,$fecha){
    	$sql="
			select 	
				p.fecha_hora,
				(select u.nombre from usuarios u where p.proveedor_id = u.id) as proveedor,
				d.cantidad_declarada as cantidad,
				l.lote,
				l.vencimiento
			FROM 
			 	depositos_movimientos_cab p,
			 	lotes_productos l,
			 	compras_cab cc,
			 	compras_det cd,
				depositos_movimientos_det d 
			WHERE 
				p.id = d.movimientos_id 
				and l.id = cd.lote_id
				and cd.compras_cab_id = cc.id
				and cc.id = p.compras_cab_id 
    			and p.tipos_movimientos_id = '$did'
    			and DATE(p.fecha_hora) = STR_TO_DATE('$fecha', '%d/%m/%Y')
    	";
    	$q = $this->db->query($sql);
    	if ($q->result()<1) {
    		var_dump($sql);
    		return 0;	
    	}else{
        return $q->result();
    	}
    }

    function get_presupuesto_diario($tipo,$fecha){
        $sql = sprintf("
        SELECT
            fn_nombre_usuario(c.pid) as paciente,
            ifnull(c.codigo_fnd, 'S/C') as codigo,
            fn_nombre_usuario(c.iid) as institucion,
            sum(c.volumen_total) as volumen,
            c.total as 'precio con iva (unidad)(Gs)',
            count(c.pid) as cantidad,
            sum(c.total) as 'total (gs)'
        FROM
            pedidos_cab c
        WHERE
            c.fecha_pedido = '%s' and
            c.tipo_institucion = '%s'
        GROUP BY
            c.total,
            c.pid;
        ",$fecha,$tipo);
        $q = $this->db->query($sql);
        return $q->result();
    }

    function get_presupuesto_diario_privado($iid,$pid,$fecha){
        $sql = sprintf("
        (
            SELECT p.nombre as insumos, SUM(d.cantidad_medida * c.fc) AS ml
            FROM pedidos_cab c, pedidos_det d, productos p
            WHERE
                c.id = d.pedido_nro
                AND d.pid = p.id
                AND d.cantidad_medida > 0
                AND c.pid = %s
                AND c.iid = %s
                AND c.fecha_pedido = '%s'
            GROUP BY
                d.pid
        )
        
        UNION
        
        (
            SELECT 'VOLUMEN TOTAL',SUM(d.cantidad_medida * c.fc) AS ml
            FROM pedidos_cab c, pedidos_det d, productos p
            WHERE
                c.id = d.pedido_nro
                AND d.pid = p.id
                AND d.cantidad_medida > 0
                AND c.pid = %s
                AND c.iid = %s
                AND c.fecha_pedido = '%s'
        )
        
        UNION
        
        (
            SELECT 'VALOR CALORICO', SUM(c.kcal_np*0) AS ml
            FROM pedidos_cab c
            WHERE
                c.pid = %s
                AND c.iid = %s
                AND c.fecha_pedido = '%s'
            GROUP BY
                c.pid
        )
        
            
        UNION
        
        (
            SELECT 'PRECIO', SUM(c.total) AS ml
            FROM pedidos_cab c
            WHERE
                c.pid = %s
                AND c.iid = %s
                AND c.fecha_pedido = '%s'
            GROUP BY
                c.pid
        )
        ",$pid,$iid,$fecha,$pid,$iid,$fecha,$pid,$iid,$fecha,$pid,$iid,$fecha);
        $q = $this->db->query($sql);
        return $q->result();
    }

    function get_produccion_by_fecha($fecha){
        $sql = sprintf("call sp_planilla_produccion('%s')",$fecha);
        $q = $this->db->query($sql);
        $res = $q->result();
        return $res;
    }

    function get_detalle_produccion_by_fecha($fecha){
	    $sql = sprintf("
            select p.lote,
                   concat(if(u.prefijo is null, '', concat(u.prefijo, ' ')), u.nombre, ' ', u.apellido) as paciente,
                   i.nombre                                                                             as institucion,
                   p.sala,
                   p.goteo,
                   p.indicado_por                                                                       as Medico
            from pedidos_cab p,
                 usuarios u,
                 usuarios i
            where p.pid = u.id
              and p.iid = i.id
              and p.fecha_pedido = '%s'
        ",$fecha);
        $q = $this->db->query($sql);
        return $q->result();
    }

    function get_resumen_rango_precio($desde,$hasta){
        $sql = sprintf("
        SELECT
              case
                when c.volumen_total <= 251 then \"De 0-250 ml\"
                when c.volumen_total >= 251 and c.volumen_total <= 500 then \"De 251-500 ml\"
                when c.volumen_total >= 501 and c.volumen_total <= 1000 then \"De 501-1000 ml\"
                when c.volumen_total > 1000 then \"Otros\"
              end as rangos,
              count(c.total) as cantidad,
              c.total as precio,
              sum(c.total) as total
        from pedidos_cab c
        where c.fecha_pedido between '%s' and '%s'
        group by rangos
        order by rangos asc
        ",$desde,$hasta);
        $q = $this->db->query($sql);
        return $q->result();
    }

    function get_resumen_por_institucion($desde,$hasta){
	    $sql = sprintf("
        SELECT fn_nombre_usuario(c.pid) AS paciente, u.nombre AS institucion, count(c.total) AS cantidad, c.total AS precio, sum(c.total) AS total
        FROM pedidos_cab c, usuarios u, usuarios p
        WHERE c.iid = u.id AND
              c.pid = p.id AND
              c.fecha_pedido BETWEEN '%s' AND '%s'
        GROUP BY c.total,c.pid
        ORDER BY c.iid;
        ",$desde,$hasta);
	    $q = $this->db->query($sql);
	    $r = [];
	    foreach($q->result() as $row):
	        $r[$row->institucion][] = array(
	            'paciente'=>$row->paciente,
                'cantidad'=>$row->cantidad,
                'precio'=>$row->precio,
                'subtotal'=>$row->total
            );
        endforeach;
        return $r;
    }

    function get_trazabilidad_paciente($uid){
	    $sql = sprintf("
          SELECT 
            c.fecha_pedido AS 'fecha de entrega', 
            fn_nombre_usuario(c.iid) AS institucion, 
            c.lote, 
            c.fecha_vencimiento AS vto, 
            c.volumen_total AS vol, 
            c.indicado_por AS 'nombre del medico' 
          FROM 
            pedidos_cab c 
          WHERE 
            c.pid = %s",$uid
        );
	    $q = $this->db->query($sql);
	    return $q->result();
    }

    function get_seguimiento_pacientes_fundacion($desde,$hasta){
        $sql = sprintf("
            select fn_nombre_usuario(u.id)      as paciente,
               fn_nombre_usuario(p.iid)         as institucion,
               ifnull(p.diagnostico, '---')     as diagnostico,
               fn_fecha_npt(u.id, FALSE)        as inicio_npt,
               fn_fecha_npt(u.id, TRUE)         as final_npt,
               datediff(fn_fecha_npt(u.id, TRUE),fn_fecha_npt(u.id, FALSE)) as dias_nutricion,
               fn_peso_paciente(u.id, false)    as peso_inicial,
               fn_peso_paciente(u.id, true)     as peso_final,
               fn_continuacion_paciente(p.pid)  as continuacion 
            from usuarios u,
             pedidos_cab p
            where p.pid = u.id
            and p.tipo_institucion = 'FUNDACION'
            and p.fecha_pedido between '%s' and '%s'
            group by p.pid;
        ",$desde,$hasta);
        $q = $this->db->query($sql);
        $result = [];
        foreach($q->result() as $row):
            $result[$row->institucion][] = array(
                'paciente'                  => $row->paciente,
                'diagnostico'               => $row->diagnostico,
                'inicio de npt'             => $row->inicio_npt,
                'final de npt'              => $row->final_npt,
                'dias nutrición'            => $row->dias_nutricion,
                'peso inicial (g)'          => $row->peso_inicial,
                'peso final (g)'            => $row->peso_final,
                'continuación del paciente' => $row->continuacion
            );
        endforeach;
        return $result;
    }

    function get_seguimiento_pacientes_privado($institucion,$desde,$hasta){
        $sql = sprintf("
            select fn_nombre_usuario(u.id)          as paciente,
                   fn_nombre_usuario(p.iid)         as institucion,
                   ifnull(p.diagnostico, '---')     as diagnostico,
                   fn_fecha_npt(u.id, FALSE)        as inicio_npt,
                   fn_fecha_npt(u.id, TRUE)         as final_npt,
                   datediff(fn_fecha_npt(u.id, TRUE),fn_fecha_npt(u.id, FALSE)) as dias_nutricion,
                   fn_peso_paciente(u.id, false)    as peso_inicial,
                   fn_peso_paciente(u.id, true)     as peso_final,
                   fn_continuacion_paciente(p.pid)  as continuacion
            from usuarios u,
                 pedidos_cab p
            where p.pid = u.id
              and p.fecha_pedido between '%s' and '%s'
              and p.iid = %s
            group by p.pid;
        ",$desde,$hasta,$institucion
        );
        $q = $this->db->query($sql);
        $result = [];
        foreach($q->result() as $row):
            $result[$row->institucion][] = array(
                'paciente'                  => $row->paciente,
                'diagnostico'               => $row->diagnostico,
                'inicio de npt'             => $row->inicio_npt,
                'final de npt'              => $row->final_npt,
                'dias nutrición'            => $row->dias_nutricion,
                'peso inicial (g)'          => $row->peso_inicial,
                'peso final (g)'            => $row->peso_final,
                'continuación del paciente' => $row->continuacion
            );
        endforeach;
        return $result;
    }

    function get_seguimiento_paciente($paciente,$desde,$hasta){
        $sql = sprintf("
            select fn_nombre_usuario(u.id)          as paciente,
                   fn_nombre_usuario(p.iid)         as institucion,
                   ifnull(p.diagnostico, '---')     as diagnostico,
                   fn_fecha_npt(u.id, FALSE)        as inicio_npt,
                   fn_fecha_npt(u.id, TRUE)         as final_npt,
                   datediff(fn_fecha_npt(u.id, TRUE),fn_fecha_npt(u.id, FALSE)) as dias_nutricion,
                   fn_peso_paciente(u.id, false)    as peso_inicial,
                   fn_peso_paciente(u.id, true)     as peso_final,
                   fn_continuacion_paciente(p.pid)  as continuacion
            from usuarios u,
                 pedidos_cab p
            where p.pid = u.id
              and p.fecha_pedido between '%s' and '%s'
              and p.pid = %s;
        ",$desde,$hasta,$paciente
        );
        $q = $this->db->query($sql);
        $result = [];
        foreach($q->result() as $row):
            $result[$row->institucion][] = array(
                'paciente'                  => $row->paciente,
                'diagnostico'               => $row->diagnostico,
                'inicio de npt'             => $row->inicio_npt,
                'final de npt'              => $row->final_npt,
                'dias nutrición'            => $row->dias_nutricion,
                'peso inicial (g)'          => $row->peso_inicial,
                'peso final (g)'            => $row->peso_final,
                'continuación del paciente' => $row->continuacion
            );
        endforeach;
        return $result;
    }

}
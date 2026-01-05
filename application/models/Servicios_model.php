<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Servicios_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	servicios_model.php
	 * Descripción:	Modelo del modulo de servicios
	 */

	var $data			= array();
	var $tabla			= "";
	var $tabla_datos	= "";
	var $tabla_eventos	= "";
	var $base_modulo 	= "";
	var $modulo			= "";

	function __construct()
    {
        parent::__construct();
		$this->load->database();
		$this->load->model('galerias_model');
		$this->tabla 			= 'servicios';
		$this->tabla_datos		= 'servicios_datos';
		$this->tabla_eventos	= 'servicios_eventos';
		$this->base_modulo		= 'cms/servicios';
		$this->modulo			= 'servicios';
    }

	function get_data()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;

		$sql = sprintf("
			select
				s.id,
				s.titulo,
				ifnull((select count(*) from servicios_datos where sid = s.id),0) as solicitudes,
				s.activo as tipo,
				s.activo as acciones
			from
				servicios s
			where
				s.activo = 'S'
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
							if($value == 'S'){
								$value = setActionButtons(base_url().$this->base_modulo,'desactivar',$id,'fa-toggle-off','Desactivar');
							}else{
								$value = setActionButtons(base_url().$this->base_modulo,'activar',$id,'fa-toggle-on','Activar');
							}
							$value .= setActionButtons(base_url().$this->base_modulo,'editar',$id,'fa-pencil','Editar');
							$value .= setActionButtons(base_url().$this->base_modulo,'eliminar',$id,'fa-remove','Eliminar');
							$value .= setActionButtons(base_url().$this->base_modulo,'ver',$id,'fa-file-text','Ver');
							$value = '<div class="center-block">'.$value.'</div>';
							break;

						case 'tipo':
							$value = $this->tags_servicios($id); break;
						case 'solicitudes':
							$value = setActionButtons(base_url().$this->base_modulo,'solicitudes',$id,'fa-list','Solicitudes',$value); break;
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

	function get_data_filtered($tag)
	{
		$columnas = array();
		$sw = false;
		$sql = sprintf("
			select
				a.id,
				a.titulo,
				a.fecha,
				a.activo as tipo,
				a.activo as acciones
			from
				servicios a,
					tags_servicios ta,
				tipos_articulos t
			where
				ta.servicios_id = a.id
				and ta.tipos_articulos_id = t.id
				and t.slug = '%s'
		",$tag);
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
							$value .= setActionButtons(base_url().$this->base_modulo,'ver',$id,'fa-eye','Ver');
							$value = '<div class="center-block">'.$value.'</div>';
							break;
						case 'tipo':
							$value = $this->tags_servicios($id); break;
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

	function addevento($postdata)
	{
		$query = $this->db->insert('servicios_eventos',$postdata);
		return array(
			'status'=>$query
		);
	}
	
	function get_solicitud($id)
	{
		$this->db->where('id',$id);
		$query = $this->db->get('servicios_datos');
		return $query;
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

			// ---> ELIMINAMOS LOS FORMULARIOS ASOCIADOS
			$this->delete_formularios($id);

			// ---> ELIMINAMOS LOS EVENTOS ASOCIADOS AL SERVICIO
			$this->delete_eventos_servicio($id);

			$ge = $this->check_galeria($id);
			if($ge['status']){
				$this->galerias_model->delete_galeria_asoc($ge['id'],'servicios');
				$this->galerias_model->delete($ge['id']);
			}

            // ---> ELIMINAMOS LOS CAMPOS DEL SERVICIO
            $this->delete_campos_servicio($id);

            // ---> ELIMINAMOS LOS TAGS DEL SERVICIO
            $this->delete_tags_servicio($id);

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

	function get_servicios_type()
	{
		$r = array();
		$this->db->where('activo','S');
		$query = $this->db->get('tipos_articulos');
		return $query->result();
	}

	function check_galeria($id)
	{
		$sql = sprintf("select * from servicios_galerias where servicios_id = %s",$id);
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

	function get_servicios_tipo($tipo)
	{
		$r = array();
		$sql = sprintf("
		select
			a.id
		from
			servicios a,
			tipos_articulos t
		where
			a.tipos_articulos_id = t.id
			and t.descripcion = '%s'
		",$tipo);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$r[] = $this->get_articulo_site($row->id);
			}
		}
		return $r;
	}

	function get_eventos_servicio($id)
	{
		$r = array();
		$sql = sprintf("
		select
			a.*
		from
			servicios_eventos a
		where
			a.servicios_id = '%s'
		",$id);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				
				$r= array(
					'eventos_id'=>$row->eventos_id
				);
			}
		}
		return $r;
	}

	function get_servicios_by_tag($tag)
	{
		$r = array();
		$sql = sprintf("
		select
			a.*
		from
			servicios a,
			tipos_articulos b
		where
			upper(b.descripcion) = upper('%s')
			and a.id in (select c.servicios_id from tags_servicios c where c.tipos_articulos_id = b.id)
		",$tag);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$fecha = explode('-',$row->fecha);
				$r[] = array(
					'fecha'=>$row->fecha,
					'dia'=>$fecha[2],
					'mes'=>$fecha[1],
					'anho'=>$fecha[0],
					'titulo'=>$row->titulo,
					'texto'=>$row->texto,
					'url'=>base_url().$this->base_modulo.'/ver/'.$row->id
				);
			}
		}
		return array2Object($r);
	}

	function get_servicios_by_type($tipo = 0,$limite = 0)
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
							servicios_galerias pg
						where
							o.id = go.objetos_id
								and go.galerias_id = pg.galerias_id
								and pg.servicios_id = p.id
						limit 1),
					'default.jpg') as img
		from
			servicios p,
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

	function get_servicios()
	{
		$this->db->where('activo','S');
		$q = $this->db->get($this->tabla);
		return $q->result();
	}

	function tags_servicios($aid){
		$output = "";
		$tags = $this->tags_model->get_tags_by_objeto($aid,'servicios');
		foreach($tags as $tag){
			$output .= '<span class="ticket ticket-info">'.$tag->descripcion.'</span>';
		}
		return $output;
	}

    function delete_tags_servicio($sid){
        $this->db->where('servicios_id',$sid);
        $q = $this->db->delete('tags_servicios');
        return $q;
    }

	function test(){
		$sql = "select
				a.id,
				a.titulo,
				a.fecha,
				a.activo as tipo,
				a.activo as acciones
			from
				servicios a
			where
				1";
		$q = $this->db->query($sql);
		return $q->result();
	}

	function desactivarCaducos(){
		$output = ">>>>>> Inicio de proceso ".date('d/m/Y H:i:s').PHP_EOL;
		$sql = "select * from servicios where activo_desde < now() or activo_hasta ";
		$query = $this->db->query($sql);
		foreach($query->result() as $row):
				$output.="desactivado: articuloID ".$row->id." ".$this->set_status($row->id,0).PHP_EOL;
		endforeach;
		$output .= "<<<<<<< Fin de proceso ".date('d/m/Y H:i:s').PHP_EOL;
		return $output;
	}

	function get_calendario_servicio($sid){
		$r = array('status'=>false,'desc'=>'','cid'=>0);
		$sql = sprintf("select * from calendarios c, servicios_calendarios sc where c.id = sc.calendarios_id and sc.servicios_id = %s",$sid);
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$r = $query->result();
			$r = array(
				'status'	=> true,
				'cid'		=> $r[0]->calendarios_id,
				'desc'		=> $r[0]->titulo
			);
		}
		return $r;
	}

	function check_calendario_servicio($cid,$sid){
		$r = false;
		$sql = sprintf("select * from servicios_calendarios where servicios_id = %s and calendarios_id = %s",$sid,$cid);
		$query = $this->db->query($sql);
		return ($query->num_rows() > 0)?true:false;
	}

	function set_calendario_servicio($cid,$sid){
		if(!$this->check_calendario_servicio($cid,$sid)){
			$pd = array('servicios_id'=>$sid,'calendarios_id'=>$cid);
			$query = $this->db->insert('servicios_calendarios',$pd);
			return array(
				'id'=>$this->db->insert_id(),
				'status'=>$query
			);
		}
	}
	
	// ---> SOLICITUDES
	
	function get_data_solicitudes($sid = false)
	{
		// inicializamos las variables
		$columnas = array();
		$sw = false;
		// aplicamos los filtros según el perfíl de usuario
		$filter = ($sid)?' and s.sid = '.$sid:'1';
		$sql = sprintf("
			select 
				s.id,
				u.nombre,
				s.registro,
				se.titulo,
				s.activo as acciones
			from
				servicios_datos s,
				usuarios u,
				servicios se
			where
				se.id = s.sid and
				u.id = s.uid
				%s
		",$filter);

		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				foreach($user as $name => $value){
					switch($name){
						case 'acciones':
							if($value == 'S'){
								$value = setActionButtons(base_url().$this->base_modulo,'desactivarsolicitud',$id,'fa-toggle-off','Desactivar');
							}else{
								$value = setActionButtons(base_url().$this->base_modulo,'activarsolicitud',$id,'fa-toggle-on','Activar');
							}
							$value .= setActionButtons(base_url().$this->base_modulo,'versolicitud',$id,'fa-eye','ver');
							$value .= setActionButtons(base_url().$this->base_modulo,'eliminarSolicitud',$id,'fa-remove','Eliminar');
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

	// ---> TIPOS DE CAMPO

	function get_data_tipos()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		// 'id','descripcion','telefono','apertura','cierre','servicios','acciones'
		$sql = sprintf("
			select 
				o.id,
				o.nombre,
				
				o.activo as acciones
			from
				tipos_campos o
		");

		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				foreach($user as $name => $value){
					switch($name){
						case 'acciones':
							if($value == 'S'){
								$value = setActionButtons(base_url().$this->base_modulo,'desactivar',$id,'fa-toggle-off','Desactivar');
							}else{
								$value = setActionButtons(base_url().$this->base_modulo,'activar',$id,'fa-toggle-on','Activar');
							}
							$value .= setActionButtons(base_url().$this->base_modulo,'editarTipoCampo',$id,'fa-pencil','Editar');
							$value .= setActionButtons(base_url().$this->base_modulo,'eliminar',$id,'fa-remove','Eliminar');
							$value = '<div class="center_btn">'.$value.'</div>';
							break;
						case 'nombre':
							$value = sprintf('<span class="editable" data-mode="inline" data-type="text" id="opcion[%s]" data-pk="%s">%s</span>',$id,$id,$value);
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

	function addtipo($postdata)
	{
		$query = $this->db->insert('tipos_campos',$postdata);
		return array(
			'id'=>$this->db->insert_id(),
			'status'=>$query
		);
	}

	function get_tipo_campo($id)
	{
		$this->db->where('id',$id);
		$query = $this->db->get('tipos_campos');
		return $query;
	}

	function set_tipo_campo($oid,$value){
		$result = array(
			'status'=>false,
			'msg'=>'Opción no actualizada'
		);
		$sql = sprintf("
		  UPDATE tipos_campos SET 
			nombre = '%s'
		  WHERE 
		  	id = %s",
			$value,
			$oid
		);
		$query = $this->db->query($sql);
		if($query){
			$result = array(
				'status'=>true,
				'msg'=>'Opción actualizada'
			);
		}
		return $result;
	}

	function edit_tipo_campo($postdata,$id)
	{
		$this->db->where('id',$id);
		$query = $this->db->update('tipos_campos', $postdata);
		return array('status'=>$query);
	}

	function get_tipos_campo(){
		$r = array();
		$this->db->where('activo','S');
		$q = $this->db->get('tipos_campos');
		foreach($q->result() as $row):
			$r[] = $row;
		endforeach;
		return $r;
	}

	// ---> CAMPOS

	function add_campo_servicio($tid,$sid,$data){
		$postdata = array(
			'tipos_campos_id'=>$tid,
			'servicios_id'=>$sid,
			'nombre'=>$data->name,
			'meta'=>$data->html
		);
		$query = $this->db->insert('campos',$postdata);
		return array(
			'id'=>$this->db->insert_id(),
			'status'=>$query
		);
	}

	function get_campos_servicio($sid){
		$r = array();
		$this->db->where('servicios_id',$sid);
		$q =$this->db->get('campos');
		foreach($q->result() as $row):
			$r[]= $row;
		endforeach;
		return $r;
	}

	function delete_campos_servicio($sid){
		$this->db->where('servicios_id',$sid);
		$q = $this->db->delete('campos');
		return $q;
	}
	
	// ---> DATA

	function save($data)
	{
		$query = $this->db->insert('servicios_datos',$data);
		return array(
			'id'=>$this->db->insert_id(),
			'status'=>$query
		);
	}

	function delete_formulario($id)
	{
		$this->db->select('id');
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla_datos);
		if($query->num_rows() > 0){
			$this->db->where('id',$id);
			$query = $this->db->delete($this->tabla_datos);
			return $query;
		}else{
			return false;
		}
	}

	function delete_formularios($sid)
	{
		$this->db->select('id');
		$this->db->where('sid',$sid);
		$query = $this->db->get($this->tabla_datos);
		if($query->num_rows() > 0){
			$this->db->where('sid',$sid);
			$query = $this->db->delete($this->tabla_datos);
			return $query;
		}else{
			return false;
		}
	}

	function delete_eventos_servicio($sid)
	{
		$this->db->select('servicios_id');
		$this->db->where('servicios_id',$sid);
		$query = $this->db->get($this->tabla_eventos);
		if($query->num_rows() > 0){
			$this->db->where('servicios_id',$sid);
			$query = $this->db->delete($this->tabla_eventos);
			return $query;
		}else{
			return false;
		}
	}
	
	function saveSeguimiento($sid,$data)
	{
		$this->db->where('id',$sid);
		$query = $this->db->update('servicios_datos',$data);
		return array(
			'id'=>$this->db->insert_id(),
			'status'=>$query
		);
	}

	// ---> ESTADO

	function set_estado($seguimiento){
		$query = $this->db->insert('seguimientos',$seguimiento);
		return array(
			'id'=>$this->db->insert_id(),
			'status'=>$query
		);
	}
	
	function get_seguimiento_solicitud($sid){
		$result = array();
		$sql = sprintf("select s.*, e.nombre as tag from seguimientos s, estados e where s.id_estados_nuevo = e.id and s.sid = %s",$sid);
		$query = $this->db->query($sql);
		foreach($query->result() as $item):
			$result[] = $item;
		endforeach;
		return array2Object($result);
	}

}

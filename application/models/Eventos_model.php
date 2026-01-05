<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Eventos_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	eventos_model.php
	 * Descripción:	Modelo del modulo de eventos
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
		$this->tabla 		= 'eventos';
		$this->base_modulo	= 'cms/eventos';
		$this->modulo		= 'eventos';
    }

	function get_data()
	{
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		//'id','codigo','nombre','Imágen','destacado','acciones'
		$sql = sprintf("
			select
				e.id,
				e.title as titulo,
				e.start as inicio,
				e.end as final,
				e.activo as acciones
			from
				eventos e");
		$query = $this->db->query($sql);

		//echo $sql;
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
							$value = '<div class="center_btn">'.$value.'</div>';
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

    function addfile($postdata,$id)
	{
		$this->db->where('id',$id);
		$query = $this->db->update($this->tabla, $postdata);
		return array('status'=>$query);
	}

	public function getAll()
	{
		$query = $this->db->get('eventos');
		if($query->num_rows() > 0)
		{
			return $query->result();
		}
		return object();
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
			// ELIMINAMOS LAS GALERIAS ASOCIADAS AL EVENTO
			$ge = $this->check_galeria_evento($id);
			if($ge['status']){
				$this->galerias_model->delete_galeria_asoc($ge['id'],'eventos');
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

	function get_articulos_type()
	{
		$r = array();
		$this->db->where('activo','S');
		$query = $this->db->get('tipos_articulos');
		return $query->result();
	}

	function check_galeria_evento($id)
	{
		$sql = sprintf("select * from eventos_galerias where eventos_id = %s",$id);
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

    /***************************************
     * MISCELANEOS - INTEGRACION
     ***************************************/

    function get_eventos()
	{
		$sql = sprintf("select * from eventos");
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row) {
				$out[] = array(
					'id' => (int)$row->id,
					'title' => $row->title,
                    'body' => $row->body,
					'url' => base_url()."cms/eventos/editar/".$row->id,
					'start' =>date('Y-m-d H:i:s',$row->start/1000),
					'end' => date('Y-m-d H:i:s',$row->end/1000)
				);
			}
		}else{
			$out = "No se registran eventos";
		}

		return $out;
	}

	function getcumpleanhos()
	{
		$sql = sprintf("select u.id,u.nombre,u.apellido,u.fecha_nacimiento as valor from usuarios u");
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row) {
				$galeria = $this->galerias_model->get_galeria_tipo($row->id,'usuarios');
				$avatar = (count($galeria)>0)?$galeria[0]->src:'default.png';
				$out[] = array(
					'id' => $avatar,
					'title' => "Cumpleaños de ".$row->nombre.$row->apellido,
          'body' => "",
					'url' => "",
					'start' =>date('Y')."-".substr($row->valor, 5,5),
					'end' =>date('Y')."-".substr($row->valor, 5,5)
				);
			}
		}else{
			$out = "No se registran eventos";
		}

		return $out;
	}

	function getVencimientos()
	{
		$sql = sprintf("
        select
          p.id,
          p.nombre,
          l.vencimiento as valor
        from
          productos p,
          lotes_productos l
        where
          p.id = l.productos_id
          and l.activo = 'S'
          ");
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row) {
				$out[] = array(
					'id' => $row->id,
					'title' => "Vencimiento de producto ".$row->nombre,
          			'body' => "",
					'url' => "",
					'start' =>date('Y')."-".substr($row->valor, 3,2)."-".substr($row->valor, 0,2),
					'end' =>date('Y')."-".substr($row->valor, 3,2)."-".substr($row->valor, 0,2)
				);
			}
		}else{
			$out = array();
		}
		return $out;
	}

	function get_eventos_calendario($cid,$toObject = false)
	{
		if(is_string($cid)){
			$sql = sprintf("select e.* from eventos e, calendarios c where c.id = e.calendarios_id and lower(c.titulo) = lower('%s')",$cid);
		}else{
			$sql = sprintf("select e.* from eventos e where e.calendarios_id = %s",$cid);
		}
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $row) {
				$out[] = array(
					'id' => (int)$row->id,
					'title' => $row->title,
					'body' => $row->body,
					'url' => base_url()."cms/eventos/editar/".$row->id,
					'start' =>date('Y-m-d H:i:s',$row->start/1000),
					'end' => date('Y-m-d H:i:s',$row->end/1000)
				);
			}
			if($toObject){
				$out = array2Object($out);
			}
		}else{
			$out = "No se registran eventos";
		}

		return $out;
	}

	function get_evento_site($id)
	{
		$r = array();
		$sql = sprintf("select * from eventos where id = %s",$id);
		$q = $this->db->query($sql);
        $art = array();
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
                foreach($row as $key => $value){
                    switch($key){
                        case 'title': $art['titulo'] = $value; break;
                        case 'body': $art['texto'] = $value; break;
                        case 'start': $art['inicio'] = $value/1000; break;
                        case 'end': $art['fin'] = $value/1000; break;
                    }
                }
            }
            $art['es_evento'] = $art['mostrar_titulo'] = true;
            $r['art']	= $art;
			// GALERIA ARTICULO
			$galeria	= $this->galerias_model->get_galeria_eventos($id);
			$galeria_art = array();
			foreach($galeria as $obj){
				$aux = array();
				foreach($obj as $f => $v){
					switch($f){
						case 'meta'	:	$aux[$f] = json_decode($v,true);break;
						default		:	$aux[$f] = $v;break;
					}
				}
				$galeria_art[] = $aux;
			}
			$r['gal']	= $galeria_art;
		}
		return arrayToObject($r);
	}

}

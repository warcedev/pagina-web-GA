<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @property  $db
 * @property  $load
 * @property  Upload_model $upload_model
 */
class Galerias_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	galerias_model.php
	 * Descripción:	Modelo del modulo de galerias y soporte de galerias
	 */

	var $data			= array();
	var $tabla			= "";
	var $tabla_obj		= "";
	var $base_modulo 	= "";

	function __construct()
    {
        parent::__construct();
		$this->load->database();
        $this->load->model('upload_model');
		$this->tabla 		= 'galerias';
		$this->tabla_obj	= 'objetos';
		$this->base_modulo	= 'cms/galerias';
    }

	function get_data()
	{
		//inicializamos las variables
		$data = array();
		$sw = false;
		//'id','codigo','nombre','Imágen','destacado','acciones'
		$sql = ("
			select
				g.id as id,
				g.titulo as titulo,
				g.descripcion as descripcion,
				( select count(*) from galerias_objetos go where go.galerias_id = g.id ) as items,
				g.activo as acciones
			from
				galerias g,
				tipos_galerias tg
			where
				g.tipos_galerias_id = tg.id and
				( tg.descripcion <> 'SLIDERS' and tg.descripcion <> 'BANNERS')
		");
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $row){
				$valores = array();
				$id = $row['id'];
				$baseUrl = base_url($this->base_modulo);
				foreach($row as $key => $value){
					switch($key){
						case 'acciones':
							if($value == 'S'){
								$value = setActionButtons($baseUrl,'desactivar',$id,'fa-toggle-off','Desactivar');
							}else{
								$value = setActionButtons($baseUrl,'activar',$id,'fa-toggle-on','Activar');
							}
							$value .= setActionButtons($baseUrl,'editar',$id,'fa-pencil-alt','Editar');
							$value .= setActionButtons($baseUrl,'eliminar',$id,'fa-trash-alt','Eliminar');
							$value .= setActionButtons($baseUrl,'ver',$id,'fa-eye','Ver');
							$value = '<div class="center-block">'.$value.'</div>';
							break;
						case 'items':
							$url = base_url().$this->base_modulo.'/editar';
							$value = sprintf('<a href="%s/%s">%s</a>',$url,$id,$value);
							break;
						default:
							break;
					}
					$valores[]=($value);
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
		return array('status'=>$query,'id'=>$this->db->insert_id());
	}

	function addGaleria($pd,$tbl)
	{
        return $this->db->insert($tbl,$pd);
	}

	function addObjeto($pd)
	{
		// GUARDAMOS EL OBJETO
		$params = array();
		foreach($pd as $key => $val){
			if($key != 'galerias_id'){
				$params[$key]=$val;
			}
		}
		$query = $this->db->insert($this->tabla_obj,$params);
		$id = $this->db->insert_id();

		// GUARDAMOS LA RELACION
		$params = array(
			'galerias_id'	=> $pd['galerias_id'],
			'objetos_id'	=> $id
		);
		$query = $this->addGaleria($params,'galerias_objetos');

		return array('status'=>$query,'id'=>$id);
	}

	function editObjeto($pd,$id)
	{
		// GUARDAMOS EL OBJETO
		$params = array();
		foreach($pd as $key => $val){
			if($key != 'galerias_id'){
				$params[$key]=$val;
			}
		}
		$this->db->where('id', $id);
		$query = $this->db->update($this->tabla_obj,$params);
		return array('status'=>$query,'id'=>$id);
	}

	function getObjeto($id)
	{
		$sql = sprintf("
		select
			o.*,
			go.galerias_id
		from
			objetos o,
			galerias_objetos go
		where
			o.id = go.objetos_id and
			o.id = %s",$id
		);
        return $this->db->query($sql);
	}

	function getParentGaleria($id,$obj)
	{
		$sql = sprintf("select * from %s_galerias where galerias_id = %s",$obj,$id);
		$q = $this->db->query($sql);
		$q = $q->result_array();
		return $q[0][$obj.'_id'];
	}

	function removeObjeto($id,$modulo)
	{
		$params = array();
		$sql = sprintf("select * from objetos where id = %s",$id);
		$obj = $this->db->query($sql);
		if($obj->num_rows() > 0){
			$rows = $obj->result();
			foreach($rows as $row){
				$meta		= json_decode($row->meta,true);
				$file 		= $row->src;
				$this->removeFiles($modulo,$file);
			}
			$go_sql	= sprintf("delete from galerias_objetos where objetos_id = %s",$id);
			$o_sql	= sprintf("delete from objetos where id = %s",$id);
			$q = $this->db->query($go_sql);
			return $this->db->query($o_sql);
		}else{
			return false;
		}
	}

	function removeFiles($mod,$file)
	{
		$path = realpath(str_replace("\\", "/", APPPATH). sprintf('../assets/media/%s/',$mod));
		$objects = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path), RecursiveIteratorIterator::SELF_FIRST);
		foreach($objects as $name => $object){
			$filepath = explode('/',$name);
			if($file == $filepath[count($filepath)-1]){
				unlink($name);
			}
		}
	}

	function get($id)
	{
		$this->db->where('id',$id);
        return $this->db->get($this->tabla);
	}

	function get_galeria_objetos($id)
	{
		$sql = sprintf("
		select
			o.*
		from
			galerias g,
			objetos o,
			galerias_objetos go
		where
			g.id = go.galerias_id and
			o.id = go.objetos_id  and
			g.id = %s
		",$id);
		$q = $this->db->query($sql);
		return $q->result();
	}

	function get_galeria_articulos($id)
	{
		$sql = sprintf("
		select
			o.*
		from
			galerias g,
			objetos o,
			galerias_objetos go,
			articulos_galerias ag
		where
			g.id = go.galerias_id and
			o.id = go.objetos_id  and
			g.id = ag.galerias_id and
			ag.articulos_id = %s
		",$id);
		$q = $this->db->query($sql);
		return ($q->num_rows() > 0)?$q->result():array();
	}

	function get_galeria_productos($id)
	{
		$sql = sprintf("
		select
			o.*
		from
			galerias g,
			objetos o,
			galerias_objetos go,
			productos_galerias ag
		where
			g.id = go.galerias_id and
			o.id = go.objetos_id  and
			g.id = ag.galerias_id and
			ag.productos_id = %s
		",$id);
		$q = $this->db->query($sql);
		return ($q->num_rows() > 0)?$q->result():array();
	}

	function get_galeria_tipo($id,$tipo)
	{
		$sql = sprintf("
		select
			o.*
		from
			galerias g,
			objetos o,
			galerias_objetos go,
			%s_galerias ag
		where
			g.id = go.galerias_id and
			o.id = go.objetos_id  and
			g.id = ag.galerias_id and
			ag.%s_id = %s
		",$tipo,$tipo,$id);
		$q = $this->db->query($sql);
		return ($q->num_rows() > 0)?$q->result():array();
	}

	function get_galeria_by_title($title)
	{
		$sql = sprintf("
		select
			o.*
		from
			galerias g,
			objetos o,
			galerias_objetos go
		where
			g.id = go.galerias_id and
			o.id = go.objetos_id  and
			upper(g.titulo) = upper('%s')
		",$title);
		$q = $this->db->query($sql);
		return ($q->num_rows() > 0)?$q->result():array();
	}

	function get_galeria($id)
	{
		$sql = sprintf("
		select
			o.*
		from
			galerias g,
			objetos o,
			galerias_objetos go
		where
			g.id = go.galerias_id and
			o.id = go.objetos_id  and
			g.id = %s
		",$id);
		$q = $this->db->query($sql);
		return ($q->num_rows() > 0)?$q->result():array();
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

			// ELIMINAMOS LOS OBJETOS DE LA GALERIA
			$tipo_galeria = $this->get_tipo_galeria($id);
			$this->delete_objetos_galeria($id,$tipo_galeria);

			// ELIMINAMOS LA GALERIA
			$this->db->where('id',$id);
            return $this->db->delete($this->tabla);
		}else{
			return false;
		}
	}

	function delete_objetos_galeria($id, $modulo)
	{
		$sql = sprintf("select o.id from objetos o, galerias_objetos go where o.id = go.objetos_id and go.galerias_id = %s",$id);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $obj){
				$this->removeObjeto($obj->id,$modulo);
			}
		}
	}

	function set_status($id,$value)
	{
		$this->db->where('id',$id);
		$data = array( 'activo' => ($value == 0)?'N':'S' );
        return $this->db->update($this->tabla,$data);
	}

	function delete_galeria_asoc($id,$obj)
	{
		$sql = sprintf("delete from %s_galerias where galerias_id = %s",$obj,$id);
		return $this->db->query($sql);
	}

	// ---> MISCELANEOS - INTEGRACIÓN

	function get_tipos_galerias()
	{
		$sql = "select id, descripcion from tipos_galerias where activo = 'S'";
		$q = $this->db->query($sql);
		return $q->result();
	}

	function get_tipo_galeria($id)
	{
		$sql = sprintf("select t.descripcion from galerias g, tipos_galerias t where g.tipos_galerias_id = t.id and g.id = %s",$id);
		$q = $this->db->query($sql);
		$q = $q->result();
		return strtolower($q[0]->descripcion);
	}

	function get_tipo($id)
	{
		$sql = sprintf("select t.descripcion from tipos_galerias t where t.id = %s",$id);
		$q = $this->db->query($sql);
		$q = $q->result();
		return strtolower($q[0]->descripcion);
	}

	function get_galerias_tipo($tipo)
	{
		$r = array();
		$sql = sprintf("SELECT g.id, g.titulo, g.descripcion, g.meta FROM galerias g, tipos_galerias t WHERE g.tipos_galerias_id = t.id and t.descripcion = '%s'",$tipo);
		$q = $this->db->query($sql);
		if($q->num_rows() > 0){
			foreach($q->result() as $gal){
				$aux = array();
				foreach($gal as $key => $val){
					$aux[$key]=($key == 'meta')?json_decode($val,true):$val;
				}
				$imgs = $this->get_galeria_objetos($gal->id);
				if(count($imgs) > 0){
					$aux['imgs'] = $imgs;
				}
				$r[] = $aux;
			}
		}
		return $r;
	}

	function check_galeria($id,$tipo)
	{
		$sql = sprintf("select * from %s_galerias where %s_id = %s",$tipo,$tipo,$id);
		$q = $this->db->query($sql);
		if($q):
            if($q->num_rows() > 0):
                $q = $q->result();
                $r = array(
                    'status' => true,
                    'id'	 => $q[0]->galerias_id
                );
            else:
                $r = array(
                    'status'=>false
                );
            endif;
        else:
			$r = array(
				'status'=>false
			);
        endif;
		return $r;
	}

	function check_galeria_id($id)
	{
		$sql = sprintf("select * from galerias g where g.id = %s",$id);
		$q = $this->db->query($sql);
		return $q->num_rows() > 0;
	}

	function set_galeria($tipo,$id,$size,$fromGal=false){

		// PROCESAMOS EL ARRAY DE ARCHIVOS
		$meta_size = $size->big;
		if($_FILES){

			$files = $this->fileArray();

			if(strtolower($tipo) === 'galerias'){
				$this->proc_files($files,$id,$tipo,$size);
			}else{
				// SET GALERIA OBJETO
				$galeria = ($fromGal)?array( 'status'=>true, 'id'=>$id ):$this->check_galeria($id,$tipo);

				if(!$galeria['status']){

					// CREAMOS LA GALERIA PARA EL ITEM
					$pd = array(
						'descripcion'		=> 'Galería de '.$tipo,
						'tipos_galerias_id'	=> $this->get_tipo_galeria_id($tipo),
						'meta'				=> json_encode($meta_size)
					);
					$query_galeria = $this->add($pd);
					$this->addGaleria(
						array(
						    $tipo.'_id'     => $id,
                            'galerias_id'   => $query_galeria['id']
                        ),
						$tipo.'_galerias'
					);

					if($query_galeria['status']){
						$this->proc_files($files,$query_galeria['id'],$tipo,$size);
					}

				}else{
					$this->proc_files($files,$galeria['id'],$tipo,$size);
				}
			}

		}
	}

	function proc_files($files,$gid,$tipo,$size){
		$meta_size = $size->big;
		foreach($files as $file){
			$obj = array2Object($file);
			// AGREGAMOS OBJETOS A LA GALERIA
			$uploadInfo = $this->do_upload($file,$tipo, $size);
			if($uploadInfo['status']){
				$pd_obj = array(
					'src'			=> $uploadInfo['file'],
					'galerias_id'	=> $gid,
					'descripcion'	=> 'Galería de '.$tipo,
					'meta'			=> json_encode( array( 'link' => '#', 'info'=>$obj, 'size' => $meta_size ) )
				);
				$this->addObjeto($pd_obj);
			}

		}
	}

	function do_upload($file,$tipo,$size){
		$obj = array2Object($file);
		$result = false;
		switch(get_mime_by_extension($obj->name)){
			case "image/gif":
			case "image/jpeg":
			case "image/png":
			    $result = $this->upload_model->proc_img($file,$tipo,$size); break;
			case "video/mp4":
			case "application/pdf":
			case "application/powerpoint":
			case "application/vnd.ms-powerpoint":
			case "application/vnd.ms-excel":
			case "application/msword":
				$result = $this->upload_model->proc_file($file,$tipo); break;

		}
		return $result;
	}

	function get_id_by_title($param){
		$result = false;
		$sql = sprintf("select g.id from galerias g where lower(g.titulo) = lower('%s')",strtolower($param));
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$result = $query->result()[0]->id;
		}
		return $result;
	}

	function get_tipo_galeria_id($tipo){
		$r = 0;
		$this->db->where('descripcion',strtoupper($tipo));
		$q = $this->db->get('tipos_galerias');
		foreach($q->result() as $row){
			$r = $row->id;
		}
		return $r;
	}

	function fileArray()
	{
		$files = array();
		if(count($_FILES) > 0){
			foreach($_FILES as $f){
				$i=0;
				if(is_array($f['name'])){
					foreach($f['name'] as $v){
						$ext = explode('/',$f['type'][$i]);
						$files[] = array(
							'name'		=> $v,
							'type'		=> $f['type'][$i],
							'tmp_name'	=> $f['tmp_name'][$i],
							'error'		=> $f['error'][$i],
							'size'		=> $f['size'][$i],
							'mime'		=> (isset($ext[1]))?$ext[1]:NULL
						);
						$i++;
					}
				}
			} // ---> end files each
		}
		return $files;
	}

}

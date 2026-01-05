<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @property $load
 * @property $db
 * @property Admin_model $admin_model
 * @property Galerias_model $galerias_model
 */
class Usuarios_model extends CI_Model {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	usuarios_model.php
	 * Descripción:	Modelo del modulo de usuarios
	 */

	var $data			= array();
	var $tabla			= "";
	var $tabla_tipos    = "";
	var $base_modulo 	= "";

	function __construct()
    {
        parent::__construct();
		$this->load->database();

		$this->load->model('mensajes_model');
        $this->load->model('grupos_model');
        $this->load->model('atributos_model');

		$this->tabla 		= 'usuarios';
        $this->tabla_tipos	= 'tipos_usuarios';
		$this->base_modulo	= 'cms/usuarios';
    }

	function get_data()
	{
		$data = array();
		$sw = false;
		$sql = sprintf("
			select
				id,
				login,
				nombre,
				apellido,
				email,
				b.description,
				activo as acciones
			from
				%s a,
				tipos_usuarios b
            where 
              a.tipos_usuarios_id = b.id
		",$this->tabla);
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				$baseUrl = base_url($this->base_modulo);
				foreach($user as $key => $value){
					switch($key){
						case 'acciones':
							if($value == 'S'){
								$value = setActionButtons($baseUrl,'desactivar',$id,'fa-toggle-off','Desactivar');
							}else{
								$value = setActionButtons($baseUrl,'activar',$id,'fa-toggle-on','Activar');
							}
							$value .= setActionButtons($baseUrl,'editar',$id,'fa-pencil-alt','Editar');
							$value .= setActionButtons($baseUrl,'eliminar',$id,'fa-trash-alt','Eliminar');
							$value = '<div class="center-block">'.$value.'</div>';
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

	function get_data_filtered($tipo = 'usuarios')
	{
        $data = array();
        $sw = false;
        $filtroProveedor = ($tipo != 'proveedores')?'a.apellido,':'';
        $sql = sprintf("
			select 
				a.id,
				concat(ifnull(a.prefijo,''),' ',a.nombre) as nombre,
				%s
				a.email,
				a.telefono,
				a.ruc,
				a.activo as acciones 
			from 
				%s a,
				tipos_usuarios b
            where  
              a.tipos_usuarios_id = b.id
              and upper(b.descripcion) = upper('%s')
		",$filtroProveedor,$this->tabla,$tipo);

        // QUERY INSTITUCION
        if($tipo =="instituciones"):
            $sql = sprintf("
			select 
				a.id,
				a.nombre,
				a.telefono,
				a.direccion,
				a.ciudades_id as ciudad,
				a.activo as acciones 
			from 
				%s a,
				tipos_usuarios b
            where  
              a.tipos_usuarios_id = b.id
              and upper(b.descripcion) = upper('%s')
		",$this->tabla,$tipo);
        endif;

        // QUERY PACIENTES
        if($tipo =="clientes"):
            $sql = sprintf("
			select 
				a.id,
				a.nombre,
				a.email,
				a.ruc,
				a.telefono,
				a.activo as acciones 
			from 
				%s a,
				tipos_usuarios b
            where  
              a.tipos_usuarios_id = b.id
              and upper(b.descripcion) = upper('%s')
		",$this->tabla,$tipo);
        endif;

        $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            $results = $query->result_array();
            foreach($results as $user){
                $valores = array();
                $id = $user['id'];
                $baseUrl = base_url($this->base_modulo);
                foreach($user as $key => $value){
                    switch($key){
                        case 'acciones':
                            if($value == 'S'){
                                $value = setActionButtons($baseUrl,'desactivar',$id,'fa-toggle-off','Desactivar');
                            }else{
                                $value = setActionButtons($baseUrl,'activar',$id,'fa-toggle-on','Activar');
                            }
                            if($tipo == 'usuarios'){
                                $value .= setActionButtons($baseUrl,'editar',$id,'fa-pencil-alt','Editar');
                            }else{
                                $value .= setActionButtons($baseUrl,'editar',$id,'fa-pencil-alt','Editar',false,$tipo);
                            }
                            $value .= setActionButtons($baseUrl,'eliminar',$id,'fa-trash-alt','Eliminar');
                            $value = '<div class="center-block">'.$value.'</div>';
                            break;
                        case 'ciudad':
                            $value = $this->admin_model->get_ciudad_by_id($value);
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

	function get_data_filtered_raw($tipo = 0)
	{
		//inicializamos las variables
		$r = array();
		$columnas = array();
		$sw = false;
		$sql = sprintf("
			select
				id,
				login,
				email,
				nombre,
				apellido,
				fecha_nacimiento,
				ci as cedula,
				ruc,
				direccion,
				barrio,
				ciudad,
				referencia,
				telefono,
				movil as celular,
				empresa,
				nombre_contacto as contacto,
				area,
				if(tipo_persona = 1 ,'FISICA','JURIDICA') as persona,
				if(tipo = 0 ,'Admin','Normal') as tipo,
				if(condiciones = 'S' ,'ACEPTA','NO ACEPTA') as condiciones
			from
				%s
			where
				tipo = %s
		",$this->tabla,$tipo);
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				foreach($user as $key => $value){
					$valores[]=$value;
					if(!$sw){
						$columnas[] = array(
							'sTitle'=>ucfirst($key),
							'sClass'=>'center'
						);
					}
				}
				if(!$sw){$sw = true;}
				$data[] = $valores;
			}
		}else{
			$data = array();
		}
		$r = array(
			'cols'=>$columnas,
			'rows'=>$data
		);
		return $r;
	}

	function add_user($postdata)
	{
		$query = $this->db->insert($this->tabla,$postdata);
		return array(
			'id'=>$this->db->insert_id(),
			'status'=>$query
		);
	}

	function get_user($id)
	{
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla);
		return $query;
	}

	function edit_user($postdata,$id)
	{
		$this->db->where('id',$id);
		$query = $this->db->update($this->tabla, $postdata);
		return $query;
	}

	function delete_user($id)
	{
		$this->db->select('id');
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			$this->db->where('id',$id);
			$query = $this->db->delete($this->tabla);
			return $query;
		}else{
			return false;
		}
	}

	function delete($id)
	{
		$this->db->select('id');
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){

		    // ELIMINAMOS LOS MODULOS ASOCIADOS AL USUARIO
			$this->modulos_model->delete_modulos_usuario($id);

			// ELIMINAMOS LOS DEPARTAMENTOS ASOCIADOS AL USUARIO
			$this->departamentos_model->delete_departamentos_usuario($id);

            // ELIMINAMOS LOS ATRIBUTOS ASOCIADOS AL USUARIO
            $this->atributos_model->delete_atributos_usuario($id);

            // ELIMINAMOS LOS MENSAJES ASOCIADOS AL USUARIO
            $this->mensajes_model->delete_mensajes_usuario($id);

            // ELIMINAMOS LOS GRUPOS ASOCIADOS AL USUARIO
            $this->grupos_model->delete_grupos_usuario($id);

            // ELIMINAMOS LAS GALERIAS ASOCIADAS AL USUARIO
			$ge = $this->galerias_model->check_galeria($id,'usuarios');

			if($ge['status']){
				$this->galerias_model->delete_galeria_asoc($ge['id'],'usuarios');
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
		$data = array( 'activo' => $value );
		$query = $this->db->update($this->tabla,$data);
		return $query;
	}

	function check_usuario($email)
	{
		$sql = sprintf("select * from usuarios where upper(email) = upper('%s')",$email);
		$q = $this->db->query($sql);
		return ($q->num_rows()>0)?true:false;
	}

	function confirmar_registro($hash)
	{
		$postdata = array('activo'=>'S');
		$this->db->where('sha1(email)',$hash);
		//$this->db->where('activo','N');
		$q = $this->db->update($this->tabla,$postdata);
		return $q;
	}

	function cambiar_clave($hash,$pd)
	{
		$postdata = array('activo'=>'S');
		$this->db->where('sha1(email)',$hash);
		$q = $this->db->update($this->tabla,$pd);
		return $q;
	}
	
	// FX PARA EXPORTAR

	function get_usuarios_paged($offset,$limit)
	{
		$sql = sprintf("
		select
			*
		from
			usuarios
		where
			tipo <> 0
		limit %s,%s
		",$offset,$limit);
		$q = $this->db->query($sql);
		//---> COLUMN_NAMES
		$data_arr = $q->result_array();
		$cols = array();
		if(count($data_arr)>0){
			foreach($data_arr[0] as $field => $val){
				$cols[] = $field;
			}
		}
		return array('cols'=>$cols,'data'=>$q->result());
	}

	function get_usuarios_rows()
	{
		$sql = "
		select
			count(*) as total
		from
			usuarios
		where
			tipo <> 0
		";
		$q = $this->db->query($sql);
		$q = $q->result();
		return $q[0]->total;
	}

	function get_usuarios_cols()
	{
		$sql = "
		select
			*
		from
			usuarios
		where
			1
		LIMIT 1
		";
		$q = $this->db->query($sql);
		$data_arr = $q->result_array();
		$cols = array();
		foreach($data_arr[0] as $field => $val){
			$cols[] = $field;
		}
		return $cols;
	}

	// INTEGRACION MISCELANEOS

	function get_departamentos_usuario($uid){
		$data 	= array();
		$sql 		= sprintf("select d.* from dptos d, usuarios_departamentos ud where d.id = ud.dptos_id and ud.usuarios_id = %s",$uid);
		$query 	= $this->db->query($sql);
		foreach($query->result() as $row){
			$data[] = $row->id;
		}
		return $data;
	}

	function get_integrantes_by_search($squery)
	{	
		$data  = array();
		$this->db->like('nombre',$squery);
		$this->db->order_by('nombre','asc');
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			$data = $this->wrapper_usuario($query->result(),true);
		}
		$this->db->like('nombre',$squery);
		$this->db->order_by('nombre','asc');
		$query = $this->db->get('dptos');
		if($query->num_rows() > 0){
			
				$data = array_merge($data, $this->wrapper_usuario($query->result(),false,false,true));
			
			}
		return array('items'=>$data,'total_count'=>$this->get_total_items());
	}

	function get_contacts_by_search($squery)
	{	
		$data  = array();
		$this->db->like('nombre',$squery);
		$this->db->order_by('nombre','asc');
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			$data = $this->wrapper_usuario($query->result(),true);
		}
		$this->db->like('nombre',$squery);
		$this->db->order_by('nombre','asc');
		$query = $this->db->get('dptos');
		if($query->num_rows() > 0){
				$data = array_merge($data, $this->wrapper_usuario($query->result(),false,false,true));
			}
		$this->db->like('nombre',$squery);
		$this->db->order_by('nombre','asc');
		$query = $this->db->get('grupos');
		if($query->num_rows() > 0){
				$data = array_merge($data, $this->wrapper_usuario($query->result(),false,false,false,true));
			}
		return array('items'=>$data,'total_count'=>$this->get_total_items());
	}

	function get_contacts_by_dpto($iddpto)
	{
		$sql 		= sprintf("select * from usuarios u, usuarios_departamentos ud where u.id=ud.usuarios_id and ud.dptos_id = %s ",$iddpto);
		$query 	= $this->db->query($sql);

		if($query->num_rows() > 0){
			$data = $this->wrapper_usuario($query->result(),false,true);
			return array2Object($data);
		}
		
	}

    function get_clientes_by_search($squery)
    {
        $sql = "
			select 
				a.* 
			from 
				$this->tabla a,
				tipos_usuarios b
            where  
              a.tipos_usuarios_id = b.id
              and upper(b.descripcion) = upper('clientes')
              and a.nombre like '%$squery%'
		";
        $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            $data = $this->wrapper_usuario($query->result(),true);
        }

        return $data;
    }

    function get_clientes_by_obra($squery)
    {
        $sql = "
			select a.* 
			from  $this->tabla a,
				  tipos_usuarios b
            where a.tipos_usuarios_id = b.id
              and upper(b.descripcion) = upper('clientes')
              and a.nombre like '%$squery%'
		";
        $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            $data = $this->wrapper_usuario($query->result(),true);
        }
        return array('items'=>$data,'total_count'=>$this->get_total_items());
    }

	function get_contacts_by_grupo($idgrupo)
	{
		$sql 		= sprintf("select * from usuarios u, grupos_usuarios gu where u.id=gu.id_usuarios and gu.id_grupos = %s ",$idgrupo);
		$query 	= $this->db->query($sql);
		
		if($query->num_rows() > 0){
			$data = $this->wrapper_usuario($query->result(),false,true);
			return array2Object($data);
		}
		
	}

	function get_contacts_by_id($id)
	{
		$this->db->where('id',$id);
		$this->db->order_by('nombre','asc');
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			$data = $this->wrapper_usuario($query->result(),false,true);
		}
		return array2Object($data);
	}

	function add_usuarios_mensajes($mid,$tid)
	{
		foreach ($tid as $to ) {
			$pd = array( 'idmensajes'=>$mid, 'idusuarios'=>$to );
			$q = $this->db->insert('mensajes_usuarios',$pd);
		}
		return $q;
	}

	function get_total_items(){
		$result = 0;
		$sql = "select count(*) total from usuarios";
		$query = $this->db->query($sql);
		foreach($query->result() as $row){
			$result = $row->total;
		}
		return $result;
	}
	
	function get_cumpleanho($id)
	{
		$data 	= array();
		$sql 	= sprintf("
		select
			u.fecha_nacimiento
		from
			usuarios u
		where
			u.id = %s",$id);
		$query 	= $this->db->query($sql);
		if($query->num_rows() > 0){
			$data = $query->result();
		}
		return $data;
	}

	function get_usuarios_cumpleanhos(){
		$data 	= array();
		$sql 	= "
		select
			u.*,
			d.nombre as departamento
		from
			usuarios u,
			dptos d,
			usuarios_departamentos ud
		where
			u.id = ud.usuarios_id
			and d.id = ud.dptos_id
			and month(u.fecha_nacimiento) = ".date('m')."
			and day(u.fecha_nacimiento) = ".date('d');

		$query 	= $this->db->query($sql);
		if($query->num_rows() > 0){
			$data = $this->wrapper_usuario($query->result());
		}
		return array2Object($data);
	}
	
	function get_aniversarios(){
		$data 	= array();
		$sql 	= "
		select
			u.id,
			u.nombre,
			u.apellido,
			str_to_date(a.valor, '%d/%m/%Y') as fecha_nacimiento,
			u.email,
			d.nombre as departamento
		from
			usuarios u,
			dptos d,
			usuarios_atributos a,
			usuarios_departamentos ud
		where
			u.id = ud.usuarios_id
			and d.id = ud.dptos_id
			and a.usuarios_id = u.id
			and a.atributos_id = 2
			and month(str_to_date(a.valor, '%d/%m/%Y')) = ".date('m');
		$query 	= $this->db->query($sql);
		if($query->num_rows() > 0){
			$data = $this->wrapper_usuario($query->result());
		}
		return array2Object($data);
	}

	function get_admindpto($uid){
		$result = "";
		$sql = sprintf("
		select
			u.admindpto
		from
			usuarios u
		where
			u.id = %s
		",$uid);
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			foreach($query->result() as $row):
				$result = $row->admindpto;
			endforeach;
		}
		return $result;
	}

	function get_usuario_departamento($uid){
		$result = "";
		$sql = sprintf("
		select
			d.nombre as departamento
		from
			dptos d,
			usuarios_departamentos ud
		where
			d.id = ud.dptos_id
			and ud.usuarios_id = %s
		",$uid);
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			foreach($query->result() as $row):
				$result = $row->departamento;
			endforeach;
		}
		return $result;
	}

	function wrapper_usuario($rs,$autocomplete = false,$checkSingle = false,$autocompletedptos = false,$autocompletegrupos=false){

		$result = array();

		foreach($rs as $row){
		    $prefijo = (!isset($row->prefijo))?$row->prefijo.' ':'';
		    $ts_fecha_nacimiento = strtotime(date('Y-m-d'));
			if ($autocompletedptos == false && $autocompletegrupos == false) {
				$galeria = $this->galerias_model->get_galeria_tipo($row->id,'usuarios');
				$avatar = (count($galeria)>0)?$galeria[0]->src:'default.png';
				$ts_fecha_nacimiento = strtotime($row->fecha_nacimiento);
			}
			if($autocompletedptos){
				$item = array(
					'dpto'				=>"_".$row->id,
					'nombre'			=>$row->nombre
				);
			}else{
				if($autocomplete){
					$item = array(
						'id'				=> $row->id,
						'nombre'			=> $prefijo.$row->nombre.' '.$row->apellido,
						'nombre_completo'	=> (isset($row->nombre_completo))?$row->nombre_completo:'',
                        'edad'              => (isset($row->edad))?formatoEdad($row->fecha_nacimiento):0,
                        'codigo'            => (isset($row->codigo_fnd))?$row->codigo_fnd:'',
					);
				}else{
					if ($autocompletegrupos) {
						$item = array(
							'id'				=>"-".$row->id,
							'nombre'			=>"Grupo: ".$row->nombre
						);

					}else{
						$item = array(
							'id'				=> $row->id,
							'nombre'			=> $prefijo.$row->nombre.' '.$row->apellido,
							'email'				=> $row->email,
							'departamento'		=> $this->get_usuario_departamento($row->id),
							'avatar'			=> media()."usuarios/".$avatar,
							'cumpleanhos'		=> date('d/m',$ts_fecha_nacimiento),
							'direccion'         => $row->direccion,
                            'telefono'          => $row->telefono,
							'fecha'				=> date('d/m/Y',$ts_fecha_nacimiento),
						);
					}
				}
			}
			$result[] = $item;
		}

		if($checkSingle):
			$result = (count($result)>1)?$result:$result[count($result)-1];
		endif;

		return $result;
	}
	
	function get_usuarios_avatar(){
		$sql = "select id,nombre, apellido, login from usuarios";
		$q = $this->db->query($sql);
		return $q->result();
	}

	function get_tipos_usuarios(){
	    $r = [];
	    $this->db->where('activo','S');
	    $query = $this->db->get($this->tabla_tipos);
	    foreach($query->result() as $row):
            $r[]=$row;
        endforeach;
        return array2Object($r);
    }

    function get_pacientes_reportes(){
    	$r = [];
    	$this->db->where('tipos_usuarios_id',7);
	    $query = $this->db->get($this->tabla);
	    foreach ($query->result() as $row) {
	    	$sql = ("
            select 
                p.id,
                p.nombre, 
                p.apellido,
                (select ua.valor from usuarios_atributos ua where p.id=ua.usuarios_id and ua.atributos_id = 3) as diagnostico,
                (select ua.valor from usuarios_atributos ua where p.id=ua.usuarios_id and ua.atributos_id = 1) as inicio_npt,
                (select ua.valor from usuarios_atributos ua where p.id=ua.usuarios_id and ua.atributos_id = 2) as final_npt,
                datediff(
                    str_to_date((select ua.valor from usuarios_atributos ua where p.id=ua.usuarios_id and ua.atributos_id = 2),'%d/%m/%Y'),
                    str_to_date((select ua.valor from usuarios_atributos ua where p.id=ua.usuarios_id and ua.atributos_id = 1),'%d/%m/%Y')
                ) as dias_de_nutricion,
                (select ua.valor from usuarios_atributos ua where p.id=ua.usuarios_id and ua.atributos_id = 4) as peso_inicial,
                (select ua.valor from usuarios_atributos ua where p.id=ua.usuarios_id and ua.atributos_id = 5) as peso_final,
                (select ua.valor from usuarios_atributos ua where p.id=ua.usuarios_id and ua.atributos_id = 6) as continuacion 
            from 
                usuarios p,
                pedidos_cab pc 
            where 
                pc.pid = p.id
                and p.tipos_usuarios_id = 1 
                and pc.iid = $row->id
            group by p.id;
            ");
        	$p = $this->db->query($sql);
        	$r[$row->nombre." ".$row->apellido]=$p->result();
	    }
	    return $r;
    }

    function get_usuarios_by_type($strType){
        $r = [];
	    $sql = sprintf("
          select 
            u.id,
            u.tipo_persona,
            u.prefijo,
            concat(u.nombre,' ',ifnull(u.apellido,'')) as nombre,
			ifnull(u.tipo,'---') as tipo,
			ifnull(u.codigo_fnd,'') as codigo_fnd,
            datediff(now(),	ifnull(u.fecha_nacimiento, now())) as edad
          from 
            usuarios u, 
            tipos_usuarios tu	
          where 
            u.tipos_usuarios_id = tu.id 
            and upper(tu.descripcion) = upper('%s')
          order by 
            nombre
        ", $strType);
        $query = $this->db->query($sql);
        foreach($query->result() as $item):
            $r[]=$item;
        endforeach;
        return array2Object($r);
	}

    function get_usuarios_tipo($strType){
        $r = [];
        $sql = sprintf("
          select 
            u.id,
            u.tipo_persona,
            u.prefijo,
            concat(u.nombre,' ',ifnull(u.apellido,'')) as nombre,
			ifnull(u.tipo,'---') as tipo,
			ifnull(u.codigo_fnd,'') as codigo_fnd,
            datediff(now(),	ifnull(u.fecha_nacimiento, now())) as edad
          from 
            usuarios u, 
            tipos_usuarios tu	
          where 
            u.tipos_usuarios_id = tu.id 
            and u.activo = 'S'
            and upper(tu.descripcion) = upper('%s')
          order by 
            nombre
        ", $strType);
        $query = $this->db->query($sql);
        foreach($query->result() as $item):
            $r[]=[
                'data'=>$item,
                'galeria'=>$this->galerias_model->get_galeria_tipo($item->id,'usuarios')
            ];
        endforeach;
        return array2Object($r);
    }

    function get_usuarios_by_type_attr($strType,$ids = false){
	    $filter_ids = ($ids)?sprintf("and u.id in (%s) ",implode(",",$ids)):"";
        $r = [];
        $sql = sprintf("
            select u.id,
                   u.tipo_persona,
                   u.prefijo,
                   concat(u.nombre, ' ', ifnull(u.apellido, ''))      as nombre,
                   ifnull(u.tipo, '---')                              as tipo,
                   ifnull(u.codigo_fnd, '')                           as codigo_fnd,
                   datediff(now(), ifnull(u.fecha_nacimiento, now())) as edad
            from usuarios u,
                 tipos_usuarios tu
            where u.tipos_usuarios_id = tu.id
              and upper(tu.descripcion) = upper('%s')
              %s
            order by nombre
        ", $strType, $filter_ids);
        $query = $this->db->query($sql);

        foreach($query->result() as $item):
            $user = array();
            foreach($item as $field => $valor):
                $user[$field]=$valor;
            endforeach;
            $user['attr']=$this->atributos_model->get_atributos_usuario($item->id,true);
            $r[]=$user;
        endforeach;
        return array2Object($r);
    }

	function get_user_by_id($uid){
        $this->db->where('id',$uid);
        $query = $this->db->get($this->tabla);
        return array2Object($this->wrapper_usuario($query->result()));
    }

    function get_id_tipo_usuario($tipo = ''){
        $r = 8;
        $sql = sprintf("SELECT id FROM %s where upper(descripcion) = upper('%s')",$this->tabla_tipos,$tipo);
        $query = $this->db->query($sql);
        foreach($query->result() as $row):
            $r = $row->id;
        endforeach;
        return $r;
    }

    function get_tipo_usuario($uid){
        $r = '';
        $this->db->where('activo','S');
        $this->db->where('id',$uid);
        $query = $this->db->get($this->tabla_tipos);
        foreach($query->result() as $row):
            $r = strtoupper($row->descripcion);
        endforeach;
        return $r;
    }

    function get_pacientes_by_search($squery)
    {
        $data   = array();
        $sql    = "
          SELECT 
            u.*,
            concat(ifnull(u.prefijo,''),' ',u.nombre,' ',ifnull(u.apellido,'')) as nombre_completo,
            ifnull(u.tipo,'---') as tipo,
            datediff(now(),ifnull(u.fecha_nacimiento,now())) as edad
          FROM 
            usuarios u, 
            tipos_usuarios t 
          WHERE 
            u.tipos_usuarios_id = t.id 
            AND LOWER(t.descripcion) = LOWER('pacientes')
            AND ( 
              LOWER(u.nombre) LIKE LOWER('%".$squery."%') OR LOWER(u.ci) LIKE LOWER('%".$squery."%') 
            )
          ORDER BY  u.nombre ASC
        ";
        $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            $data = $this->wrapper_usuario($query->result(),true);
        }
        return array('items'=>$data,'total_count'=>$this->get_total_items());
	}
	
	function get_medicos_by_search($squery)
    {
        $data   = array();
        $sql    = "
          SELECT 
            u.*,
            concat(ifnull(u.prefijo,''),' ',u.nombre,' ',ifnull(u.apellido,'')) as nombre_completo,
            ifnull(u.tipo,'---') as tipo
          FROM 
            usuarios u, 
            tipos_usuarios t 
          WHERE 
            u.tipos_usuarios_id = t.id 
            AND LOWER(t.descripcion) = LOWER('medicos')
            AND ( 
			  LOWER(u.nombre) LIKE LOWER('%".$squery."%') 
			  OR LOWER(u.ci) LIKE LOWER('%".$squery."%')
			  OR LOWER(u.prefijo) LIKE LOWER('%".$squery."%')
			  OR LOWER(u.apellido) LIKE LOWER('%".$squery."%') 
            )
          ORDER BY  u.nombre ASC
        ";
        $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            $data = $this->wrapper_usuario($query->result(),true);
        }
        return array('items'=>$data,'total_count'=>$this->get_total_items());
    }

    function get_instituciones_by_search($squery)
    {
        $data   = array();
        $sql    = "
          SELECT 
            u.*,
            concat(u.nombre,' ',ifnull(u.apellido,'')) as nombre_completo,
            ifnull(u.tipo,'---') as tipo,
            datediff(now(),ifnull(u.fecha_nacimiento,now())) as edad
          FROM 
            usuarios u, 
            tipos_usuarios t 
          WHERE 
            u.tipos_usuarios_id = t.id 
            AND LOWER(t.descripcion) = LOWER('instituciones')
            AND ( 
              LOWER(u.nombre) LIKE LOWER('%".$squery."%') OR LOWER(u.ci) LIKE LOWER('%".$squery."%') 
            )
          ORDER BY  u.nombre ASC
        ";
        $query = $this->db->query($sql);
        if($query->num_rows() > 0){
            $data = $this->wrapper_usuario($query->result(),true);
        }
        return array('items'=>$data,'total_count'=>$this->get_total_items());
    }

    function get_paciente($uid){
	    $user = [];
        $this->db->where('id',$uid);
        $query = $this->db->get($this->tabla);
        foreach($query->result() as $row):
            foreach($row as $key => $value):
                $user[$key]=$value;
            endforeach;
            $inicialNombre      = (strlen($user['nombre'])>0)?$user['nombre'][0]:'n';
            $inicialApellido    = (strlen($user['apellido'])>0)?$user['apellido'][0]:'n';
            $user['iniciales']  = $inicialNombre.$inicialApellido;
            $user['iniciales']  = strtoupper($user['iniciales']);
            $user['edad']       = formatoEdad($user['fecha_nacimiento']);
        endforeach;
        return array2Object($user);
    }

}

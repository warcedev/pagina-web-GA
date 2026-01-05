<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Estantes_model extends CI_Model {
	
	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	estantes_model.php
	 * Descripción:	Modelo del modulo de estantes
	 */
	
	var $data			= array();
	var $tabla			= "";
    var $tabla_detalle	= "";
	var $base_modulo 	= "";
	var $assets			= "";
	var $modulo			= "";
	
	function __construct()
    {
        parent::__construct();
		$this->load->database();

		//MODELOS

		//VARIABLES
		$this->tabla 			= 'estantes';
        $this->tabla_detalle    = 'estantes_det';
		$this->modulo			= 'estantes';
		$this->base_modulo		= 'cms/estantes';
		$this->assets			= $this->admin_model->assets;
    }
	
	function get_data()
	{	
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		$sql = sprintf("
			select 
				o.id,
				o.nombre,
				(select dep.descripcion from depositos dep where dep.id = o.depositos_id) as deposito,
				o.filas,
				o.columnas,
				o.activo as acciones
			from
				estantes o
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
							if($value == 'S'){
								$value = setActionButtons(base_url().$this->base_modulo,'desactivar',$id,'fa-toggle-off','Desactivar');
							}else{
								$value = setActionButtons(base_url().$this->base_modulo,'activar',$id,'fa-toggle-on','Activar');
							}
                            $value .= setActionButtons(base_url().$this->base_modulo,'editar',$id,'fa-pencil','Editar');
                            $value .= setActionButtons(base_url().$this->base_modulo,'eliminar',$id,'fa-remove','Eliminar');
                            $value = '<div class="center_btn">'.$value.'</div>';
							break;
						case 'name':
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
	
	function add($postdata)
	{	
		$sql = sprintf("insert into estantes (nombre, depositos_id,filas,columnas) values(
			'%s',
			'%s',
			'%s',
			'%s'
			)",
			$postdata['nombre'],
			$postdata['depositos_id'],
            $postdata['filas'],
            $postdata['columnas']
		);
		$query = $this->db->query($sql);
		$id = $this->db->insert_id();
        for ($i=0; $i < $postdata['filas']; $i++) {
            for ($j = 0; $j < $postdata['columnas']; $j++) {
                $det = array('estantes_id' => $id, 'x' => $i, 'y' => $j, 'items' => 0,'limite'=>100);
                $this->add_contenedor($det);
            }
        }
		return array('status'=>$query);
	}

	function add_contenedor($postdata){
        $query = $this->db->insert('estantes_det', $postdata);
        return array('status'=>$query);
    }

	function validar_contenedor($postdata){
	    $data = array2Object($postdata);
	    $estante = $this->get($data->estantes_id);
	    $estante = $estante->result();
	    $estante = $estante[0];
	    $result = false;
	    if($data->x < $estante->filas){
	        if($data->y < $estante->columnas){
	            $result = $this->valida_ubicacion_contenedor($data->x,$data->y,$data->estantes_id);
            }
        }
	    return $result;
    }

    function valida_ubicacion_contenedor($fila,$box,$estante){
	    $result = false;
	    if(is_integer($fila) && is_integer($box)){
	        $this->db->where('x',$fila);
            $this->db->where('y',$box);
            $this->db->where('estantes_id',$estante);
            $q = $this->db->get($this->tabla_detalle);
            $result = ($q->num_rows() > 0)?false:true;
        }
	    return $result;
    }

	function get($id)
	{
		$sql = sprintf("
		  SELECT 
			id, 
			nombre,
			(select dep.descripcion from depositos dep where dep.id = estantes.depositos_id) as deposito,
			depositos_id,
			filas,
			columnas,
			activo 
		  FROM 
		  	estantes 
		  WHERE 
		  	id = %s", 
			$id
		);
		$query = $this->db->query($sql);
		return $query;
	}
	
	function edit($postdata,$id)
	{	
		$this->db->where('id',$id);
        $query = $this->db->update($this->tabla, $postdata);
        return $query;
	}

    function edit_contenedor($postdata,$id)
    {
        $this->db->where('id',$id);
        $query = $this->db->update($this->tabla_detalle, $postdata);
        return $query;
    }
	
	function delete($id)
	{
		$this->db->select('id');
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
		    /***********************************
             * eliminamos datos asociados
             ***********************************/
            $containers = $this->delete_content($id);
            if($containers->status){
                /***********************************
                 * eliminamos el estante
                 ***********************************/
                $this->db->where('id',$id);
                $this->db->delete($this->tabla);
                $result = array(
                    'status'=>true,
                    'msg'=>'Estante eliminado'
                );
            }else{
                $result = array(
                    'status'=>false,
                    'msg'=>'Los contenedores en el estante no están vacíos!'
                );
            }
		}else{
			$result = array(
			    'status'=>false,
                'msg'=>'Identificador de estante no válido'
            );
		}
		return array2Object($result);
	}

	function delete_content($eid){
	    $arrDeletable =[];
	    $itemsWithData=[];
        /***********************************
         * DATA PICKER FOR DELETE OP
         ***********************************/
	    $this->db->where('estantes_id',$eid);
	    $query = $this->db->get('estantes_det');
	    foreach($query->result() as $row):
            if($row->items == 0):
                $arrDeletable[]=$row->id;
            else:
                $itemsWithData[]=$row->id;
            endif;
        endforeach;
        /***********************************
         * DELETE CONTAINERS
         ***********************************/
        $this->db->where_in('id',$arrDeletable);
        $this->db->delete('estantes_det');
        if(count($itemsWithData)> 0){
            $result = array('status'=>false,'deleted'=>count($arrDeletable),'with_data'=>count($itemsWithData));
        }else{
            $result = array('status'=>true,'deleted'=>count($arrDeletable),'with_data'=>count($itemsWithData));
        }
        return array2Object($result);
    }
	
	function set_status($id,$value)
	{	
		$this->db->where('id',$id);
		$data = array( 'activo' => ($value == 0)?'N':'S' );
		$query = $this->db->update($this->tabla,$data);
		return $query;
	}
	
	// INTEGRACION

    function get_matriz($id){
	    $matriz = [];
	    $sql = sprintf("
	    SELECT
	        id,
	        items,
	        x,
	        y,
	        limite,
	        etiqueta
	    FROM
	        estantes_det
	    WHERE
	        estantes_id = %d", $id
        );
	    $query = $this->db->query($sql);
	    foreach ($query->result() as $e){
	        $matriz[$e->x][$e->y] = $e;
        }
        return $matriz;
    }

    function get_contenedores($id){
        $matriz = [];
        $sql = sprintf("
	    SELECT
	        id,
	        items,
	        x,
	        y,
	        limite,
	        etiqueta
	    FROM
	        estantes_det
	    WHERE
	        estantes_id = %d", $id
        );
        $query = $this->db->query($sql);
        foreach ($query->result() as $e){
            $matriz[] = $e;
        }
        return $matriz;
    }

    function get_contenedor($cid){
        $sql = sprintf("select d.*,e.nombre as estante from estantes_det d, estantes e where d.estantes_id = e.id and d.id = %s",$cid);
        $query = $this->db->query($sql);
        if($query->num_rows()>0){
            $data = $query->result();
            $data = $data[0];
            $result = array(
                'status'=>true,
                'data'=>$data,
                'msg'=>'OK!'
            );
        }else{
            $result = array(
                'status'=>false,
                'data'=>array(),
                'msg'=>'El contenedor no existe'
            );
        }
        return $result;
    }

    function get_contenedores_deposito($did){
        $sql = sprintf("
        SELECT d.*, e.nombre AS estante
        FROM estantes_det d,
             estantes e
        WHERE d.estantes_id = e.id
          AND e.depositos_id = %s
      ORDER BY d.etiqueta ASC
        ",$did);
        $query = $this->db->query($sql);
        if($query->num_rows()>0){
            $data = [];
            foreach($query->result() as $row):
                $data[]=$row;
            endforeach;
            $result = array(
                'status'=>true,
                'data'=>$data,
                'msg'=>'OK!'
            );
        }else{
            $result = array(
                'status'=>false,
                'data'=>array(),
                'msg'=>'No se registran contenedores para el depósito'
            );
        }
        return $result;
    }

    function vaciar_contenedor($cid){
        /*************************************************
         * limpiamos la existencia asociada al contendor
         *************************************************/
        $sql_dep_existencias = sprintf("update depositos_existencias de set de.estantes_det_id = NULL where de.estantes_det_id = %s",$cid);
        $this->db->query($sql_dep_existencias);

        /*************************************************
         * ceramos los items del contendor
         *************************************************/
        $this->db->where('id',$cid);
        $postdata = array('items'=>0);
        $query = $this->db->update($this->tabla_detalle,$postdata);
        return $query;
    }

    function delete_contenedor($cid){
        $this->db->where('id',$cid);
        $q = $this->db->delete($this->tabla_detalle);
        return $q;
    }

}
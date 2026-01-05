<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Estados_model extends CI_Model {

    /**
     * Autor: 		Carlos Martínez para KANVAS
     * Archivo: 	estados_model.php
     * Descripción:	Modelo del modulo de estados
     */

    var $data			= array();
    var $tabla			= "";
    var $base_modulo 	= "";
    var $base_modulo_l	= "";
    var $assets			= "";
    var $modulo			= "";
    var $out            = null;

    function __construct()
    {
        parent::__construct();
        $this->load->database();

        //VARIABLES
        $this->out              = new Respuesta();
        $this->tabla 			= 'estados';
        $this->modulo			= 'estados';
        $this->base_modulo		= 'cms/estados';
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
				o.tipo,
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
                            if($value == 'S'){
                                $value = setActionButtons(base_url().$this->base_modulo,'desactivar',$id,'fa-toggle-off','Desactivar');
                            }else{
                                $value = setActionButtons(base_url().$this->base_modulo,'activar',$id,'fa-toggle-on','Activar');
                            }
                            $value .= setActionButtons(base_url().$this->base_modulo,'eliminar',$id,'fa-remove','Eliminar');
                            $value = '<div class="center_btn">'.$value.'</div>';
                            break;
                        case 'nombre':
                            $value = sprintf('<span class="editable" data-mode="inline" data-type="text" id="opcion[%s]" data-pk="%s">%s</span>',$id,$id,$value);
                            break;
                        case 'tipo':
                            $value = sprintf(
                                '<span class="select-editable" data-mode="inline" data-type="select" id="tipo[%s]" data-pk="%s" data-value="%s">%s</span>',
                                $id,
                                $id,
                                $value,
                                $value
                            );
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

    function get($id)
    {
        $sql = sprintf("
		  SELECT 
			id, 
			name, 
			value, 
			activo 
		  FROM 
		  	opciones 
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
        $sql = sprintf("
			update opciones set 
				name = '%s', 
				value = '%s'
			WHERE 
				id = %s
			",
            $postdata['name'],
            $postdata['value'],
            $id
        );
        $query = $this->db->query($sql);
        return $query;
    }

    function delete($id)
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

    function set_status($id,$value)
    {
        $this->db->where('id',$id);
        $data = array( 'activo' => ($value == 0)?'N':'S' );
        $query = $this->db->update($this->tabla,$data);
        return $query;
    }

    // INTEGRACION

    function get_opcion($oid){
        $r = [];
        $sql = sprintf("
		  SELECT 
			id, 
			name, 
			value
		  FROM 
		  	opciones 
		  WHERE 
		  	id = %s",
            $oid
        );
        $query = $this->db->query($sql);
        foreach($query->result() as $row){
            foreach($row as $name => $val){
                $r[$name]=$val;
            }
        }
        return $r;
    }

    function get_opcion_by_name($name){
        $r = [];
        $sql = sprintf("
		  SELECT 
			id, 
			name, 
			value
		  FROM 
		  	opciones 
		  WHERE 
		  	name = '%s'",
            $name
        );
        $query = $this->db->query($sql);
        foreach($query->result() as $row){
            $r = $row;
        }
        return $r;
    }

    function get_opciones(){
        $result = [];
        $this->db->where('activo','S');
        $query = $this->db->get('opciones');
        foreach($query->result() as $row):
            $result[$row->name] = $row->value;
        endforeach;
        return array2Object($result);
    }

    function set_estado($oid,$value){
        $result = array(
            'status'=>false,
            'msg'=>'Opción no actualizada'
        );
        $sql = sprintf("
		  UPDATE estados SET 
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
                'msg'=>'Estado actualizado'
            );
        }
        return $result;
    }

    function set_estado_tipo($oid,$value){
        $result = array(
            'status'=>false,
            'msg'=>'Opción no actualizada'
        );
        $sql = sprintf("
		  UPDATE estados SET 
			tipo = '%s'
		  WHERE 
		  	id = %s",
            $value,
            $oid
        );
        $query = $this->db->query($sql);
        if($query){
            $result = array(
                'status'=>true,
                'msg'=>'Estado actualizado'
            );
        }
        return $result;
    }

    function get_estados($tipo = false){
        $result = [];
        $this->db->where('activo','S');
        if($tipo):
            $this->db->where('tipo',$tipo);
        endif;
        $query = $this->db->get('estados');
        foreach($query->result() as $row):
            $result[] = array('id'=>$row->id,'descripcion'=>$row->nombre);
        endforeach;
        return array2Object($result);
    }

}
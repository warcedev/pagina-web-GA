<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Movimientos extends CI_Controller {

    /**
     * Autor:        Carlos Martínez para KANVAS
     * Archivo:      Movimientos.php
     * Descripción:  Controlador de los movimientos de stock del sistema
     */

    var $data = array();
    var $base_modulo = "cms/movimientos";
    var $modulo = "movimientos";
    var $tipo_movimiento = 0;
    var $js = array();
    var $out = null;

    public function __construct()
    {
        parent::__construct();
        //MODELOS

        $this->load->model('productos_model');
        $this->load->model('categorias_model');
        $this->load->model('galerias_model');
        $this->load->model('estados_model');
        $this->load->model('monedas_model');
        $this->load->model('medidas_model');
        $this->load->model('upload_model');
        $this->load->model('stock_model');
        $this->load->model('depositos_model');
        $this->load->model('usuarios_model');
        $this->load->model('seguimientos_estados_model');
        $this->load->model('movimientos_model');
        $this->load->model('tipos_movimientos_model');

        // VARIABLES
        $this->out                          = new Respuesta();
        $this->data['assets']               = $this->admin_model->assets_cms;
        $this->data['media']                = $this->admin_model->assets . 'media/';
        $this->data['permisos']             = unserialize(PERMISOS);
        $this->data['title']                = "Administrador de contenido - " . NOMBRE_CLIENTE;
        $this->data['header']               = "Movimientos de Stock";
        $this->data['current']              = 'stock';
        $this->data['modulo']               = "movimientos";
        $this->data['base_modulo']          = $this->base_modulo;
        $this->data['tipos_comprobantes']   = unserialize(TIPOS_COMPROBANTES);
        $this->data['cols']                 = array('id', 'fecha', 'paciente', 'institucion', 'total', 'acciones');
        $this->data['cats']                 = $this->categorias_model->get_categorias_sitio();
        $this->data['monedas']              = $this->monedas_model->get_monedas_sitio();
        $this->data['pacientes']            = $this->usuarios_model->get_usuarios_by_type('pacientes');
        $this->data['proveedores']          = $this->usuarios_model->get_usuarios_by_type('proveedores');
        $this->data['depositos']            = $this->depositos_model->get_depositos();
        $this->data['estados']              = $this->estados_model->get_estados();
        $this->data['tipos_movimientos']    = $this->tipos_movimientos_model->get_tipos_movimientos();
        $this->data['misc']                 = $this->load->view('backend/inc/miscelaneos', null, true);
        $this->js['ajax_url']               = base_url() . $this->base_modulo . '/listar';
        $this->js['upload_url']             = base_url() . 'cms/galerias/productos';
        $this->js['edit']                   = false;
        $this->js['view']                   = false;
        $this->js['media']                  = $this->data['media'];
        $this->js['base_modulo']            = $this->base_modulo;
        $this->js['modulo']                 = $this->modulo;
        $this->js['prodMedidas']            = false;
        $this->js['prodLotes']              = false;
        $this->tipo_movimiento              = $this->tipos_movimientos_model->get_tipo_movimiento('baja');
        checkPermiso($this->data['current']);
    }

    public function index()
    {
        $this->admin_model->checkLogin();
        $this->data['cols']     = array('id', 'fecha', 'deposito', 'items','tipo', 'acciones');
        $this->js['ajax_url']   = base_url() . $this->base_modulo . '/listar';
        $this->data['modals']   = $this->load->view('backend/inc/modals', null, true);
        $this->data['js']       = $this->load->view('backend/js/movimientos', $this->js, true);
        $this->data['sidebar']  = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/' . $this->modulo . '/index');
        $this->load->view('backend/inc/footer');
    }

    public function listar($filter = false)
    {
        $this->admin_model->checkLogin();
        echo $this->movimientos_model->get_data();
    }

    public function nuevo()
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->carga_validacion();
        if ($this->input->post()) {
            if ($this->form_validation->run() == FALSE) {
                if (validation_errors()) {
                    $this->out->setMsg(cleanMessage(validation_errors()));
                }
                $this->session->set_flashdata($this->out->toArray());
                $this->index();
            } else {
                // PROCESAMOS LOS DATOS DEL FORM
                $debug              = array();
                $detalleMovimiento  = array();
                $q                  = array('status'=>false);
                $ex_fields = array('detalle', 'datatable-editable_length','depositos_id', 'picker', 'id');
                foreach ($this->input->post() as $key => $var) {
                    if (!in_array($key, $ex_fields)) {
                        switch ($key) {
                            case 'tipos_movimientos_id'     : $this->tipo_movimiento = $var; break;
                            default                         : $debug[$key] = $var; break;
                        }
                    }
                }
                $debug['fecha_hora'] = date('Y-m-d H:i:s');
                $detalle = json_decode($this->input->post('detalle'));
                $q['status'] = (count($detalle) > 0);
                if ($q['status']) {
                    foreach($detalle as $item):
                        $detalleMovimiento[] = new DetalleMovimiento($item,$item->lote);
                    endforeach;
                    /***************************************
                     * creamos un movimiento
                     ***************************************/
                    $debug['depositos_id']=$this->input->post('depositos_id');
                    $this->crear_movimiento($q,$debug,$detalleMovimiento,$this->tipo_movimiento); // {TIPO:3}->REMISION
                    $this->out->setTipo(Respuesta::SUCCESS);
                    $this->out->setMsg(Respuesta::MSG_NUEVO_OK);
                } else {
                    $this->out->setMsg(Respuesta::DEFAULT_MSG_NUEVO);
                }
                $this->session->set_flashdata($this->out->toArray());
                redirect($this->agent->referrer());
            }
        } else {
            $this->out->setMsg(Respuesta::MSG_NO_DATA);
            $this->session->set_flashdata($this->out->toArray());
            $this->index();
        }
    }

    public function agregarlote()
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->carga_validacion_lote();
        if ($this->input->post()) {
            if ($this->form_validation->run() == FALSE) {
                if (validation_errors()) {
                    $this->data['output'] = array('tipo' => 1, 'msg' => (validation_errors()));
                }
                $this->session->set_flashdata($this->data['output']);
                $this->index();
            } else {
                // PROCESAMOS LOS DATOS DEL FORM
                $debug = array();
                $ex_fields = array('submit');
                foreach ($this->input->post() as $key => $var) {
                    if (!in_array($key, $ex_fields)) {
                        switch ($key) {
                            default                :
                                $debug[$key] = $var;
                                break;
                        }
                    }
                }
                // LOGO-HEADER
                $q = $this->productos_model->agregarLote($debug);
                if ($q['status']) {
                    $this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
                } else {
                    $this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
                }
                $this->session->set_flashdata($this->data['output']);
                redirect($this->agent->referrer());
            }
        } else {
            $this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
            $this->index();
        }
    }

    public function load_form_data($id)
    {
        // OBTENEMOS LOS DATOS DEL ITEM A EDITAR
        $post = array();
        $q = $this->movimientos_model->get_cabecera($id);
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $row) {
                foreach ($row as $key => $value) {
                    switch ($key) {
                        default :
                            $post[$key] = $value;
                            break;
                    }
                }
            }
        }
        $this->data['detalle']      = $this->movimientos_model->get_detalle($id);
        $this->data['cabecera']     = $post;
        $this->data['id']           = $id;
        $this->data['medidas']      = $this->medidas_model->get_medidas(true);
        $this->js['prodMedidas']    = json_encode($this->getMedidasDetalle($this->data['detalle']));
        $this->js['prodLotes']      = json_encode($this->getLotesDetalle($this->data['detalle']));
    }

    function getMedidasDetalle($detalle){
        $result = [];
        foreach($detalle as $item):
            $result[$item->pid] = $item->medidas;
        endforeach;
        return $result;
    }

    function getLotesDetalle($detalle){
        $result = [];
        foreach($detalle as $item):
            $result[$item->pid] = $item->lotes;
        endforeach;
        return $result;
    }

    public function editar($id)
    {
        //INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->data['header'] = "Editar Movimiento";
        $this->carga_validacion();
        if ($this->input->post()) {
            if ($this->form_validation->run() == FALSE) {
                if (validation_errors()) {
                    $this->out->setMsg(cleanMessage(validation_errors()));
                    $this->data['id'] = $id;
                }
                $this->session->set_flashdata($this->out->toArray());
                $this->load_edit_view();
            } else {
                // PROCESAMOS LOS DATOS DEL FORM
                $debug = array();
                $ex_fields = array('detalle', 'datatable-editable_length','depositos_id', 'picker', 'id');
                foreach ($this->input->post() as $key => $var) {
                    if (!in_array($key, $ex_fields)) {
                        switch ($key) {
                            case 'tipos_movimientos_id'     : $this->tipo_movimiento = $var; break;
                            default                         : $debug[$key] = $var; break;
                        }
                    }
                }
                $debug['fecha_hora'] = date('Y-m-d H:i:s');
                $detalle = json_decode($this->input->post('detalle'));
                $q['status'] = (count($detalle) > 0);
                if ($q['status']) {
                    foreach($detalle as $item):
                        $detalleMovimiento[] = new DetalleMovimiento($item,$item->lote);
                    endforeach;
                    /***************************************
                     * creamos un movimiento
                     ***************************************/
                    $debug['depositos_id']=$this->input->post('depositos_id');

                    $this->out->setTipo(Respuesta::SUCCESS);
                    $this->out->setMsg(Respuesta::MSG_EDITAR_OK);
                } else {
                    $this->out->setMsg(Respuesta::DEFAULT_MSG);
                }
                $this->session->set_flashdata($this->out->toArray());
                redirect($this->agent->referrer());
            }
        } else {
            if (isset($id)) {
                $this->load_form_data($id);
            }
            $this->load_edit_view();
        }
    }

    function ver($id){
        if (isset($id)) {
            $this->load_form_data($id);
            $this->load_view();
        }else{
            $this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
            $this->session->set_flashdata($this->data['output']);
            $this->index();
        }
    }

    function load_edit_view()
    {
        $this->js['edit'] = true;
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/stock', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/' . $this->modulo . '/editar');
        $this->load->view('backend/inc/footer');
    }

    function load_view()
    {
        $this->js['edit'] = true;
        $this->data['modals'] = $this->load->view('backend/inc/modals', null, true);
        $this->data['js'] = $this->load->view('backend/js/movimientos', $this->js, true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/' . $this->modulo . '/ver');
        $this->load->view('backend/inc/footer');
    }

    function carga_validacion()
    {
        // VALIDACION
        //$this->form_validation->set_rules('total', 'No se han cargado productos en la compra', 'trim|required');
         $this->form_validation->set_rules('tipos_movimientos_id', 'HOla', 'trim|required');
        // $this->form_validation->set_rules('monedas_id', 'Moneda', 'trim|required');
        // FIN VALIDACION
    }

    function load_item_form_data($id)
    {
        // OBTENEMOS LOS DATOS DEL ITEM A EDITAR
        $q = $this->galerias_model->getObjeto($id);
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $row) {
                $post = array();
                foreach ($row as $key => $value) {
                    switch ($key) {
                        case 'meta':
                            $post[$key] = json_decode($value, true);
                            break;
                        default:
                            $post[$key] = $value;
                            break;
                    }
                }
            }
        }
        $this->data['productos_id'] = $this->galerias_model->getParentGaleria($post['galerias_id'], 'productos');
        $this->data['data'] = $post;
        $this->data['id'] = $id;
    }

    function activar($id)
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->productos_model->set_status($id, 1);
        redirect(base_url() . $this->base_modulo);
    }

    function desactivar($id)
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->productos_model->set_status($id, 0);
        redirect(base_url() . $this->base_modulo);
    }

    function eliminar($id)
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        // ELIMINAMOS LA GALERIA
        if ($this->movimientos_model->delete($id)) {
            redirect(base_url() . $this->base_modulo);
        } else {
            redirect(base_url() . $this->base_modulo);
        }
    }

    function crear_movimiento($obj,$cab,$items,$tipo){
        /***************************************
         * CREAMOS LA CABECERA DEL MOVIMIENTO
         ***************************************/
        $ajuste = 1;
        $cabecera = $cab;
        $cabecera['fecha_hora'] = date('Y-m-d H:i:s');
        $cabecera['tipos_movimientos_id'] = $tipo;

        $movimiento = new CabeceraMovimiento($cabecera);
        $q = $this->movimientos_model->addCabecera($movimiento->toArray());

        if($q['status']):

            /***************************************
             * DETALLE
             ***************************************/
            $orden = 1;
            foreach ($items as $item):
                $mid = ($item->getMedidasId() > 0) ? $item->getMedidasId() : null;
                $estante = $item->getEstantesDetId();
                $this->movimientos_model->addDetalle(
                    $q['id'],
                    $item->getId(),
                    $ajuste * $item->getCantidad(),
                    $ajuste * $item->getCantidadDeclarada(),
                    $orden,
                    $mid,
                    false,
                    $item->getLoteId()
                );
                $this->movimientos_model->addExistenciaDeposito(
                    $cabecera['depositos_id'],
                    $ajuste * $item->getCantidad(),
                    $item->getId(),
                    $mid,
                    $estante,
                    $q['id']
                );
                $this->productos_model->update_cantidad_producto($item->getId());
                $orden++;
            endforeach;

        endif;
    }

    function updateUbicaciones($items,$cabecera){
        /***************************************
         * DETALLE
         ***************************************/
        $ajuste = 1;
        $did = $cabecera['depositos_id'];
        foreach ($items as $item):
            $mid = ($item->mid > 0) ? $item->mid : null;
            $estante = null;
            if (isset($item->eid)) {
                $estante = ($item->eid > 0) ? $item->eid : null;
            }
            $qtty = $ajuste * $item->cantidad_declarada;
            $movimientos_id = $this->movimientos_model->getMovimientoID($cabecera['id'], 'COMPRA');
            /*************************************
             * DEBUG
             *************************************
            echo "estante:          " . $estante.PHP_EOL;
            echo "movimientos_id:   " . $movimientos_id.PHP_EOL;
            echo "depositos_id:     " . $did.PHP_EOL;
            echo "medidas_id:       " . $mid.PHP_EOL;
            var_dump($item);
             */
            if(!$this->movimientos_model->hasUbicacionStock($item->id, $did, $movimientos_id)){
                $this->movimientos_model->updateUbicacionesStock($qtty, $estante, $mid);
            }
            $this->movimientos_model->updateExistenciaUbicacion($item->id, $did, $movimientos_id, $estante);
        endforeach;
    }

    function traslado(){
        $this->admin_model->checkLogin();
        $this->data['cols']     = array('id', 'fecha', 'origen','destino', 'cantidad','motivo', 'acciones');
        $this->js['ajax_url']   = base_url() . $this->base_modulo . '/listar';
        $this->data['modals']   = $this->load->view('backend/inc/modals', null, true);
        $this->data['js']       = $this->load->view('backend/js/traslado', $this->js, true);
        $this->data['sidebar']  = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/' . $this->modulo . '/traslado');
        $this->load->view('backend/inc/footer');
    }

    public function listar_traslados($filter = false)
    {
        $this->admin_model->checkLogin();
        echo $this->traslados_model->get_data();
    }

}
/* End of file movimientos.php */
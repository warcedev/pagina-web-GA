<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Stock extends CI_Controller {

    /**
     * Autor:        Carlos Martínez para KANVAS
     * Archivo:      Stock.php
     * Descripción:  Controlador de stock
     */

    var $data = array();
    var $js = array();
    var $base_modulo = "cms/stock";
    var $modulo = "stock";
    var $tipo_movimiento = 0;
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
        $this->load->model('upload_model');
        $this->load->model('stock_model');
        $this->load->model('depositos_model');
        $this->load->model('usuarios_model');
        $this->load->model('seguimientos_estados_model');
        $this->load->model('movimientos_model');
        $this->load->model('tipos_movimientos_model');
        $this->load->model('medidas_model');

        // VARIABLES
        $this->data['assets']               = $this->admin_model->assets_cms;
        $this->data['media']                = $this->admin_model->assets . 'media/';
        $this->data['permisos']             = unserialize(PERMISOS);
        $this->data['title']                = "Administrador de contenido - " . NOMBRE_CLIENTE;
        $this->data['header']               = "Stock del sistema";
        $this->data['current']              = 'stock';
        $this->data['modulo']               = "stock";
        $this->data['base_modulo']          = $this->base_modulo;
        $this->data['tipos_comprobantes']   = unserialize(TIPOS_COMPROBANTES);
        $this->data['cols']                 = array('id', 'fecha', 'paciente', 'institucion', 'total', 'acciones');
        $this->data['cats']                 = $this->categorias_model->get_categorias_sitio();
        $this->data['monedas']              = $this->monedas_model->get_monedas_sitio();
        $this->data['pacientes']            = $this->usuarios_model->get_usuarios_by_type('pacientes');
        $this->data['proveedores']          = $this->usuarios_model->get_usuarios_by_type('proveedores');
        $this->data['depositos']            = $this->depositos_model->get_depositos();
        $this->data['estados']              = $this->estados_model->get_estados();
        $this->data['misc']                 = $this->load->view('backend/inc/miscelaneos', null, true);
        $this->js['ajax_url']               = base_url() . $this->base_modulo . '/listar';
        $this->js['upload_url']             = base_url() . 'cms/galerias/productos';
        $this->js['edit']                   = false;
        $this->js['view']                   = false;
        $this->js['media']                  = $this->data['media'];
        $this->js['base_modulo']            = $this->base_modulo;
        $this->js['modulo']                 = $this->modulo;
        $this->tipo_movimiento              = $this->tipos_movimientos_model->get_tipo_movimiento('compra');
        checkPermiso($this->data['current']);
    }

    public function compras()
    {
        $this->admin_model->checkLogin();
        $this->data['cols']     = array('id', 'fecha', 'proveedor', 'comprobante', 'total', 'acciones');
        $this->js['ajax_url']   = base_url() . $this->base_modulo . '/listar/compras';
        $this->data['modals']   = $this->load->view('backend/inc/modals', null, true);
        $this->data['js']       = $this->load->view('backend/js/stock', $this->js, true);
        $this->data['sidebar']  = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/' . $this->modulo . '/compras');
        $this->load->view('backend/inc/footer');
    }

    public function listar($filter = false)
    {
        $this->admin_model->checkLogin();
        if(!$filter):
            echo $this->stock_model->get_data();
        else:
            echo $this->stock_model->get_data_filtered($filter);
        endif;
    }

    public function nuevo()
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->carga_validacion();
        if ($this->input->post()) {
            if ($this->form_validation->run() == FALSE) {
                if (validation_errors()) {
                    $this->data['output'] = array('tipo' => 1, 'msg' => (validation_errors()));
                }
                $this->session->set_flashdata($this->data['output']);
                $this->compras();
            } else {
                // PROCESAMOS LOS DATOS DEL FORM
                $debug = array();
                $ex_fields = array('detalle', 'datatable-editable_length','depositos_id', 'picker', 'id');
                foreach ($this->input->post() as $key => $var) {
                    if (!in_array($key, $ex_fields)) {
                        switch ($key) {
                            case 'fecha_comprobante': $debug[$key] = formatoFechaDB($var); break;
                            case 'total'            : $debug[$key] = formatoNumeroDB($var); break;
                            default                 : $debug[$key] = $var; break;
                        }
                    }
                }
                $debug['fecha_hora'] = date('Y-m-d H:i:s');
                $detalle = json_decode($this->input->post('detalle'));

                /*******************************
                 * DEBUG
                 ******************************
                var_dump($detalle);
                foreach ($detalle as $item):
                    $lote = array(
                        'lote' => $item->lote,
                        'vencimiento' => DateTime::createFromFormat('d-m-Y', str_replace("/", "-", $item->vencimiento))->format('Y-m-d'),
                        'cantidad' => $item->cantidad,
                        'productos_id' => $item->id,
                        'medidas_id' => $item->mid
                    );
                    $l = $this->productos_model->agregarLote($lote);
                    var_dump($l);
                endforeach;
                 */

                $q = $this->stock_model->addCabecera($debug);
                if ($q['status']) {

                    /***************************************
                     * Agregarmos el detalle
                     ***************************************/
                    $orden = 1;
                    $detalleMovimiento = array();
                    foreach ($detalle as $item):
                        if (isset($item->lote) && (strlen(trim($item->lote)) > 0)):
                            $lote = array(
                                'lote'          => $item->lote,
                                'vencimiento'   => DateTime::createFromFormat('d-m-Y', str_replace("/", "-", $item->vencimiento))->format('Y-m-d'),
                                'cantidad'      => $item->cantidad,
                                'productos_id'  => $item->id,
                                'medidas_id'    => $item->mid
                            );
                            $l = $this->productos_model->agregarLote($lote);
                            $lid = $l['id'];
                        else:
                            $lid = null;
                        endif;
                        $this->stock_model->addDetalle(
                            $q['id'],
                            $item->id,
                            $item->precio,
                            $item->cantidad,
                            $item->cantidad_declarada,
                            $item->subtotal,
                            $orden,
                            $lid,
                            $item->mid
                        );
                        $detalleMovimiento[] = new DetalleMovimiento($item);
                        $orden++;
                    endforeach;
                    /***************************************
                     * creamos un movimiento
                     ***************************************/
                    $debug['depositos_id'] = $this->input->post('depositos_id');
                    $this->crear_movimiento($q,$debug,$detalleMovimiento,$this->tipo_movimiento); // {TIPO:1}->COMPRA

                    $this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
                } else {
                    $this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
                }
                $this->session->set_flashdata($this->data['output']);
                redirect($this->agent->referrer());
            }
        } else {
            $this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
            $this->compras();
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
        $q = $this->stock_model->get_cabecera($id);
        if ($q->num_rows() > 0) {
            foreach ($q->result() as $row) {
                $post = array();
                foreach ($row as $key => $value) {
                    switch ($key) {
                        default :
                            $post[$key] = $value;
                            break;
                    }
                }
            }
            $post['depositos_id'] = $this->movimientos_model->getDepositoMovimiento($id,1);
            $this->data['detalle'] = $this->stock_model->get_detalle($id,$q);
            $this->data['cabecera'] = $post;
            $this->data['id'] = $id;
        }else{
            $this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('Elemento no encontrado!'));
            $this->session->set_flashdata($this->data['output']);
            redirect($this->agent->referrer());
        }

    }

    public function editar($id)
    {
        //INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->data['header'] = "Editar Compra";
        $this->carga_validacion();
        if ($this->input->post()) {
            if ($this->form_validation->run() == FALSE) {
                if (validation_errors()) {
                    $this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode(validation_errors()));
                    $this->data['id'] = $id;
                }
                $this->session->set_flashdata($this->data['output']);
                $this->load_edit_view();
            } else {
                // PROCESAMOS LOS DATOS DEL FORM
                $debug = array();
                $ex_fields = array('detalle', 'datatable-editable_length','depositos_id', 'picker', 'id');
                foreach ($this->input->post() as $key => $var) {
                    if (!in_array($key, $ex_fields)) {
                        switch ($key) {
                            case 'fecha_comprobante': $debug[$key] = formatoFechaDB($var); break;
                            case 'total'            : $debug[$key] = formatoNumeroDB($var); break;
                            default                 : $debug[$key] = $var; break;
                        }
                    }
                }
                $debug['fecha_hora'] = date('Y-m-d H:i:s');
                $detalle = json_decode($this->input->post('detalle'));
                $q = $this->stock_model->updateCabecera($id, $debug);
                if ($q['status']) :
                    $debug['id'] = $id;
                    $debug['depositos_id'] = $this->input->post('depositos_id');
                    $this->updateUbicaciones($detalle,$debug);
                    $this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
                else:
                    $this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
                endif;
                $this->session->set_flashdata($this->data['output']);
                redirect($this->agent->referrer());
            }
        } else {
            if (isset($id)) {
                $this->load_form_data($id);
            }
            $this->load_edit_view();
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

    function carga_validacion()
    {
        // VALIDACION
        $this->form_validation->set_rules('total', 'Total', 'trim|required');
        // $this->form_validation->set_rules('nombre', 'Nombre', 'trim|required');
        // $this->form_validation->set_rules('monedas_id', 'Moneda', 'trim|required');
        // FIN VALIDACION
    }

    function carga_validacion_item()
    {
        // VALIDACION
        $this->form_validation->set_rules('galerias_id', 'ID Galería', 'trim|required');
        // FIN VALIDACION
    }

    function carga_validacion_lote()
    {
        // VALIDACION
        $this->form_validation->set_rules('lote', 'Lote', 'trim|required');


        // FIN VALIDACION
    }

    function activar($id)
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->stock_model->set_status($id, 1);
        redirect($this->agent->referrer());
    }

    function desactivar($id)
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->stock_model->set_status($id, 0);
        redirect($this->agent->referrer());
    }

    function eliminar($id)
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        // ELIMINAMOS LA COMPRA
        if ($this->stock_model->cancel($id)) {
            redirect(base_url() . $this->base_modulo);
        } else {
            redirect(base_url() . $this->base_modulo);
        }
    }

    function cancelar($id)
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        $dataCabecera   = $this->stock_model->get_cabecera($id);
        $dataDetalle    = $this->stock_model->get_detalle($id);
        foreach($dataCabecera->result() as $row){
            foreach($row as $key => $value) {
                $cabecera[$key] = $value;
            }
        }
        $cabecera['depositos_id'] = $this->movimientos_model->getDepositoMovimiento($id,1);
        foreach($dataDetalle as $row){
            $item=array();
            foreach($row as $key => $value){
                switch($key){
                    case 'pid': $item['id']=$value; break;
                    case 'cantidad_medida': $item['cantidad']=$value; break;
                    default: $item[$key]=$value; break;
                }
            }
            $detalle[]=$item;
        }
        $detalle = array2Object($detalle);
        $this->tipo_movimiento = $this->tipos_movimientos_model->get_tipo_movimiento('baja');
        $this->crear_movimiento($cabecera,$cabecera,$detalle,$this->tipo_movimiento); // {TIPO:2}->BAJA_ANULACION_COMPRA
        $this->data['output'] = array('tipo' => 2, 'msg' => ('Operación cancelada'));
        $this->session->set_flashdata($this->data['output']);
        $this->stock_model->set_status($id, 0);
        redirect($this->agent->referrer());

    }

    function crear_movimiento($obj,$cab,$items,$tipo){

        /***************************************
         * CREAMOS LA CABECERA DEL MOVIMIENTO
         ***************************************/
        $ajuste = 1;
        $cabecera = $cab;
        $cabecera['fecha_hora'] = date('Y-m-d H:i:s');
        $cabecera['tipos_movimientos_id'] = $tipo;
        $cabecera['compras_cab_id'] = $obj['id'];

        $movimiento = new CabeceraMovimiento($cabecera);
        switch ($tipo) {
            case 3:
                $ajuste = -1;
                break;
        }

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

    function testAgregarLote($lote){

    }

}
/* End of file stock.php */

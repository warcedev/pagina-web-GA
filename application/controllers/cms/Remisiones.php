
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Remisiones extends CI_Controller {

    /**
     * Autor:        Carlos Martínez para KANVAS
     * Archivo:      Remisiones.php
     * Descripción:  Controlador de remisiones
     */

    var $data               = array();
    var $js                 = array();
    var $base_modulo        = "cms/remisiones";
    var $modulo             = "remisiones";
    var $tipo_movimiento    = 0;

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
        $this->load->model('remisiones_model');
        $this->load->model('depositos_model');
        $this->load->model('usuarios_model');
        $this->load->model('seguimientos_estados_model');
        $this->load->model('movimientos_model');
        $this->load->model('tipos_movimientos_model');

        // VARIABLES
        $this->data['assets']               = $this->admin_model->assets_cms;
        $this->data['media']                = $this->admin_model->assets . 'media/';
        $this->data['permisos']             = unserialize(PERMISOS);
        $this->data['title']                = "Administrador de contenido - " . NOMBRE_CLIENTE;
        $this->data['header']               = "Stock del sistema";
        $this->data['current']              = 'stock';
        $this->data['modulo']               = "remisiones";
        $this->data['base_modulo']          = $this->base_modulo;
        $this->data['tipos_comprobantes']   = unserialize(TIPOS_COMPROBANTES);
        $this->data['tipos_remision']       = unserialize(TIPOS_REMISION);
        $this->data['cols']                 = array('id', 'fecha', 'paciente', 'institucion', 'total', 'acciones');
        $this->data['cats']                 = $this->categorias_model->get_categorias_sitio();
        $this->data['monedas']              = $this->monedas_model->get_monedas_sitio();
        $this->data['clientes']             = $this->usuarios_model->get_usuarios_by_type('clientes');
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
        $this->tipo_movimiento              = $this->tipos_movimientos_model->get_tipo_movimiento('remisión');
        checkPermiso($this->data['current']);
    }

    public function index()
    {
        $this->admin_model->checkLogin();
        $this->data['cols']     = array('id', 'fecha', 'comprobante', 'tipo', 'cliente', 'acciones');
        $this->js['ajax_url']   = base_url() . $this->base_modulo . '/listar';
        $this->data['modals']   = $this->load->view('backend/inc/modals', null, true);
        $this->data['js']       = $this->load->view('backend/js/remisiones', $this->js, true);
        $this->data['sidebar']  = $this->load->view('backend/inc/sidebar', $this->data, true);
        $this->load->view('backend/inc/header', $this->data);
        $this->load->view('backend/' . $this->modulo . '/index');
        $this->load->view('backend/inc/footer');
    }

    public function listar($filter = false)
    {
        $this->admin_model->checkLogin();
        if(!$filter):
            echo $this->remisiones_model->get_data();
        else:
            echo $this->remisiones_model->get_data_filtered($filter);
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
                $this->index();
            } else {
                // PROCESAMOS LOS DATOS DEL FORM
                $debug = array();
                $ex_fields = array('detalle', 'datatable-editable_length', 'picker', 'id');
                foreach ($this->input->post() as $key => $var) {
                    if (!in_array($key, $ex_fields)) {
                        switch ($key) {
                            case 'fecha_comprobante': $debug[$key] = formatoFechaDB($var); break;
                            case 'total'            : $debug[$key] = formatoNumeroDB($var); break;
                            default                 : $debug[$key] = $var; break;
                        }
                    }
                }
                $debug['fecha_hora']        = date('Y-m-d H:i:s');
                $debug['uid']               = $this->session->userdata('uid');
                $debug['nro_comprobante']   = $this->remisiones_model->get_next_nro_comprobante($debug);
                $detalle                    = json_decode($this->input->post('detalle'));
                /*********************************
                 * DEBUG
                 ********************************
                var_dump($debug);
                var_dump($detalle);
                 */
                $q = $this->remisiones_model->addCabecera($debug);
                if ($q['status']) {

                    /***************************************
                     * Agregarmos el detalle
                     ***************************************/
                    $orden = 1;
                    foreach ($detalle as $item):
                        $this->remisiones_model->addDetalle(
                            $q['id'],
                            $item->id,
                            $item->cantidad,
                            $orden,
                            $item->lote,
                            $item->mid,
                            $item->eid_origen,
                            $item->eid_destino
                        );
                        $orden++;
                    endforeach;

                    /***************************************
                     * creamos un movimiento
                     ***************************************/
                    $this->crear_movimiento($q,$debug,$detalle,$this->tipo_movimiento); // {TIPO:5}->REMISION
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
//                var_dump($debug);
//                var_dump($detalle);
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
        $this->form_validation->set_rules('clientes_id', 'Cliente', 'trim|required');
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
        $dataCabecera = $this->remisiones_model->get_cabecera($id);
        $dataDetalle = $this->remisiones_model->get_detalle($id);
        foreach ($dataCabecera->result() as $row) {
            foreach ($row as $key => $value) {
                $cabecera[$key] = $value;
            }
        }
        $cabecera['depositos_id'] = $cabecera['destino_depositos_id'];
        $cabecera['cancela_movimientos_id'] = $this->movimientos_model->getMovimientoID($id,'REMISION');
        foreach ($dataDetalle as $row) {
            $item = array();
            foreach ($row as $key => $value) {
                switch ($key) {
                    case 'pid':
                        $item['id'] = $value;
                        break;
                    case 'cantidad':
                        $item['cantidad_declarada'] = $item[$key] = $value;
                        break;
                    default:
                        $item[$key] = $value;
                        break;
                }
            }
            $detalle[] = $item;
        }
        $detalle = array2Object($detalle);
        $this->tipo_movimiento = $this->tipos_movimientos_model->get_tipo_movimiento('baja');
        $this->crear_movimiento($cabecera, $cabecera, $detalle, $this->tipo_movimiento); // {TIPO:3}->BAJA_ANULACION_REMISION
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
        $baja = false;
        $cabecera = $cab;
        $cabecera['fecha_hora']             = date('Y-m-d H:i:s');
        $cabecera['tipos_movimientos_id']   = $tipo;
        $cabecera['remisiones_cab_id']      = $obj['id'];
        $tipoRemision                       = $cabecera['tipo_remision'];

        $movimiento = new CabeceraMovimiento($cabecera,$tipo);
        switch ($tipo) {
            case 3:
                $movimiento->setDepositosId($cabecera['destino_depositos_id']);
                $ajuste = -1;
                $baja = true;
                break;
            case 5:
                $movimiento->setDepositosId($cabecera['origen_depositos_id']);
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

                $mid = ($item->mid > 0) ? $item->mid : null;
                $this->movimientos_model->addDetalle(
                    $q['id'],
                    $item->id,
                    $ajuste * $item->cantidad,
                    $ajuste * $item->cantidad_declarada,
                    $orden,
                    $mid
                );

                $estante_origen = null;
                if (isset($item->eid_origen)) {
                    $estante_origen = ($item->eid_origen > 0) ? $item->eid_origen : null;
                    if($baja):
                        $estante_origen = ($item->eid_destino > 0) ? $item->eid_destino : null;
                    endif;
                }
                $estante_destino = null;
                if (isset($item->eid_destino)) {
                    $estante_destino = ($item->eid_destino > 0) ? $item->eid_destino : null;
                    if($baja):
                        $estante_destino = ($item->eid_origen > 0) ? $item->eid_origen : null;
                    endif;
                }

                if($tipoRemision == 'INTERNA'):

                    /***********************************************
                     * BAJA ORIGEN
                     ***********************************************/
                    $this->movimientos_model->addExistenciaDeposito(
                        $movimiento->getDepositosId(),
                        $ajuste * $item->cantidad,
                        $item->id,
                        $mid,
                        $estante_origen,
                        $q['id']
                    );

                    /***********************************************
                     * ALTA DESTINO
                     ***********************************************/
                    $movimiento->setDepositosId($cabecera['destino_depositos_id']);
                    if($baja):
                        $movimiento->setDepositosId($cabecera['origen_depositos_id']);
                    endif;
                    $this->movimientos_model->addExistenciaDeposito(
                        $movimiento->getDepositosId(),
                        ($ajuste * $item->cantidad) * -1,
                        $item->id,
                        $mid,
                        $estante_destino,
                        $q['id']
                    );
                    $this->productos_model->update_cantidad_producto($item->id);

                elseif($tipoRemision == 'VENTA'):

                    /***********************************************
                     * BAJA ORIGEN
                     ***********************************************/
                    $this->movimientos_model->addExistenciaDeposito(
                        $movimiento->getDepositosId(),
                        $ajuste * $item->cantidad,
                        $item->id,
                        $mid,
                        $estante_origen,
                        $q['id']
                    );
                    $this->productos_model->update_cantidad_producto($item->id);

                endif;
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

}
/* End of file stock.php */

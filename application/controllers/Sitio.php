<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @property  $load
 * @property  $input
 * @property  $session
 * @property  $agent
 * @property  Articulos_model $articulos_model
 * @property  Atributos_model $atributos_model
 * @property  Email_model $email_model
 * @property  Tags_model $tags_model
 * @property  Usuarios_model $usuarios_model
 */

class Sitio extends CI_Controller {

	/**
	 * Author		: Karlos Martinez para KANVAS
	 * Cliente		: Gomez Abente
	 * Description	: Controlador principal del sitio
	 */
	
	var $data = array();
	
	public function __construct()
	{
		parent::__construct();

		// MODELOS
		$this->load->model('articulos_model');
		$this->load->model('sliders_model');
		$this->load->model('banners_model');
		$this->load->model('categorias_model');
		$this->load->model('productos_model');
		$this->load->model('usuarios_model');
		$this->load->model('email_model');
		$this->load->model('carrito_model');
		$this->load->model('tags_model');

		// VARIABLES
		$this->data['tpl']	        = base_url('tpl/');
		$this->data['template']	    = base_url('template/');
		$this->data['assets'] 		= base_url('assets/');
		$this->data['media'] 		= base_url('assets/media/');
		$this->data['mainSlider']	= array();
		$this->data['busqueda']		= false;
		$this->data['catSelected']	= false;
		$this->data['modals']		= $this->load->view('sitio/inc/modals',$this->data,true);
		$this->data['activos']		= unserialize(ACTIVOS);

		// BANNERS
		$this->data['bSuperior']	= array();
		$this->data['bLateral']		= array();
		$this->data['bInferior']	= array();
		$this->data['current']		= 'home';

        // TEMPLATES
		$this->data['header']       = $this->load->view('sitio/inc/header',$this->data,true);
        $this->data['modals']       = $this->load->view('sitio/inc/modals',$this->data,true);
        $this->data['contacto']     = $this->load->view('sitio/inc/contacto',$this->data,true);
        $this->data['footer']       = $this->load->view('sitio/inc/footer',$this->data,true);

		// OG META TAGS
		$this->data['og'] = array(
			'title'	=> "<meta property=\"og:title\" content=\"Gómez Abente Constructora - Paraguay\" />",
			'image'	=> "<meta property=\"og:image\" content=\"".base_url("assets/media/share/fb-logo.png")."\" />",
			'site'	=> "<meta property=\"og:site_name\" content=\"Gómez Abente Constructora - Paraguay\" />",
			'desc'	=> "<meta property=\"og:description\" content=\"Asuncion, Paraguay, Gómez Abente Constructora\" />"
		);
	}

	/*****************************************************************
	 * PLACEHOLDER
	 *****************************************************************/

	public function placeholder()
	{
		$this->load->view('sitio/place-holder');
	}

	public function index()
	{
        $this->data['tags']         = $this->filterTags();
        $this->data['galerias']     = $this->articulos_model->get_articulos_by_tag('obras',false,6,false,'desc');
        $this->data['atributos']    = array(
            'Años en el mercado'        => $this->atributos_model->get_opcion_by_name('anhos_mercado'),
            'Años de experiencia'       => $this->atributos_model->get_opcion_by_name('anhos_experiencia'),
            'Obras realizadas'          => $this->atributos_model->get_opcion_by_name('obras_realizadas'),
            'm<sup>2</sup> Construidos' => $this->atributos_model->get_opcion_by_name('m2_construidos')
        );
        $this->data['js']           = $this->load->view('sitio/js/js-general',$this->data,true);
	    $this->data['menu']         = $this->load->view('sitio/inc/menu',$this->data,true);
        $this->data['footer']       = $this->load->view('sitio/inc/footer',$this->data,true);
		$this->load->view('sitio/portada',$this->data);
	}

    public function clientes()
    {
        $this->data['clientes'] = $this->usuarios_model->get_usuarios_tipo('clientes');
        $this->data['menu'] = $this->load->view('sitio/inc/menu-interna',$this->data,true);
        $this->load->view('sitio/clientes',$this->data);
    }

    function testGalerias (){
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
	    //echo json_encode($this->articulos_model->get_articulos_by_tag('obras'));
	    echo json_encode($this->groupArticles($this->filterTags()));
	    //echo json_encode($this->filterTags());
    }

    public function grupoHumano()
    {
        $this->data['menu'] = $this->load->view('sitio/inc/menu',$this->data,true);
        $this->load->view('sitio/grupoHumano',$this->data);
    }

    public function empresa()
    {
        $this->data['menu'] = $this->load->view('sitio/inc/menu',$this->data,true);
        $this->load->view('sitio/empresa',$this->data);
    }

    public function calidad()
    {
        $this->data['menu'] = $this->load->view('sitio/inc/menu',$this->data,true);
        $this->load->view('sitio/calidad',$this->data);
    }

    public function oficinas()
    {
        $this->data['menu'] = $this->load->view('sitio/inc/menu',$this->data,true);
        $this->load->view('sitio/oficinas',$this->data);
    }

    public function obras()
    {
        $this->data['tags']       = $this->filterTags();
        $this->data['galerias']   = $this->groupArticles($this->data['tags']);
        $this->data['header']     = $this->load->view('sitio/inc/header',$this->data,true);
        $this->data['menu']       = $this->load->view('sitio/inc/menu-interna',$this->data,true);
        $this->data['js']         = $this->load->view('sitio/js/js-galerias',$this->data,true);
        $this->load->view('sitio/obras',$this->data);
    }

    public function obra($oid)
    {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);
        $this->data['tags']       = $this->filterTags();
        $this->data['obra']       = $this->articulos_model->get_articulo_by_id($oid);
        $this->data['header']     = $this->load->view('sitio/inc/header',$this->data,true);
        $this->data['menu']       = $this->load->view('sitio/inc/menu-interna',$this->data,true);
        $this->data['js']         = $this->load->view('sitio/js/js-galerias',$this->data,true);
        $this->data['footer']       = $this->load->view('sitio/inc/footer',$this->data,true);
        $this->load->view('sitio/detalle-obra',$this->data);
    }

    function groupArticles($tags,$limit = 0,$order = false){
        $galeria = $this->articulos_model->get_articulos_by_tag('obras',false,$limit,false,$order);
        $r = [];
        foreach($tags as $tag):
            foreach($galeria as $item):
                if(in_array($tag->slug,$item->tags)):
                    $r[$tag->slug][] = $item;
                endif;
            endforeach;
        endforeach;
        return $r;
    }

    function filterTags(){
	    $excluded = array('obras','institucional','novedad','eventos','quienes-somos');
	    $filtered = [];
        $tags = $this->tags_model->get_tags();
        foreach($tags as $tag):
            if(!in_array($tag->slug,$excluded)):
                $filtered[] = $tag;
            endif;
        endforeach;
        return $filtered;
    }

    public function obrasTipo($tipo){
	    $this->data['tipo']         = ucfirst($tipo);
        $this->data['cssGaleria']   = $this->data['tpl']."css/masonry.css";
        $this->data['obras']        = $this->articulos_model->get_articulos_tipo($tipo);
        $this->data['header']       = $this->load->view('sitio/inc/header',$this->data,true);
        $this->data['js']           = $this->load->view('sitio/js/js-galerias',$this->data,true);
        $this->data['menu']         = $this->load->view('sitio/inc/menu',$this->data,true);
        $this->load->view('sitio/obrasTipo',$this->data);
    }

	public function sendContacto()
	{
		if($this->input->post()){
            //$to = 'contacto@gomezabente.com.py';
			$to         = 'carlos.martinez.web@gmail.com';
            $name       = CONTACTO_NOTI_NAME;
            $from       = CONTACTO_NOTI_FROM;
            $subject    = CONTACTO_NOTI_SUBJECT;
            $title      = CONTACTO_NOTI_TITLE;
            $msg        = sprintf('
                      <h2>Datos del mensaje</h2>
                      <p>
                          <b>Nombre: </b>%s<br />
                          <b>Teléfono: </b>%s<br />
                          <b>Email: </b>%s<br />
                          <b>Mensaje: </b>%s<br />
                      </p>',
                $this->input->post('nombre'),
                $this->input->post('telefono'),
                $this->input->post('email'),
                $this->input->post('texto')
            );
            $tplData = array(
                'title' => $title,
                'body'  => utf8_encode($msg)
            );
            $body = $this->load->view('mail/tpl', $tplData, true);
            $notificado = $this->email_model->send_mail($to, $name, $from, $subject, $body);
            // ---> FIN-MENSAJE
            if ($notificado['status']) {
                $this->data['output'] = array('tipo' => 2, 'msg' => CONTACTO_NOTI_OK);
            } else {
                $this->data['output'] = array('tipo' => 1, 'msg' => (CONTACTO_NOTI_ERROR . $notificado['e']));
            }
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode(GENERIC_NO_POST));
		}
        $this->session->set_flashdata($this->data['output']);
        redirect($this->agent->referrer().'#contacto');
	}

}

/* End of file sitio.php */
/* Location: ./application/controllers/sitio.php */
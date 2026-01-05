<?php

/**
 * Objeto Wrapper de las notificaciones del sistema
 */
class Notificacion
{
    private $titulo;
    private $mensaje;
    private $ts_alta;
    private $ts_notificado;
    private $notificado = 'N';
    private $tipo;
    private $uid;
    private $url;

    /**
     * Notificacion constructor.
     * @param $titulo
     * @param $mensaje
     * @param $ts_alta
     * @param $tipo
     * @param $uid
     * @param $url
     */

    public function __construct($titulo='', $mensaje='', $ts_alta='', $tipo = '', $uid = NULL, $url = NULL)
    {
        $this->titulo = $titulo;
        $this->mensaje = $mensaje;
        $this->ts_alta = $ts_alta;
        $this->tipo = $tipo;
        $this->uid = $uid;
        $this->url = $url;
    }

    /**
     * @return mixed
     */
    public function getTitulo()
    { return $this->titulo; }

    /**
     * @param mixed $titulo
     */
    public function setTitulo($titulo)
    { $this->titulo = $titulo; }

    /**
     * @return mixed
     */
    public function getMensaje()
    { return $this->mensaje; }

    /**
     * @param mixed $mensaje
     */
    public function setMensaje($mensaje)
    { $this->mensaje = $mensaje; }

    /**
     * @return mixed
     */
    public function getTsAlta()
    { return $this->ts_alta; }

    /**
     * @param mixed $tsAlta
     */
    public function setTsAlta($tsAlta)
    { $this->ts_alta = $tsAlta; }

    /**
     * @return null
     */
    public function getTsNotificado()
    { return $this->ts_notificado; }

    /**
     * @param null $tsNotificado
     */
    public function setTsNotificado($tsNotificado)
    { $this->ts_notificado = $tsNotificado; }

    /**
     * @return string
     */
    public function getNotificado()
    { return $this->notificado; }

    /**
     * @param string $notificado
     */
    public function setNotificado($notificado)
    { $this->notificado = $notificado; }

    /**
     * @return null
     */
    public function getTipo()
    { return $this->tipo; }

    /**
     * @param null $tipo
     */
    public function setTipo($tipo)
    { $this->tipo = $tipo; }

    /**
     * @return null
     */
    public function getUid()
    { return $this->uid; }

    /**
     * @param null $uid
     */
    public function setUid($uid)
    { $this->uid = $uid; }

    /**
     * @return null
     */
    public function getUrl()
    { return $this->url; }

    /**
     * @param null $url
     */
    public function setUrl($url)
    { $this->url = $url; }

    public function toArray(){
        $output = get_object_vars($this);
        return $output;
    }

}
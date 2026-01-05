<?php

class Respuesta
{
    const DEFAULT_MSG = 'Ocurrió un error al actualizar los datos!';
    const DEFAULT_MSG_NUEVO = 'Ocurrió un error al registrar los datos!';
    const DEFAULT_MSG_ELIMINAR = 'Ocurrió un error al eliminar los datos!';
    const MSG_NUEVO_OK = 'Datos correctamente registrados';
    const MSG_EDITAR_OK = 'Datos correctamente actualizados';
    const MSG_ELIMINAR_OK = 'Datos correctamente eliminados';
    const MSG_NO_DATA = 'No se enviaron datos!';
    const MSG_FORBIDDEN = 'No tiene permisos para realizar ésta acción!';
    const SUCCESS = 2;
    const ERROR = 1;
    const WARNING = 3;
    var $msg;
    var $tipo;
    var $ref;
    var $status;
    var $data;

    function __construct($tipo = false, $msg = false,$status=false,$data=array())
    {
        $this->setTipo(($tipo) ? $tipo : Respuesta::ERROR);
        $this->setMsg(utf8_encode(($msg) ? $msg : Respuesta::DEFAULT_MSG));
        $this->setRef('');
        $this->setStatus($status);
        $this->setData($data);
    }

    /**
     * @return mixed
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * @param mixed $status
     */
    public function setStatus($status)
    {
        $this->status = $status;
    }

    /**
     * @return mixed
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * @param mixed $data
     */
    public function setData($data)
    {
        $this->data = $data;
    }

    /**
     * @return mixed
     */
    public function getRef()
    {
        return $this->ref;
    }

    /**
     * @param mixed $ref
     */
    public function setRef($ref)
    {
        $this->ref = $ref;
    }

    /**
     * @return mixed
     */
    public function getMsg()
    {
        return $this->msg;
    }

    /**
     * @param mixed $msg
     */
    public function setMsg($msg)
    {
        $this->msg = $msg;
    }

    /**
     * @return mixed
     */
    public function getTipo()
    {
        return $this->tipo;
    }

    /**
     * @param mixed $tipo
     */
    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function toArray()
    {
        $output = get_object_vars($this);
        return $output;
    }


}
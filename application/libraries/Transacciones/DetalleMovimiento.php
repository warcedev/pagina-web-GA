<?php

class DetalleMovimiento
{

    private $id;
    private $orden;
    private $cantidad;
    private $cantidad_declarada;
    private $medidas_id;
    private $lote_id;
    private $estantes_det_id;
    private $observaciones;
    private $pid;
    private $movimientos_id;

    /**
     * DetalleMovimiento constructor.
     * @param array $movimiento
     * @param null $lote
     */

    public function __construct($movimiento = [],$lote = null)
    {
        $this->id = isset($movimiento->id)?$movimiento->id:null;
        $this->orden = isset($movimiento->orden)?$movimiento->orden:null;
        $this->cantidad = isset($movimiento->cantidad)?$movimiento->cantidad:0;
        $this->cantidad_declarada = isset($movimiento->cantidad_declarada)?$movimiento->cantidad_declarada:0;
        $this->medidas_id = isset($movimiento->mid)?$movimiento->mid:0;
        $this->lote_id = (!is_null($lote))?$lote:0;
        $this->estantes_det_id = isset($movimiento->eid)?$movimiento->eid:null;
        $this->pid = isset($movimiento->pid)?$movimiento->pid:null;
        $this->observaciones = isset($movimiento->observaciones)?$movimiento->observaciones:null;
        $this->movimientos_id = isset($movimiento->movimientos_id)?$movimiento->movimientos_id:null;
    }

    /**
     * @return null
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * @param null $id
     */
    public function setId($id)
    {
        $this->id = $id;
    }

    /**
     * @return int|null
     */
    public function getLoteId()
    {
        return $this->lote_id;
    }

    /**
     * @param int|null $lote_id
     */
    public function setLoteId($lote_id)
    {
        $this->lote_id = $lote_id;
    }

    /**
     * @return null
     */
    public function getObservaciones()
    {
        return $this->observaciones;
    }

    /**
     * @param null $observaciones
     */
    public function setObservaciones($observaciones)
    {
        $this->observaciones = $observaciones;
    }

    /**
     * @return null
     */
    public function getPid()
    {
        return $this->pid;
    }

    /**
     * @param null $pid
     */
    public function setPid($pid)
    {
        $this->pid = $pid;
    }

    /**
     * @return null
     */
    public function getMovimientosId()
    {
        return $this->movimientos_id;
    }

    /**
     * @param null $movimientos_id
     */
    public function setMovimientosId($movimientos_id)
    {
        $this->movimientos_id = $movimientos_id;
    }

    /**
     * @return null
     */
    public function getOrden()
    {
        return $this->orden;
    }

    /**
     * @param null $id
     */
    public function setOrden($orden)
    {
        $this->orden = $orden;
    }

    /**
     * @return null
     */
    public function getCantidad()
    {
        return $this->cantidad;
    }

    /**
     * @param null $cantidad
     */
    public function setCantidad($cantidad)
    {
        $this->cantidad = $cantidad;
    }

    /**
     * @return null
     */
    public function getCantidadDeclarada()
    {
        return $this->cantidad_declarada;
    }

    /**
     * @param null $cantidad_declarada
     */
    public function setCantidadDeclarada($cantidad_declarada)
    {
        $this->cantidad_declarada = $cantidad_declarada;
    }

    /**
     * @return null
     */
    public function getMedidasId()
    {
        return $this->medidas_id;
    }

    /**
     * @param null $medidas_id
     */
    public function setMedidasId($medidas_id)
    {
        $this->medidas_id = $medidas_id;
    }

    /**
     * @return null
     */
    public function getEstantesDetId()
    {
        return $this->estantes_det_id;
    }

    /**
     * @param null $estantes_det_id
     */
    public function setEstantesDetId($estantes_det_id)
    {
        $this->estantes_det_id = $estantes_det_id;
    }

    public function toArray(){
        $output = get_object_vars($this);
        return $output;
    }

    public function toArrayDB(){
        $arr_exc = array('medidas_id','id');
        $output = array();
        foreach (get_object_vars($this) as $key => $value):
            if (!in_array($key, $arr_exc)):
                $output[$key] = $value;
            endif;
        endforeach;
    }

    public function toObject(){
        return array2Object($this->toArray());
    }


}
<?php

class CabeceraMovimiento
{

    private $fecha_hora;
    private $proveedor_id;
    private $clientes_id;
    private $tipo_comprobante;
    private $serie_comprobante;
    private $nro_comprobante;
    private $tipos_movimientos_id;
    private $depositos_id;
    private $pedidos_cab_id;
    private $compras_cab_id;
    private $ventas_cab_id;
    private $remisiones_cab_id;
    private $cancela_movimientos_id;

    /**
     * CabeceraMovimiento constructor.
     * @param array $movimiento
     * @param null $tipo
     */

    public function __construct($movimiento = [],$tipo = null)
    {
        $this->fecha_hora = (isset($movimiento['fecha_hora']))?$movimiento['fecha_hora']:date('Y-m-d H:i:s');
        $this->proveedor_id = (isset($movimiento['proveedor_id']))?$movimiento['proveedor_id']:null;
        $this->clientes_id = (isset($movimiento['clientes_id']))?$movimiento['clientes_id']:null;
        $this->tipo_comprobante = (isset($movimiento['tipo_comprobante']))?$movimiento['tipo_comprobante']:null;
        $this->serie_comprobante = (isset($movimiento['serie_comprobante']))?$movimiento['serie_comprobante']:null;
        $this->nro_comprobante = (isset($movimiento['nro_comprobante']))?$movimiento['nro_comprobante']:null;
        $this->tipos_movimientos_id = (isset($movimiento['tipos_movimientos_id']))?$movimiento['tipos_movimientos_id']:null;
        $this->depositos_id = (isset($movimiento['depositos_id']))?$movimiento['depositos_id']:null;
        $this->pedidos_cab_id = (isset($movimiento['pedidos_cab_id']))?$movimiento['pedidos_cab_id']:null;
        $this->compras_cab_id = (isset($movimiento['compras_cab_id']))?$movimiento['compras_cab_id']:null;
        $this->ventas_cab_id = (isset($movimiento['ventas_cab_id']))?$movimiento['ventas_cab_id']:null;
        $this->remisiones_cab_id = (isset($movimiento['remisiones_cab_id']))?$movimiento['remisiones_cab_id']:null;
        $this->cancela_movimientos_id = (isset($movimiento['cancela_movimientos_id']))?$movimiento['cancela_movimientos_id']:null;
    }

    /**
     * @return mixed
     */
    public function getFechaHora()
    {
        return $this->fecha_hora;
    }

    /**
     * @param mixed $fecha_hora
     */
    public function setFechaHora($fecha_hora)
    {
        $this->fecha_hora = $fecha_hora;
    }

    /**
     * @return mixed
     */
    public function getProveedorId()
    {
        return $this->proveedor_id;
    }

    /**
     * @param mixed $proveedor_id
     */
    public function setProveedorId($proveedor_id)
    {
        $this->proveedor_id = $proveedor_id;
    }

    /**
     * @return mixed
     */
    public function getClientesId()
    {
        return $this->clientes_id;
    }

    /**
     * @param mixed $clientes_id
     */
    public function setClientesId($clientes_id)
    {
        $this->clientes_id = $clientes_id;
    }

    /**
     * @return mixed
     */
    public function getTipoComprobante()
    {
        return $this->tipo_comprobante;
    }

    /**
     * @param mixed $tipo_comprobante
     */
    public function setTipoComprobante($tipo_comprobante)
    {
        $this->tipo_comprobante = $tipo_comprobante;
    }

    /**
     * @return mixed
     */
    public function getSerieComprobante()
    {
        return $this->serie_comprobante;
    }

    /**
     * @param mixed $serie_comprobante
     */
    public function setSerieComprobante($serie_comprobante)
    {
        $this->serie_comprobante = $serie_comprobante;
    }

    /**
     * @return mixed
     */
    public function getNroComprobante()
    {
        return $this->nro_comprobante;
    }

    /**
     * @param mixed $nro_comprobante
     */
    public function setNroComprobante($nro_comprobante)
    {
        $this->nro_comprobante = $nro_comprobante;
    }

    /**
     * @return mixed
     */
    public function getTiposMovimientosId()
    {
        return $this->tipos_movimientos_id;
    }

    /**
     * @param mixed $tipos_movimientos_id
     */
    public function setTiposMovimientosId($tipos_movimientos_id)
    {
        $this->tipos_movimientos_id = $tipos_movimientos_id;
    }

    /**
     * @return mixed
     */
    public function getDepositosId()
    {
        return $this->depositos_id;
    }

    /**
     * @param mixed $depositos_id
     */
    public function setDepositosId($depositos_id)
    {
        $this->depositos_id = $depositos_id;
    }

    /**
     * @return mixed
     */
    public function getPedidosCabId()
    {
        return $this->pedidos_cab_id;
    }

    /**
     * @param mixed $pedidos_cab_id
     */
    public function setPedidosCabId($pedidos_cab_id)
    {
        $this->pedidos_cab_id = $pedidos_cab_id;
    }

    /**
     * @return mixed
     */
    public function getComprasCabId()
    {
        return $this->compras_cab_id;
    }

    /**
     * @param mixed $compras_cab_id
     */
    public function setComprasCabId($compras_cab_id)
    {
        $this->compras_cab_id = $compras_cab_id;
    }

    /**
     * @return mixed
     */
    public function getVentasCabId()
    {
        return $this->ventas_cab_id;
    }

    /**
     * @param mixed $ventas_cab_id
     */
    public function setVentasCabId($ventas_cab_id)
    {
        $this->ventas_cab_id = $ventas_cab_id;
    }

    /**
     * @return mixed
     */
    public function getRemisionesCabId()
    {
        return $this->remisiones_cab_id;
    }

    /**
     * @param mixed $remisiones_cab_id
     */
    public function setRemisionesCabId($remisiones_cab_id)
    {
        $this->remisiones_cab_id = $remisiones_cab_id;
    }

    /**
     * @return mixed|null
     */
    public function getCancelaMovimientosId()
    {
        return $this->cancela_movimientos_id;
    }

    /**
     * @param mixed|null $cancela_movimientos_id
     */
    public function setCancelaMovimientosId($cancela_movimientos_id)
    {
        $this->cancela_movimientos_id = $cancela_movimientos_id;
    }

    public function toArray(){
        $output = get_object_vars($this);
        return $output;
    }

    public function toObject(){
        return array2Object($this->toArray());
    }

}
<?php

namespace FacturaScripts\Plugins\IeProyectos\Extension\Controller;

use Closure;

/**
 * Ficha de proyecto: quita las pestañas del plugin Proyectos que no se usan.
 * Se quedan la ficha, facturas de proveedor, documentos de venta, archivos y usuarios.
 */
class EditProyecto
{
    /** Pestañas de Proyectos que se quitan. No incluir 'docfiles': Proyectos la activa al crear un proyecto. */
    const HIDDEN_VIEWS = [
        'ListTareaProyecto',
        'ListNotaProyecto',
        'ListStockProyecto',
        'ListServicioAT',
        'ListPresupuestoProveedor',
        'ListPedidoProveedor',
        'ListAlbaranProveedor',
        'ListReciboCliente',
        'ListAsiento',
    ];

    protected function createViews(): Closure
    {
        return function () {
            foreach (\FacturaScripts\Plugins\IeProyectos\Extension\Controller\EditProyecto::HIDDEN_VIEWS as $viewName) {
                unset($this->views[$viewName]);
            }
        };
    }
}

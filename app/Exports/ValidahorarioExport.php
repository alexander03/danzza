<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Asistencia de instructores (Validar horario) con los filtros del listado:
 * hoja "Clases" (una fila por horario + fecha) y hoja "Resumen" (pagado / debe, total y por instructor).
 */
class ValidahorarioExport implements Export, WithMultipleSheets
{
    protected $clases;
    protected $totales;

    public function __construct($clases, $totales)
    {
        $this->clases  = $clases;
        $this->totales = $totales;
    }

    public function sheets(): array
    {
        return array(
            new ValidahorarioClasesSheet($this->clases),
            new ValidahorarioResumenSheet($this->totales),
        );
    }
}

<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Hoja "Resumen": pagado / debe del periodo y, sin filtro de instructor, el detalle por instructor */
class ValidahorarioResumenSheet implements FromArray, WithTitle, ShouldAutoSize, WithStyles, WithStrictNullComparison
{
    protected $totales;
    protected $filaDetalle = null;

    public function __construct($totales)
    {
        $this->totales = $totales;
    }

    public function title(): string
    {
        return 'Resumen';
    }

    public function array(): array
    {
        $t = $this->totales;
        $filas = array(
            array('Del ' . Carbon::parse($t['desde'])->format('d/m/Y') . ' al ' . Carbon::parse($t['hasta'])->format('d/m/Y')),
            array(''),
            array('', 'Monto', 'Clases'),
            array('Pagado', $t['pagado'], $t['clasesPagado']),
            array('Debe (confirmadas sin pagar)', $t['debe'], $t['clasesDebe']),
        );
        if (count($t['porInstructor'])) {
            $filas[] = array('');
            $filas[] = array('Instructor', 'Pagado', 'Clases pagadas', 'Debe', 'Clases sin pagar');
            $this->filaDetalle = count($filas);
            foreach ($t['porInstructor'] as $fila) {
                $filas[] = array($fila['instructor'] ?: '-', $fila['pagado'], $fila['clasesPagado'], $fila['debe'], $fila['clasesDebe']);
            }
        }
        return $filas;
    }

    public function styles(Worksheet $sheet): ?array
    {
        $ultima = $sheet->getHighestRow();
        $sheet->getStyle('B4:B5')->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
        $estilos = array(1 => array('font' => array('bold' => true)), 3 => array('font' => array('bold' => true)));
        if ($this->filaDetalle) {
            $desde = $this->filaDetalle + 1;
            $sheet->getStyle('B' . $desde . ':B' . $ultima)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
            $sheet->getStyle('D' . $desde . ':D' . $ultima)->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_NUMBER_00);
            $estilos[$this->filaDetalle] = array('font' => array('bold' => true));
        }
        return $estilos;
    }
}

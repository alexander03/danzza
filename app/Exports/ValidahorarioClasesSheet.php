<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Hoja "Clases": mismas columnas del listado de Validar horario */
class ValidahorarioClasesSheet implements FromCollection, WithTitle, WithHeadings, WithMapping, WithColumnFormatting, ShouldAutoSize, WithStyles, WithStrictNullComparison
{
    protected $clases;

    public function __construct($clases)
    {
        $this->clases = $clases;
    }

    public function title(): string
    {
        return 'Clases';
    }

    public function collection(): Collection
    {
        return $this->clases;
    }

    public function headings(): array
    {
        return array('Fecha', 'Horario', 'Clase', 'Sede', 'Instructor', 'Reemplazo', 'Reservas', 'Estado',
            'Confirmó instructor', 'Confirmó admin', 'Pago', 'Monto pagado', 'Fecha de pago', 'Tarifa');
    }

    public function map(mixed $clase): array
    {
        if ($clase->pago_id) {
            $pago = 'PAGADO';
        } elseif ($clase->situacion == 'ADMIN CONFIRMADO') {
            $pago = 'POR PAGAR';
        } else {
            $pago = '-';
        }
        return array(
            Date::dateTimeToExcel(Carbon::parse($clase->fecha)->startOfDay()),
            substr($clase->horainicio, 0, 5) . ' - ' . substr($clase->horafin, 0, 5),
            $clase->clase,
            $clase->sede,
            $clase->instructor ?: '-',
            $clase->reemplazo_id ? 'SÍ' : '',
            (int) $clase->total,
            $clase->situacion ?: 'PENDIENTE',
            $clase->fechainstructor ? Carbon::parse($clase->fechainstructor)->format('d/m/Y H:i') : '-',
            $clase->fechaadmin ? Carbon::parse($clase->fechaadmin)->format('d/m/Y H:i') : '-',
            $pago,
            $clase->pago_id ? (float) $clase->pago_monto : null,
            $clase->pago_id && $clase->pago_fecha ? Date::dateTimeToExcel(Carbon::parse($clase->pago_fecha)->startOfDay()) : null,
            $clase->tarifa !== null ? (float) $clase->tarifa : null,
        );
    }

    public function columnFormats(): array
    {
        return array(
            'A' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'L' => NumberFormat::FORMAT_NUMBER_00,
            'M' => NumberFormat::FORMAT_DATE_DDMMYYYY,
            'N' => NumberFormat::FORMAT_NUMBER_00,
        );
    }

    public function styles(Worksheet $sheet): ?array
    {
        return array(1 => array('font' => array('bold' => true)));
    }
}

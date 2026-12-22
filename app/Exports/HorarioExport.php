<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Horarios: mismas columnas del listado de Horarios (con sus filtros). Una fila por horario. */
class HorarioExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    const DIAS = array(1 => 'Lun', 2 => 'Mar', 3 => 'Mié', 4 => 'Jue', 5 => 'Vie', 6 => 'Sáb', 7 => 'Dom');

    protected $horarios;

    public function __construct($horarios)
    {
        $this->horarios = $horarios;
    }

    public function collection(): Collection
    {
        return $this->horarios;
    }

    public function headings(): array
    {
        return array('Sede', 'Clase', 'Hora Inicio', 'Hora Fin', 'Días', 'Vigencia', 'Instructor', 'Estado');
    }

    public function map(mixed $horario): array
    {
        $dias = $horario->dias != '' ? array_map('intval', explode(',', $horario->dias)) : array();
        if (count($dias) == 7) {
            $textoDias = 'Todos los días';
        } elseif (count($dias)) {
            $textoDias = implode(' · ', array_map(function ($d) {
                return isset(self::DIAS[$d]) ? self::DIAS[$d] : $d;
            }, $dias));
        } else {
            $textoDias = 'Sin días';
        }

        $vigencia = 'Sin vigencia';
        if ($horario->fechainicio && $horario->fechafin) {
            $vigencia = Carbon::parse($horario->fechainicio)->format('d/m/Y') . ' al ' . Carbon::parse($horario->fechafin)->format('d/m/Y');
        }

        $instructor = $horario->instructor;
        return array(
            optional($horario->sucursal)->nombre,
            optional($horario->clase)->nombre,
            $horario->horainicio,
            $horario->horafin,
            $textoDias,
            $vigencia,
            $instructor ? ($instructor->sobrenombre ?: $instructor->nombres) : null,
            $horario->situacion,
        );
    }

    public function styles(Worksheet $sheet): ?array
    {
        return array(1 => array('font' => array('bold' => true)));
    }
}

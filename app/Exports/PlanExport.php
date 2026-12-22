<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Planes: mismas columnas del listado de Plan (con el filtro de nombre). Una fila por plan. */
class PlanExport implements FromCollection, WithHeadings, WithMapping, WithColumnFormatting, ShouldAutoSize, WithStyles, WithStrictNullComparison
{
    protected $planes;

    public function __construct($planes)
    {
        $this->planes = $planes;
    }

    public function collection(): Collection
    {
        return $this->planes;
    }

    public function headings(): array
    {
        return array('Nombre', 'Descripcion', 'Recomendado', 'Clase', 'Nro. Clases', 'Precio', 'Precio Promoción',
            'Vigencia (días)', 'Créditos Adicionales', 'Beneficios', 'Reserva Ant.', 'Orden', 'Situación');
    }

    public function map(mixed $plan): array
    {
        return array(
            $plan->nombre,
            $plan->descripcion,
            $plan->recomendado,
            optional($plan->clase)->nombre,
            $this->numero($plan->creditos),
            $this->numero($plan->precio),
            $this->numero($plan->preciopromocion),
            $this->numero($plan->vigencia),
            $plan->creditosadicionales,
            $plan->beneficios,
            $plan->reservaant,
            $this->numero($plan->orden),
            $plan->situacion,
        );
    }

    /** Número para Excel (vacío si no tiene valor) */
    private function numero($valor)
    {
        return ($valor === null || $valor === '') ? null : $valor + 0;
    }

    public function columnFormats(): array
    {
        return array(
            'F' => NumberFormat::FORMAT_NUMBER_00,
            'G' => NumberFormat::FORMAT_NUMBER_00,
        );
    }

    public function styles(Worksheet $sheet): ?array
    {
        return array(1 => array('font' => array('bold' => true)));
    }
}

<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Instructor extends Model
{
    use SoftDeletes;
    protected $table = 'instructor';

    const ACTIVO   = 'ACTIVO';
    const INACTIVO = 'INACTIVO';

    /** Solo instructores activos (para elegirlos en horarios y reemplazos) */
    public function scopeActivos($query)
    {
        return $query->where('situacion', '=', self::ACTIVO);
    }

    public function activo()
    {
        return $this->situacion !== self::INACTIVO;
    }

    /**
     * Motivo por el que no se puede inactivar, o null si se puede: horarios disponibles que aún no terminan
     * o reemplazos desde hoy (hay que reasignarlos antes).
     */
    public function motivoNoInactivar()
    {
        $hoy = \Carbon\Carbon::today()->format('Y-m-d');
        $horarios = Horario::with('clase')->where('instructor_id', '=', $this->id)
            ->where('situacion', '=', 'DISPONIBLE')
            ->where(function ($q) use ($hoy) {
                $q->whereNull('fechafin')->orWhere('fechafin', '>=', $hoy);
            })
            ->orderBy('horainicio', 'asc')
            ->get();
        $reemplazos = Horarioreemplazo::where('instructor_id', '=', $this->id)->where('fecha', '>=', $hoy)->count();
        if (!count($horarios) && !$reemplazos) {
            return null;
        }
        $partes = array();
        if (count($horarios)) {
            $partes[] = count($horarios) . (count($horarios) == 1 ? ' horario disponible' : ' horarios disponibles') . ': '
                . $horarios->map(function ($h) {
                    return optional($h->clase)->nombre . ' ' . substr($h->horainicio, 0, 5);
                })->implode(', ');
        }
        if ($reemplazos) {
            $partes[] = $reemplazos . ($reemplazos == 1 ? ' reemplazo' : ' reemplazos') . ' desde hoy en Validar horario';
        }
        return 'Tiene ' . implode(' y ', $partes) . '. Reasígnalos a otro instructor antes de inactivarlo.';
    }

}

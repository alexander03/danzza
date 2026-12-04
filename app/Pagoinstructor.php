<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Pago al instructor por una clase (horario + fecha). Lo registra el administrador desde Validar horario,
 * solo para clases con ADMIN CONFIRMADO. Anular el pago lo elimina con deleted_at (queda el registro).
 */
class Pagoinstructor extends Model
{
    use SoftDeletes;
    protected $table = 'pagoinstructor';

    public function instructor()
    {
        return $this->belongsTo('App\Instructor', 'instructor_id');
    }

    /** Pago vigente (no anulado) de ese horario en esa fecha, o null */
    public static function deClase($horarioId, $fecha)
    {
        return self::where('horario_id', '=', $horarioId)->where('fecha', '=', $fecha)->orderBy('id', 'desc')->first();
    }
}

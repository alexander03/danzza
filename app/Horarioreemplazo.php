<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Instructor reemplazo de un horario en una fecha: ese día el horario lo dicta este instructor
 * en lugar del instructor del horario. Lo registra el administrador desde Validar horario.
 */
class Horarioreemplazo extends Model
{
    protected $table = 'horarioreemplazo';

    public function instructor()
    {
        return $this->belongsTo('App\Instructor', 'instructor_id');
    }

    /** Instructor que dicta el horario ese día: el reemplazo si lo hay, si no el del horario */
    public static function instructorDelDia($horario, $fecha)
    {
        $reemplazo = self::where('horario_id', '=', $horario->id)->where('fecha', '=', $fecha)->first();
        return $reemplazo ? (int) $reemplazo->instructor_id : (int) $horario->instructor_id;
    }
}

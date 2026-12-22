<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

/**
 * Clase con límite de un plan: créditos que consume, máximo por periodo y periodo (MES / 30DIAS / 7DIAS).
 */
class Planlimite extends Model
{
    protected $table = 'planlimite';

    public function clase()
    {
        return $this->belongsTo('App\Clase', 'clase_id')->withTrashed();
    }
}

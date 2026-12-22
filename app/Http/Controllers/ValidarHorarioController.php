<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Horario;
use App\Horarioreemplazo;
use App\Pagoinstructor;
use App\Instructor;
use App\Reserva;
use App\Sucursal;
use App\Validahorario;
use App\Librerias\Libreria;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Exports\ValidahorarioExport;
use Excel;

/**
 * Validar horario: confirmación de asistencia del instructor por horario + fecha.
 *  - Instructor (usertype 6): ve solo sus horarios con reservas y confirma su asistencia
 *    (desde que empieza la clase).
 *  - Administrador (usertype 1 y 4): ve los horarios de todos los instructores y confirma
 *    después de que el instructor confirmó.
 */
class ValidarHorarioController extends Controller
{
    const USERTYPE_INSTRUCTOR = 6;
    const INSTRUCTOR_CONFIRMADO = 'INSTRUCTOR CONFIRMADO';
    const ADMIN_CONFIRMADO = 'ADMIN CONFIRMADO';

    protected $folderview  = 'app.validahorario';
    protected $tituloAdmin = 'Validar horario';
    protected $tituloConfirmar = 'Confirmar asistencia';
    protected $rutas       = array(
        'search'    => 'validarhorario.buscar',
        'index'     => 'validarhorario.index',
        'confirmar' => 'validarhorario.confirmar',
        'instructor' => 'validarhorario.instructor',
        'pagar'      => 'validarhorario.pagar',
        'anularpago' => 'validarhorario.anularpago',
    );

    public function __construct()
    {
        $this->middleware('auth');
    }

    private function esInstructor($user)
    {
        return $user->usertype_id == self::USERTYPE_INSTRUCTOR;
    }

    private function esAdmin($user)
    {
        return in_array((int) $user->usertype_id, array(1, 4));
    }

    public function index()
    {
        $user             = Auth::user();
        $entidad          = 'Validahorario';
        $title            = $this->tituloAdmin;
        $ruta             = $this->rutas;
        $esInstructor     = $this->esInstructor($user);
        $esAdmin          = $this->esAdmin($user);
        if($user->usertype_id==6){
            $desde              = \Carbon\Carbon::today()->format('Y-m-d');
            $hasta              = \Carbon\Carbon::today()->format('Y-m-d');
        }else{
            $desde              = date('Y-m-d',strtotime('first day of this month'));
            $hasta              = date('Y-m-d',strtotime('last day of this month'));
        }
        $cboInstructor    = array('' => '--Todos--') + Instructor::orderBy('sobrenombre', 'asc')->get()
            ->mapWithKeys(function ($i) {
                return array($i->id => $i->sobrenombre ?: $i->nombres);
            })->all();
        $cboSucursal      = array('' => '--Todos--') + Sucursal::orderBy('nombre', 'asc')->pluck('nombre', 'id')->all();
        $cboEstado        = array(
            ''                          => '--Todos--',
            'PENDIENTE'                 => 'PENDIENTE',
            self::INSTRUCTOR_CONFIRMADO => self::INSTRUCTOR_CONFIRMADO,
            self::ADMIN_CONFIRMADO      => self::ADMIN_CONFIRMADO,
        );
        return view($this->folderview . '.admin')->with(compact('entidad', 'title', 'ruta', 'esInstructor', 'esAdmin', 'desde', 'hasta', 'cboInstructor', 'cboSucursal', 'cboEstado'));
    }

    /**
     * Horarios con reservas por día (agrupado por horario + fecha) en el rango elegido
     */
    public function buscar(Request $request)
    {
        $user         = Auth::user();
        $entidad      = 'Validahorario';
        $esInstructor = $this->esInstructor($user);
        $esAdmin      = $this->esAdmin($user);
        list($consulta, $sinEstado, $desde, $hasta, $instructor) = $this->consultaClases($request, $user);
        $lista = $consulta->get();

        // Clientes de cada horario + fecha (para "Ver reservas"). El instructor solo ve la cantidad, no los nombres
        $clientes = array();
        if (count($lista) > 0 && !$esInstructor) {
            $filas = Reserva::join('cliente', 'reserva.cliente_id', '=', 'cliente.id')
                ->whereNull('reserva.deleted_at')
                ->whereIn('reserva.horario_id', $lista->pluck('horario_id')->unique()->all())
                ->whereBetween(DB::raw('DATE(reserva.fecha)'), array($desde, $hasta))
                ->select('reserva.horario_id', DB::raw('DATE(reserva.fecha) as fecha'), 'reserva.ubicacion', 'reserva.asistencia',
                    DB::raw("CONCAT(cliente.apellidopaterno, ' ', cliente.apellidomaterno, ' ', cliente.nombres) as cliente"))
                ->orderBy('reserva.ubicacion', 'asc')
                ->get();
            foreach ($filas as $f) {
                $clientes[$f->horario_id . '|' . $f->fecha][] = $f;
            }
        }

        $ahora            = \Carbon\Carbon::now();
        $ruta             = $this->rutas;
        $titulo_confirmar = $this->tituloConfirmar;
        // Total pagado y lo que se debe. Instructor: solo lo suyo. Administrador: con sus filtros, más el detalle por instructor
        $totales = null;
        if ($esInstructor || $esAdmin) {
            $totales = $this->totalesClases($sinEstado->get(), $desde, $hasta, $esAdmin && is_null($instructor));
        }
        return view($this->folderview . '.list')->with(compact('lista', 'clientes', 'entidad', 'ruta', 'titulo_confirmar', 'esInstructor', 'esAdmin', 'ahora', 'totales'));
    }

    /**
     * Clases con reservas (agrupadas por horario + fecha) con los filtros del listado.
     * Devuelve [consulta con filtro de estado, consulta sin filtro de estado, desde, hasta, instructor filtrado]
     */
    private function consultaClases(Request $request, $user)
    {
        $esInstructor = $this->esInstructor($user);
        $desde        = $request->input('fechainicio') ?: \Carbon\Carbon::today()->format('Y-m-d');
        $hasta        = $request->input('fechafin') ?: $desde;
        if ($hasta < $desde) {
            $hasta = $desde;
        }
        $sucursal     = $request->input('sucursal') != '' ? $request->input('sucursal') : null;
        $instructor   = $request->input('instructor') != '' ? $request->input('instructor') : null;
        $estado       = $request->input('estado') != '' ? $request->input('estado') : null;

        $consulta = Reserva::join('horario', 'reserva.horario_id', '=', 'horario.id')
            ->join('clase', 'horario.clase_id', '=', 'clase.id')
            ->join('sucursal', 'horario.sucursal_id', '=', 'sucursal.id')
            // Reemplazo de ese día (si lo hay): el instructor que dicta la clase es el reemplazo
            ->leftJoin('horarioreemplazo', function ($join) {
                $join->on('horarioreemplazo.horario_id', '=', 'reserva.horario_id')
                    ->on('horarioreemplazo.fecha', '=', DB::raw('DATE(reserva.fecha)'));
            })
            ->leftJoin('instructor', 'instructor.id', '=', DB::raw('COALESCE(horarioreemplazo.instructor_id, horario.instructor_id)'))
            ->leftJoin('validahorario', function ($join) {
                $join->on('validahorario.horario_id', '=', 'reserva.horario_id')
                    ->on('validahorario.fecha', '=', DB::raw('DATE(reserva.fecha)'));
            })
            // Pago al instructor de esa clase (el vigente, no anulado)
            ->leftJoin('pagoinstructor', function ($join) {
                $join->on('pagoinstructor.horario_id', '=', 'reserva.horario_id')
                    ->on('pagoinstructor.fecha', '=', DB::raw('DATE(reserva.fecha)'))
                    ->whereNull('pagoinstructor.deleted_at');
            })
            ->whereNull('reserva.deleted_at')
            ->whereBetween(DB::raw('DATE(reserva.fecha)'), array($desde, $hasta))
            ->select(
                DB::raw('DATE(reserva.fecha) as fecha'),
                'reserva.horario_id',
                'horario.horainicio',
                'horario.horafin',
                DB::raw('COALESCE(horarioreemplazo.instructor_id, horario.instructor_id) as instructor_id'),
                'horarioreemplazo.id as reemplazo_id',
                'clase.nombre as clase',
                'sucursal.nombre as sede',
                DB::raw("COALESCE(NULLIF(instructor.sobrenombre, ''), instructor.nombres) as instructor"),
                DB::raw('COUNT(reserva.id) as total'),
                DB::raw('MAX(validahorario.situacion) as situacion'),
                DB::raw('MAX(validahorario.fechainstructor) as fechainstructor'),
                DB::raw('MAX(validahorario.fechaadmin) as fechaadmin'),
                DB::raw('MAX(instructor.tarifa) as tarifa'),
                DB::raw('MAX(pagoinstructor.id) as pago_id'),
                DB::raw('MAX(pagoinstructor.monto) as pago_monto'),
                DB::raw('MAX(pagoinstructor.fechapago) as pago_fecha')
            )
            ->groupBy(DB::raw('DATE(reserva.fecha)'), 'reserva.horario_id', 'horario.horainicio', 'horario.horafin',
                'horario.instructor_id', 'horarioreemplazo.instructor_id', 'horarioreemplazo.id', 'clase.nombre', 'sucursal.nombre', 'instructor.sobrenombre', 'instructor.nombres')
            ->orderBy('fecha', 'asc')
            ->orderBy('horario.horainicio', 'asc');

        // El instructor solo ve las clases que dicta ese día (las suyas y sus reemplazos);
        // el administrador puede filtrar por instructor
        if ($esInstructor) {
            $consulta->whereRaw('COALESCE(horarioreemplazo.instructor_id, horario.instructor_id) = ?', array((int) $user->instructor_id));
        } elseif (!is_null($instructor)) {
            $consulta->whereRaw('COALESCE(horarioreemplazo.instructor_id, horario.instructor_id) = ?', array((int) $instructor));
        }
        if (!is_null($sucursal)) {
            $consulta->where('horario.sucursal_id', '=', $sucursal);
        }
        // Para los totales del instructor: mismas fechas, sede e instructor, sin el filtro de estado
        $sinEstado = clone $consulta;
        if ($estado == 'PENDIENTE') {
            $consulta->whereNull('validahorario.id');
        } elseif (!is_null($estado)) {
            $consulta->where('validahorario.situacion', '=', $estado);
        }
        return array($consulta, $sinEstado, $desde, $hasta, $instructor);
    }

    /**
     * Pagado (clases con pago) y debe (ADMIN CONFIRMADO sin pago, a la tarifa del instructor) en las fechas filtradas;
     * con $porInstructor, además el detalle de cada instructor
     */
    private function totalesClases($clases, $desde, $hasta, $porInstructor)
    {
        $totales = $this->calcularTotales($clases) + array('desde' => $desde, 'hasta' => $hasta, 'porInstructor' => array());
        if ($porInstructor) {
            foreach ($clases->groupBy('instructor_id') as $delInstructor) {
                $totales['porInstructor'][] = $this->calcularTotales($delInstructor)
                    + array('instructor' => $delInstructor->first()->instructor);
            }
            usort($totales['porInstructor'], function ($a, $b) {
                return strcasecmp((string) $a['instructor'], (string) $b['instructor']);
            });
        }
        return $totales;
    }

    /** (Administrador) Excel del listado con sus filtros: clases y resumen de pagos */
    public function excel(Request $request)
    {
        $user = Auth::user();
        if (!$this->esAdmin($user)) {
            abort(403);
        }
        list($consulta, $sinEstado, $desde, $hasta, $instructor) = $this->consultaClases($request, $user);
        $totales = $this->totalesClases($sinEstado->get(), $desde, $hasta, is_null($instructor));
        return Excel::download(new ValidahorarioExport($consulta->get(), $totales), 'AsistenciaInstructores.xlsx');
    }

    /** Pagado (clases con pago) y debe (ADMIN CONFIRMADO sin pago, a la tarifa) de un grupo de clases */
    private function calcularTotales($clases)
    {
        $pagadas = $clases->filter(function ($c) { return $c->pago_id; });
        $debe    = $clases->filter(function ($c) { return !$c->pago_id && $c->situacion == self::ADMIN_CONFIRMADO; });
        return array(
            'pagado'       => (float) $pagadas->sum('pago_monto'),
            'clasesPagado' => $pagadas->count(),
            'debe'         => (float) $debe->sum('tarifa'),
            'clasesDebe'   => $debe->count(),
        );
    }

    /**
     * Modal para confirmar la asistencia (instructor o administrador según quien ingresa)
     */
    public function confirmar($horarioId, $fecha, Request $request)
    {
        $user    = Auth::user();
        $entidad = 'Validahorario';
        $listar  = Libreria::getParam($request->input('listar'), 'NO');
        $horario = Horario::find($horarioId);
        $error   = $horario ? $this->errorConfirmar($user, $horario, $fecha) : 'El horario no existe.';
        $validacion = Validahorario::where('horario_id', '=', $horarioId)->where('fecha', '=', $fecha)->first();
        $reservas = Reserva::join('cliente', 'reserva.cliente_id', '=', 'cliente.id')
            ->whereNull('reserva.deleted_at')
            ->where('reserva.horario_id', '=', $horarioId)
            ->where(DB::raw('DATE(reserva.fecha)'), '=', $fecha)
            ->select('reserva.ubicacion', 'reserva.asistencia',
                DB::raw("CONCAT(cliente.apellidopaterno, ' ', cliente.apellidomaterno, ' ', cliente.nombres) as cliente"))
            ->orderBy('reserva.ubicacion', 'asc')
            ->get();
        $esInstructor = $this->esInstructor($user);
        $instructorDia = $horario ? \App\Instructor::withTrashed()->find(Horarioreemplazo::instructorDelDia($horario, $fecha)) : null;
        $formData = array('route' => 'validarhorario.confirmarstore', 'method' => 'POST', 'class' => 'form-horizontal', 'id' => 'formMantenimiento' . $entidad, 'autocomplete' => 'off');
        $boton    = $esInstructor ? 'Confirmar mi asistencia' : 'Confirmar asistencia del instructor';
        return view($this->folderview . '.mant')->with(compact('horario', 'fecha', 'validacion', 'reservas', 'error', 'esInstructor', 'instructorDia', 'formData', 'entidad', 'boton', 'listar'));
    }

    /**
     * Guarda la confirmación: el instructor crea el registro; el administrador lo confirma después
     */
    public function confirmarStore(Request $request)
    {
        $user    = Auth::user();
        $fecha   = $request->input('fecha');
        $horario = Horario::find($request->input('horario_id'));
        if (!$horario || !$fecha) {
            return json_encode(array('horario_id' => array('El horario no existe.')));
        }
        $error = $this->errorConfirmar($user, $horario, $fecha);
        if ($error) {
            return json_encode(array('horario_id' => array($error)));
        }

        $error = DB::transaction(function () use ($user, $horario, $fecha) {
            $ahora = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
            if ($this->esInstructor($user)) {
                $obj = new Validahorario();
                $obj->horario_id            = $horario->id;
                $obj->fecha                 = $fecha;
                $obj->instructor_id         = Horarioreemplazo::instructorDelDia($horario, $fecha);
                $obj->situacion             = self::INSTRUCTOR_CONFIRMADO;
                $obj->fechainstructor       = $ahora;
                $obj->usuarioinstructor_id  = $user->id;
                $obj->save();
            } else {
                $obj = Validahorario::where('horario_id', '=', $horario->id)->where('fecha', '=', $fecha)->first();
                $obj->situacion        = self::ADMIN_CONFIRMADO;
                $obj->fechaadmin       = $ahora;
                $obj->usuarioadmin_id  = $user->id;
                $obj->save();
            }
        });
        return is_null($error) ? "OK" : $error;
    }

    /**
     * (Administrador) Modal para cambiar el instructor de un horario en una fecha (reemplazo de ese día)
     */
    public function instructor($horarioId, $fecha)
    {
        if (!$this->esAdmin(Auth::user())) {
            return 'Solo el administrador puede cambiar el instructor.';
        }
        $horario = Horario::find($horarioId);
        if (!$horario) {
            return 'El horario no existe.';
        }
        $entidad   = 'Validahorario';
        $reemplazo = Horarioreemplazo::where('horario_id', '=', $horario->id)->where('fecha', '=', $fecha)->first();
        $regular   = Instructor::withTrashed()->find($horario->instructor_id);
        $actual    = $reemplazo ? $reemplazo->instructor_id : $horario->instructor_id;
        // Reemplazo: solo instructores activos (más el asignado ese día, para no perderlo)
        $cboInstructor = Instructor::where(function ($q) use ($actual) {
                $q->where('situacion', '=', Instructor::ACTIVO)->orWhere('id', '=', $actual);
            })->orderBy('sobrenombre', 'asc')->get()
            ->mapWithKeys(function ($i) {
                return array($i->id => $i->sobrenombre ?: $i->nombres);
            })->all();
        $formData = array('route' => 'validarhorario.instructorstore', 'method' => 'POST', 'class' => 'form-horizontal', 'id' => 'formMantenimiento' . $entidad, 'autocomplete' => 'off');
        $boton    = 'Guardar';
        return view($this->folderview . '.instructor')->with(compact('horario', 'fecha', 'reemplazo', 'regular', 'actual', 'cboInstructor', 'formData', 'entidad', 'boton'));
    }

    /**
     * (Administrador) Guarda el instructor de ese día. Si es el instructor del horario, se quita el reemplazo.
     * Se puede cambiar aunque ya esté confirmado.
     */
    public function instructorStore(Request $request)
    {
        $user = Auth::user();
        if (!$this->esAdmin($user)) {
            return json_encode(array('instructor_id' => array('Solo el administrador puede cambiar el instructor.')));
        }
        $horario = Horario::find($request->input('horario_id'));
        $fecha   = $request->input('fecha');
        if (!$horario || !$fecha || !\Carbon\Carbon::hasFormat($fecha, 'Y-m-d')) {
            return json_encode(array('horario_id' => array('El horario no existe.')));
        }
        $instructor = Instructor::find($request->input('instructor_id'));
        if (!$instructor) {
            return json_encode(array('instructor_id' => array('Debe seleccionar un instructor.')));
        }
        $error = DB::transaction(function () use ($user, $horario, $fecha, $instructor) {
            $reemplazo = Horarioreemplazo::where('horario_id', '=', $horario->id)->where('fecha', '=', $fecha)->first();
            if ((int) $instructor->id === (int) $horario->instructor_id) {
                if ($reemplazo) {
                    $reemplazo->delete();
                }
                return;
            }
            if (!$reemplazo) {
                $reemplazo = new Horarioreemplazo();
                $reemplazo->horario_id = $horario->id;
                $reemplazo->fecha      = $fecha;
            }
            $reemplazo->instructor_id = $instructor->id;
            $reemplazo->usuario_id    = $user->id;
            $reemplazo->save();
        });
        return is_null($error) ? "OK" : $error;
    }

    /**
     * (Administrador) Modal para pagar al instructor una clase con ADMIN CONFIRMADO, o para anular su pago
     */
    public function pagar($horarioId, $fecha)
    {
        return $this->modalPago($horarioId, $fecha, 'PAGAR');
    }

    public function anularPago($horarioId, $fecha)
    {
        return $this->modalPago($horarioId, $fecha, 'ANULAR');
    }

    private function modalPago($horarioId, $fecha, $modo)
    {
        $horario = Horario::find($horarioId);
        $error   = $this->errorPago(Auth::user(), $horario, $fecha, $modo);
        $entidad = 'Validahorario';
        $instructor = $horario ? Instructor::withTrashed()->find(Horarioreemplazo::instructorDelDia($horario, $fecha)) : null;
        $pago    = $horario ? Pagoinstructor::deClase($horario->id, $fecha) : null;
        $hoy     = \Carbon\Carbon::today()->format('Y-m-d');
        $ruta    = $modo == 'PAGAR' ? 'validarhorario.pagarstore' : 'validarhorario.anularpagostore';
        $formData = array('route' => $ruta, 'method' => 'POST', 'class' => 'form-horizontal', 'id' => 'formMantenimiento' . $entidad, 'autocomplete' => 'off');
        $boton    = $modo == 'PAGAR' ? 'Registrar pago' : 'Anular pago';
        return view($this->folderview . '.pago')->with(compact('horario', 'fecha', 'modo', 'error', 'instructor', 'pago', 'hoy', 'formData', 'entidad', 'boton'));
    }

    /** (Administrador) Registra el pago de la clase al instructor que la dictó ese día */
    public function pagarStore(Request $request)
    {
        $user    = Auth::user();
        $horario = Horario::find($request->input('horario_id'));
        $fecha   = $request->input('fecha');
        $error   = $this->errorPago($user, $horario, $fecha, 'PAGAR');
        if ($error) {
            return json_encode(array('monto' => array($error)));
        }
        $validacion = \Validator::make($request->all(),
            array('monto' => 'required|numeric|min:0', 'fechapago' => 'required|date_format:Y-m-d', 'observacion' => 'nullable|max:255'),
            array(
                'monto.required'        => 'Debe ingresar el monto',
                'monto.numeric'         => 'El monto debe ser un número',
                'monto.min'             => 'El monto no puede ser negativo',
                'fechapago.required'    => 'Debe ingresar la fecha de pago',
                'fechapago.date_format' => 'La fecha de pago no es válida',
                'observacion.max'       => 'La observación es demasiado larga',
            ));
        if ($validacion->fails()) {
            return $validacion->messages()->toJson();
        }
        $error = DB::transaction(function () use ($request, $user, $horario, $fecha) {
            $pago = new Pagoinstructor();
            $pago->horario_id    = $horario->id;
            $pago->fecha         = $fecha;
            $pago->instructor_id = Horarioreemplazo::instructorDelDia($horario, $fecha);
            $pago->monto         = $request->input('monto');
            $pago->fechapago     = $request->input('fechapago');
            $pago->observacion   = $request->input('observacion');
            $pago->usuario_id    = $user->id;
            $pago->save();
        });
        return is_null($error) ? "OK" : $error;
    }

    /** (Administrador) Anula el pago de la clase (queda registrado con deleted_at) */
    public function anularPagoStore(Request $request)
    {
        $user    = Auth::user();
        $horario = Horario::find($request->input('horario_id'));
        $fecha   = $request->input('fecha');
        $error   = $this->errorPago($user, $horario, $fecha, 'ANULAR');
        if ($error) {
            return json_encode(array('monto' => array($error)));
        }
        $error = DB::transaction(function () use ($user, $horario, $fecha) {
            $pago = Pagoinstructor::deClase($horario->id, $fecha);
            $pago->usuarioanula_id = $user->id;
            $pago->save();
            $pago->delete();
        });
        return is_null($error) ? "OK" : $error;
    }

    /** Motivo por el que no se puede pagar (o anular el pago de) la clase, o null si se puede */
    private function errorPago($user, $horario, $fecha, $modo)
    {
        if (!$this->esAdmin($user)) {
            return 'Solo el administrador puede registrar pagos a instructores.';
        }
        if (!$horario || !$fecha || !\Carbon\Carbon::hasFormat($fecha, 'Y-m-d')) {
            return 'El horario no existe.';
        }
        $pago = Pagoinstructor::deClase($horario->id, $fecha);
        if ($modo == 'ANULAR') {
            return $pago ? null : 'Esta clase no tiene un pago registrado.';
        }
        if ($pago) {
            return 'Esta clase ya está pagada.';
        }
        $validacion = Validahorario::where('horario_id', '=', $horario->id)->where('fecha', '=', $fecha)->first();
        if (!$validacion || $validacion->situacion != self::ADMIN_CONFIRMADO) {
            return 'Solo se pagan clases con ADMIN CONFIRMADO.';
        }
        return null;
    }

    /**
     * Motivo por el que el usuario no puede confirmar ese horario + fecha, o null si puede
     */
    private function errorConfirmar($user, $horario, $fecha)
    {
        $tieneReservas = Reserva::whereNull('deleted_at')
            ->where('horario_id', '=', $horario->id)
            ->where(DB::raw('DATE(fecha)'), '=', $fecha)
            ->exists();
        if (!$tieneReservas) {
            return 'Este horario no tiene reservas ese día.';
        }
        $validacion = Validahorario::where('horario_id', '=', $horario->id)->where('fecha', '=', $fecha)->first();

        if ($this->esInstructor($user)) {
            if (Horarioreemplazo::instructorDelDia($horario, $fecha) !== (int) $user->instructor_id) {
                return 'Este horario no es tuyo.';
            }
            if ($validacion) {
                return 'Ya confirmaste tu asistencia en este horario.';
            }
            $inicio = \Carbon\Carbon::parse($fecha . ' ' . $horario->horainicio);
            if ($inicio->gt(\Carbon\Carbon::now())) {
                return 'Podrás confirmar tu asistencia cuando empiece la clase (' . $inicio->format('d/m/Y H:i') . ').';
            }
            return null;
        }

        if ($this->esAdmin($user)) {
            if (!$validacion) {
                return 'Primero el instructor debe confirmar su asistencia.';
            }
            if ($validacion->situacion == self::ADMIN_CONFIRMADO) {
                return 'La asistencia del instructor ya fue confirmada.';
            }
            return null;
        }

        return 'No tienes permiso para confirmar asistencias.';
    }
}

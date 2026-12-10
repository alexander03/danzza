<?php
// Variables que envía ClienteController@cambiarPlan:
//   $cliente, $error (motivo por el que no se puede cambiar o null), $pagoActual (pago validado del plan actual),
//   $cboPlan, $calculos (por plan: creditos, vence), $hoy, $formData, $entidad, $boton, $listar
$fecha = function ($f) { return $f ? \Carbon\Carbon::parse($f)->format('d/m/Y') : '-'; };
?>
<div id="divMensajeError{!! $entidad !!}"></div>
{!! Form::open($formData) !!}
	{!! Form::hidden('listar', $listar, array('id' => 'listar')) !!}
	<div class="row">
		<div class="col-md-12">
			<table class="table table-sm mb-2">
				<tr><th style="width: 140px;">Cliente</th><td>{{ $cliente->apellidopaterno.' '.$cliente->apellidomaterno.' '.$cliente->nombres }}</td></tr>
				<tr><th>DNI</th><td>{{ $cliente->documento }}</td></tr>
				@if($cliente->plan)
					<tr><th>Plan actual</th><td>{{ $cliente->plan->nombre }} · {{ (int) $cliente->creditos }} clases</td></tr>
				@endif
				@if($pagoActual)
					<tr><th>Periodo</th><td>{{ $fecha($pagoActual->fechainicio) }} al {{ $fecha($pagoActual->fechavencimiento) }}</td></tr>
				@endif
			</table>
		</div>
		@if($error)
			<div class="col-md-12">
				<div class="alert alert-warning py-2">{{ $error }}</div>
			</div>
		@else
			<div class="col-md-12">
				<div class="form-group">
					{!! Form::label('planpago_plan_id', 'Nuevo plan:', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
					<div class="col-lg-12 col-md-12 col-sm-12">
						{!! Form::select('planpago_plan_id', $cboPlan, null, array('class' => 'form-control input-xs', 'id' => 'planpago_plan_id')) !!}
					</div>
				</div>
			</div>
			<div class="col-md-12" id="resumenCambioPlan" style="display: none;">
				<div class="alert alert-info py-2 mb-2">
					Quedará con <b id="cambioClases"></b> clases y vence el <b id="cambioVence"></b>.
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					{!! Form::label('monto', 'Monto pagado (S/):', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
					<div class="col-lg-12 col-md-12 col-sm-12">
						{!! Form::number('monto', null, array('class' => 'form-control input-xs', 'id' => 'monto', 'step' => '0.01', 'min' => '0', 'placeholder' => 'Diferencia')) !!}
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					{!! Form::label('operacion', 'N.° de operación:', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
					<div class="col-lg-12 col-md-12 col-sm-12">
						{!! Form::text('operacion', null, array('class' => 'form-control input-xs', 'id' => 'operacion', 'maxlength' => '30', 'placeholder' => 'N.° de operación')) !!}
					</div>
				</div>
			</div>
			<div class="col-md-4">
				<div class="form-group">
					{!! Form::label('fechapago', 'Fecha de pago:', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
					<div class="col-lg-12 col-md-12 col-sm-12">
						{!! Form::date('fechapago', $hoy, array('class' => 'form-control input-xs', 'id' => 'fechapago', 'max' => $hoy)) !!}
					</div>
				</div>
			</div>
			<div class="col-md-12">
				<div class="alert alert-secondary py-2">
					El cambio se aplica al instante (pago <b>VALIDADO</b>). Se mantiene el inicio del plan; a sus clases se suma
					(o resta) la diferencia entre planes y, si el nuevo plan tiene más días de vigencia, se suman esos días.
				</div>
			</div>
		@endif
		<div class="col-md-12">
			<div class="form-group">
				<div class="col-lg-12 col-md-12 col-sm-12 text-right">
					@if(!$error)
						{!! Form::button('<i class="fa fa-check"></i> '.$boton, array('class' => 'btn btn-primary btn-sm', 'id' => 'btnGuardar', 'onclick' => 'guardar(\''.$entidad.'\', this)')) !!}
					@endif
					{!! Form::button('<i class="fa fa-undo"></i> Cancelar', array('class' => 'btn btn-default btn-sm', 'id' => 'btnCancelar'.$entidad, 'onclick' => 'cerrarModal();')) !!}
				</div>
			</div>
		</div>
	</div>
{!! Form::close() !!}
<style type="text/css">
	#divMensajeError{!! $entidad !!} {
		color: red;
	}
</style>
<script type="text/javascript">
$(document).ready(function() {
	configurarAnchoModal('600');
	init(IDFORMMANTENIMIENTO+'{!! $entidad !!}', 'M', '{!! $entidad !!}');
	var calculos = {!! json_encode($calculos) !!};
	$('#planpago_plan_id').on('change', function () {
		var c = calculos[$(this).val()];
		$('#resumenCambioPlan').toggle(!!c);
		if (c) {
			$('#cambioClases').text(c.creditos);
			$('#cambioVence').text(c.vence);
		}
	});
});
</script>

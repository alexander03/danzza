<?php
// Variables que envía ClienteController@anularPago:
//   $pago, $calculo (array con cliente, plan, reservas, devueltos, sumo, creditos, clases, anterior, planAnterior),
//   $error (motivo por el que no se puede anular o null), $formData, $entidad, $boton, $listar
?>
<div id="divMensajeError{!! $entidad !!}"></div>
{!! Form::open($formData) !!}
	{!! Form::hidden('listar', $listar, array('id' => 'listar')) !!}
	<div class="row">
		@if($error)
			<div class="col-md-12">
				<div class="alert alert-warning py-2">{{ $error }}</div>
			</div>
		@else
			<?php $cliente = $calculo['cliente']; ?>
			<div class="col-md-12">
				<table class="table table-sm mb-2">
					<tr><th style="width: 170px;">Cliente</th><td>{{ $cliente->apellidopaterno.' '.$cliente->apellidomaterno.' '.$cliente->nombres }}</td></tr>
					<tr><th>Pago a anular</th><td>{{ optional($calculo['plan'])->nombre ?? '-' }} · S/ {{ number_format($pago->monto, 2) }}
						@if($pago->operacion) · Op. {{ $pago->operacion }} @endif
						@if($pago->fechavencimiento)<br><small>Vence {{ \Carbon\Carbon::parse($pago->fechavencimiento)->format('d/m/Y') }}</small>@endif
					</td></tr>
					<tr><th>Plan</th><td>{{ optional($cliente->plan)->nombre ?? '-' }} → <b>{{ $calculo['planAnterior'] ? $calculo['planAnterior']->nombre : 'Sin plan' }}</b>
						@if($calculo['anterior'] && $calculo['anterior']->fechavencimiento)
							<br><small>Vence {{ \Carbon\Carbon::parse($calculo['anterior']->fechavencimiento)->format('d/m/Y') }}</small>
						@endif
					</td></tr>
					{{-- "Clases" del listado = créditos del cliente --}}
					<tr><th>Clases (créditos)</th><td>{{ (int) $cliente->creditos }} → <b>{{ $calculo['creditos'] }}</b></td></tr>
				</table>
			</div>
			@if(count($calculo['reservas']))
				<div class="col-md-12">
					<div class="alert alert-danger py-2 mb-2">
						Se cancelarán {{ count($calculo['reservas']) }} {{ count($calculo['reservas']) == 1 ? 'reserva hecha' : 'reservas hechas' }} desde la validación:
						<ul class="mb-0">
							@foreach($calculo['reservas'] as $r)
								<li>{{ \Carbon\Carbon::parse($r->fecha)->format('d/m/Y') }} · {{ optional(optional($r->horario)->clase)->nombre }} {{ $r->horario ? substr($r->horario->horainicio, 0, 5) : '' }}</li>
							@endforeach
						</ul>
					</div>
				</div>
			@endif
			<div class="col-md-12">
				<div class="form-group">
					{!! Form::label('motivo', 'Motivo (opcional):', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
					<div class="col-lg-12 col-md-12 col-sm-12">
						{!! Form::text('motivo', null, array('class' => 'form-control input-xs', 'id' => 'motivo', 'maxlength' => '150', 'placeholder' => 'Ej. Validado por error')) !!}
					</div>
				</div>
			</div>
			<div class="col-md-12">
				<div class="alert alert-info py-2">
					El pago quedará <b>ANULADO</b> y el cliente volverá al plan, créditos y clases que tenía antes de la validación
					(si ya usó créditos en clases a las que asistió, se descuentan). Esta acción no se puede deshacer.
				</div>
			</div>
		@endif
		<div class="col-md-12">
			<div class="form-group">
				<div class="col-lg-12 col-md-12 col-sm-12 text-right">
					@if(!$error)
						{!! Form::button('<i class="fa fa-ban"></i> '.$boton, array('class' => 'btn btn-danger btn-sm', 'id' => 'btnGuardar', 'onclick' => 'guardar(\''.$entidad.'\', this)')) !!}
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
});
</script>

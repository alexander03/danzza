<?php
// Variables que envía ValidarHorarioController@pagar / anularPago:
//   $horario, $fecha, $modo (PAGAR | ANULAR), $error (o null), $instructor (el que dictó ese día),
//   $pago (pago vigente o null), $hoy, $formData, $entidad, $boton
?>
<div id="divMensajeError{!! $entidad !!}"></div>
{!! Form::open($formData) !!}
	{{-- listar=SI: al guardar (pagar o anular) se vuelve a cargar el listado --}}
	{!! Form::hidden('listar', 'SI', array('id' => 'listar')) !!}
	{!! Form::hidden('horario_id', $horario ? $horario->id : '', array('id' => 'horario_id')) !!}
	{!! Form::hidden('fecha', $fecha, array('id' => 'fecha')) !!}
	<div class="row">
		<div class="col-md-12">
			@if($horario)
				<table class="table table-sm mb-2">
					<tr><th style="width: 160px;">Fecha de la clase</th><td>{{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}</td></tr>
					<tr><th>Horario</th><td>{{ substr($horario->horainicio, 0, 5) }} - {{ substr($horario->horafin, 0, 5) }}</td></tr>
					<tr><th>Clase</th><td>{{ $horario->clase ? $horario->clase->nombre : '-' }}</td></tr>
					<tr><th>Instructor</th><td>{{ $instructor ? ($instructor->sobrenombre ?: $instructor->nombres) : '-' }}</td></tr>
					<tr><th>Tarifa</th><td>S/ {{ number_format($instructor ? $instructor->tarifa : 0, 2) }}</td></tr>
					@if($pago)
						<tr><th>Pagado</th><td>S/ {{ number_format($pago->monto, 2) }} el {{ \Carbon\Carbon::parse($pago->fechapago)->format('d/m/Y') }}{{ $pago->observacion ? ' · ' . $pago->observacion : '' }}</td></tr>
					@endif
				</table>
			@endif
			@if($error)
				<div class="alert alert-warning py-2">{{ $error }}</div>
			@endif
		</div>
		@if(!$error && $modo == 'PAGAR')
			<div class="col-md-6">
				<div class="form-group">
					{!! Form::label('monto', 'Monto (S/):', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
					<div class="col-lg-12 col-md-12 col-sm-12">
						{!! Form::number('monto', $instructor ? $instructor->tarifa : null, array('class' => 'form-control input-xs', 'id' => 'monto', 'step' => '0.01', 'min' => '0')) !!}
					</div>
				</div>
			</div>
			<div class="col-md-6">
				<div class="form-group">
					{!! Form::label('fechapago', 'Fecha de pago:', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
					<div class="col-lg-12 col-md-12 col-sm-12">
						{!! Form::date('fechapago', $hoy, array('class' => 'form-control input-xs', 'id' => 'fechapago')) !!}
					</div>
				</div>
			</div>
			<div class="col-md-12">
				<div class="form-group">
					{!! Form::label('observacion', 'Observación (opcional):', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
					<div class="col-lg-12 col-md-12 col-sm-12">
						{!! Form::text('observacion', null, array('class' => 'form-control input-xs', 'id' => 'observacion', 'maxlength' => '255', 'placeholder' => 'Ej. Yape / N.° de operación')) !!}
					</div>
				</div>
			</div>
		@elseif(!$error)
			<div class="col-md-12">
				<div class="alert alert-info py-2">El pago quedará anulado y la clase volverá a figurar como por pagar.</div>
			</div>
		@endif
		<div class="col-md-12">
			<div class="form-group">
				<div class="col-lg-12 col-md-12 col-sm-12 text-right">
					@if(!$error)
						{!! Form::button('<i class="fa fa-check"></i> '.$boton, array('class' => $modo == 'PAGAR' ? 'btn btn-success btn-sm' : 'btn btn-danger btn-sm', 'id' => 'btnGuardar', 'onclick' => 'guardar(\''.$entidad.'\', this)')) !!}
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
	configurarAnchoModal('550');
	init(IDFORMMANTENIMIENTO+'{!! $entidad !!}', 'M', '{!! $entidad !!}');
});
</script>

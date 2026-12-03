<?php
// Variables que envía ValidarHorarioController@instructor:
//   $horario, $fecha, $reemplazo (o null), $regular (instructor del horario), $actual (id del que dicta ese día),
//   $cboInstructor, $formData, $entidad, $boton
$nombre = function ($i) { return $i ? ($i->sobrenombre ?: $i->nombres) : '-'; };
?>
<div id="divMensajeError{!! $entidad !!}"></div>
{!! Form::open($formData) !!}
	{!! Form::hidden('listar', 'SI', array('id' => 'listar')) !!}
	{!! Form::hidden('horario_id', $horario->id, array('id' => 'horario_id')) !!}
	{!! Form::hidden('fecha', $fecha, array('id' => 'fecha')) !!}
	<div class="row">
		<div class="col-md-12">
			<table class="table table-sm mb-2">
				<tr><th style="width: 170px;">Fecha</th><td>{{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}</td></tr>
				<tr><th>Horario</th><td>{{ substr($horario->horainicio, 0, 5) }} - {{ substr($horario->horafin, 0, 5) }}</td></tr>
				<tr><th>Clase</th><td>{{ $horario->clase ? $horario->clase->nombre : '-' }}</td></tr>
				<tr><th>Instructor del horario</th><td>{{ $nombre($regular) }}</td></tr>
				@if($reemplazo)
					<tr><th>Reemplazo actual</th><td>{{ $nombre($reemplazo->instructor) }}</td></tr>
				@endif
			</table>
		</div>
		<div class="col-md-12">
			<div class="form-group">
				{!! Form::label('instructor_id', 'Instructor que dicta la clase ese día:', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::select('instructor_id', $cboInstructor, $actual, array('class' => 'form-control input-xs', 'id' => 'instructor_id')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-12">
			<div class="alert alert-info py-2">
				Solo cambia el instructor de este día; las demás fechas siguen con el instructor del horario.
				Para quitar el reemplazo, elige al instructor del horario ({{ $nombre($regular) }}).
			</div>
		</div>
		<div class="col-md-12">
			<div class="form-group">
				<div class="col-lg-12 col-md-12 col-sm-12 text-right">
					{!! Form::button('<i class="fa fa-check"></i> '.$boton, array('class' => 'btn btn-primary btn-sm', 'id' => 'btnGuardar', 'onclick' => 'guardar(\''.$entidad.'\', this)')) !!}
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

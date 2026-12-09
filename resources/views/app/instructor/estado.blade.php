<?php
// Variables que envía InstructorController@estado:
//   $instructor, $accion (INACTIVAR | ACTIVAR), $error (motivo por el que no se puede inactivar o null),
//   $usuario (usuario del instructor o null), $formData, $entidad, $boton, $listar
?>
<div id="divMensajeError{!! $entidad !!}"></div>
{!! Form::open($formData) !!}
	{!! Form::hidden('listar', $listar, array('id' => 'listar')) !!}
	<div class="row">
		<div class="col-md-12">
			<table class="table table-sm mb-2">
				<tr><th style="width: 140px;">Instructor</th><td>{{ $instructor->apellidopaterno.' '.$instructor->apellidomaterno.' '.$instructor->nombres }}{{ $instructor->sobrenombre ? ' · ' . $instructor->sobrenombre : '' }}</td></tr>
				<tr><th>Usuario</th><td>{{ $usuario ? $usuario->login : 'No tiene usuario' }}</td></tr>
				<tr><th>Situación actual</th><td>{{ $accion == 'INACTIVAR' ? 'ACTIVO' : 'INACTIVO' }}</td></tr>
			</table>
		</div>
		<div class="col-md-12">
			@if($error)
				<div class="alert alert-warning py-2">{{ $error }}</div>
			@elseif($accion == 'INACTIVAR')
				<div class="alert alert-info py-2">
					El instructor y su usuario quedarán inactivos: no podrá iniciar sesión (si tiene la sesión abierta se cerrará)
					y no aparecerá al crear horarios ni al elegir reemplazos. Su historial (reservas, validaciones y pagos) se conserva.
				</div>
			@else
				<div class="alert alert-info py-2">El instructor y su usuario volverán a estar activos y podrá iniciar sesión.</div>
			@endif
		</div>
		<div class="col-md-12">
			<div class="form-group">
				<div class="col-lg-12 col-md-12 col-sm-12 text-right">
					@if(!$error)
						{!! Form::button('<i class="fa fa-check"></i> '.$boton, array('class' => $accion == 'INACTIVAR' ? 'btn btn-secondary btn-sm' : 'btn btn-primary btn-sm', 'id' => 'btnGuardar', 'onclick' => 'guardar(\''.$entidad.'\', this)')) !!}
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

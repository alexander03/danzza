<?php
// Variables que envía ClienteController@apoderado: $cliente, $formData, $entidad, $boton
?>
<div id="divMensajeError{!! $entidad !!}"></div>
{!! Form::open($formData) !!}
	{!! Form::hidden('accion', 'GUARDAR', array('id' => 'accion')) !!}
	<div class="row">
		<div class="col-md-12">
			<table class="table table-sm mb-2">
				<tr><th style="width: 140px;">Cliente</th><td>{{ $cliente->apellidopaterno.' '.$cliente->apellidomaterno.' '.$cliente->nombres }} · DNI {{ $cliente->documento }}</td></tr>
				<tr><th>Apoderado actual</th><td>{{ $cliente->dniapoderado ? $cliente->dniapoderado . ($cliente->nombreapoderado ? ' · ' . $cliente->nombreapoderado : '') : 'Sin apoderado' }}</td></tr>
			</table>
		</div>
		<div class="col-md-12">
			<div class="form-group">
				{!! Form::label('dniapoderado', 'DNI del apoderado:', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					<div class="input-group">
						{!! Form::text('dniapoderado', $cliente->dniapoderado, array('class' => 'form-control input-xs', 'id' => 'dniapoderado', 'maxlength' => '15', 'placeholder' => 'Ingrese DNI')) !!}
						<div class="input-group-append">
							{!! Form::button('<i class="fa fa-search"></i> Buscar', array('class' => 'btn btn-primary btn-sm', 'onclick' => 'buscarApoderado();')) !!}
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-12">
			<div class="form-group">
				{!! Form::label('nombreapoderado', 'Apellidos y nombres del apoderado:', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::text('nombreapoderado', $cliente->nombreapoderado, array('class' => 'form-control input-xs', 'id' => 'nombreapoderado', 'maxlength' => '200')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-12">
			<div class="alert alert-info py-2" id="avisoApoderado">
				Busca por DNI: si es un cliente registrado se usa su nombre; si no, escribe o verifica el nombre.
			</div>
		</div>
		<div class="col-md-12">
			<div class="form-group">
				<div class="col-lg-12 col-md-12 col-sm-12 text-right">
					@if($cliente->dniapoderado)
						{!! Form::button('<i class="fa fa-user-times"></i> Quitar apoderado', array('class' => 'btn btn-outline-danger btn-sm', 'onclick' => '$("#accion").val("QUITAR"); guardar(\''.$entidad.'\', this);')) !!}
					@endif
					{!! Form::button('<i class="fa fa-check"></i> '.$boton, array('class' => 'btn btn-primary btn-sm', 'id' => 'btnGuardar', 'onclick' => '$("#accion").val("GUARDAR"); guardar(\''.$entidad.'\', this)')) !!}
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
// Primero entre los clientes registrados; si no está, se consulta el DNI (mismo servicio que el formulario del cliente)
function buscarApoderado() {
	var $form = $(IDFORMMANTENIMIENTO + '{!! $entidad !!}');
	var dni = $.trim($form.find(':input[id="dniapoderado"]').val());
	var $nombre = $form.find(':input[id="nombreapoderado"]');
	var $aviso = $('#avisoApoderado');
	if (dni === '') {
		toastr.warning('Debe ingresar un DNI.', 'Error:');
		return;
	}
	$.get('{{ URL::route('cliente.apoderado.buscar') }}', { dni: dni, cliente_id: {{ (int) $cliente->id }} })
		.done(function (r) {
			if (r.registrado) {
				$nombre.val(r.nombre).prop('readonly', true);
				$aviso.removeClass('alert-warning').addClass('alert-info').text('Es un cliente registrado: se usará su nombre.');
				return;
			}
			$nombre.prop('readonly', false);
			$aviso.removeClass('alert-info').addClass('alert-warning').text('No está registrado como cliente: escribe o verifica el nombre.');
			if (!/^[0-9]+$/.test(dni)) {
				return;
			}
			$.ajax({
				type: 'POST',
				url: 'webservices/buscarDNI',
				data: 'dni=' + dni + '&_token=' + $form.find(':input[name="_token"]').val(),
				success: function (a) {
					try {
						var datos = JSON.parse(a);
						if (datos && datos.code == 0) {
							$nombre.val($.trim(datos.apepat + ' ' + datos.apemat + ' ' + datos.nombres));
						}
					} catch (e) { /* sin respuesta del servicio de DNI: se escribe el nombre a mano */ }
				}
			});
		});
}
$(document).ready(function() {
	configurarAnchoModal('550');
	init(IDFORMMANTENIMIENTO+'{!! $entidad !!}', 'M', '{!! $entidad !!}');
});
</script>

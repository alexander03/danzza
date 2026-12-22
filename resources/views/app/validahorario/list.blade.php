@if(!empty($totales))
	{{-- Lo pagado y lo que se debe en las fechas filtradas (instructor: lo suyo; administrador: con sus filtros) --}}
	<div class="row mb-3">
		<div class="col-md-6 mb-2">
			<div class="alert alert-success mb-0">
				<b>Pagado:</b> S/ {{ number_format($totales['pagado'], 2) }}
				<small>({{ $totales['clasesPagado'] }} {{ $totales['clasesPagado'] == 1 ? 'clase' : 'clases' }})</small>
			</div>
		</div>
		<div class="col-md-6 mb-2">
			<div class="alert alert-warning mb-0">
				<b>Debe:</b> S/ {{ number_format($totales['debe'], 2) }}
				<small>({{ $totales['clasesDebe'] }} {{ $totales['clasesDebe'] == 1 ? 'clase confirmada' : 'clases confirmadas' }} sin pagar)</small>
			</div>
		</div>
		<div class="col-md-12"><small class="text-muted">Del {{ \Carbon\Carbon::parse($totales['desde'])->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($totales['hasta'])->format('d/m/Y') }}.</small></div>
		@if(count($totales['porInstructor']))
			{{-- Administrador sin filtro de instructor: detalle por instructor --}}
			<div class="col-md-12 mt-2 table-responsive">
				<table class="table table-sm table-bordered mb-0">
					<thead class="thead-light">
						<tr>
							<th>Instructor</th>
							<th class="text-right">Pagado</th>
							<th class="text-right">Debe</th>
						</tr>
					</thead>
					<tbody>
						@foreach($totales['porInstructor'] as $fila)
							<tr>
								<td>{{ $fila['instructor'] ?: '-' }}</td>
								<td class="text-right">S/ {{ number_format($fila['pagado'], 2) }} <small class="text-muted">({{ $fila['clasesPagado'] }})</small></td>
								<td class="text-right">S/ {{ number_format($fila['debe'], 2) }} <small class="text-muted">({{ $fila['clasesDebe'] }})</small></td>
							</tr>
						@endforeach
					</tbody>
				</table>
				<small class="text-muted">Entre paréntesis: número de clases.</small>
			</div>
		@endif
	</div>
@endif
@if(count($lista) == 0)
<h3 class="text-warning">No hay horarios con reservas en estas fechas.</h3>
@else
<table class="table table-sm text-center table-striped table-hover">
	<thead>
		<tr>
			<th>#</th>
			<th>Fecha</th>
			<th>Horario</th>
			<th>Clase</th>
			<th>Sede</th>
			<th>Instructor</th>
			<th>Reservas</th>
			<th>Estado</th>
			<th>Confirmó instructor</th>
			<th>Confirmó admin</th>
			<th>Pago</th>
			<th>Operación</th>
		</tr>
	</thead>
	<tbody>
		@foreach ($lista as $i => $value)
		<?php
		$clave   = $value->horario_id . '|' . $value->fecha;
		$inicio  = \Carbon\Carbon::parse($value->fecha . ' ' . $value->horainicio);
		$empezo  = $inicio->lte($ahora);
		$urlConfirmar = URL::route($ruta['confirmar'], array($value->horario_id, $value->fecha, 'listar' => 'SI'));
		$urlInstructor = URL::route($ruta['instructor'], array($value->horario_id, $value->fecha));
		$urlPagar      = URL::route($ruta['pagar'], array($value->horario_id, $value->fecha));
		$urlAnularPago = URL::route($ruta['anularpago'], array($value->horario_id, $value->fecha));
		?>
		<tr>
			<td>{{ $i + 1 }}</td>
			<td>{{ \Carbon\Carbon::parse($value->fecha)->format('d/m/Y') }}</td>
			<td>{{ substr($value->horainicio, 0, 5) }} - {{ substr($value->horafin, 0, 5) }}</td>
			<td>{{ $value->clase }}</td>
			<td>{{ $value->sede }}</td>
			<td>
				{{ $value->instructor ?: '-' }}
				@if($value->reemplazo_id)
					<br><span class="badge badge-secondary">Reemplazo</span>
				@endif
			</td>
			<td>
				<b>{{ $value->total }}</b>
				@if(!$esInstructor)
					<br><a href="#" class="small js-ver-reservas" data-clave="{{ $clave }}">Ver reservas</a>
				@endif
			</td>
			<td>
				@if($value->situacion == 'ADMIN CONFIRMADO')
					<span class="badge badge-success">ADMIN CONFIRMADO</span>
				@elseif($value->situacion == 'INSTRUCTOR CONFIRMADO')
					<span class="badge badge-info">INSTRUCTOR CONFIRMADO</span>
				@else
					<span class="badge badge-warning">PENDIENTE</span>
				@endif
			</td>
			<td>{{ $value->fechainstructor ? \Carbon\Carbon::parse($value->fechainstructor)->format('d/m/Y H:i') : '-' }}</td>
			<td>{{ $value->fechaadmin ? \Carbon\Carbon::parse($value->fechaadmin)->format('d/m/Y H:i') : '-' }}</td>
			<td>
				@if($value->pago_id)
					<span class="badge badge-success">PAGADO</span>
					<br><small>S/ {{ number_format($value->pago_monto, 2) }} · {{ \Carbon\Carbon::parse($value->pago_fecha)->format('d/m/Y') }}</small>
				@elseif($value->situacion == 'ADMIN CONFIRMADO')
					<span class="badge badge-warning">POR PAGAR</span>
				@else
					-
				@endif
			</td>
			<td>
				@if($esInstructor)
					{{-- Instructor: confirma su asistencia desde que empieza la clase --}}
					@if($value->situacion)
						-
					@elseif($empezo)
						{!! Form::button('<i class="fas fa-check"></i> Confirmar asistencia', array('onclick' => 'modal (\''.$urlConfirmar.'\', \''.$titulo_confirmar.'\', this);', 'class' => 'btn btn-sm btn-outline-success')) !!}
					@else
						<small class="text-muted">Desde las {{ $inicio->format('H:i') }}</small>
					@endif
				@elseif($esAdmin)
					{{-- Administrador: confirma después del instructor --}}
					@if($value->situacion == 'INSTRUCTOR CONFIRMADO')
						{!! Form::button('<i class="fas fa-user-check"></i> Confirmar asistencia', array('onclick' => 'modal (\''.$urlConfirmar.'\', \''.$titulo_confirmar.'\', this);', 'class' => 'btn btn-sm btn-outline-success')) !!}
					@elseif($value->situacion == 'ADMIN CONFIRMADO')
						-
					@else
						<small class="text-muted">Esperando al instructor</small>
					@endif
				@else
					-
				@endif
				@if($esAdmin)
					{{-- Administrador: cambiar el instructor de este día (reemplazo), aunque ya esté confirmado --}}
					{{-- Pago al instructor: solo clases con ADMIN CONFIRMADO --}}
					@if($value->pago_id)
						<div class="mt-1">{!! Form::button('<i class="fas fa-undo"></i> Anular pago', array('onclick' => 'modal (\''.$urlAnularPago.'\', \'Anular pago\', this);', 'class' => 'btn btn-sm btn-outline-danger')) !!}</div>
					@elseif($value->situacion == 'ADMIN CONFIRMADO')
						<div class="mt-1">{!! Form::button('<i class="fas fa-money-bill-wave"></i> Pagar', array('onclick' => 'modal (\''.$urlPagar.'\', \'Pagar al instructor\', this);', 'class' => 'btn btn-sm btn-outline-success')) !!}</div>
					@endif
					<div class="mt-1">{!! Form::button('<i class="fas fa-user-edit"></i> Cambiar instructor', array('onclick' => 'modal (\''.$urlInstructor.'\', \'Cambiar instructor\', this);', 'class' => 'btn btn-sm btn-outline-primary')) !!}</div>
				@endif
			</td>
		</tr>
		{{-- Clientes que reservaron este horario ese día (no se muestran al instructor) --}}
		@if(!$esInstructor)
		<tr class="fila-reservas" data-clave="{{ $clave }}" style="display: none;">
			<td colspan="12" class="text-left">
				<table class="table table-sm table-bordered mb-0">
					<thead>
						<tr><th>Lugar</th><th>Cliente</th><th>Asistencia</th></tr>
					</thead>
					<tbody>
						@foreach(isset($clientes[$clave]) ? $clientes[$clave] : array() as $c)
							<tr>
								<td>{{ $c->ubicacion }}</td>
								<td>{{ $c->cliente }}</td>
								<td>{{ $c->asistencia ?: '-' }}</td>
							</tr>
						@endforeach
					</tbody>
				</table>
			</td>
		</tr>
		@endif
		@endforeach
	</tbody>
</table>
<script type="text/javascript">
	$('#listado{{ $entidad }} .js-ver-reservas').on('click', function (e) {
		e.preventDefault();
		var clave = $(this).data('clave');
		var $fila = $('#listado{{ $entidad }} .fila-reservas').filter(function () { return $(this).data('clave') == clave; });
		$fila.toggle();
		$(this).text($fila.is(':visible') ? 'Ocultar reservas' : 'Ver reservas');
	});
</script>
@endif

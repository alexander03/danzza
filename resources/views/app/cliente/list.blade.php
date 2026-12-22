@if(count($lista) == 0)
<h3 class="text-warning">No se encontraron resultados.</h3>
@else
{!! $paginacion  !!}
<table id="example1" class="table table-sm text-center table-striped  table-hover">

	<thead>
		<tr>
			@foreach($cabecera as $key => $value)
				<th @if( (int)$value['numero'] > 1) colspan="{{ $value['numero'] }}" @endif>{!! $value['valor'] !!}</th>
			@endforeach
		</tr>
	</thead>
	<tbody>
		<?php
		$contador = $inicio + 1;
		?>
		@foreach ($lista as $key => $value)
		<tr>
			<td>{{ $contador }}</td>
			<td>{{ $value->documento }}</td>
			<td>{{ $value->apellidopaterno.' '.$value->apellidomaterno.' '.$value->nombres }}</td>
			<td>{{ $value->direccion }}</td>
			<td>{{ $value->fechanacimiento }}</td>
			<td>
				{{ $value->dniapoderado }}
				@if($value->nombreapoderado)
					<br><small>{{ $value->nombreapoderado }}</small>
				@endif
			</td>
            <td>{{ $value->celular }}</td>
            <td>{{ $value->correo }}</td>
			<td>{{ optional($value->plan)->nombre ?? '-' }}</td>
			<!--td>{{ $value->clases }}</td-->
			<td>{{ $value->creditos }}</td>
			<?php $congelado = isset($congelamientos) ? $congelamientos->get($value->id) : null; ?>
			<td>
				{{ $value->situacion }}
				@if($congelado)
					<br><span class="badge badge-info">CONGELADO</span>
					<br><small>Desde {{ \Carbon\Carbon::parse($congelado->fechainicio)->format('d/m/Y') }}</small>
				@endif
				<?php $estadoPlan = $value->estadoPlan(); ?>
				@if($estadoPlan)
					<br><span class="badge {{ array('SIN PLAN' => 'badge-secondary', 'PLAN VENCIDO' => 'badge-danger', 'SIN CLASES' => 'badge-warning')[$estadoPlan] }}">{{ $estadoPlan }}</span>
				@endif
			</td>
			<!--td>{{ optional($value->sucursal)->nombre ?? '-' }}</td-->
			<?php
			// Pago de plan en validación (como máximo uno por cliente) y último pago validado
			$pagoPendiente = \App\Planpago::where('cliente_id', '=', $value->id)->where('situacion', '=', 'PENDIENTE')->orderBy('id', 'desc')->first();
			$ultimoValidado = $pagoPendiente ? null : \App\Planpago::where('cliente_id', '=', $value->id)->where('situacion', '=', 'VALIDADO')->orderBy('id', 'desc')->first();
			?>
			<td>
				@if($pagoPendiente)
					<span class="badge badge-info">POR VALIDAR</span>
					<br><small>{{ optional($pagoPendiente->plan)->nombre }} · S/ {{ number_format($pagoPendiente->monto, 2) }}</small>
				@elseif($ultimoValidado)
					<span class="badge badge-success">VALIDADO</span>
					@if($ultimoValidado->fechavencimiento)
						<br><small>Vence {{ \Carbon\Carbon::parse($ultimoValidado->fechavencimiento)->format('d/m/Y') }}</small>
					@endif
					@if(!empty($esAdmin))
						{{-- Pago validado por error: el administrador lo anula y se revierte plan, créditos y reservas --}}
						<br><a href="#" class="small text-danger" onclick="modal('{{ URL::route($ruta['anularpago'], array($ultimoValidado->id, 'SI')) }}', 'Anular pago', this); return false;"><i class="fas fa-ban"></i> Anular pago</a>
					@endif
				@else
					-
				@endif
			</td>
			@if($pagoPendiente)
				<td>{!! Form::button('<div class="fas fa-money-check-alt"></div> Validar Pago', array('onclick' => 'modal (\''.URL::route($ruta["validarpago"], array($pagoPendiente->id, 'SI')).'\', \''.$titulo_validarpago.'\', this);', 'class' => 'btn btn-sm btn-outline-primary')) !!}</td>
			@elseif(!empty($esAdmin) && isset($asignables[$value->id]))
				{{-- Sin plan, sin créditos o plan vencido: el administrador registra el pago del plan (luego se valida con "Validar Pago") --}}
				<td>
					{!! Form::button('<div class="fas fa-bolt"></div> Asignar Plan', array('onclick' => 'modal (\''.URL::route($ruta["asignarplan"], array($value->id, 'SI')).'\', \''.$titulo_asignarplan.'\', this);', 'class' => 'btn btn-sm btn-outline-warning')) !!}
					<br><small class="text-muted">{{ $asignables[$value->id] }}</small>
				</td>
			@elseif(!empty($esAdmin) && $value->plan_id > 0 && $value->plan && !$congelado)
				{{-- Plan vigente: el administrador puede cambiarlo (p. ej. pagó la diferencia) --}}
				<td>
					{!! Form::button('<div class="fas fa-exchange-alt"></div> Cambiar Plan', array('onclick' => 'modal (\''.URL::route($ruta["cambiarplan"], array($value->id, 'SI')).'\', \'Cambiar Plan\', this);', 'class' => 'btn btn-sm btn-outline-primary')) !!}
					{{-- Renovar: las clases del nuevo plan se suman a las que le quedan --}}
					<div class="mt-1">{!! Form::button('<div class="fas fa-redo"></div> Renovar Plan', array('onclick' => 'modal (\''.URL::route($ruta["renovarplan"], array($value->id, 'SI')).'\', \'Renovar Plan\', this);', 'class' => 'btn btn-sm btn-outline-success')) !!}</div>
				</td>
			@else
				<td> - </td>
			@endif
			{{-- Congelar / Descongelar: solo administrador y clientes con plan --}}
			@if(!empty($esAdmin) && $congelado)
				<td>{!! Form::button('<div class="fas fa-fire"></div> Descongelar', array('onclick' => 'modal (\''.URL::route($ruta["descongelar"], array($value->id, 'SI')).'\', \'Descongelar Plan\', this);', 'class' => 'btn btn-sm btn-outline-info')) !!}</td>
			@elseif(!empty($esAdmin) && $value->plan_id > 0 && $value->plan && !$pagoPendiente)
				<td>{!! Form::button('<div class="fas fa-snowflake"></div> Congelar', array('onclick' => 'modal (\''.URL::route($ruta["congelar"], array($value->id, 'SI')).'\', \'Congelar Plan\', this);', 'class' => 'btn btn-sm btn-outline-info')) !!}</td>
			@else
				<td> - </td>
			@endif
			<td>{!! Form::button('<div class="fas fa-user-shield"></div> Apoderado', array('onclick' => 'modal (\''.URL::route($ruta["apoderado"], array($value->id)).'\', \'Apoderado del Cliente\', this);', 'class' => 'btn btn-sm btn-outline-secondary')) !!}</td>
			<td>{!! Form::button('<div class="fas fa-history"></div> Historial', array('onclick' => 'modal (\''.URL::route($ruta["historial"], array($value->id)).'\', \'Historial del Cliente\', this);', 'class' => 'btn btn-sm btn-outline-info')) !!}</td>
			<td>{!! Form::button('<div class="fas fa-edit"></div> Editar', array('onclick' => 'modal (\''.URL::route($ruta["edit"], array($value->id, 'listar'=>'SI')).'\', \''.$titulo_modificar.'\', this);', 'class' => 'btn btn-sm btn-outline-success')) !!}</td>
            <td>{!! Form::button('<div class="fas fa-trash-alt"></div> Eliminar', array('onclick' => 'modal (\''.URL::route($ruta["delete"], array($value->id, 'SI')).'\', \''.$titulo_eliminar.'\', this);', 'class' => 'btn btn-sm btn-outline-danger')) !!}</td>
		</tr>
		<?php
		$contador = $contador + 1;
		?>
		@endforeach
	</tbody>
	<tfoot>
		<tr>
			@foreach($cabecera as $key => $value)
				<th @if( (int)$value['numero'] > 1) colspan="{{ $value['numero'] }}" @endif>{!! $value['valor'] !!}</th>
			@endforeach
		</tr>
	</tfoot>
</table>
{!! $paginacion !!}
@endif
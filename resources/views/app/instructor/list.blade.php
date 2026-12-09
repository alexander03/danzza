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
		<?php $inactivo = isset($value->situacion) && $value->situacion === 'INACTIVO'; ?>
		<tr class="{{ $inactivo ? 'text-muted' : '' }}">
			<td>{{ $contador }}</td>
			<td>{{ $value->documento }}</td>
			<td>{{ $value->apellidopaterno.' '.$value->apellidomaterno.' '.$value->nombres }}</td>
			<td>{{ $value->sobrenombre }}</td>
			<td>{{ $value->direccion }}</td>
            <td>{{ date("d/m/Y", strtotime($value->fechanacimiento)) }}</td>
            <td>{{ $value->telefono }}</td>
			<td>{{ $value->correo }}</td>
            <td>{{ $value->especialidad }}</td>
			<td>{{ $value->modalidad }}</td>
			<td>S/ {{ $value->tarifa }}</td>
			<td>
				@if($inactivo)
					<span class="badge badge-secondary">INACTIVO</span>
				@else
					<span class="badge badge-success">ACTIVO</span>
				@endif
			</td>
			<td>
				@if($inactivo)
					{!! Form::button('<div class="fas fa-user-check"></div> Activar', array('onclick' => 'modal (\''.URL::route($ruta["estado"], array($value->id, 'SI')).'\', \'Activar instructor\', this);', 'class' => 'btn btn-sm btn-outline-primary')) !!}
				@else
					{!! Form::button('<div class="fas fa-user-slash"></div> Inactivar', array('onclick' => 'modal (\''.URL::route($ruta["estado"], array($value->id, 'SI')).'\', \'Inactivar instructor\', this);', 'class' => 'btn btn-sm btn-outline-secondary')) !!}
				@endif
			</td>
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
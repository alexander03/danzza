<div id="divMensajeError{!! $entidad !!}"></div>
{!! Form::model($plan, $formData) !!}	
	{!! Form::hidden('listar', $listar, array('id' => 'listar')) !!}
	<div class="row">
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('nombre', 'Nombre:', array('class' => 'col-lg-3 col-md-3 col-sm-3 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::text('nombre', null, array('class' => 'form-control input-xs', 'id' => 'nombre', 'placeholder' => 'Ingrese nombre')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('descripcion', 'Descripcion:', array('class' => 'col-lg-3 col-md-3 col-sm-3 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::textarea('descripcion', null, array('class' => 'form-control input-xs', 'id' => 'descripcion', 'placeholder' => 'Ingrese descripcion','rows'=>'3')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('recomendado', 'Recomendado:', array('class' => 'col-lg-3 col-md-3 col-sm-3 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::textarea('recomendado', null, array('class' => 'form-control input-xs', 'id' => 'recomendado', 'placeholder' => 'Ingrese recomendado','rows'=>'3')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('clase_id', 'Clase:', array('class' => 'col-lg-3 col-md-3 col-sm-3 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::select('clase_id', $cboClase, null, array('class' => 'form-control input-xs', 'id' => 'clase_id')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('creditos', 'Nro. Clases:', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::number('creditos', null, array('class' => 'form-control input-xs', 'id' => 'creditos', 'placeholder' => 'Ingrese clases')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('precio', 'Precio:', array('class' => 'col-lg-3 col-md-3 col-sm-3 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::number('precio', null, array('class' => 'form-control input-xs', 'id' => 'precio', 'placeholder' => 'Ingrese precio','step'=>'0.01')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('preciopromocion', 'Precio Promoción:', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::number('preciopromocion', null, array('class' => 'form-control input-xs', 'id' => 'preciopromocion', 'placeholder' => 'Ingrese precio promoción','step'=>'0.01')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('vigencia', 'Vigencia:', array('class' => 'col-lg-3 col-md-3 col-sm-3 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::number('vigencia', null, array('class' => 'form-control input-xs', 'id' => 'vigencia', 'placeholder' => 'Ingrese vigencia')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('creditosadicionales', 'Creditos Adicionales:', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::number('creditosadicionales', null, array('class' => 'form-control input-xs', 'id' => 'creditosadicionales', 'placeholder' => 'Ingrese creditos adcionales')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('beneficios', 'Beneficios:', array('class' => 'col-lg-3 col-md-3 col-sm-3 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::textarea('beneficios', null, array('class' => 'form-control input-xs', 'id' => 'beneficios', 'placeholder' => 'Ingrese beneficios','rows'=>'3')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('reservaant', 'Reserva Ant.:', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::number('reservaant', null, array('class' => 'form-control input-xs', 'id' => 'reservaant', 'placeholder' => 'Ingrese reserva ant.','step'=>'1')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('orden', 'Orden:', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::number('orden', null, array('class' => 'form-control input-xs', 'id' => 'orden', 'placeholder' => 'Ingrese orden','step'=>'1')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-6 col-lg-6">
			<div class="form-group">
				{!! Form::label('situacion', 'Situación:', array('class' => 'col-lg-3 col-md-3 col-sm-3 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::select('situacion', $cboSituacion, null, array('class' => 'form-control input-xs', 'id' => 'situacion')) !!}
				</div>
			</div>
		</div>
		<div class="col-md-12 col-lg-12">
			<div class="form-group">
				{!! Form::label('clasespermitidas', 'Clases que incluye (sin selección = todas):', array('class' => 'col-lg-12 col-md-12 col-sm-12 control-label')) !!}
				<div class="col-lg-12 col-md-12 col-sm-12">
					{!! Form::select('clasespermitidas[]', $cboClases, ($plan ? $plan->clasesPermitidas() : null) ?: array(), array('class' => 'form-control input-xs', 'id' => 'clasespermitidas', 'multiple' => 'multiple', 'size' => '4')) !!}
				</div>
			</div>
		</div>
		{{-- Clases con límite: cada una con sus créditos, máximo y periodo --}}
		<?php
			$limitesPlan = $plan ? $plan->limites : collect();
			$filaLimite = function ($l) use ($cboClaseLimite, $cboPeriodo) {
				return '<tr class="fila-limite">'
					. '<td>' . Form::select('limite_clase_id[]', $cboClaseLimite, $l ? $l->clase_id : null, array('class' => 'form-control input-xs')) . '</td>'
					. '<td>' . Form::number('limite_creditos[]', $l ? $l->creditos : null, array('class' => 'form-control input-xs', 'placeholder' => '1', 'step' => '1', 'min' => '1')) . '</td>'
					. '<td>' . Form::number('limite_maximo[]', $l ? $l->limite : null, array('class' => 'form-control input-xs', 'placeholder' => 'Sin máximo', 'step' => '1', 'min' => '1')) . '</td>'
					. '<td>' . Form::select('limite_periodo[]', $cboPeriodo, $l ? $l->periodo : 'MES', array('class' => 'form-control input-xs')) . '</td>'
					. '<td><button type="button" class="btn btn-sm btn-outline-danger js-quitar-limite" title="Quitar"><i class="fa fa-times"></i></button></td>'
					. '</tr>';
			};
		?>
		<div class="col-md-12 col-lg-12">
			<div class="form-group">
				<label class="col-lg-12 col-md-12 col-sm-12 control-label">Clases con límite:</label>
				<div class="col-lg-12 col-md-12 col-sm-12">
					<table class="table table-sm mb-1" id="tablaLimites">
						<thead>
							<tr>
								<th>Clase</th>
								<th style="width: 90px;">Créditos</th>
								<th style="width: 110px;">Máximo</th>
								<th style="width: 150px;">Periodo</th>
								<th style="width: 40px;"></th>
							</tr>
						</thead>
						<tbody>
							@foreach ($limitesPlan as $l)
								{!! $filaLimite($l) !!}
							@endforeach
						</tbody>
					</table>
					<button type="button" class="btn btn-sm btn-outline-primary" id="btnAgregarLimite">
						<i class="fa fa-plus"></i> Agregar clase con límite
					</button>
					<template id="plantillaLimite">{!! $filaLimite(null) !!}</template>
				</div>
			</div>
		</div>
	</div>
	<div class="form-group">
		<div class="col-lg-12 col-md-12 col-sm-12 text-right">
			{!! Form::button('<i class="fa fa-check "></i> '.$boton, array('class' => 'btn btn-primary btn-sm', 'id' => 'btnGuardar', 'onclick' => 'guardar(\''.$entidad.'\', this)')) !!}
			{!! Form::button('<i class="fa fa-undo "></i> Cancelar', array('class' => 'btn btn-default btn-sm', 'id' => 'btnCancelar'.$entidad, 'onclick' => 'cerrarModal();')) !!}
		</div>
	</div>
{!! Form::close() !!}
<script type="text/javascript">
$(document).ready(function() {
	configurarAnchoModal('600');
	init(IDFORMMANTENIMIENTO+'{!! $entidad !!}', 'M', '{!! $entidad !!}');
	$('#btnAgregarLimite').on('click', function () {
		$('#tablaLimites tbody').append($('#plantillaLimite').html());
	});
	$('#tablaLimites').on('click', '.js-quitar-limite', function () {
		$(this).closest('tr').remove();
	});
}); 
</script>
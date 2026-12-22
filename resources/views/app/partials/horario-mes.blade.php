{{--
|--------------------------------------------------------------------------
| Horario del mes (tipo calendario semanal), solo consulta
|--------------------------------------------------------------------------
| Lo usan "Ver horarios" de la página principal (plan/list-home) y "Reservar" del cliente.
| HorarioMes.render($contenedor, datos, alCambiarMes) dibuja la tabla con los datos de
| ClienteController@horarios?mes=YYYY-MM: columnas = días (Lun–Sáb, y Dom si hay clases),
| filas = hora de inicio; en celular la tabla se desliza de lado con la columna de horas fija.
--}}
<style>
    .hm-cabecera {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        margin: 6px 0 14px;
    }
    .hm-cabecera strong {
        min-width: 170px;
        color: #3a2b1c;
        font-size: 20px;
        text-align: center;
    }
    .hm-flecha {
        width: 38px;
        height: 38px;
        border: 1px solid #94795e;
        border-radius: 50%;
        background: #fefdfb;
        color: #3a2b1c;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
    }
    .hm-flecha:hover { background: #f3e9d7; }
    .hm-scroll {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .hm-tabla {
        width: 100%;
        min-width: 760px;
        border-collapse: separate;
        border-spacing: 6px;
    }
    .hm-tabla th {
        padding: 8px 6px;
        border-radius: 12px;
        background: #f3e9d7;
        color: #3a2b1c;
        font-size: 14px;
        font-weight: 800;
        letter-spacing: .5px;
        text-align: center;
    }
    .hm-tabla td {
        vertical-align: top;
        text-align: center;
    }
    .hm-tabla .hm-hora {
        position: sticky;
        left: 0;
        z-index: 1;
        width: 74px;
        min-width: 74px;
        padding: 10px 4px;
        border-radius: 12px;
        background: #3a2b1c;
        color: #fefdfb;
        font-size: 13px;
        font-weight: 700;
        vertical-align: middle;
    }
    .hm-tabla th.hm-hora { background: #3a2b1c; color: #fefdfb; }
    .hm-clase {
        margin-bottom: 6px;
        overflow: hidden;
        border: 1px solid #e7dccb;
        border-radius: 12px;
        background: #fefdfb;
        box-shadow: 0 2px 6px rgba(58, 43, 28, .08);
    }
    .hm-clase:last-child { margin-bottom: 0; }
    .hm-clase .hm-rango {
        display: block;
        padding: 4px 4px;
        background: #94795e;
        color: #fff;
        font-size: 11.5px;
        font-weight: 700;
    }
    .hm-clase .hm-nombre {
        display: block;
        padding: 6px 4px 0;
        color: #3a2b1c;
        font-size: 15px;
        font-weight: 800;
        line-height: 1.15;
    }
    .hm-clase .hm-instructor {
        display: block;
        padding: 2px 4px 6px;
        color: #5c4a38;
        font-size: 13px;
    }
    .hm-clase .hm-vigencia {
        display: block;
        margin: 0 6px 6px;
        padding: 2px 4px;
        border-radius: 8px;
        background: #f3e9d7;
        color: #3a2b1c;
        font-size: 11px;
    }
    .hm-sin-clase {
        padding: 18px 0;
        color: #b9a993;
        font-size: 18px;
    }
    .hm-ayuda {
        margin-top: 8px;
        color: #8a7a68;
        font-size: 12px;
        text-align: center;
    }
</style>
<script>
    window.HorarioMes = {
        DIAS: { 1: 'LUNES', 2: 'MARTES', 3: 'MIÉRCOLES', 4: 'JUEVES', 5: 'VIERNES', 6: 'SÁBADO', 7: 'DOMINGO' },

        // "07:00" -> "7:00 a. m."
        hora: function (hhmm) {
            var p = String(hhmm).split(':');
            var h = parseInt(p[0], 10);
            var sufijo = h < 12 ? 'a. m.' : 'p. m.';
            return (h % 12 || 12) + ':' + (p[1] || '00').substring(0, 2) + ' ' + sufijo;
        },

        render: function ($cont, datos, alCambiarMes) {
            var self = this;
            $cont.empty();

            var $cab = $('<div class="hm-cabecera"></div>')
                .append($('<button type="button" class="hm-flecha" aria-label="Mes anterior">&lsaquo;</button>')
                    .on('click', function () { alCambiarMes(datos.anterior); }))
                .append($('<strong></strong>').text(datos.texto))
                .append($('<button type="button" class="hm-flecha" aria-label="Mes siguiente">&rsaquo;</button>')
                    .on('click', function () { alCambiarMes(datos.siguiente); }));
            $cont.append($cab);

            var horarios = datos.horarios || [];
            if (!horarios.length) {
                $cont.append('<div class="hz-vacio mensaje-vacio">No hay clases en este mes.</div>');
                return;
            }

            // Lunes a sábado siempre; domingo solo si alguna clase se dicta ese día
            var dias = [1, 2, 3, 4, 5, 6];
            if (horarios.some(function (h) { return h.dias.indexOf(7) !== -1; })) {
                dias.push(7);
            }
            // Filas: horas de inicio (ordenadas)
            var horas = [];
            horarios.forEach(function (h) {
                if (horas.indexOf(h.horainicio) === -1) horas.push(h.horainicio);
            });
            horas.sort();

            var $tabla = $('<table class="hm-tabla"></table>');
            var $filaCab = $('<tr></tr>').append('<th class="hm-hora">HORA</th>');
            dias.forEach(function (d) { $filaCab.append($('<th></th>').text(self.DIAS[d])); });
            $tabla.append($('<thead></thead>').append($filaCab));

            var $cuerpo = $('<tbody></tbody>');
            horas.forEach(function (hora) {
                var $fila = $('<tr></tr>').append($('<td class="hm-hora"></td>').text(self.hora(hora)));
                dias.forEach(function (d) {
                    var $celda = $('<td></td>');
                    var clases = horarios.filter(function (h) { return h.horainicio === hora && h.dias.indexOf(d) !== -1; });
                    if (!clases.length) {
                        $celda.append('<div class="hm-sin-clase">—</div>');
                    }
                    clases.forEach(function (h) {
                        var vigencia = h.desde && h.hasta ? 'Del ' + h.desde + ' al ' + h.hasta
                            : (h.desde ? 'Desde el ' + h.desde : (h.hasta ? 'Hasta el ' + h.hasta : ''));
                        $('<div class="hm-clase"></div>')
                            .append($('<span class="hm-rango"></span>').text(self.hora(h.horainicio) + ' – ' + self.hora(h.horafin)))
                            .append($('<span class="hm-nombre"></span>').text(h.clase || 'Clase'))
                            .append($('<span class="hm-instructor"></span>').text(h.instructor || 'Instructor no asignado'))
                            .append(vigencia ? $('<span class="hm-vigencia"></span>').text(vigencia) : '')
                            .appendTo($celda);
                    });
                    $fila.append($celda);
                });
                $cuerpo.append($fila);
            });
            $tabla.append($cuerpo);
            $cont.append($('<div class="hm-scroll"></div>').append($tabla));
            $cont.append('<div class="hm-ayuda">Solo consulta. En el celular desliza la tabla hacia los lados para ver todos los días.</div>');
        }
    };
</script>

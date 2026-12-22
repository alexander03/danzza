{{--
|--------------------------------------------------------------------------
| Horario del mes (tipo calendario semanal, diseño "Nuestro Horario"), solo consulta
|--------------------------------------------------------------------------
| Lo usan "Ver horarios" de la página principal (plan/list-home) y "Reservar" del cliente.
| HorarioMes.render($contenedor, datos, alCambiarMes) dibuja la tabla con los datos de
| ClienteController@horarios?mes=YYYY-MM: columnas = días (Lunes–Sábado, y Domingo si hay clases),
| filas = hora de inicio. Yoga y Pilates se resaltan en verde con su ícono.
| En celular la tabla se desliza de lado.
--}}
<style>
    @import url('https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap');

    .hm-wrap {
        padding: 18px 10px 10px;
        border-radius: 18px;
        background: linear-gradient(180deg, #fbf7f0 0%, #f6efe3 100%);
    }
    /* Selector con .hm-wrap h2 para ganarle a los estilos de títulos de cada página */
    .hm-wrap h2.hm-titulo {
        margin: 0;
        padding: 0 .4em;
        background: none;
        /* Color sólido (no degradado recortado al texto): los trazos de la letra cursiva que salen
           de la caja de la "N" y la "H" se cortaban */
        color: #3c6418;
        -webkit-text-fill-color: #3c6418;
        text-shadow: 0 1px 1px rgba(47, 82, 18, .25);
        font-family: 'Great Vibes', 'Brush Script MT', cursive;
        font-size: 58px;
        font-weight: 400;
        line-height: 1.25;
        text-align: center;
        overflow: visible;
    }
    .hm-cabecera {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        margin: 4px 0 16px;
    }
    .hm-cabecera strong {
        min-width: 170px;
        color: #3a2b1c;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: 1px;
        text-align: center;
        text-transform: uppercase;
    }
    .hm-flecha {
        width: 36px;
        height: 36px;
        border: 1px solid #c9b48f;
        border-radius: 50%;
        background: #fff;
        color: #3a2b1c;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
    }
    .hm-flecha:hover { background: #f1e2c6; }
    .hm-scroll {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .hm-tabla {
        width: 100%;
        min-width: 820px;
        border-collapse: separate;
        border-spacing: 7px;
        table-layout: fixed;
    }
    .hm-tabla th {
        padding: 9px 4px;
        border-radius: 14px;
        background: linear-gradient(180deg, #f3e6cd 0%, #e4cea6 100%);
        box-shadow: 0 2px 4px rgba(58, 43, 28, .12);
        color: #3a2b1c;
        font-size: 17px;
        font-weight: 800;
        letter-spacing: .5px;
        text-align: center;
    }
    .hm-tabla td {
        vertical-align: top;
    }
    .hm-celda {
        display: flex;
        flex-direction: column;
        gap: 6px;
        height: 100%;
    }
    .hm-clase,
    .hm-vacia {
        position: relative;
        padding: 6px 6px 8px;
        border: 1px solid #efe2cd;
        border-radius: 14px;
        background: linear-gradient(180deg, #fdf8f0 0%, #f8eee0 100%);
        box-shadow: 0 2px 5px rgba(58, 43, 28, .08);
        text-align: center;
    }
    .hm-vacia {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 92px;
        color: #3a2b1c;
        font-size: 22px;
    }
    /* Franja de la hora arriba de la tarjeta (como en el horario impreso) */
    .hm-clase .hm-rango {
        display: block;
        margin: -6px -6px 6px;
        padding: 4px 3px;
        border-radius: 13px 13px 0 0;
        background: #f1e2c6;
        color: #2b1f14;
        font-size: 11.5px;
        font-weight: 800;
        line-height: 1.2;
    }
    .hm-clase .hm-cuerpo {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .hm-clase .hm-icono {
        color: #5b7f2c;
        font-size: 26px;
    }
    .hm-clase .hm-nombre {
        display: block;
        color: #1f160d;
        font-size: 19px;
        font-weight: 800;
        line-height: 1.05;
    }
    .hm-clase .hm-instructor {
        display: block;
        margin-top: 2px;
        color: #2b1f14;
        font-size: 15px;
        text-transform: capitalize;
    }
    .hm-clase .hm-vigencia {
        display: inline-block;
        margin-top: 5px;
        padding: 1px 8px;
        border-radius: 999px;
        background: rgba(148, 121, 94, .15);
        color: #5c4a38;
        font-size: 11px;
    }
    /* Yoga y Pilates en verde, como en el horario impreso */
    .hm-clase.hm-verde {
        border-color: #cfdcae;
        background: linear-gradient(180deg, #f1f6e2 0%, #dae7bd 100%);
    }
    .hm-clase.hm-verde .hm-nombre { color: #2f5212; }
    .hm-clase.hm-verde .hm-rango { background: #e6eecf; }
    .hm-ayuda {
        margin-top: 6px;
        color: #8a7a68;
        font-size: 12px;
        text-align: center;
    }
    @media (max-width: 600px) {
        .hm-wrap h2.hm-titulo { font-size: 44px; }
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

        // Ícono y color verde para Yoga y Pilates
        estilo: function (clase) {
            var nombre = String(clase || '').toLowerCase();
            if (nombre.indexOf('yoga') !== -1) return { verde: true, icono: 'fa-solid fa-spa' };
            if (nombre.indexOf('pilates') !== -1) return { verde: true, icono: 'fa-solid fa-scroll' };
            return { verde: false, icono: '' };
        },

        render: function ($cont, datos, alCambiarMes) {
            var self = this;
            $cont.empty();
            var $wrap = $('<div class="hm-wrap"></div>').appendTo($cont);
            $wrap.append('<h2 class="hm-titulo">Nuestro Horario</h2>');

            if (!datos || !datos.mes) {
                $wrap.append('<div class="hz-vacio mensaje-vacio">No se pudo cargar el horario. Inténtalo nuevamente.</div>');
                return;
            }

            $wrap.append($('<div class="hm-cabecera"></div>')
                .append($('<button type="button" class="hm-flecha" aria-label="Mes anterior">&lsaquo;</button>')
                    .on('click', function () { alCambiarMes(datos.anterior); }))
                .append($('<strong></strong>').text(datos.texto))
                .append($('<button type="button" class="hm-flecha" aria-label="Mes siguiente">&rsaquo;</button>')
                    .on('click', function () { alCambiarMes(datos.siguiente); })));

            var horarios = datos.horarios || [];
            if (!horarios.length) {
                $wrap.append('<div class="hz-vacio mensaje-vacio" style="text-align:center;">No hay clases en este mes.</div>');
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
            var $filaCab = $('<tr></tr>');
            dias.forEach(function (d) { $filaCab.append($('<th></th>').text(self.DIAS[d])); });
            $tabla.append($('<thead></thead>').append($filaCab));

            var $cuerpo = $('<tbody></tbody>');
            horas.forEach(function (hora) {
                var $fila = $('<tr></tr>');
                dias.forEach(function (d) {
                    var $celda = $('<div class="hm-celda"></div>');
                    var clases = horarios.filter(function (h) { return h.horainicio === hora && h.dias.indexOf(d) !== -1; });
                    if (!clases.length) {
                        $celda.append('<div class="hm-vacia">—</div>');
                    }
                    clases.forEach(function (h) {
                        var estilo = self.estilo(h.clase);
                        var vigencia = h.desde && h.hasta ? 'Del ' + h.desde + ' al ' + h.hasta
                            : (h.desde ? 'Desde el ' + h.desde : (h.hasta ? 'Hasta el ' + h.hasta : ''));
                        var $texto = $('<div></div>')
                            .append($('<span class="hm-nombre"></span>').text(h.clase || 'Clase'))
                            .append($('<span class="hm-instructor"></span>').text(String(h.instructor || 'Por asignar').toLowerCase()));
                        $('<div class="hm-clase"></div>')
                            .toggleClass('hm-verde', estilo.verde)
                            .append($('<span class="hm-rango"></span>').text(self.hora(h.horainicio) + ' – ' + self.hora(h.horafin)))
                            .append($('<div class="hm-cuerpo"></div>')
                                .append(estilo.icono ? $('<i class="hm-icono"></i>').addClass(estilo.icono) : '')
                                .append($texto))
                            .append(vigencia ? $('<span class="hm-vigencia"></span>').text(vigencia) : '')
                            .appendTo($celda);
                    });
                    $fila.append($('<td></td>').append($celda));
                });
                $cuerpo.append($fila);
            });
            $tabla.append($cuerpo);
            $wrap.append($('<div class="hm-scroll"></div>').append($tabla));
            $wrap.append('<div class="hm-ayuda">Solo consulta. En el celular desliza la tabla hacia los lados para ver todos los días.</div>');
        }
    };
</script>

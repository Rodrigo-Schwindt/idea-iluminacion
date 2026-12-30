<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ficha Técnica - {{ $parentName ?? $familyName }}</title>
    <style>
        @page {
            margin: 64pt 33.3pt 64pt 33.3pt;
        }
        @page :first {
            margin: 64pt 33.3pt 77pt 33.3pt;
        }
        body {
            font-family: {!! $usaPoppins ? "'Poppins'" : 'Helvetica' !!}, sans-serif;
            font-weight: {{ $usaPoppins ? 300 : 400 }};
            font-size: 8pt;
            line-height: 10.8pt;
            color: #000;
            margin: 0;
            padding: 0;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        td, th {
            padding: 0;
            vertical-align: top;
        }
        .titulo, .subtitulo, .logo, .pie {
            position: fixed;
        }
        .titulo {
            top: -48pt;
            left: 0;
            width: 430pt;
            font-size: 17.07pt;
            line-height: 20pt;
            font-weight: 700;
            letter-spacing: -0.2pt;
        }
        .subtitulo {
            top: -21pt;
            left: 0;
            width: 545pt;
            font-size: 13pt;
            line-height: 16pt;
            letter-spacing: -0.15pt;
        }
        .logo {
            top: -45.4pt;
            right: 0;
        }
        .pie {
            top: 674.6pt;
            left: 0;
            right: 0;
            border-top: 0.5pt solid #000;
            padding-top: 12.5pt;
        }
        .pie td {
            font-weight: 400;
            font-size: 5.74pt;
            line-height: 6.9pt;
        }
        .pie-lado {
            width: 24%;
        }
        .pie-centro {
            text-align: center;
        }
        .seccion {
            font-weight: {{ $usaPoppins ? 600 : 700 }};
            font-size: 8pt;
            line-height: 10pt;
            letter-spacing: 1.6pt;
            border-bottom: 0.5pt solid #000;
        }
        .principal {
            height: 258pt;
        }
        .c-izquierda {
            width: 272.7pt;
        }
        .imagen-producto {
            width: 245pt;
            height: 220pt;
            text-align: center;
            vertical-align: middle;
        }
        .imagen-dimensiones {
            height: 144pt;
            text-align: center;
            vertical-align: middle;
        }
        .descripcion {
            padding-top: 3.5pt;
            padding-bottom: 10pt;
        }
        .info {
            margin-bottom: 21pt;
            margin-top: 3pt;
        }
        .info td {
            border-bottom: 0.15pt solid #8c8c8c;
            height: 10.3pt;
            line-height: 10.3pt;
            letter-spacing: 0.1pt;
        }
        .info .etiqueta {
            width: 254.8pt;
            padding-left: 17.9pt;
            font-weight: 700;
            letter-spacing: 0;
        }
        .datos th {
            font-weight: {{ $usaPoppins ? 600 : 700 }};
            font-size: 8pt;
            line-height: 10pt;
            letter-spacing: 1.2pt;
            text-align: center;
            border-bottom: 0.5pt solid #000;
        }
        .datos td {
            text-align: center;
            line-height: 10.3pt;
            white-space: nowrap;
            border-bottom: 0.15pt solid #8c8c8c;
        }
        .datos tr {
            page-break-inside: avoid;
        }
        .datos .separador td {
            border: 0;
            height: 3pt;
            line-height: 3pt;
            font-size: 1pt;
        }
        .iconos {
            position: absolute;
            top: 652pt;
            left: 0;
        }
        .iconos img {
            margin-right: 4pt;
        }
        .pagina {
            page-break-before: always;
        }
        .encabezado {
            font-weight: 700;
            font-size: 11pt;
            line-height: 14pt;
            letter-spacing: -0.13pt;
            padding-top: 3.8pt;
            height: 34.8pt;
        }
        .codigo {
            font-size: 12.5pt;
            line-height: 15pt;
            letter-spacing: -0.15pt;
            border-bottom: 0.5pt solid #000;
            padding-bottom: 3pt;
        }
        .codigo td {
            font-size: 12.5pt;
            line-height: 15pt;
        }
        .codigo .angulo {
            text-align: right;
        }
        .rotulo {
            font-weight: {{ $usaPoppins ? 600 : 700 }};
            font-size: 6pt;
            line-height: 8pt;
            letter-spacing: 0.9pt;
            padding-top: 5pt;
        }
        .g-columna {
            width: 148pt;
        }
        .g-espacio {
            width: 50.7pt;
        }
        .g-fila td.g-columna {
            height: 317pt;
        }
        .g-ultima td.g-columna {
            height: 290pt;
        }
        .g-lux {
            height: 133pt;
            padding-top: 4pt;
        }
        .g-curva {
            height: 122pt;
            padding-top: 4pt;
        }
        .a-columna {
            width: 160pt;
        }
        .a-espacio {
            width: 32.7pt;
        }
        .a-fila td.a-columna {
            height: 218.7pt;
        }
        .a-ultima td.a-columna {
            height: 190pt;
        }
        .a-nombre {
            text-transform: uppercase;
            height: 16pt;
            padding-top: 8pt;
        }
        .a-imagen {
            width: 160pt;
            height: 132pt;
            text-align: center;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="titulo">{{ $titulo }}</div>
    <div class="subtitulo">{{ $subtitulo }}</div>
    @if($logo)
        <div class="logo"><img src="{{ $logo['src'] }}" width="{{ $logo['ancho'] }}" height="{{ $logo['alto'] }}"></div>
    @endif

    <div class="pie">
        <table>
            <tr>
                <td class="pie-lado">Tel. +54 1147093003<br><br>www.ideailuminacion.com.ar</td>
                <td class="pie-centro">
                    IDEA se reserva el derecho de modificar las especificaciones técnicas de sus productos, que<br>
                    sirvan para su mejora o correspondan a variaciones de las disposiciones legales. Para comprobar<br>
                    la información actualizada visite nuestra página web www.ideailuminacion.com.ar
                </td>
                <td class="pie-lado" style="text-align: right;">{{ date('d-m-Y') }}</td>
            </tr>
        </table>
    </div>

    @if($iconos->isNotEmpty())
        <div class="iconos">
            @foreach($iconos as $icono)
                <img src="{{ $icono['src'] }}" width="{{ $icono['ancho'] }}" height="{{ $icono['alto'] }}">
            @endforeach
        </div>
    @endif

    <table>
        <tr>
            <td class="c-izquierda principal">
                <table style="width: 245pt; margin-top: 21pt;"><tr><td class="imagen-producto">
                    @if($mainImage)
                        <img src="{{ $mainImage['src'] }}" width="{{ $mainImage['ancho'] }}" height="{{ $mainImage['alto'] }}">
                    @endif
                </td></tr></table>
            </td>
            <td class="principal">
                <div class="seccion">DIMENSIONES</div>
                <table><tr><td class="imagen-dimensiones">
                    @if($twoDImage)
                        <img src="{{ $twoDImage['src'] }}" width="{{ $twoDImage['ancho'] }}" height="{{ $twoDImage['alto'] }}">
                    @endif
                </td></tr></table>
                <div class="seccion">DESCRIPCIÓN</div>
                <div class="descripcion">{!! nl2br(e($description)) !!}</div>
            </td>
        </tr>
    </table>

    @foreach(['INFORMACIÓN TÉCNICA' => $tecnica, 'INFORMACIÓN GENERAL' => $general] as $encabezado => $filas)
        <div class="seccion">{{ $encabezado }}</div>
        <table class="info">
            @foreach($filas as $etiqueta => $valor)
                <tr>
                    <td class="etiqueta">{{ $etiqueta }}</td>
                    <td>{{ $valor !== '' ? $valor : '-' }}</td>
                </tr>
            @endforeach
        </table>
    @endforeach

    @if($children->isNotEmpty())
        <table class="datos">
            <thead>
                <tr>
                    <th style="width: 80pt;">LED</th>
                    <th style="width: 58pt;">POTENCIA</th>
                    <th style="width: 52pt;">ÁNGULO</th>
                    <th style="width: 59pt;">COLOR(K)</th>
                    <th style="width: 44pt;">FLUJO</th>
                    <th style="width: 65pt;">EFICIENCIA</th>
                    <th style="width: 50pt;">DIM.</th>
                    <th style="width: 59pt;">DRIVER</th>
                    <th style="width: 78pt;">ARTÍCULO</th>
                </tr>
            </thead>
            <tbody>
                <tr class="separador"><td colspan="9">&nbsp;</td></tr>
                @foreach($children as $child)
                    @php
                        $cd = $child->pimcore_data ?? [];
                        $kelvin = trim((string) ($cd['colorK'] ?? ''));
                    @endphp
                    <tr>
                        <td>{{ ($cd['Tech'] ?? '') ?: '-' }}</td>
                        <td>{{ !empty($cd['power']) ? $cd['power'] . 'W' : '-' }}</td>
                        <td>{{ ($cd['angle'] ?? '') ?: '-' }}</td>
                        <td>{{ $kelvin !== '' ? (is_numeric($kelvin) ? $kelvin . ' K' : $kelvin) : '-' }}</td>
                        <td>{{ ($cd['flux'] ?? '') ?: '-' }}</td>
                        <td>{{ !empty($cd['lmW']) ? (is_numeric($cd['lmW']) ? round((float) $cd['lmW']) : $cd['lmW']) . ' lm/W' : '-' }}</td>
                        <td>{{ $child->dim_value ?: '-' }}</td>
                        <td>{{ $child->driver_format ?: '-' }}</td>
                        <td>{{ $cd['code'] ?? $child->code ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @foreach($graficos->chunk(6) as $paginaGraficos)
        <div class="pagina">
            <div class="encabezado">Gráficos</div>
            <table class="grilla">
                @foreach($paginaGraficos->chunk(3) as $fila)
                    <tr class="{{ $loop->last ? 'g-ultima' : 'g-fila' }}">
                        @for($i = 0; $i < 3; $i++)
                            @php $grafico = $fila->values()->get($i); @endphp
                            @if($i > 0)
                                <td class="g-espacio" style="width: 50.7pt;"></td>
                            @endif
                            <td class="g-columna" style="width: 148pt;">
                                @if($grafico)
                                    <div class="codigo">
                                        <table><tr><td>{{ $grafico['codigo'] }}</td><td class="angulo">{{ $grafico['angulo'] }}</td></tr></table>
                                    </div>
                                    @if($grafico['lux'])
                                        <div class="rotulo">GRÁFICO DE LUX A DISTANCIA</div>
                                        <div class="g-lux"><img src="{{ $grafico['lux']['src'] }}" width="{{ $grafico['lux']['ancho'] }}" height="{{ $grafico['lux']['alto'] }}"></div>
                                    @endif
                                    @if($grafico['curva'])
                                        <div class="rotulo">CURVA FOTOMÉTRICA POLAR</div>
                                        <div class="g-curva"><img src="{{ $grafico['curva']['src'] }}" width="{{ $grafico['curva']['ancho'] }}" height="{{ $grafico['curva']['alto'] }}"></div>
                                    @endif
                                @endif
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </table>
        </div>
    @endforeach

    @foreach($accesorios->chunk(9) as $paginaAccesorios)
        <div class="pagina">
            <div class="encabezado">Accesorios</div>
            <table class="grilla">
                @foreach($paginaAccesorios->chunk(3) as $fila)
                    <tr class="{{ $loop->last ? 'a-ultima' : 'a-fila' }}">
                        @for($i = 0; $i < 3; $i++)
                            @php $accesorio = $fila->values()->get($i); @endphp
                            @if($i > 0)
                                <td class="a-espacio" style="width: 32.7pt;"></td>
                            @endif
                            <td class="a-columna" style="width: 160pt;">
                                @if($accesorio)
                                    <div class="codigo">{{ $accesorio['codigo'] ?: '-' }}</div>
                                    <div class="rotulo a-nombre">{{ $accesorio['nombre'] }}</div>
                                    <table><tr><td class="a-imagen">
                                        @if($accesorio['imagen'])
                                            <img src="{{ $accesorio['imagen']['src'] }}" width="{{ $accesorio['imagen']['ancho'] }}" height="{{ $accesorio['imagen']['alto'] }}">
                                        @endif
                                    </td></tr></table>
                                @endif
                            </td>
                        @endfor
                    </tr>
                @endforeach
            </table>
        </div>
    @endforeach
</body>
</html>

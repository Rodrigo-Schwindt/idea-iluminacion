<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ficha Técnica - {{ $parentName ?? $familyName }}</title>
    <style>
        @page {
            margin: 24mm 12mm 30mm 12mm;
        }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 9px;
            color: #000;
            margin: 0;
            padding: 0;
            line-height: 1.25;
        }
        table {
            border-collapse: collapse;
        }
        td {
            padding: 0;
            vertical-align: top;
        }
        .logo-fijo {
            position: fixed;
            top: -14mm;
            right: 0;
        }
        .barra {
            background: #000;
            color: #fff;
            font-size: 10px;
            padding: 3px 4px;
            line-height: 1.2;
        }
        .top {
            width: 100%;
        }
        .c-producto {
            width: 250px;
        }
        .c-iconos {
            width: 58px;
            text-align: center;
            padding-top: 2px;
        }
        .c-dimensiones {
            width: 210px;
            padding-right: 30px;
        }
        .titulo {
            font-size: 21px;
            font-weight: bold;
            letter-spacing: 0.5px;
            padding-bottom: 6px;
            border-bottom: 1px solid #000;
        }
        .subtitulo {
            font-size: 12px;
            text-align: right;
            padding-top: 6px;
            min-height: 14px;
        }
        .imagen-producto {
            width: 250px;
            height: 175px;
            text-align: center;
            vertical-align: middle;
        }
        .icono {
            margin: 0 auto 22px auto;
        }
        .icono-texto {
            width: 28px;
            height: 28px;
            background: #000;
            color: #fff;
            font-size: 7px;
            text-align: center;
            vertical-align: middle;
        }
        .imagen-dimensiones {
            width: 210px;
            height: 175px;
            text-align: center;
            vertical-align: middle;
        }
        .caracteristicas {
            font-size: 13px;
            line-height: 1.25;
            padding-top: 14px;
        }
        .data-barra {
            margin-top: 26px;
        }
        .data {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin: 0 -10px;
        }
        .data th {
            font-size: 9px;
            font-weight: bold;
            text-align: left;
            padding: 8px 0 2px 0;
            border-bottom: 1px solid #000;
        }
        .data td {
            font-size: 9px;
            padding: 7px 0 1px 0;
            border-bottom: 1px solid #000;
            vertical-align: bottom;
        }
        .info {
            margin-top: 34px;
            page-break-inside: avoid;
        }
        .info-titulo {
            font-size: 10px;
            letter-spacing: 0.3px;
            padding-bottom: 1px;
        }
        .info-tabla {
            width: 100%;
            border-top: 1.5px solid #000;
        }
        .info-tabla td {
            border-bottom: 1.5px solid #000;
            font-size: 9px;
            padding: 2px 5px 1px 5px;
            height: 12px;
        }
        .info-label {
            width: 52%;
            text-align: right;
            font-weight: bold;
            border-right: 1px solid #000;
        }
        .info-general {
            margin-top: 10px;
        }
        .fotometrias {
            width: 100%;
        }
        .fotometrias > tr > td,
        .fotometrias > tbody > tr > td {
            width: 50%;
            padding: 0 14px 40px 0;
        }
        .fotometrias tr {
            page-break-inside: avoid;
        }
        .f-titulo {
            font-size: 17px;
            font-weight: bold;
            padding-bottom: 5px;
            border-bottom: 1px solid #000;
        }
        .f-subtitulo {
            font-size: 11px;
            text-align: right;
            padding: 5px 0 12px 0;
        }
        .f-paneles {
            width: 100%;
        }
        .f-paneles td {
            width: 50%;
            padding-right: 8px;
        }
        .f-paneles .barra {
            font-size: 7.5px;
            padding: 2px 3px;
        }
        .f-imagen {
            height: 215px;
            text-align: center;
            vertical-align: top;
            padding-top: 6px;
        }
        .acc-title {
            font-size: 14px;
            font-weight: bold;
            margin: 6px 0 14px 0;
        }
        .acc-table {
            width: 100%;
        }
        .acc-table td {
            width: 33.33%;
            vertical-align: top;
            padding: 0 10px 22px 0;
        }
        .acc-table tr {
            page-break-inside: avoid;
        }
        .acc-code {
            font-size: 13px;
            border-bottom: 1px solid #000;
            padding-bottom: 4px;
        }
        .acc-name {
            font-size: 7px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin: 6px 0 8px 0;
            min-height: 18px;
        }
        .acc-image-box {
            height: 170px;
            text-align: center;
            vertical-align: middle;
        }
        .pie {
            position: fixed;
            bottom: -24mm;
            left: 0;
            right: 0;
            height: 18mm;
            border-top: 1px solid #000;
            padding-top: 5px;
        }
        .pie-tabla {
            width: 100%;
        }
        .pie-tabla td {
            font-size: 7px;
            color: #000;
            line-height: 1.35;
        }
        .pie-izquierda {
            width: 24%;
        }
        .pie-centro {
            width: 56%;
        }
        .pie-derecha {
            width: 20%;
            text-align: right;
            padding-top: 6px;
        }
    </style>
</head>
<body>
    @if($logo)
        <div class="logo-fijo">
            <img src="{{ $logo['src'] }}" width="{{ $logo['ancho'] }}" height="{{ $logo['alto'] }}">
        </div>
    @endif

    <div class="pie">
        <table class="pie-tabla">
            <tr>
                <td class="pie-izquierda">
                    Tel. +54 1147093003<br>
                    Web www.ideailuminacion.com.ar
                </td>
                <td class="pie-centro">
                    IDEA se reserva el derecho de modificar las especificaciones técnicas de sus productos, que sirvan
                    para su mejora o correspondan a variaciones de las disposiciones legales. Para comprobar la
                    información actualizada visite nuestra página web www.ideailuminacion.com.ar
                </td>
                <td class="pie-derecha">
                    {{ date('d-m-Y') }}
                </td>
            </tr>
        </table>
    </div>

    <table class="top">
        <tr>
            <td class="c-producto">
                <div class="titulo">{{ $titulo }}</div>
                <div class="subtitulo">{{ $subtitulo }}</div>
                <table><tr><td class="imagen-producto">
                    @if($mainImage)
                        <img src="{{ $mainImage['src'] }}" width="{{ $mainImage['ancho'] }}" height="{{ $mainImage['alto'] }}">
                    @endif
                </td></tr></table>
            </td>
            <td class="c-iconos">
                @foreach($iconos as $icono)
                    @if(isset($icono['texto']))
                        <table class="icono"><tr><td class="icono-texto">{{ $icono['texto'] }}</td></tr></table>
                    @else
                        <div class="icono">
                            <img src="{{ $icono['imagen']['src'] }}" width="{{ $icono['imagen']['ancho'] }}" height="{{ $icono['imagen']['alto'] }}">
                        </div>
                    @endif
                @endforeach
            </td>
            <td class="c-dimensiones">
                <div class="barra">Dimensiones</div>
                <table><tr><td class="imagen-dimensiones">
                    @if($twoDImage)
                        <img src="{{ $twoDImage['src'] }}" width="{{ $twoDImage['ancho'] }}" height="{{ $twoDImage['alto'] }}">
                    @endif
                </td></tr></table>
            </td>
            <td>
                <div class="barra">Características</div>
                <div class="caracteristicas">{!! nl2br(e($description)) !!}</div>
            </td>
        </tr>
    </table>

    @if($children->count() > 0)
        <div class="barra data-barra">Data</div>
        <table class="data">
            <thead>
                <tr>
                    <th>LED</th>
                    <th>Potencia</th>
                    <th>Ángulo</th>
                    <th>Color (K)</th>
                    <th>Flujo</th>
                    <th>Eficiencia</th>
                    <th>DIM.</th>
                    <th>Driver</th>
                    <th>Artículo</th>
                </tr>
            </thead>
            <tbody>
                @foreach($children as $child)
                    @php
                        $cd = $child->pimcore_data ?? [];
                        $kelvin = trim((string) ($cd['colorK'] ?? ''));
                    @endphp
                    <tr>
                        <td>{{ $cd['Tech'] ?? '-' }}</td>
                        <td>{{ !empty($cd['power']) ? $cd['power'] . 'W' : '-' }}</td>
                        <td>{{ $cd['angle'] ?? '-' }}</td>
                        <td>{{ $kelvin !== '' ? (is_numeric($kelvin) ? $kelvin . 'K' : $kelvin) : '-' }}</td>
                        <td>{{ $cd['flux'] ?? '-' }}</td>
                        <td>{{ !empty($cd['lmW']) ? $cd['lmW'] . ' lm/W' : '-' }}</td>
                        <td>{{ $child->dim_value ?: '-' }}</td>
                        <td>{{ $child->driver_format ? ucfirst(mb_strtolower($child->driver_format)) : '-' }}</td>
                        <td>{{ $cd['code'] ?? $child->code ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="info">
        <div class="info-titulo">INFORMACIÓN TÉCNICA</div>
        <table class="info-tabla">
            @foreach($tecnica as $label => $value)
                <tr>
                    <td class="info-label">{{ $label }}</td>
                    <td>{{ $value }}</td>
                </tr>
            @endforeach
        </table>

        <div class="info-titulo info-general">INFORMACIÓN GENERAL</div>
        <table class="info-tabla">
            @foreach($general as $label => $value)
                <tr>
                    <td class="info-label">{{ $label }}</td>
                    <td>{{ $value }}</td>
                </tr>
            @endforeach
        </table>
    </div>

    @if($fotometrias->isNotEmpty())
        <div style="page-break-before: always;"></div>

        <table class="fotometrias">
            @foreach($fotometrias->chunk(2) as $fila)
                <tr>
                    @foreach($fila as $bloque)
                        <td>
                            <div class="f-titulo">{{ $titulo }}</div>
                            <div class="f-subtitulo">{{ $subtitulo }} @if($bloque['kelvin'])<strong>{{ $bloque['kelvin'] }}</strong>@endif</div>
                            @php
                                $paneles = array_filter([
                                    'Proyección de luz a distancia' => $bloque['lux'],
                                    'Distribución de intensidad lumínica' => $bloque['flux'],
                                ]);
                            @endphp
                            <table class="f-paneles">
                                <tr>
                                    @foreach($paneles as $etiqueta => $imagen)
                                        <td>
                                            <div class="barra">{{ $etiqueta }}</div>
                                            <div class="f-imagen">
                                                <img src="{{ $imagen['src'] }}" width="{{ $imagen['ancho'] }}" height="{{ $imagen['alto'] }}">
                                            </div>
                                        </td>
                                    @endforeach
                                    @if(count($paneles) < 2)
                                        <td></td>
                                    @endif
                                </tr>
                            </table>
                        </td>
                    @endforeach
                    @if($fila->count() < 2)
                        <td></td>
                    @endif
                </tr>
            @endforeach
        </table>
    @endif

    @if($accesorios->isNotEmpty())
        <div style="page-break-before: always;"></div>

        <div class="f-titulo">{{ $titulo }}</div>
        <div class="f-subtitulo">{{ $subtitulo }}</div>

        <div class="acc-title">Accesorios</div>

        <table class="acc-table">
            @foreach($accesorios->chunk(3) as $fila)
            <tr>
                @foreach($fila as $accesorio)
                <td>
                    <div class="acc-code">{{ $accesorio['codigo'] ?: '-' }}</div>
                    <div class="acc-name">{{ $accesorio['nombre'] }}</div>
                    <table style="width: 100%;"><tr><td class="acc-image-box">
                        @if($accesorio['imagen'])
                            <img src="{{ $accesorio['imagen']['src'] }}" width="{{ $accesorio['imagen']['ancho'] }}" height="{{ $accesorio['imagen']['alto'] }}">
                        @endif
                    </td></tr></table>
                </td>
                @endforeach
                @for($i = $fila->count(); $i < 3; $i++)
                <td></td>
                @endfor
            </tr>
            @endforeach
        </table>
    @endif

</body>
</html>

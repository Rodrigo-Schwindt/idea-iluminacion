<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ficha Técnica - {{ $parentName ?? $familyName }}</title>
    <style>
        @page {
            margin: 15mm 12mm 32mm 12mm;
        }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 9px;
            color: #000;
            margin: 0;
            padding: 0;
            line-height: 1.3;
        }
        table {
            border-collapse: collapse;
        }
        .header-table {
            width: 100%;
            margin-bottom: 2px;
        }
        .header-table td {
            vertical-align: bottom;
            padding: 0;
        }
        .family-name {
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .logo-cell {
            text-align: right;
        }
        .logo-cell img {
            height: 28px;
        }
        .parent-name {
            font-size: 13px;
            font-weight: normal;
            margin: 3px 0 12px 0;
            letter-spacing: 1px;
        }
        .content-table {
            width: 100%;
            margin-bottom: 10px;
        }
        .content-table td {
            vertical-align: top;
            padding: 0;
        }
        .main-image-cell {
            width: 48%;
            padding-right: 10px;
        }
        .main-image-cell img {
            width: auto;
            max-width: 300px;
            height: 220px;
        }
        .right-col {
            width: 52%;
        }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 3px;
            border-bottom: 1px solid #000;
            padding-bottom: 3px;
            margin-bottom: 8px;
             
        }
        .dim-images img {
            max-width: 100%;
            max-height: 120px;
        }
        .desc-text {
            font-size: 10px;
            line-height: 1.4;
            margin-top: 4px;
        }
        .info-section-title {
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 3px;
            border-bottom: 1px solid #000;
            padding: 3px 0;
            margin: 8px 0 0 0;
        }
        .tech-table {
            width: 100%;
            margin-bottom: 2px;
        }
        .tech-table td {
            text-align: center;
            font-size: 9px;
            padding: 3px 2px;
        }
        .tech-label {
            font-weight: bold;
            border-bottom: 1px solid #ccc;
        }
        .general-table {
            width: 100%;
            margin-bottom: 2px;
        }
        .general-table td {
            font-size: 10px;
            padding: 2px 4px;
            border-bottom: 1px solid #e0e0e0;
        }
        .general-label {
            font-weight: bold;
            width: 35%;
        }
        .products-table {
            width: 100%;
            margin-top: 4px;
            page-break-inside: auto;
        }
        .products-table thead {
            display: table-header-group;
        }
        .products-table tbody {
            display: table-row-group;
        }
        .products-table tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        .products-table th {
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 1.5px;
            padding: 4px 2px;
            text-align: left;
            border-bottom: 1px solid #000;
            background-color: #f5f5f5;
        }
        .products-table td {
            font-size: 9px;
            padding: 3px 2px;
            border-bottom: 1px solid #e0e0e0;
        }
        .surface-icon {
            margin-top: 8px;
            margin-bottom: 4px;
        }
        .surface-icon img {
            height: 22px;
        }
        .footer-area {
            position: fixed;
            bottom: -24mm;
            left: 0;
            right: 0;
            height: 20mm;
            padding: 0 12mm;
        }
        .footer-line {
            border-top: 2px solid #000;
            padding-top: 4px;
        }
        .footer-table {
            width: 100%;
        }
        .footer-table td {
            font-size: 8px;
            color: #333;
            vertical-align: top;
            padding: 0;
        }
        .footer-left {
            text-align: left;
            width: 22%;
            font-size: .5rem;
        }
        .footer-center {
            text-align: center;
            width: 56%;
            font-size: 5.5px;
            line-height: 1.3;
            font-size: .5rem;
        }
        .footer-right {
            text-align: right;
            width: 22%;
            font-size: .5rem;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td>
                <div class="family-name">{{ strtoupper($familyName ?? '') }}</div>
            </td>
            <td class="logo-cell">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" style="filter: brightness(0);">
                @endif
            </td>
        </tr>
    </table>

    <div class="parent-name">{{ strtoupper($parentName ?? '') }}</div>

    <table class="content-table">
        <tr>
            <td class="main-image-cell">
                @if($mainImage)
                    <img src="{{ $mainImage }}">
                @endif
            </td>
            <td class="right-col">
                <div class="section-title">D I M E N S I O N E S</div>
                <div class="dim-images">
                    @if($lightDiagramUrl)
                    <img src="{{ $lightDiagramUrl }}">
                    @endif
                    @if($twoDImageUrl)
                    <img src="{{ $twoDImageUrl }}">
                    @endif
                        @if($surfaceIconUrl)
    <div class="surface-icon">
        <img src="{{ $surfaceIconUrl }}">
    </div>
    @endif
                </div>

                <div class="section-title" style="margin-top: 8px;">D E S C R I P C I Ó N</div>
                <div class="desc-text">
                    {!! nl2br(e($description)) !!}
                </div>
            </td>
        </tr>
    </table>

<div class="info-section-title">INFORMACIÓN &nbsp; TÉCNICA</div>
    <table class="general-table">
        @foreach($tecnica as $label => $value)
        <tr>
            <td class="general-label">{{ $label }}</td>
            <td>{{ $value ?: '-' }}</td>
        </tr>
        @endforeach
    </table>

    <div class="info-section-title">INFORMACIÓN &nbsp; GENERAL</div>
    <table class="general-table">
        @foreach($general as $label => $value)
        <tr>
            <td class="general-label">{{ $label }}</td>
            <td>{{ $value ?: '-' }}</td>
        </tr>
        @endforeach
    </table>

    @if($children->count() > 0)
    <table class="products-table">
        <thead>
            <tr>
                <th>LED</th>
                <th>POTENCIA</th>
                <th>ÁNGULO</th>
                <th>COLOR (K)</th>
                <th>FLUJO</th>
                <th>EFICIENCIA</th>
                <th>DIM</th>
                <th>DRIVER</th>
                <th>ARTÍCULO</th>
            </tr>
        </thead>
        <tbody>
            @foreach($children as $child)
                @php
                    $cd = $child->pimcore_data ?? [];
                @endphp
                <tr>
                    <td>{{ $cd['Tech'] ?? '' }}</td>
                    <td>{{ isset($cd['power']) ? $cd['power'] . 'W' : '' }}</td>
                    <td>{{ $cd['angle'] ?? '' }}</td>
                    <td>{{ $cd['colorK'] ?? '' }}</td>
                    <td>{{ isset($cd['flux']) ? $cd['flux'] . ' lm' : '' }}</td>
                    <td>{{ isset($cd['lmW']) ? $cd['lmW'] . ' lm/W' : '' }}</td>
                    <td>{{ $cd['control'] ?? '' }}</td>
                    <td>{{ isset($cd['driverBrand']) ? $cd['driverBrand'] . ' ' . ($cd['driverModel'] ?? '') : '' }}</td>
                    <td>{{ $cd['code'] ?? $child->code ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif



    <div class="footer-area">
        <div class="footer-line">
            <table class="footer-table">
                <tr>
                    <td class="footer-left">
                        www.ideailuminacion.com.ar
                    </td>
                    <td class="footer-center">
                        IDEA se reserva el derecho de modificar las especificaciones técnicas de sus productos, que
                        sirvan para su mejora o correspondan a variaciones de las disposiciones legales. Para
                        comprobar la información actualizada visite nuestra página web www.ideailuminacion.com.ar
                    </td>
                    <td class="footer-right">
                        {{ date('d-m-Y') }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

</body>
</html>

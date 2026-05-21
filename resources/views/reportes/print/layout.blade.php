<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo', 'Reporte') · {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        @page { margin: 18mm 14mm; }
        body {
            font-family: 'DejaVu Sans', 'Segoe UI', sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 0;
        }

        .doc-header {
            border-bottom: 3px solid #ea580c;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .doc-header table { width: 100%; border-collapse: collapse; }
        .doc-header .marca { font-size: 18px; font-weight: 700; color: #1f2937; line-height: 1.1; }
        .doc-header .sub { font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; }
        .doc-header .titulo-rep { font-size: 16px; font-weight: 700; color: #ea580c; text-align: right; }
        .doc-header .meta { font-size: 10px; color: #6b7280; text-align: right; }

        h3.section-title {
            font-size: 13px;
            color: #1f2937;
            border-left: 4px solid #ea580c;
            padding-left: 8px;
            margin: 16px 0 8px;
        }

        .filtros {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 4px;
            padding: 8px 12px;
            margin-bottom: 12px;
            font-size: 10px;
        }
        .filtros strong { color: #1f2937; }

        .resumen {
            display: table;
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }
        .resumen .box {
            display: table-cell;
            text-align: center;
            border: 1px solid #e5e7eb;
            padding: 10px;
            background: #fff7ed;
        }
        .resumen .box .label { font-size: 9px; text-transform: uppercase; color: #92400e; letter-spacing: 1px; }
        .resumen .box .value { font-size: 16px; font-weight: 700; color: #ea580c; }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        table.data th {
            background: #1f2937;
            color: #fff;
            padding: 7px 6px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }
        table.data td {
            padding: 6px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 10.5px;
        }
        table.data tr:nth-child(even) td { background: #f9fafb; }
        table.data tr.anulado td { color: #9ca3af; text-decoration: line-through; }
        table.data tfoot td { font-weight: 700; background: #fef3c7; border-top: 2px solid #ea580c; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }

        .badge {
            display: inline-block; padding: 2px 6px;
            border-radius: 8px; font-size: 9px; font-weight: 600;
            border: 1px solid #e5e7eb;
        }
        .badge-success { background: #d1fae5; color: #065f46; border-color: #a7f3d0; }
        .badge-warn    { background: #fef3c7; color: #92400e; border-color: #fde68a; }
        .badge-danger  { background: #fee2e2; color: #991b1b; border-color: #fecaca; }
        .badge-info    { background: #dbeafe; color: #1e40af; border-color: #bfdbfe; }
        .badge-secondary { background: #e5e7eb; color: #374151; }

        .doc-footer {
            position: fixed;
            bottom: -14mm; left: 0; right: 0;
            text-align: center;
            font-size: 9px; color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 4px;
        }

        .toolbar {
            position: sticky; top: 0;
            background: #1f2937; color: #fff;
            padding: 10px 16px;
            display: flex; justify-content: space-between; align-items: center;
            margin: -18mm -14mm 14px;
        }
        .toolbar button, .toolbar a {
            background: #ea580c; color: #fff; border: none;
            padding: 7px 14px; border-radius: 6px;
            font-size: 12px; cursor: pointer; text-decoration: none;
            font-weight: 600;
        }
        .toolbar button:hover, .toolbar a:hover { background: #c2410c; }
        .toolbar .btn-light { background: #f3f4f6; color: #1f2937; }
        .toolbar .btn-light:hover { background: #e5e7eb; }

        @media print {
            .toolbar { display: none !important; }
            body { background: #fff; }
        }
    </style>
</head>
<body>

@unless(($modo ?? 'print') === 'pdf')
<div class="toolbar">
    <strong><i></i> {{ config('app.name') }} · @yield('titulo') </strong>
    <div>
        <a href="javascript:history.back()" class="btn-light">← Volver</a>
        <button onclick="window.print()">🖨 Imprimir</button>
    </div>
</div>
@endunless

<div class="doc-header">
    <table>
        <tr>
            <td style="width: 60%;">
                <div class="marca">🥟 {{ config('app.name') }}</div>
                <div class="sub">Sistema POS · Reportes</div>
            </td>
            <td style="width: 40%; vertical-align: top;">
                <div class="titulo-rep">@yield('titulo')</div>
                <div class="meta">Generado: {{ now()->format('d/m/Y H:i') }} · Por: {{ auth()->user()?->usuario ?? 'sistema' }}</div>
            </td>
        </tr>
    </table>
</div>

@yield('contenido')

<div class="doc-footer">
    {{ config('app.name') }} — Reporte generado automáticamente · {{ now()->format('d/m/Y H:i') }}
</div>

@unless(($modo ?? 'print') === 'pdf')
<script>
    // Auto-imprimir si viene con ?auto=1
    if (new URLSearchParams(location.search).get('auto') === '1') {
        setTimeout(() => window.print(), 350);
    }
</script>
@endunless

</body>
</html>

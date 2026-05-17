<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #111827;
            margin: 28px;
        }

        .header {
            background: #005BAC;
            color: #ffffff;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
        }

        .header p {
            margin: 6px 0 0 0;
            font-size: 12px;
        }

        .summary {
            width: 100%;
            margin-bottom: 18px;
            border-collapse: collapse;
        }

        .summary td {
            width: 25%;
            border: 1px solid #D9E1EA;
            padding: 10px;
            vertical-align: top;
        }

        .label {
            color: #64748B;
            font-size: 10px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .value {
            margin-top: 5px;
            font-size: 16px;
            font-weight: bold;
        }

        h2 {
            font-size: 15px;
            margin: 20px 0 8px 0;
            color: #0F172A;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }

        th {
            background: #F3F7FC;
            color: #334155;
            font-size: 10px;
            text-transform: uppercase;
            text-align: left;
            padding: 8px;
            border: 1px solid #D9E1EA;
        }

        td {
            padding: 8px;
            border: 1px solid #D9E1EA;
            vertical-align: top;
        }

        .right {
            text-align: right;
        }

        .muted {
            color: #64748B;
            font-size: 10px;
        }

        .footer {
            margin-top: 25px;
            font-size: 10px;
            color: #64748B;
            text-align: center;
        }
    </style>
</head>
<body>

    @php
        $formatDateTime = function ($date) {
            if (! $date) {
                return 'Sin fecha';
            }

            return $date->timezone(config('app.timezone'))->format('d/m/Y H:i');
        };
    @endphp

    <div class="header">
        <h1>{{ $title }}</h1>
        <p>
            Periodo: Del {{ $formatDateTime($startDate) }} al {{ $formatDateTime($endDate) }}
        </p>
        <p>
            Generado el {{ now()->timezone(config('app.timezone'))->format('d/m/Y H:i') }}
        </p>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="label">Total vendido</div>
                <div class="value">${{ number_format($totalSales, 2) }}</div>
            </td>

            <td>
                <div class="label">Número de ventas</div>
                <div class="value">{{ $salesCount }}</div>
            </td>

            <td>
                <div class="label">Productos vendidos</div>
                <div class="value">{{ $totalProductsSold }}</div>
            </td>

            <td>
                <div class="label">Ticket promedio</div>
                <div class="value">${{ number_format($averageTicket, 2) }}</div>
            </td>
        </tr>
    </table>

    <h2>Ventas del periodo</h2>

    <table>
        <thead>
            <tr>
                <th>Folio</th>
                <th>Fecha</th>
                <th>Usuario</th>
                <th class="right">Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($sales as $sale)
                <tr>
                    <td>{{ $sale->folio }}</td>
                    <td>{{ $formatDateTime($sale->sold_at) }}</td>
                    <td>{{ $sale->user?->name ?? 'Usuario no disponible' }}</td>
                    <td class="right">${{ number_format($sale->total, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        No hay ventas registradas en este periodo.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2>Productos más vendidos</h2>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>ID</th>
                <th class="right">Cantidad</th>
                <th class="right">Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($topProducts as $product)
                <tr>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->product_sku ?? 'Sin ID' }}</td>
                    <td class="right">{{ $product->total_quantity }}</td>
                    <td class="right">${{ number_format($product->total_sold, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">
                        No hay productos vendidos en este periodo.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Reporte generado desde TuzoRefas.
    </div>

</body>
</html>
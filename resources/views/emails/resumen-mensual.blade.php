<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen Mensual de Gastos</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937; line-height: 1.5;">
    <h2>Resumen de Gastos — {{ $mesNombre }}</h2>
    <p>Hola <strong>{{ $user->name }}</strong>, aquí tienes el detalle de tus gastos registrados durante <strong>{{ $mesNombre }}</strong>:</p>

    @if ($gastos->isEmpty())
        <p>No registraste gastos en este periodo.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse; border-color: #d1d5db;">
            <thead>
                <tr style="background-color: #f3f4f6; text-align: left;">
                    <th>Fecha</th>
                    <th>Descripción</th>
                    <th>Forma de pago</th>
                    <th>Categorías</th>
                    <th style="text-align: right;">Monto</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($gastos as $gasto)
                    <tr>
                        <td>{{ $gasto->fecha->format('Y-m-d') }}</td>
                        <td>{{ $gasto->descripcion }}</td>
                        <td>{{ ucfirst($gasto->forma_pago) }}</td>
                        <td>{{ $gasto->categorias->pluck('clasificacion')->implode(', ') }}</td>
                        <td style="text-align: right;">${{ number_format($gasto->monto, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background-color: #f9fafb; font-weight: bold;">
                    <td colspan="4" style="text-align: right;">Total del mes:</td>
                    <td style="text-align: right;">${{ number_format($total, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    @endif
</body>
</html>
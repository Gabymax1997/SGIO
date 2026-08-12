<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Orden de Entrega / Remito</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; color: #000; }
        h1, h2, h3, p { margin: 0; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { font-size: 18px; letter-spacing: 1px; }
        .info { width: 100%; margin-bottom: 20px; }
        .info td { vertical-align: top; padding: 4px 0; }
        .info .label { width: 170px; font-weight: bold; }
        .table-container { width: 100%; margin-bottom: 20px; }
        .table-container table { border-collapse: collapse; width: 100%; }
        .table-container th, .table-container td { border: 1px solid #333; padding: 8px; text-align: left; }
        .table-container th { background: #f2f2f2; }
        .observaciones { margin-bottom: 24px; }
        .footer-section { margin-top: 16px; }
        .footer-section h3 { margin-bottom: 8px; font-size: 14px; }
        .signature-block { margin-top: 12px; }
        .signature-line { width: 100%; border-bottom: 1px dotted #333; margin: 24px 0 8px; height: 1px; }
        .footer-row { display: flex; justify-content: space-between; margin-top: 16px; }
        .footer-box { width: 48%; }
        .footer-box p { margin: 2px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>ORDEN DE ENTREGA / REMITO</h1>
    </div>

    <table class="info">
        <tr>
            <td class="label">NÚMERO DE ORDEN:</td>
            <td>{{ $cabecera->nro_comprobante ?? '' }}</td>
            <td class="label">FECHA DE PEDIDO:</td>
            <td>{{ $fechaPedido ? \Carbon\Carbon::parse($fechaPedido)->format('d/m/Y') : '' }}</td>
        </tr>
        <tr>
            <td class="label">FECHA DE EMISIÓN:</td>
            <td>{{ $cabecera->fecha_envio ? \Carbon\Carbon::parse($cabecera->fecha_envio)->format('d/m/Y') : '' }}</td>
            <td class="label">AUTORIZA:</td>
            <td>{{ $usuario }}</td>
        </tr>
        <tr>
            <td class="label">DATOS DEL CENTRO DE SALUD:</td>
            <td colspan="3">{{ $servicio->nombre ?? '' }}</td>
        </tr>
        <tr>
            <td class="label">Localidad:</td>
            <td>{{ $servicio->localidad ?? '' }}</td>
            <td class="label">Teléfono:</td>
            <td>{{ $servicio->telefono ?? '' }}</td>
        </tr>
    </table>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 10%;">#</th>
                    <th style="width: 50%;">PRODUCTO</th>
                    <th style="width: 25%;">DETALLE</th>
                    <th style="width: 15%;">CANTIDAD</th>
                </tr>
            </thead>
            <tbody>
                @forelse($envios as $index => $envio)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $envio->producto }}</td>
                        <td>{{ $envio->detalle }}</td>
                        <td>{{ $envio->cantidad }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;">No hay insumos asociados a este envío.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="observaciones">
        <strong>OBSERVACIONES:</strong>
        <div class="signature-line"></div>
    </div>

    <div class="footer-section">
        <h3>RETIRO DE LA DIRECCIÓN DE ODONTOLOGÍA</h3>
        <div class="signature-block">
            <p>Entrega: (firma y aclaración)</p>
            <div class="signature-line"></div>
        </div>
        <div class="signature-block">
            <p>Retira: (firma y aclaración)</p>
            <div class="signature-line"></div>
        </div>
        <p>FECHA: ____________________________</p>
    </div>

    <div class="footer-section">
        <h3>RECIBO DEL CENTRO DE SALUD</h3>
        <p>Observaciones:</p>
        <div class="signature-line"></div>
        <div class="footer-row">
            <div class="footer-box">
                <p>Entrega:</p>
                <div class="signature-line"></div>
            </div>
            <div class="footer-box" style="text-align:right;">
                <p>FECHA:</p>
                <div class="signature-line"></div>
            </div>
        </div>
        <p>(Firma, aclaración, DNI, y fecha)</p>
    </div>
</body>
</html>

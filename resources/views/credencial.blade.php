<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Credencial - {{ $competidor->nombre_completo }}</title>
    <style>
        @page {
            size: 90mm 130mm;
            margin: 0;
        }
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            background-color: #09090b;
            /* Forzamos sans-serif nativo de DomPDF para evitar fuentes con serifas */
            font-family: 'Helvetica', 'Arial', sans-serif; 
        }
        .wrapper {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            padding: 15px;
            background-color: #09090b;
            box-sizing: border-box;
        }
        .ticket-container {
            border: 1px solid #27272a; /* zinc-800 */
            border-radius: 8px;
            padding: 14px;
            height: 97%; 
            background-color: #18181b; /* zinc-900 */
            position: relative;
            box-sizing: border-box;
        }
        .header {
            text-align: center;
            border-bottom: 1px solid #27272a;
            padding-bottom: 8px;
            margin-bottom: 15px;
        }
        .header-title {
            font-size: 14px;
            text-transform: uppercase;
            color: #a1a1aa; /* zinc-400 */
            margin: 0;
            font-weight: bold;
            letter-spacing: 1px;
        }
        
        /* Sección del código QR centrada y destacada */
        .qr-section {
            text-align: center;
            margin-bottom: 15px;
        }
        .qr-box {
            background-color: #ffffff;
            padding: 8px;
            display: inline-block;
            border-radius: 6px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .qr-image {
            width: 125px;
            height: 125px;
            vertical-align: middle;
        }

        /* Detalles del competidor alineados perfectamente en tabla pura */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        .info-row td {
            padding-bottom: 6px;
            font-size: 11.5px;
            vertical-align: top;
        }
        .info-label {
            color: #a1a1aa; /* zinc-400 */
            font-weight: bold;
            width: 85px;
        }
        .info-value {
            color: #ffffff;
            font-weight: normal;
        }
        .info-name {
            font-size: 13.5px;
            font-weight: bold;
            color: #ffffff;
        }

        /* Bloque de pesos */
        .weight-grid {
            margin-top: 10px;
            background-color: #09090b;
            border: 1px solid #27272a;
            border-radius: 6px;
            padding: 8px;
        }
        .weight-table {
            width: 100%;
            border-collapse: collapse;
        }
        .weight-label {
            font-size: 8.5px;
            color: #71717a; /* zinc-500 */
            text-transform: uppercase;
            padding-bottom: 3px;
        }
        .weight-value {
            font-size: 13px;
            font-weight: bold;
        }
        .weight-value.inscrito {
            color: #e4e4e7;
        }
        .weight-value.bascula {
            color: #10b981; /* Esmeralda */
        }
        
        .footer-uuid {
            position: absolute;
            bottom: 12px;
            left: 0;
            right: 0;
            text-align: center;
            font-family: monospace;
            font-size: 8.5px;
            color: #52525b; /* zinc-600 */
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <div class="ticket-container">
            
            {{-- Encabezado --}}
            <div class="header">
                <h2 class="header-title">Ficha del Atleta</h2>
            </div>

            {{-- SECCIÓN DEL CÓDIGO QR --}}
            <div class="qr-section">
                <div class="qr-box">
                    @if(!empty($competidor->qr_imagen_path) && file_exists(storage_path('app/public/'.$competidor->qr_imagen_path)))
                        <img class="qr-image" src="data:image/png;base64,{{ base64_encode(file_get_contents(storage_path('app/public/'.$competidor->qr_imagen_path))) }}" alt="QR">
                    @else
                        <div style="width:125px; height:125px; background:#e4e4e7; color:#000; font-size:10px; text-align:center; padding-top:55px; box-sizing:border-box;">[QR NO ENCONTRADO]</div>
                    @endif
                </div>
            </div>

            {{-- DATOS DEL ATLETA ESTRUCTURADOS --}}
            <table class="info-table">
                <tr class="info-row">
                    <td class="info-label">Nombre:</td>
                    <td class="info-value info-name">{{ $competidor->nombre_completo }}</td>
                </tr>
                <tr class="info-row">
                    <td class="info-label">Escuela:</td>
                    <td class="info-value">{{ $competidor->institucion->nombre ?? 'Independiente' }}</td>
                </tr>
                <tr class="info-row">
                    <td class="info-label">Grado / Cinta:</td>
                    <td class="info-value">{{ $competidor->nivel_grado ?? 'N/A' }}</td> 
                </tr>
                <tr class="info-row">
                    <td class="info-label">Categoría:</td>
                    <td class="info-value" style="text-transform: capitalize;">{{ $competidor->categoria->nombre ?? 'Sin asignar' }}</td>
                </tr>
            </table>

            {{-- GRID DE PESOS --}}
            <div class="weight-grid">
                <table class="weight-table">
                    <tr>
                        <td class="weight-label" style="width: 50%;">Peso Inscrito</td>
                        <td class="weight-label" style="width: 50%;">Peso en Báscula</td>
                    </tr>
                    <tr>
                        <td class="weight-value inscrito">
                            {{ number_format($competidor->peso_registrado ?? $competidor->peso_inscrito ?? 0, 2) }} kg
                        </td>
                        <td class="weight-value bascula">
                            {{ $competidor->peso_bascula ?? $competidor->peso_oficial ? number_format($competidor->peso_bascula ?? $competidor->peso_oficial, 2) . ' kg' : '--.-- kg' }}
                        </td>
                    </tr>
                </table>
            </div>

            {{-- FOOTER UUID --}}
            <div class="footer-uuid">
                UUID: {{ strtoupper($competidor->qr_uuid ?? substr($competidor->id, 0, 8)) }}
            </div>
            
        </div>
    </div>

</body>
</html>
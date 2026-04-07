<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud #{{ $submission->id }}</title>
    <style>
        body { margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; }
        .wrapper { max-width: 680px; margin: 0 auto; padding: 32px 16px; }
        .card { background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; margin-bottom: 20px; }
        .card-header { background: #0f172a; color: #ffffff; padding: 24px 28px; }
        .card-header h1 { margin: 0 0 4px; font-size: 22px; font-weight: 700; }
        .card-header p { margin: 0; font-size: 14px; color: #94a3b8; }
        .card-body { padding: 24px 28px; }
        .section { margin-bottom: 24px; }
        .section:last-child { margin-bottom: 0; }
        .section-title { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; margin: 0 0 12px; padding-bottom: 8px; border-bottom: 2px solid #f1f5f9; }
        .field { margin-bottom: 8px; font-size: 14px; line-height: 1.5; }
        .field-label { color: #64748b; }
        .field-value { color: #0f172a; font-weight: 500; }
        .text-block { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; font-size: 14px; line-height: 1.6; color: #334155; white-space: pre-wrap; }
        .partner-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px 16px; margin-bottom: 10px; }
        .partner-card:last-child { margin-bottom: 0; }
        .partner-name { font-weight: 600; color: #0f172a; margin-bottom: 6px; font-size: 14px; }
        .partner-detail { font-size: 13px; color: #475569; margin-bottom: 2px; }
        .capital-table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .capital-table th { text-align: left; padding: 8px 12px; background: #f1f5f9; color: #475569; font-weight: 600; font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em; }
        .capital-table td { padding: 8px 12px; border-bottom: 1px solid #f1f5f9; color: #334155; }
        .capital-table .text-right { text-align: right; }
        .message-box { background: #fffbeb; border: 1px solid #fde68a; border-radius: 8px; padding: 14px 16px; font-size: 14px; color: #92400e; line-height: 1.5; margin-bottom: 24px; }
        .message-label { font-weight: 600; margin-bottom: 4px; }
        .doc-list { list-style: none; padding: 0; margin: 0; }
        .doc-item { font-size: 13px; color: #475569; padding: 6px 0; border-bottom: 1px solid #f1f5f9; }
        .doc-item:last-child { border-bottom: none; }
        .doc-icon { color: #94a3b8; margin-right: 6px; }
        .footer { text-align: center; padding: 16px; font-size: 12px; color: #94a3b8; }
        .badge { display: inline-block; font-size: 12px; font-weight: 600; padding: 3px 10px; border-radius: 999px; }
        .badge-info { background: #e0f2fe; color: #0369a1; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <div class="card-header">
                <h1>Solicitud #{{ $submission->id }}</h1>
                <p>Enviado desde Legal Flow &mdash; {{ now()->format('d/m/Y H:i') }}</p>
            </div>

            <div class="card-body">
                @if($extraMessage)
                    <div class="message-box">
                        <div class="message-label">Mensaje del equipo:</div>
                        {{ $extraMessage }}
                    </div>
                @endif

                {{-- Client info --}}
                <div class="section">
                    <div class="section-title">Datos del cliente</div>
                    <div class="field"><span class="field-label">Nombre:</span> <span class="field-value">{{ $clientName }}</span></div>
                    <div class="field"><span class="field-label">Email:</span> <span class="field-value">{{ $clientEmail }}</span></div>
                    @if(!empty($formData['proyectoNombre']))
                        <div class="field"><span class="field-label">Proyecto:</span> <span class="field-value">{{ $formData['proyectoNombre'] }}</span></div>
                    @endif
                    <div class="field"><span class="field-label">Fecha de envío:</span> <span class="field-value">{{ $submission->submitted_at?->format('d/m/Y H:i') ?? 'N/A' }}</span></div>
                </div>

                {{-- Company info --}}
                <div class="section">
                    <div class="section-title">Información de la empresa</div>
                    @if(!empty($formData['nombre1']))
                        <div class="field"><span class="field-label">Denominación 1:</span> <span class="field-value">{{ $formData['nombre1'] }}</span></div>
                    @endif
                    @if(!empty($formData['nombre2']))
                        <div class="field"><span class="field-label">Denominación 2:</span> <span class="field-value">{{ $formData['nombre2'] }}</span></div>
                    @endif
                    @if(!empty($formData['nombre3']))
                        <div class="field"><span class="field-label">Denominación 3:</span> <span class="field-value">{{ $formData['nombre3'] }}</span></div>
                    @endif
                    @if(!empty($formData['tipoSociedad']))
                        <div class="field"><span class="field-label">Tipo de sociedad:</span> <span class="field-value">{{ $formData['tipoSociedad'] }}</span></div>
                    @endif
                    @if(!empty($formData['domicilio']))
                        <div class="field"><span class="field-label">Domicilio:</span> <span class="field-value">{{ $formData['domicilio'] }}</span></div>
                    @endif
                    @if(!empty($formData['duracion']))
                        <div class="field"><span class="field-label">Duración:</span> <span class="field-value">{{ $formData['duracion'] }}</span></div>
                    @endif
                </div>

                {{-- Activity --}}
                @if(!empty($formData['actividadPrincipal']) || !empty($formData['objetoSocial']))
                    <div class="section">
                        <div class="section-title">Actividad de la empresa</div>
                        @if(!empty($formData['actividadPrincipal']))
                            <div class="field"><span class="field-label">Actividad principal:</span> <span class="field-value">{{ $formData['actividadPrincipal'] }}</span></div>
                        @endif
                        @if(!empty($formData['giroEspecifico']))
                            <div class="field"><span class="field-label">Giro específico:</span> <span class="field-value">{{ $formData['giroEspecifico'] }}</span></div>
                        @endif
                        @if(!empty($formData['objetoSocial']))
                            <div class="field"><span class="field-label">Objeto social:</span></div>
                            <div class="text-block">{{ $formData['objetoSocial'] }}</div>
                        @endif
                    </div>
                @endif

                {{-- Capital --}}
                @if(!empty($formData['capitalTotal']) || !empty($formData['capitalRows']))
                    <div class="section">
                        <div class="section-title">Capital social</div>
                        @if(!empty($formData['capitalTotal']))
                            <div class="field"><span class="field-label">Capital total:</span> <span class="field-value">${{ number_format((float)($formData['capitalTotal'] ?? 0), 2) }} MXN</span></div>
                        @endif
                        @if(!empty($formData['capitalMinFijo']))
                            <div class="field"><span class="field-label">Capital mínimo fijo:</span> <span class="field-value">${{ number_format((float)($formData['capitalMinFijo'] ?? 0), 2) }} MXN</span></div>
                        @endif
                        @if(!empty($formData['valorParte']))
                            <div class="field"><span class="field-label">Valor por parte social:</span> <span class="field-value">${{ number_format((float)($formData['valorParte'] ?? 0), 2) }} MXN</span></div>
                        @endif

                        @if(!empty($formData['capitalRows']))
                            <table class="capital-table" style="margin-top: 12px;">
                                <thead>
                                    <tr>
                                        <th>Socio</th>
                                        <th class="text-right">Partes</th>
                                        <th class="text-right">Valor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($formData['capitalRows'] as $row)
                                        <tr>
                                            <td>{{ $row['nombre'] ?? 'N/A' }}</td>
                                            <td class="text-right">{{ $row['partes'] ?? 0 }}</td>
                                            <td class="text-right">${{ number_format((float)($row['valor'] ?? 0), 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                @endif

                {{-- Partners --}}
                @if(!empty($formData['socios']))
                    <div class="section">
                        <div class="section-title">Socios ({{ count($formData['socios']) }})</div>
                        @foreach($formData['socios'] as $idx => $socio)
                            <div class="partner-card">
                                <div class="partner-name">Socio {{ $idx + 1 }}: {{ $socio['nombre'] ?? 'Sin nombre' }}</div>
                                @if(!empty($socio['tipo']))
                                    <div class="partner-detail"><span class="field-label">Tipo:</span> {{ $socio['tipo'] }}</div>
                                @endif
                                @if(!empty($socio['estadoCivil']))
                                    <div class="partner-detail"><span class="field-label">Estado civil:</span> {{ $socio['estadoCivil'] }}</div>
                                @endif
                                @if(!empty($socio['ocupacion']))
                                    <div class="partner-detail"><span class="field-label">Ocupación:</span> {{ $socio['ocupacion'] }}</div>
                                @endif
                                @if(!empty($socio['lugarNacimiento']))
                                    <div class="partner-detail"><span class="field-label">Lugar de nacimiento:</span> {{ $socio['lugarNacimiento'] }}</div>
                                @endif
                                @if(!empty($socio['direccion']))
                                    <div class="partner-detail"><span class="field-label">Dirección:</span> {{ $socio['direccion'] }}</div>
                                @endif
                                @if(!empty($socio['email']))
                                    <div class="partner-detail"><span class="field-label">Email:</span> {{ $socio['email'] }}</div>
                                @endif
                                @if(!empty($socio['telefono']))
                                    <div class="partner-detail"><span class="field-label">Teléfono:</span> {{ $socio['telefono'] }}</div>
                                @endif
                                @if(!empty($socio['rfc']))
                                    <div class="partner-detail"><span class="field-label">RFC:</span> {{ $socio['rfc'] }}</div>
                                @endif
                                @if(!empty($socio['curp']))
                                    <div class="partner-detail"><span class="field-label">CURP:</span> {{ $socio['curp'] }}</div>
                                @endif
                                @if(!empty($socio['documentos']))
                                    <div style="margin-top: 8px;">
                                        <span class="field-label" style="font-size: 12px;">Documentos referenciados:</span>
                                        <ul class="doc-list">
                                            @foreach($socio['documentos'] as $docKey => $docVal)
                                                @if(is_array($docVal) && !empty($docVal['fileName']))
                                                    <li class="doc-item"><span class="doc-icon">&#128196;</span> {{ $docVal['fileName'] }}</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Administration --}}
                @if(!empty($formData['adminTipo']))
                    <div class="section">
                        <div class="section-title">Administración</div>
                        <div class="field">
                            <span class="field-label">Tipo:</span>
                            <span class="field-value">{{ $formData['adminTipo'] === 'unico' ? 'Administrador único' : 'Consejo de administración' }}</span>
                        </div>

                        @if($formData['adminTipo'] === 'unico' && !empty($formData['adminUnicoNombre']))
                            <div class="field"><span class="field-label">Administrador:</span> <span class="field-value">{{ $formData['adminUnicoNombre'] }}</span></div>
                        @endif

                        @if(!empty($formData['representantes']))
                            <div style="margin-top: 10px;">
                                <span class="field-label" style="font-size: 13px; font-weight: 600;">Representantes legales:</span>
                                @foreach($formData['representantes'] as $rep)
                                    <div class="partner-detail">&#8226; {{ $rep['nombre'] ?? 'Sin nombre' }}@if(!empty($rep['poderes'])) &mdash; Poderes: {{ implode(', ', $rep['poderes']) }}@endif</div>
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($formData['consejoIntegrantes']))
                            <div style="margin-top: 10px;">
                                <span class="field-label" style="font-size: 13px; font-weight: 600;">Consejo de administración:</span>
                                @foreach($formData['consejoIntegrantes'] as $integ)
                                    <div class="partner-detail">&#8226; {{ $integ['nombre'] ?? 'Sin nombre' }}@if(!empty($integ['cargo'])) ({{ $integ['cargo'] }})@endif</div>
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($formData['comisarios']))
                            <div style="margin-top: 10px;">
                                <span class="field-label" style="font-size: 13px; font-weight: 600;">Comisarios:</span>
                                @foreach($formData['comisarios'] as $com)
                                    <div class="partner-detail">&#8226; {{ $com['nombre'] ?? 'Sin nombre' }}</div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="footer">
            <p>Este correo fue enviado automáticamente desde <strong>Legal Flow</strong>.</p>
            <p>Para responder, utilice la función Responder de su cliente de correo.</p>
        </div>
    </div>
</body>
</html>

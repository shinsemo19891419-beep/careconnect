<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>CareConnect Clinical Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.5;
            color: #1e293b;
            background: #fff;
        }

        .page {
            page-break-after: always;
            padding: 40px;
        }

        .page:last-child {
            page-break-after: avoid;
        }

        /* Header */
        .header {
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 3px solid #6366f1;
            margin-bottom: 25px;
        }

        .header .logo {
            font-size: 22px;
            font-weight: 800;
            color: #6366f1;
            letter-spacing: -0.5px;
        }

        .header .logo-sub {
            font-size: 9px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-top: 2px;
        }

        .header .report-title {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-top: 12px;
        }

        .header .report-subtitle {
            font-size: 10px;
            font-weight: 600;
            color: #64748b;
            margin-top: 4px;
        }

        /* Patient Info */
        .patient-info-label {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94a3b8;
            font-weight: 700;
        }

        .patient-info-value {
            font-weight: 700;
            color: #1e293b;
            font-size: 11px;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-stable {
            background: #dcfce7;
            color: #166534;
        }

        .status-attention {
            background: #fef3c7;
            color: #92400e;
        }

        .status-critical {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Section Title */
        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: #6366f1;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #e0e7ff;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Summary Boxes */
        .summary-box {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            background: #fafafe;
            border-left: 4px solid #6366f1;
        }

        .summary-box-clinical {
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            background: #f0f9ff;
            border-left: 4px solid #0284c7;
        }

        .summary-text {
            font-size: 11px;
            line-height: 1.6;
            color: #334155;
        }

        .key-finding {
            padding: 4px 0;
            border-bottom: 1px dotted #e2e8f0;
            font-size: 10px;
            color: #334155;
        }

        .key-finding:last-child {
            border-bottom: none;
        }

        .finding-label {
            font-weight: 700;
            color: #1e293b;
        }

        /* Tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th {
            background: #6366f1;
            color: #fff;
            padding: 8px 10px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 700;
        }

        td {
            padding: 7px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 10px;
        }

        tr:nth-child(even) td {
            background: #f8fafc;
        }

        /* Vitals Table Status Colors */
        .val-normal {
            color: #166534;
            font-weight: 700;
        }

        .val-warning {
            color: #92400e;
            font-weight: 700;
        }

        .val-critical {
            color: #991b1b;
            font-weight: 700;
        }

        /* Trend Indicators */
        .trend-improving {
            color: #166534;
            font-weight: 700;
        }

        .trend-declining {
            color: #991b1b;
            font-weight: 700;
        }

        .trend-stable {
            color: #64748b;
            font-weight: 600;
        }

        /* Footer */
        .footer {
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            margin-top: 20px;
        }

        /* Highlight Chips */
        .chip {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 9px;
            font-weight: 600;
            margin: 2px 3px;
        }

        .chip-info {
            background: #dbeafe;
            color: #1e40af;
        }

        .chip-success {
            background: #dcfce7;
            color: #166534;
        }

        .chip-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .chip-danger {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>

    {{-- ===== PAGE 1: Executive Summary + Physician Handover ===== --}}
    <div class="page">
        <!-- Header with Executive Summary Title -->
        <div class="header">
            <div class="logo">⊕ CareConnect</div>
            <div class="logo-sub">Clinical Health Report</div>
            <div class="report-title">
                {{ $report['ai_summary']['executive_summary']['title'] ?? 'Longitudinal Assessment Report' }}</div>
            @if(!empty($report['ai_summary']['executive_summary']['subtitle']))
                <div class="report-subtitle">{{ $report['ai_summary']['executive_summary']['subtitle'] }}</div>
            @endif
        </div>

        <!-- Patient Information -->
        <table style="margin-bottom: 20px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc;">
            <tr>
                <td style="border-bottom: 1px solid #e2e8f0; background: none;">
                    <span class="patient-info-label">Patient Name</span><br>
                    <span class="patient-info-value">{{ $patientProfile->patient_full_name }}</span>
                </td>
                <td style="border-bottom: 1px solid #e2e8f0; background: none;">
                    <span class="patient-info-label">Patient ID</span><br>
                    <span class="patient-info-value">{{ $patientProfile->uid }}</span>
                </td>
                <td style="border-bottom: 1px solid #e2e8f0; background: none;">
                    <span class="patient-info-label">Age / Gender</span><br>
                    <span class="patient-info-value">{{ $patientProfile->age ?? 'N/A' }} yrs /
                        {{ ucfirst($patientProfile->gender ?? 'N/A') }}</span>
                </td>
            </tr>
            <tr>
                <td style="background: none;">
                    <span class="patient-info-label">Observation Period</span><br>
                    <span class="patient-info-value">{{ $report['period']['start'] }} — {{ $report['period']['end'] }}
                        ({{ $report['period']['days'] }} days)</span>
                </td>
                <td style="background: none;">
                    <span class="patient-info-label">Assigned Nurse</span><br>
                    <span class="patient-info-value">{{ $nurseName }}</span>
                </td>
                <td style="background: none;">
                    <span class="patient-info-label">Generated</span><br>
                    <span class="patient-info-value">{{ $generatedAt }}</span>
                </td>
            </tr>
        </table>

        <!-- Overall Status -->
        <div style="text-align: center; margin-bottom: 20px;">
            <span class="status-badge status-{{ $report['ai_summary']['status'] }}">
                {{ $report['ai_summary']['executive_summary']['title'] ?? $report['ai_summary']['title'] }}
            </span>
        </div>

        <!-- Executive Summary -->
        <div class="section-title">Executive Summary</div>
        <div class="summary-box">
            <p class="summary-text">
                {{ $report['ai_summary']['executive_summary']['message'] ?? $report['ai_summary']['message'] }}</p>
        </div>

        <!-- Physician Handover / Clinical Summary -->
        <div class="section-title">{{ $report['ai_summary']['physician_handover']['title'] ?? 'Clinical Summary' }}
        </div>
        <div class="summary-box-clinical">
            <p class="summary-text">{{ $report['ai_summary']['physician_handover']['message'] ?? '' }}</p>
            @if(!empty($report['ai_summary']['physician_handover']['findings']))
                <div style="margin-top: 10px; padding-top: 8px; border-top: 1px solid #bae6fd;">
                    <div
                        style="font-size: 9px; font-weight: 700; color: #0284c7; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px;">
                        Key Findings</div>
                    @foreach($report['ai_summary']['physician_handover']['findings'] as $finding)
                        <div class="key-finding">
                            <span class="finding-label">{{ explode(':', $finding)[0] }}:</span>
                            {{ implode(':', array_slice(explode(':', $finding), 1)) }}
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Vitals Average Summary Table -->
        <div class="section-title">Vital Signs — Period Averages</div>
        <table>
            <tr>
                <th>Vital</th>
                <th>Average</th>
                <th>Min</th>
                <th>Max</th>
                <th>Readings</th>
                <th>Status</th>
                <th>Trend</th>
            </tr>
            @foreach($report['vitals'] as $key => $v)
                @if($v['count'] > 0)
                    <tr>
                        <td style="font-weight: 700;">{{ $v['label'] }}</td>
                        <td class="val-{{ $v['status'] }}">{{ $v['avg'] }} {{ $v['unit'] }}</td>
                        <td>{{ $v['min'] }} {{ $v['unit'] }}</td>
                        <td>{{ $v['max'] }} {{ $v['unit'] }}</td>
                        <td>{{ $v['count'] }}</td>
                        <td>
                            <span class="val-{{ $v['status'] }}">{{ ucfirst($v['status']) }}</span>
                        </td>
                        <td>
                            @php $trend = $report['trends'][$key] ?? null; @endphp
                            @if($trend)
                                <span class="trend-{{ $trend['direction'] }}">
                                    {{ $trend['arrow'] }} {{ $trend['change_pct'] }}%
                                    ({{ ucfirst($trend['direction']) }})
                                </span>
                            @else
                                <span class="trend-stable">— N/A</span>
                            @endif
                        </td>
                    </tr>
                @endif
            @endforeach
        </table>

        <div class="footer">
            CareConnect Health Report • Generated on {{ $generatedAt }} • This report is AI-generated for informational
            purposes only. Consult a physician for medical decisions.
        </div>
    </div>

    {{-- ===== PAGE 2: Detailed Analysis & Clinical Excursions ===== --}}
    <div class="page">
        <div class="header">
            <div class="logo">⊕ CareConnect</div>
            <div class="logo-sub">Detailed Vital Analysis</div>
        </div>

        <!-- Clinical Excursion Summary -->
        <div class="section-title">Clinical Excursions</div>
        <table>
            <tr>
                <th>Vital</th>
                <th>Excursions</th>
                <th>Total Readings</th>
                <th>Excursion Rate</th>
                <th>Sample Events</th>
            </tr>
            @foreach($report['alerts'] as $key => $alert)
                @if($alert['total_readings'] > 0)
                    <tr>
                        <td style="font-weight: 700;">{{ $alert['label'] }}</td>
                        <td
                            style="{{ $alert['excursion_count'] > 0 ? 'color: #991b1b; font-weight: 700;' : 'color: #166534; font-weight: 700;' }}">
                            {{ $alert['excursion_count'] }}
                        </td>
                        <td>{{ $alert['total_readings'] }}</td>
                        <td
                            style="{{ $alert['excursion_count'] > 0 ? 'color: #991b1b;' : 'color: #166534;' }} font-weight: 700;">
                            {{ $alert['total_readings'] > 0 ? round($alert['excursion_count'] / $alert['total_readings'] * 100, 1) : 0 }}%
                        </td>
                        <td style="font-size: 9px; color: #64748b;">
                            @foreach($alert['excursion_records'] as $br)
                                {{ $br['date'] }}: {{ $br['value'] }}{{ $loop->last ? '' : ' | ' }}
                            @endforeach
                            @if(empty($alert['excursion_records']))
                                None
                            @endif
                        </td>
                    </tr>
                @endif
            @endforeach
        </table>

        <!-- Trend Analysis Details -->
        <div class="section-title">Trend Analysis (First 25% vs Last 25%)</div>
        <table>
            <tr>
                <th>Vital</th>
                <th>Early Period Avg</th>
                <th>Late Period Avg</th>
                <th>Change</th>
                <th>Direction</th>
            </tr>
            @foreach($report['trends'] as $key => $trend)
                @php $vital = $report['vitals'][$key] ?? null; @endphp
                @if($vital && $vital['count'] > 0)
                    <tr>
                        <td style="font-weight: 700;">{{ $vital['label'] }}</td>
                        <td>{{ $trend['first_avg'] ?? '-' }} {{ $vital['unit'] }}</td>
                        <td>{{ $trend['last_avg'] ?? '-' }} {{ $vital['unit'] }}</td>
                        <td>{{ $trend['change_pct'] }}%</td>
                        <td>
                            <span class="trend-{{ $trend['direction'] }}">
                                {{ $trend['arrow'] }} {{ ucfirst($trend['direction']) }}
                            </span>
                        </td>
                    </tr>
                @endif
            @endforeach
        </table>

        <div class="footer">
            CareConnect Health Report • Page 2 — Detailed Analysis • Patient: {{ $patientProfile->patient_full_name }}
            ({{ $patientProfile->uid }})
        </div>
    </div>

    {{-- ===== PAGE 3: Health Log ===== --}}
    <div class="page">
        <div class="header">
            <div class="logo">⊕ CareConnect</div>
            <div class="logo-sub">Health Activity Log</div>
        </div>

        <div class="section-title">Chronological Health Records ({{ $report['record_count'] }} entries)</div>
        <table>
            <tr>
                <th>Date & Time</th>
                <th>BP</th>
                <th>HR</th>
                <th>SpO2</th>
                <th>Temp</th>
                <th>Sugar</th>
                <th>RR</th>
                <th>Pain</th>
                <th>Sleep</th>
            </tr>
            @foreach($report['records'] as $record)
                <tr>
                    <td style="white-space: nowrap; font-size: 9px;">
                        {{ \Carbon\Carbon::parse($record->log_timestamp)->format('M d, H:i') }}
                    </td>
                    <td>{{ $record->bp_systolic ?? '-' }}/{{ $record->bp_diastolic ?? '-' }}</td>
                    <td>{{ $record->pulse_rate ?? '-' }}</td>
                    <td>{{ $record->oxygen_saturation ?? '-' }}</td>
                    <td>{{ $record->body_temperature ?? '-' }}</td>
                    <td>{{ $record->blood_sugar_value ?? '-' }}</td>
                    <td>{{ $record->respiratory_rate ?? '-' }}</td>
                    <td>{{ $record->pain_level !== null ? $record->pain_level : '-' }}</td>
                    <td>{{ $record->sleep_hours ?? '-' }}</td>
                </tr>
            @endforeach
        </table>

        <div class="footer">
            CareConnect Health Report • Page 3 — Activity Log • Patient: {{ $patientProfile->patient_full_name }}
            ({{ $patientProfile->uid }}) • Generated on {{ $generatedAt }}
            <br>
            <strong>Disclaimer:</strong> This report is auto-generated by CareConnect AI for informational purposes
            only. It does not constitute medical advice. Please consult a licensed healthcare professional for clinical
            decisions.
        </div>
    </div>

</body>

</html>
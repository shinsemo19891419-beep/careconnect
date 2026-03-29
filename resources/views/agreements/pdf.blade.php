<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Dynamic Service Accord — {{ $contract->agreement_uid }}</title>
    <style>
        @page {
            margin: 30px 40px;
        }

        body {
            font-family: 'DejaVu Sans', Georgia, 'Times New Roman', serif;
            color: #1a1a2e;
            line-height: 1.65;
            margin: 0;
            padding: 0;
            font-size: 11px;
        }

        .page {
            page-break-after: always;
            padding: 10px 0;
        }

        .page:last-child {
            page-break-after: avoid;
        }

        /* ── Header ── */
        .header {
            text-align: center;
            border-bottom: 3px double #2c3e50;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 20px;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-weight: 800;
        }

        .header .subtitle {
            margin: 5px 0 0;
            color: #7f8c8d;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .header .agreement-id {
            margin: 8px 0 0;
            font-family: 'DejaVu Sans Mono', 'Courier New', monospace;
            font-size: 11px;
            color: #3498db;
            font-weight: 700;
        }

        /* ── Section ── */
        .section {
            margin-bottom: 20px;
        }

        .section-title {
            background-color: #ecf0f1;
            padding: 7px 15px;
            font-weight: 700;
            color: #2c3e50;
            border-left: 4px solid #3498db;
            margin-bottom: 12px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ── Parties Table ── */
        .parties {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .party {
            display: table-cell;
            width: 45%;
            vertical-align: top;
            background: #fafafa;
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
        }

        .party-spacer {
            display: table-cell;
            width: 10%;
        }

        .party-label {
            font-weight: 700;
            color: #555;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .party-value {
            color: #1a1a2e;
            font-weight: 600;
            font-size: 11px;
        }

        .row {
            margin-bottom: 6px;
        }

        .label {
            font-weight: 700;
            color: #555;
            width: 120px;
            display: inline-block;
            font-size: 10px;
        }

        .value {
            color: #1a1a2e;
            font-size: 11px;
        }

        /* ── Scope Table ── */
        table.scope-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table.scope-table th {
            background: #2c3e50;
            color: #fff;
            padding: 6px 10px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table.scope-table td {
            padding: 5px 10px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 10px;
        }

        table.scope-table tr:nth-child(even) td {
            background: #fafafa;
        }

        .check-yes {
            color: #27ae60;
            font-weight: 700;
        }

        .check-no {
            color: #bdc3c7;
        }

        /* ── Clause Articles ── */
        .article {
            margin-bottom: 12px;
            padding: 8px 0;
            border-bottom: 1px dotted #e0e0e0;
        }

        .article:last-child {
            border-bottom: none;
        }

        .article-number {
            font-weight: 700;
            color: #3498db;
            font-size: 11px;
        }

        .article-title {
            font-weight: 700;
            color: #2c3e50;
            font-size: 11px;
            text-transform: uppercase;
        }

        .article-text {
            color: #444;
            font-size: 10px;
            line-height: 1.6;
            margin-top: 3px;
        }

        /* ── Signatures ── */
        .signatures {
            margin-top: 40px;
            display: table;
            width: 100%;
        }

        .signature-box {
            display: table-cell;
            width: 42%;
            padding: 15px;
            border: 1px solid #e0e0e0;
            background: #fafafa;
            vertical-align: top;
        }

        .signature-spacer {
            display: table-cell;
            width: 16%;
        }

        .sig-label {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #999;
            font-weight: 700;
        }

        .sig-name {
            font-weight: 700;
            font-size: 13px;
            color: #1a1a2e;
            margin: 8px 0 3px;
        }

        .sig-verified {
            color: #27ae60;
            font-weight: 700;
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 10px;
        }

        .sig-timestamp {
            font-size: 9px;
            color: #777;
            font-family: 'DejaVu Sans Mono', monospace;
        }

        .sig-ip {
            font-size: 8px;
            color: #aaa;
            font-family: 'DejaVu Sans Mono', monospace;
        }

        /* ── Footer ── */
        .footer {
            margin-top: 30px;
            border-top: 2px solid #e0e0e0;
            padding-top: 10px;
            text-align: center;
            font-size: 8px;
            color: #999;
        }

        /* ── Financial Box ── */
        .financial-box {
            background: #f0f7ff;
            border: 1px solid #b8daff;
            border-radius: 4px;
            padding: 10px 15px;
            margin-bottom: 15px;
        }

        .financial-box .rate {
            font-size: 18px;
            font-weight: 800;
            color: #2c3e50;
        }

        .financial-box .period {
            font-size: 10px;
            color: #555;
            text-transform: uppercase;
        }

        /* ── Schedule ── */
        .schedule-days {
            display: inline;
        }

        .day-badge {
            display: inline-block;
            padding: 2px 8px;
            background: #ecf0f1;
            border: 1px solid #ddd;
            font-size: 9px;
            font-weight: 700;
            color: #2c3e50;
            margin: 1px;
        }

        .day-badge-active {
            background: #27ae60;
            color: #fff;
            border-color: #27ae60;
        }
    </style>
</head>

<body>

    {{-- ═══════ PAGE 1: Agreement Cover ═══════ --}}
    <div class="page">
        <div class="header">
            <h1>Dynamic Service Accord</h1>
            <div class="subtitle">CareConnect Healthcare Platform</div>
            <div class="agreement-id">{{ $contract->agreement_uid }} • {{ $generatedAt }}</div>
        </div>

        {{-- Parties --}}
        <div class="section">
            <div class="section-title">Parties to this Agreement</div>
            <div class="parties">
                <div class="party">
                    <div class="row"><span class="party-label">Service Provider (Nurse)</span></div>
                    <div class="row">
                        <span class="label">Name:</span>
                        <span class="value">{{ $nurse->full_name }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Email:</span>
                        <span class="value">{{ $nurse->user->email ?? 'N/A' }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Phone:</span>
                        <span class="value">{{ $nurse->phone_number ?? 'N/A' }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Specializations:</span>
                        <span
                            class="value">{{ is_array($nurse->specializations) ? implode(', ', $nurse->specializations) : 'General Care' }}</span>
                    </div>
                </div>
                <div class="party-spacer"></div>
                <div class="party">
                    <div class="row"><span class="party-label">Client / Guardian (Patient)</span></div>
                    <div class="row">
                        <span class="label">Name:</span>
                        <span class="value">{{ $patient->patient_full_name }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Patient ID:</span>
                        <span class="value">{{ $patient->uid }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Location:</span>
                        <span class="value">{{ $patient->city }}, {{ $patient->state }}</span>
                    </div>
                    <div class="row">
                        <span class="label">Primary Need:</span>
                        <span
                            class="value">{{ ucfirst(str_replace('_', ' ', $patient->primary_need_category ?? 'General Care')) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Service Terms --}}
        <div class="section">
            <div class="section-title">Service Terms & Schedule</div>
            <div class="row">
                <span class="label">Start Date:</span>
                <span
                    class="value">{{ $assignment->start_date ? $assignment->start_date->format('F d, Y') : 'Immediate' }}</span>
            </div>
            <div class="row">
                <span class="label">End Date:</span>
                <span
                    class="value">{{ $assignment->end_date ? $assignment->end_date->format('F d, Y') : 'Ongoing' }}</span>
            </div>

            <div class="financial-box" style="margin-top: 10px;">
                <span class="rate">${{ number_format($contract->negotiated_rate, 2) }}</span>
                <span class="period">
                    / {{ $contract->rate_period === 'live_in' ? 'Live-In' : ucfirst($contract->rate_period) }}
                </span>
            </div>

            {{-- Shift Schedule --}}
            <div class="row">
                <span class="label">Shift Hours:</span>
                <span class="value">
                    {{ $contract->shift_schedule['start_time'] ?? '08:00' }} —
                    {{ $contract->shift_schedule['end_time'] ?? '18:00' }}
                </span>
            </div>
            <div class="row" style="margin-top: 5px;">
                <span class="label">Working Days:</span>
                <span class="schedule-days">
                    @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $day)
                        <span
                            class="day-badge {{ in_array($day, $contract->shift_schedule['days'] ?? []) ? 'day-badge-active' : '' }}">{{ $day }}</span>
                    @endforeach
                </span>
            </div>
        </div>

        {{-- Scope of Work --}}
        <div class="section">
            <div class="section-title">Scope of Work</div>
            <table class="scope-table">
                <tr>
                    <th style="width: 5%;">#</th>
                    <th>Care Duty</th>
                    <th style="width: 15%; text-align: center;">Status</th>
                </tr>
                @php $scopeIndex = 1; @endphp
                @foreach($scopeItems as $key => $label)
                    <tr>
                        <td>{{ $scopeIndex++ }}</td>
                        <td>{{ $label }}</td>
                        <td style="text-align: center;">
                            @if($contract->scope_of_work[$key] ?? false)
                                <span class="check-yes">INCLUDED</span>
                            @else
                                <span class="check-no">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        </div>

        <div class="footer">
            {{ $contract->agreement_uid }} • Page 1 of 2 • CareConnect Dynamic Service Accord
        </div>
    </div>

    {{-- ═══════ PAGE 2: Clauses & Signatures ═══════ --}}
    <div class="page">
        <div class="header" style="padding-bottom: 10px; margin-bottom: 15px;">
            <h1 style="font-size: 16px;">Terms, Conditions & Signatures</h1>
            <div class="agreement-id">{{ $contract->agreement_uid }}</div>
        </div>

        {{-- Standard Clauses --}}
        <div class="section">
            <div class="section-title">Standard Clauses</div>
            @foreach($contract->standard_clauses ?? [] as $i => $clause)
                <div class="article">
                    <span class="article-number">Article {{ $i + 1 }}.</span>
                    <span class="article-title">{{ $clause['title'] }}</span>
                    <p class="article-text">{{ $clause['text'] }}</p>
                </div>
            @endforeach
        </div>

        {{-- Custom Clauses --}}
        @if($contract->custom_clauses)
            <div class="section">
                <div class="section-title">Custom Clauses & Special Terms</div>
                <div
                    style="padding: 10px 15px; background: #fffbea; border: 1px solid #f9e79f; font-size: 10px; line-height: 1.7; color: #333; white-space: pre-wrap;">
                    {{ $contract->custom_clauses }}</div>
            </div>
        @endif

        {{-- Signatures --}}
        <div class="section">
            <div class="section-title">Digital Signatures & Authentication</div>
            <p style="font-size: 9px; color: #666; margin-bottom: 15px;">
                Both parties have digitally confirmed and authenticated this Dynamic Service Accord through the
                CareConnect platform.
                The timestamps and digital fingerprints below serve as legal proof of mutual consent.
            </p>

            <div class="signatures">
                <div class="signature-box">
                    <div class="sig-label">Service Provider Signature</div>
                    <div class="sig-name">{{ $nurse->full_name }}</div>

                    @if($contract->nurse_signature_date)
                        <div class="sig-verified">✓ DIGITALLY VERIFIED</div>
                        <div class="sig-timestamp">Signed: {{ $contract->nurse_signature_date->format('Y-m-d H:i:s T') }}
                        </div>
                        @if($contract->nurse_ip)
                            <div class="sig-ip">IP: {{ $contract->nurse_ip }}</div>
                        @endif
                    @endif
                </div>
                <div class="signature-spacer"></div>
                <div class="signature-box">
                    <div class="sig-label">Client / Guardian Signature</div>
                    <div class="sig-name">{{ $patient->patient_full_name }}</div>

                    @if($contract->patient_signature_date)
                        <div class="sig-verified">✓ DIGITALLY VERIFIED</div>
                        <div class="sig-timestamp">Signed: {{ $contract->patient_signature_date->format('Y-m-d H:i:s T') }}
                        </div>
                        @if($contract->patient_ip)
                            <div class="sig-ip">IP: {{ $contract->patient_ip }}</div>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        <div class="footer" style="margin-top: 40px;">
            <p style="margin-bottom: 5px;"><strong>{{ $contract->agreement_uid }}</strong> • Generated on
                {{ $generatedAt }}</p>
            <p>This Dynamic Service Accord is digitally generated and authenticated by the CareConnect Healthcare
                Platform.</p>
            <p>This document serves as a record of mutual agreement between both parties. It does not constitute a
                substitute for professional legal advice.</p>
            <p>© {{ date('Y') }} CareConnect. All rights reserved.</p>
        </div>
    </div>

</body>

</html>
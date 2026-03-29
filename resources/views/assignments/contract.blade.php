<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Care Service Agreement</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #ddd;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2c3e50;
            margin: 0;
            font-size: 24px;
            text-transform: uppercase;
        }

        .header p {
            margin: 5px 0 0;
            color: #7f8c8d;
            font-size: 12px;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            background-color: #f8f9fa;
            padding: 8px 15px;
            font-weight: bold;
            color: #2c3e50;
            border-left: 4px solid #3498db;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .row {
            margin-bottom: 10px;
        }

        .label {
            font-weight: bold;
            color: #555;
            width: 150px;
            display: inline-block;
        }

        .value {
            color: #000;
        }

        .parties {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .party {
            display: table-cell;
            width: 48%;
            vertical-align: top;
            background: #fff;
            border: 1px solid #eee;
            padding: 15px;
        }

        .responsibilities {
            margin-top: 10px;
            padding-left: 20px;
        }

        .responsibilities li {
            margin-bottom: 5px;
        }

        .footer {
            margin-top: 50px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            text-align: center;
            font-size: 10px;
            color: #999;
        }

        .signatures {
            margin-top: 60px;
            display: table;
            width: 100%;
        }

        .signature-box {
            display: table-cell;
            width: 45%;
            border-top: 1px solid #333;
            padding-top: 10px;
            text-align: center;
        }

        .spacer {
            display: table-cell;
            width: 10%;
        }

        .meta {
            font-size: 10px;
            color: #aaa;
            margin-top: 5px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Care Service Agreement</h1>
        <p>Generated via CareConnect Platform</p>
        <p>Agreement ID: #{{ $assignment->id }} • Date: {{ now()->format('F d, Y') }}</p>
    </div>

    <!-- Parties -->
    <div class="parties">
        <div class="party">
            <div class="section-title">Caregiver (Nurse)</div>
            <div class="row">
                <span class="label">Name:</span>
                <span class="value">{{ $assignment->nurseProfile->full_name }}</span>
            </div>
            <div class="row">
                <span class="label">License/Reg:</span>
                <span class="value">{{ $assignment->nurseProfile->qualification ?? 'N/A' }}</span>
            </div>
            <div class="row">
                <span class="label">Contact:</span>
                <span class="value">{{ $assignment->nurseProfile->user->email ?? 'N/A' }}</span>
            </div>
        </div>
        <div class="spacer"></div>
        <div class="party">
            <div class="section-title">Client (Patient)</div>
            <div class="row">
                <span class="label">Name:</span>
                <span class="value">{{ $assignment->patientProfile->patient_full_name }}</span>
            </div>
            <div class="row">
                <span class="label">Location:</span>
                <span class="value">{{ $assignment->patientProfile->city }},
                    {{ $assignment->patientProfile->state }}</span>
            </div>
            <div class="row">
                <span class="label">Contact:</span>
                <span class="value">{{ $assignment->patientProfile->user->email ?? 'N/A' }}</span>
            </div>
        </div>
    </div>

    <!-- Terms -->
    <div class="section">
        <div class="section-title">Service Terms</div>
        <div class="row">
            <span class="label">Start Date:</span>
            <span
                class="value">{{ $assignment->start_date ? $assignment->start_date->format('F d, Y') : 'Immediate' }}</span>
        </div>
        @if($assignment->end_date)
            <div class="row">
                <span class="label">End Date:</span>
                <span class="value">{{ $assignment->end_date->format('F d, Y') }}</span>
            </div>
        @endif
        <div class="row">
            <span class="label">Agreed Rate:</span>
            <span class="value">
                @if($assignment->nurseProfile->hourly_rate)
                    ${{ $assignment->nurseProfile->hourly_rate }} / hr
                @else
                    As per platform standard
                @endif
            </span>
        </div>
        <div class="row">
            <span class="label">Service Type:</span>
            <span
                class="value capitalize">{{ str_replace('_', ' ', $assignment->patientProfile->service_type ?? 'General Care') }}</span>
        </div>
    </div>

    <!-- Responsibilities -->
    <div class="section">
        <div class="section-title">Care Responsibilities</div>
        <p>The caregiver agrees to provide services addressing the following client needs:</p>
        <ul class="responsibilities">
            <li><strong>Primary Need:</strong> {{ $assignment->patientProfile->primary_need_category }}</li>
            @if($assignment->patientProfile->mobility_level)
                <li><strong>Mobility Assistance:</strong>
                    {{ str_replace('_', ' ', $assignment->patientProfile->mobility_level) }}</li>
            @endif
            @if($assignment->patientProfile->current_medications)
                <li><strong>Medication Management:</strong> Assistance/Monitoring as required.</li>
            @endif
            <li><strong>General:</strong> Monitoring vitals, ensuring patient safety, and maintaining hygiene standards.
            </li>
        </ul>
        @if($assignment->notes)
            <br>
            <strong>Additional Notes:</strong>
            <p>{{ $assignment->notes }}</p>
        @endif
    </div>

    <!-- Special Terms & Conditions -->
    @if(isset($contract) && $contract->special_terms)
        <div class="section">
            <div class="section-title">Special Terms & Conditions</div>
            <p style="white-space: pre-wrap;">{{ $contract->special_terms }}</p>
        </div>
    @endif

    <!-- Signatures -->
    <div class="signatures">
        <div class="signature-box">
            @if(isset($contract) && $contract->nurse_signature_date)
                <div style="color: green; font-weight: bold; font-family: courier;">DIGITALLY SIGNED</div>
                <div style="font-size: 10px;">{{ $contract->nurse_signature_date->format('Y-m-d H:i:s') }}</div>
            @else
                <br><br>
            @endif
            <br>
            <strong>{{ $assignment->nurseProfile->full_name }}</strong><br>
            <span class="meta">Caregiver Signature</span>
        </div>
        <div class="spacer"></div>
        <div class="signature-box">
            @if(isset($contract) && $contract->patient_signature_date)
                <div style="color: green; font-weight: bold; font-family: courier;">DIGITALLY SIGNED</div>
                <div style="font-size: 10px;">{{ $contract->patient_signature_date->format('Y-m-d H:i:s') }}</div>
            @else
                <br><br>
            @endif
            <br>
            <strong>{{ $assignment->patientProfile->patient_full_name }}</strong><br>
            <span class="meta">Client/Guardian Signature</span>
        </div>
    </div>

    <div class="footer">
        <p>This is a digitally generated agreement service provided by CareConnect. Not a substitute for professional
            legal advice.</p>
        <p>© {{ date('Y') }} CareConnect. All rights reserved.</p>
    </div>

</body>

</html>
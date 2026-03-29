<?php

namespace App\Http\Controllers;

use App\Models\PatientProfile;
use App\Services\ClinicalReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClinicalReportController extends Controller
{
    protected ClinicalReportService $reportService;

    public function __construct(ClinicalReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Show the Report Center page with a default 7-day view.
     */
    public function index(PatientProfile $patientProfile)
    {
        $end = Carbon::now();
        $start = Carbon::now()->subDays(6);

        $report = $this->reportService->generateReport($patientProfile, $start, $end);

        return view('patient.reports.index', [
            'patientProfile' => $patientProfile,
            'report' => $report,
            'defaultPeriod' => 7,
        ]);
    }

    /**
     * Show the Report Center page for nurses.
     */
    public function nurseIndex(PatientProfile $patientProfile)
    {
        $end = Carbon::now();
        $start = Carbon::now()->subDays(6);

        $report = $this->reportService->generateReport($patientProfile, $start, $end);

        return view('nurse.reports.index', [
            'patientProfile' => $patientProfile,
            'report' => $report,
            'defaultPeriod' => 7,
        ]);
    }

    /**
     * AJAX endpoint: generate report for a chosen date range.
     */
    public function generate(Request $request, PatientProfile $patientProfile)
    {
        $request->validate([
            'period' => 'required|in:7,30,90,custom',
            'start_date' => 'required_if:period,custom|nullable|date',
            'end_date' => 'required_if:period,custom|nullable|date|after_or_equal:start_date',
        ]);

        $period = $request->input('period');

        if ($period === 'custom') {
            $start = Carbon::parse($request->input('start_date'));
            $end = Carbon::parse($request->input('end_date'));
        } else {
            $days = (int) $period;
            $end = Carbon::now();
            $start = Carbon::now()->subDays($days - 1);
        }

        $report = $this->reportService->generateReport($patientProfile, $start, $end);

        // Strip Eloquent models from records for JSON response
        $report['records'] = $report['records']->map(function ($record) {
            return [
                'id' => $record->id,
                'log_timestamp' => Carbon::parse($record->log_timestamp)->format('M d, Y H:i'),
                'bp_systolic' => $record->bp_systolic,
                'bp_diastolic' => $record->bp_diastolic,
                'pulse_rate' => $record->pulse_rate,
                'oxygen_saturation' => $record->oxygen_saturation,
                'body_temperature' => $record->body_temperature,
                'blood_sugar_value' => $record->blood_sugar_value,
                'respiratory_rate' => $record->respiratory_rate,
                'pain_level' => $record->pain_level,
                'sleep_hours' => $record->sleep_hours,
                'nutrition_calories' => $record->nutrition_calories,
                'notes' => $record->notes,
            ];
        });

        return response()->json($report);
    }

    /**
     * Generate and download a branded PDF clinical report.
     */
    public function exportPdf(Request $request, PatientProfile $patientProfile)
    {
        $period = $request->input('period', '7');
        if ($period === 'custom') {
            $start = Carbon::parse($request->input('start_date'));
            $end = Carbon::parse($request->input('end_date'));
        } else {
            $days = (int) $period;
            $end = Carbon::now();
            $start = Carbon::now()->subDays($days - 1);
        }

        $report = $this->reportService->generateReport($patientProfile, $start, $end);

        // Get assigned nurse name if available
        $nurseName = 'N/A';
        $activeAssignment = $patientProfile->assignments()
            ->where('status', 'active')
            ->with('nurseProfile')
            ->first();
        if ($activeAssignment && $activeAssignment->nurseProfile) {
            $nurseName = $activeAssignment->nurseProfile->full_name;
        }

        $pdf = Pdf::loadView('patient.reports.pdf', [
            'patientProfile' => $patientProfile,
            'report' => $report,
            'nurseName' => $nurseName,
            'generatedAt' => Carbon::now()->format('M d, Y h:i A'),
        ]);

        $pdf->setPaper('a4', 'portrait');

        $filename = 'CareConnect_Report_' . ($patientProfile->uid ?? $patientProfile->id) . '_' . $start->format('Ymd') . '_' . $end->format('Ymd') . '.pdf';

        return $pdf->download($filename);
    }
}

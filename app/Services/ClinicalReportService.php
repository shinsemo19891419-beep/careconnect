<?php

namespace App\Services;

use App\Models\HealthRecord;
use App\Models\PatientProfile;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ClinicalReportService
{
    /**
     * The vitals we track with their display configuration.
     */
    private array $vitalConfig = [
        'bp_systolic' => ['label' => 'BP Systolic', 'unit' => 'mmHg', 'icon' => 'heart', 'color' => 'rose', 'high' => 140, 'low' => 90, 'normalLabel' => '90-120'],
        'bp_diastolic' => ['label' => 'BP Diastolic', 'unit' => 'mmHg', 'icon' => 'heart', 'color' => 'pink', 'high' => 90, 'low' => 60, 'normalLabel' => '60-80'],
        'pulse_rate' => ['label' => 'Heart Rate', 'unit' => 'bpm', 'icon' => 'activity', 'color' => 'green', 'high' => 100, 'low' => 60, 'normalLabel' => '60-100'],
        'oxygen_saturation' => ['label' => 'SpO2', 'unit' => '%', 'icon' => 'wind', 'color' => 'sky', 'high' => 100, 'low' => 95, 'normalLabel' => '≥95'],
        'body_temperature' => ['label' => 'Temperature', 'unit' => '°C', 'icon' => 'thermometer', 'color' => 'purple', 'high' => 37.2, 'low' => 36.1, 'normalLabel' => '36.1-37.2'],
        'blood_sugar_value' => ['label' => 'Blood Sugar', 'unit' => 'mg/dL', 'icon' => 'zap', 'color' => 'red', 'high' => 126, 'low' => 70, 'normalLabel' => '70-100'],
        'respiratory_rate' => ['label' => 'Respiratory Rate', 'unit' => 'br/min', 'icon' => 'lungs', 'color' => 'cyan', 'high' => 20, 'low' => 12, 'normalLabel' => '12-20'],
        'pain_level' => ['label' => 'Pain Level', 'unit' => '/10', 'icon' => 'alert-circle', 'color' => 'orange', 'high' => 7, 'low' => 0, 'normalLabel' => '0-3'],
        'sleep_hours' => ['label' => 'Sleep', 'unit' => 'hours', 'icon' => 'moon', 'color' => 'indigo', 'high' => 9, 'low' => 6, 'normalLabel' => '7-9'],
        'nutrition_calories' => ['label' => 'Nutrition', 'unit' => 'kcal', 'icon' => 'flame', 'color' => 'amber', 'high' => 2500, 'low' => 1500, 'normalLabel' => '1500-2500'],
    ];

    /**
     * Generate a comprehensive clinical report for a given date range.
     */
    public function generateReport(PatientProfile $patientProfile, Carbon $start, Carbon $end): array
    {
        $records = $patientProfile->healthRecords()
            ->whereBetween('log_timestamp', [$start->startOfDay(), $end->endOfDay()])
            ->orderBy('log_timestamp', 'asc')
            ->get();

        $totalDays = (int) round($start->diffInDays($end) + 1);

        $vitals = $this->aggregateVitals($records);
        $alerts = $this->checkThresholds($records);

        return [
            'period' => ['start' => $start->toDateString(), 'end' => $end->toDateString(), 'days' => $totalDays],
            'record_count' => $records->count(),
            'vitals' => $vitals,
            'trends' => $this->calculateTrends($records),
            'alerts' => $alerts,
            'heatmap' => $this->buildHeatmap($records, $start, $end),
            'ai_summary' => $this->generateAllSummaries($records, $vitals, $alerts, $start, $end, $totalDays),
            'chart_data' => $this->buildChartData($records),
            'records' => $records,
        ];
    }

    /**
     * Calculate aggregate statistics for each vital.
     */
    private function aggregateVitals(Collection $records): array
    {
        $vitals = [];

        foreach ($this->vitalConfig as $field => $config) {
            $values = $records->pluck($field)->filter(fn($v) => $v !== null);

            if ($values->isEmpty()) {
                $vitals[$field] = array_merge($config, [
                    'avg' => null,
                    'min' => null,
                    'max' => null,
                    'count' => 0,
                    'latest' => null,
                    'status' => 'no_data',
                ]);
                continue;
            }

            $avg = round($values->avg(), 1);
            $min = round($values->min(), 1);
            $max = round($values->max(), 1);
            $latest = $values->last();

            // Determine status based on average
            $status = 'normal';
            if ($field === 'pain_level') {
                if ($avg >= 8)
                    $status = 'critical';
                elseif ($avg >= 5)
                    $status = 'warning';
            } elseif ($field === 'oxygen_saturation') {
                if ($avg < 90)
                    $status = 'critical';
                elseif ($avg < 95)
                    $status = 'warning';
            } elseif ($field === 'sleep_hours') {
                if ($avg < 4)
                    $status = 'warning';
                elseif ($avg < 6)
                    $status = 'warning';
            } else {
                if ($avg > $config['high'] * 1.2 || ($config['low'] > 0 && $avg < $config['low'] * 0.8)) {
                    $status = 'critical';
                } elseif ($avg > $config['high'] || ($config['low'] > 0 && $avg < $config['low'])) {
                    $status = 'warning';
                }
            }

            $vitals[$field] = array_merge($config, [
                'avg' => $avg,
                'min' => $min,
                'max' => $max,
                'count' => $values->count(),
                'latest' => $latest,
                'status' => $status,
            ]);
        }

        return $vitals;
    }

    /**
     * Calculate trends by comparing first 25% vs last 25% of the period.
     */
    private function calculateTrends(Collection $records): array
    {
        $trends = [];

        if ($records->count() < 2) {
            foreach ($this->vitalConfig as $field => $config) {
                $trends[$field] = ['direction' => 'stable', 'change_pct' => 0, 'arrow' => '→'];
            }
            return $trends;
        }

        $count = $records->count();
        $q1Size = max(1, (int) ceil($count * 0.25));
        $firstQuarter = $records->take($q1Size);
        $lastQuarter = $records->reverse()->take($q1Size)->reverse();

        foreach ($this->vitalConfig as $field => $config) {
            $firstValues = $firstQuarter->pluck($field)->filter(fn($v) => $v !== null);
            $lastValues = $lastQuarter->pluck($field)->filter(fn($v) => $v !== null);

            if ($firstValues->isEmpty() || $lastValues->isEmpty()) {
                $trends[$field] = ['direction' => 'stable', 'change_pct' => 0, 'arrow' => '→'];
                continue;
            }

            $firstAvg = $firstValues->avg();
            $lastAvg = $lastValues->avg();

            if ($firstAvg == 0) {
                $changePct = 0;
            } else {
                $changePct = round((($lastAvg - $firstAvg) / abs($firstAvg)) * 100, 1);
            }

            // For pain: decrease is good. For SpO2/sleep: increase is good.
            $invertedVitals = ['pain_level'];
            $positiveVitals = ['oxygen_saturation', 'sleep_hours'];

            $direction = 'stable';
            $isImproving = false;

            if (abs($changePct) > 3) {
                if (in_array($field, $invertedVitals)) {
                    $direction = $changePct < 0 ? 'improving' : 'declining';
                    $isImproving = $changePct < 0;
                } elseif (in_array($field, $positiveVitals)) {
                    $direction = $changePct > 0 ? 'improving' : 'declining';
                    $isImproving = $changePct > 0;
                } else {
                    $normalMid = ($config['high'] + $config['low']) / 2;
                    $firstDist = abs($firstAvg - $normalMid);
                    $lastDist = abs($lastAvg - $normalMid);
                    $direction = $lastDist < $firstDist ? 'improving' : 'declining';
                    $isImproving = $lastDist < $firstDist;
                }
            }

            $arrow = match ($direction) {
                'improving' => '↑',
                'declining' => '↓',
                default => '→',
            };

            $trends[$field] = [
                'direction' => $direction,
                'change_pct' => abs($changePct),
                'arrow' => $arrow,
                'is_improving' => $isImproving,
                'first_avg' => round($firstAvg, 1),
                'last_avg' => round($lastAvg, 1),
            ];
        }

        return $trends;
    }

    /**
     * Count threshold breaches (clinical excursions) per vital.
     */
    private function checkThresholds(Collection $records): array
    {
        $alerts = [];

        foreach ($this->vitalConfig as $field => $config) {
            $breachCount = 0;
            $breachRecords = [];

            foreach ($records as $record) {
                $value = $record->{$field};
                if ($value === null)
                    continue;

                $isBreach = false;

                if ($field === 'oxygen_saturation') {
                    $isBreach = $value < 90;
                } elseif ($field === 'pain_level') {
                    $isBreach = $value >= 8;
                } elseif ($field === 'sleep_hours') {
                    $isBreach = $value < 4;
                } elseif ($field === 'bp_systolic') {
                    $isBreach = $value > 180 || $value < 90;
                } elseif ($field === 'bp_diastolic') {
                    $isBreach = $value > 120 || $value < 60;
                } elseif ($field === 'pulse_rate') {
                    $isBreach = $value > 150 || $value < 40;
                } elseif ($field === 'body_temperature') {
                    $isBreach = $value > 39.4 || $value < 35.0;
                } elseif ($field === 'blood_sugar_value') {
                    $isBreach = $value > 200 || $value < 70;
                } elseif ($field === 'respiratory_rate') {
                    $isBreach = $value > 30 || $value < 8;
                } else {
                    $isBreach = $value > $config['high'] * 1.5 || ($config['low'] > 0 && $value < $config['low'] * 0.5);
                }

                if ($isBreach) {
                    $breachCount++;
                    $breachRecords[] = [
                        'date' => Carbon::parse($record->log_timestamp)->format('M d, H:i'),
                        'value' => $value,
                    ];
                }
            }

            $alerts[$field] = [
                'label' => $config['label'],
                'excursion_count' => $breachCount,
                'total_readings' => $records->whereNotNull($field)->count(),
                'excursion_records' => array_slice($breachRecords, 0, 5),
            ];
        }

        return $alerts;
    }

    /**
     * Build a day-by-day heatmap of alert counts.
     */
    private function buildHeatmap(Collection $records, Carbon $start, Carbon $end): array
    {
        $heatmap = [];
        $current = $start->copy();

        while ($current->lte($end)) {
            $dateKey = $current->toDateString();
            $heatmap[$dateKey] = ['date' => $dateKey, 'day_label' => $current->format('M d'), 'alert_count' => 0, 'record_count' => 0];
            $current->addDay();
        }

        foreach ($records as $record) {
            $dateKey = Carbon::parse($record->log_timestamp)->toDateString();
            if (!isset($heatmap[$dateKey]))
                continue;

            $heatmap[$dateKey]['record_count']++;

            $alertCount = 0;
            if ($record->bp_systolic && ($record->bp_systolic > 140 || $record->bp_systolic < 90))
                $alertCount++;
            if ($record->bp_diastolic && ($record->bp_diastolic > 90 || $record->bp_diastolic < 60))
                $alertCount++;
            if ($record->pulse_rate && ($record->pulse_rate > 100 || $record->pulse_rate < 60))
                $alertCount++;
            if ($record->oxygen_saturation && $record->oxygen_saturation < 95)
                $alertCount++;
            if ($record->body_temperature && ($record->body_temperature > 37.2 || $record->body_temperature < 36.1))
                $alertCount++;
            if ($record->blood_sugar_value && ($record->blood_sugar_value > 126 || $record->blood_sugar_value < 70))
                $alertCount++;
            if ($record->respiratory_rate && ($record->respiratory_rate > 20 || $record->respiratory_rate < 12))
                $alertCount++;
            if ($record->pain_level !== null && $record->pain_level >= 5)
                $alertCount++;

            $heatmap[$dateKey]['alert_count'] += $alertCount;
        }

        return array_values($heatmap);
    }

    // =========================================================================
    //  AI SUMMARY ENGINE — Three Clinical Narrative Styles
    // =========================================================================

    /**
     * Generate all three AI summary styles from analyzed data.
     */
    private function generateAllSummaries(Collection $records, array $vitals, array $alerts, Carbon $start, Carbon $end, int $totalDays): array
    {
        $analysis = $this->analyzeForSummary($records, $vitals, $alerts, $start, $end, $totalDays);

        if ($records->isEmpty()) {
            $noData = [
                'status' => 'no_data',
                'title' => 'No Data Available',
                'message' => 'No health records were found for the selected period. Please log vitals to generate a clinical report.',
                'highlights' => [],
            ];
            return [
                'patient_insights' => $noData,
                'physician_handover' => $noData,
                'executive_summary' => $noData,
                // Legacy keys for backward compatibility with dashboard UI
                'status' => 'no_data',
                'title' => 'No Data Available',
                'message' => $noData['message'],
                'highlights' => [],
            ];
        }

        $patientInsights = $this->buildPatientInsights($analysis);
        $physicianHandover = $this->buildPhysicianHandover($analysis);
        $executiveSummary = $this->buildExecutiveSummary($analysis);

        return [
            'patient_insights' => $patientInsights,
            'physician_handover' => $physicianHandover,
            'executive_summary' => $executiveSummary,
            // Legacy keys — dashboard UI uses these directly
            'status' => $analysis['status'],
            'title' => $patientInsights['title'],
            'message' => $patientInsights['message'],
            'highlights' => $patientInsights['highlights'],
        ];
    }

    /**
     * Gather analysis data used by all summary styles.
     */
    private function analyzeForSummary(Collection $records, array $vitals, array $alerts, Carbon $start, Carbon $end, int $totalDays): array
    {
        $concerns = [];
        $positives = [];
        $clinicalFindings = [];

        foreach ($this->vitalConfig as $field => $config) {
            $values = $records->pluck($field)->filter(fn($v) => $v !== null);
            if ($values->isEmpty())
                continue;

            $avg = round($values->avg(), 1);

            // Build structured clinical findings
            if ($field === 'bp_systolic' && $avg > 130) {
                $concerns[] = ['field' => $field, 'label' => 'Systolic Hypertension', 'detail' => 'elevated systolic blood pressure', 'avg' => $avg, 'unit' => 'mmHg'];
                $clinicalFindings[] = ['label' => 'Blood Pressure', 'finding' => "Hypertensive tendency (Avg. Systolic: {$avg} mmHg)", 'severity' => 'warning'];
            } elseif ($field === 'bp_diastolic' && $avg > 85) {
                $concerns[] = ['field' => $field, 'label' => 'Diastolic Hypertension', 'detail' => 'elevated diastolic blood pressure', 'avg' => $avg, 'unit' => 'mmHg'];
                $clinicalFindings[] = ['label' => 'Blood Pressure', 'finding' => "Diastolic elevation (Avg. Diastolic: {$avg} mmHg)", 'severity' => 'warning'];
            } elseif ($field === 'pulse_rate' && ($avg > 100 || $avg < 60)) {
                $type = $avg > 100 ? 'Tachycardia tendency' : 'Bradycardia tendency';
                $concerns[] = ['field' => $field, 'label' => $type, 'detail' => 'abnormal heart rate pattern', 'avg' => $avg, 'unit' => 'BPM'];
                $clinicalFindings[] = ['label' => 'Heart Rate', 'finding' => "{$type} (Avg. HR: {$avg} BPM)", 'severity' => 'warning'];
            } elseif ($field === 'oxygen_saturation' && $avg < 95) {
                $sev = $avg < 90 ? 'critical' : 'warning';
                $concerns[] = ['field' => $field, 'label' => 'Hypoxemia Risk', 'detail' => 'sub-optimal oxygen saturation', 'avg' => $avg, 'unit' => '%'];
                $clinicalFindings[] = ['label' => 'Oxygen Saturation', 'finding' => "Sub-optimal (Avg. SpO2: {$avg}%), indicating potential hypoxic events", 'severity' => $sev];
            } elseif ($field === 'blood_sugar_value' && $avg > 126) {
                $concerns[] = ['field' => $field, 'label' => 'Hyperglycemia', 'detail' => 'elevated blood glucose levels', 'avg' => $avg, 'unit' => 'mg/dL'];
                $clinicalFindings[] = ['label' => 'Glycemic Control', 'finding' => "Persistently elevated (Avg. Glucose: {$avg} mg/dL)", 'severity' => 'warning'];
            } elseif ($field === 'body_temperature' && $avg > 37.5) {
                $concerns[] = ['field' => $field, 'label' => 'Pyrexia', 'detail' => 'persistent elevated temperature', 'avg' => $avg, 'unit' => '°C'];
                $clinicalFindings[] = ['label' => 'Temperature', 'finding' => "Febrile tendency (Avg. Temp: {$avg}°C)", 'severity' => 'warning'];
            } elseif ($field === 'pain_level' && $avg > 4) {
                $concerns[] = ['field' => $field, 'label' => 'Pain Management', 'detail' => 'moderate-to-high pain levels', 'avg' => $avg, 'unit' => '/10'];
                $clinicalFindings[] = ['label' => 'Pain Management', 'finding' => "Moderate intensity reported ({$avg}/10)", 'severity' => 'warning'];
            } elseif ($field === 'respiratory_rate' && ($avg > 20 || $avg < 12)) {
                $type = $avg > 20 ? 'Tachypnea' : 'Bradypnea';
                $concerns[] = ['field' => $field, 'label' => $type, 'detail' => 'irregular respiratory rate', 'avg' => $avg, 'unit' => 'br/min'];
                $clinicalFindings[] = ['label' => 'Respiratory Rate', 'finding' => "{$type} tendency (Avg. RR: {$avg} br/min)", 'severity' => 'warning'];
            }

            // Check stable vitals
            if ($field === 'oxygen_saturation' && $avg >= 96) {
                $positives[] = ['field' => $field, 'label' => 'Oxygenation', 'detail' => 'excellent oxygen saturation', 'avg' => $avg, 'unit' => '%'];
            } elseif ($field === 'bp_systolic' && $avg >= 100 && $avg <= 125) {
                $positives[] = ['field' => $field, 'label' => 'Blood Pressure', 'detail' => 'well-controlled blood pressure', 'avg' => $avg, 'unit' => 'mmHg'];
            } elseif ($field === 'pulse_rate' && $avg >= 60 && $avg <= 90) {
                $positives[] = ['field' => $field, 'label' => 'Heart Rate', 'detail' => 'stable cardiovascular profile', 'avg' => $avg, 'unit' => 'BPM'];
            } elseif ($field === 'blood_sugar_value' && $avg >= 70 && $avg <= 100) {
                $positives[] = ['field' => $field, 'label' => 'Glycemic Control', 'detail' => 'healthy blood glucose levels', 'avg' => $avg, 'unit' => 'mg/dL'];
            } elseif ($field === 'sleep_hours' && $avg >= 7) {
                $positives[] = ['field' => $field, 'label' => 'Sleep', 'detail' => 'adequate sleep pattern', 'avg' => $avg, 'unit' => 'h/night'];
            }
        }

        // Count total clinical excursions
        $totalExcursions = 0;
        foreach ($alerts as $alert) {
            $totalExcursions += $alert['excursion_count'];
        }

        // Determine overall status
        $status = 'stable';
        if (count($concerns) >= 3 || $totalExcursions > $records->count() * 0.3) {
            $status = 'critical';
        } elseif (count($concerns) >= 1 || $totalExcursions > 0) {
            $status = 'attention';
        }

        return [
            'records' => $records,
            'vitals' => $vitals,
            'concerns' => $concerns,
            'positives' => $positives,
            'clinicalFindings' => $clinicalFindings,
            'totalExcursions' => $totalExcursions,
            'totalDays' => $totalDays,
            'status' => $status,
            'start' => $start,
            'end' => $end,
        ];
    }

    /**
     * Style 1: Patient Care Insights — Empathetic but clear.
     * Best for: Dashboard display for the Patient/Family.
     */
    private function buildPatientInsights(array $a): array
    {
        $records = $a['records'];
        $days = $a['totalDays'];
        $periodLabel = $days <= 7 ? 'Weekly' : ($days <= 30 ? 'Monthly' : '90-Day');

        $title = match ($a['status']) {
            'stable' => "{$periodLabel} Health Progress Report",
            'attention' => "{$periodLabel} Health Progress Report",
            'critical' => "{$periodLabel} Health Alert",
            default => "{$periodLabel} Health Progress Report",
        };

        // Build empathetic narrative
        $msg = "Over the last {$days} days, our system analyzed your health vitals to track your recovery. ";

        if (!empty($a['positives'])) {
            $posLabels = array_map(fn($p) => $p['detail'] . " ({$p['avg']} {$p['unit']})", array_slice($a['positives'], 0, 2));
            $msg .= "Great news — you show " . implode(' and ', $posLabels) . ". ";
        }

        if (!empty($a['concerns'])) {
            $concernLabels = array_map(fn($c) => $c['detail'], $a['concerns']);
            $msg .= "However, your " . implode(' and ', array_slice($concernLabels, 0, 3)) . " have stayed higher than recommended targets. ";
        }

        if ($a['totalExcursions'] > 0) {
            $msg .= "We detected {$a['totalExcursions']} instance" . ($a['totalExcursions'] > 1 ? 's' : '') . " where your vitals crossed safety limits. ";
            $msg .= "We recommend scheduling a follow-up with your doctor this week to review your current care plan and medications.";
        } else {
            $msg .= "All your vitals stayed within safe limits during this period. Keep up the great work!";
        }

        // Highlights
        $highlights = [];
        $highlights[] = ['type' => 'info', 'text' => "{$records->count()} records analyzed across {$days} days"];
        if ($a['totalExcursions'] > 0) {
            $highlights[] = ['type' => 'warning', 'text' => "{$a['totalExcursions']} safety limit deviation" . ($a['totalExcursions'] > 1 ? 's' : '') . " detected"];
        }
        foreach (array_slice($a['positives'], 0, 2) as $p) {
            $highlights[] = ['type' => 'success', 'text' => ucfirst($p['detail']) . " ({$p['avg']} {$p['unit']})"];
        }
        foreach (array_slice($a['concerns'], 0, 2) as $c) {
            $highlights[] = ['type' => 'danger', 'text' => ucfirst($c['label']) . ": {$c['avg']} {$c['unit']}"];
        }

        return [
            'status' => $a['status'],
            'title' => $title,
            'message' => $msg,
            'highlights' => $highlights,
        ];
    }

    /**
     * Style 2: Physician's Handover — Strict & Clinical.
     * Best for: Nurses sending a report to a Doctor.
     */
    private function buildPhysicianHandover(array $a): array
    {
        $records = $a['records'];
        $days = $a['totalDays'];

        $title = "Clinical Summary (Observation Period: {$days} Days)";

        // Clinical narrative
        $msg = "Data Analysis: Review of {$records->count()} diagnostic records ";

        if (!empty($a['positives'])) {
            $stableDesc = array_map(fn($p) => "{$p['detail']} (Avg. {$p['label']}: {$p['avg']} {$p['unit']})", array_slice($a['positives'], 0, 2));
            $msg .= "indicates " . implode(', ', $stableDesc) . ". ";
        } else {
            $msg .= "reveals the following clinical profile. ";
        }

        if (!empty($a['concerns'])) {
            $metricAreas = array_unique(array_map(fn($c) => strtolower($c['label']), $a['concerns']));
            $msg .= "However, significant clinical deviations were noted in " . implode(' and ', array_slice($metricAreas, 0, 3)) . " metrics.";
        }

        // Key Findings
        $findings = [];
        foreach ($a['clinicalFindings'] as $f) {
            $findings[] = "{$f['label']}: {$f['finding']}";
        }

        // Conclusion
        if ($a['totalExcursions'] > 0) {
            $msg .= " Conclusion: {$a['totalExcursions']} clinical excursion" . ($a['totalExcursions'] > 1 ? 's' : '') . " identified. Immediate physician consultation is advised for diagnostic adjustment.";
        } else {
            $msg .= " Conclusion: No clinical excursions detected. Patient vitals remain within acceptable diagnostic parameters.";
        }

        return [
            'status' => $a['status'],
            'title' => $title,
            'message' => $msg,
            'findings' => $findings,
            'highlights' => array_map(fn($f) => ['type' => 'info', 'text' => $f], $findings),
        ];
    }

    /**
     * Style 3: Executive Summary — Brief & Action-Oriented.
     * Best for: PDF report cover page.
     */
    private function buildExecutiveSummary(array $a): array
    {
        $records = $a['records'];
        $days = $a['totalDays'];

        $statusLabel = match ($a['status']) {
            'stable' => 'Stable — No Intervention Required',
            'attention' => 'Monitoring Advised',
            'critical' => 'Critical Review Required',
            default => 'Under Review',
        };

        $actionLabel = match ($a['status']) {
            'stable' => 'Vitals Stable',
            'attention' => 'Attention Recommended',
            'critical' => 'Intervention Recommended',
            default => 'Under Review',
        };

        $title = "Executive Health Alert: {$actionLabel}";
        $subtitle = "Period: {$a['start']->format('M d')} – {$a['end']->format('M d')} ({$days} Days) | Status: {$statusLabel}";

        // Build brief summary
        $points = [];
        foreach (array_slice($a['positives'], 0, 2) as $p) {
            $points[] = ucfirst($p['label']) . " stability is confirmed at {$p['avg']} {$p['unit']}";
        }
        foreach ($a['concerns'] as $c) {
            $points[] = "Critical alerts were triggered by {$c['detail']} ({$c['avg']} {$c['unit']})";
        }

        $msg = implode('. ', $points) . ". ";

        if ($a['totalExcursions'] > 0) {
            $msg .= "With {$a['totalExcursions']} safety limit deviation" . ($a['totalExcursions'] > 1 ? 's' : '') . " recorded, ";
            $msg .= ($a['status'] === 'critical')
                ? "an urgent medical evaluation is necessary to address the identified complications."
                : "a follow-up consultation is recommended.";
        } else {
            $msg .= "No safety limit deviations were recorded during this period.";
        }

        return [
            'status' => $a['status'],
            'title' => $title,
            'subtitle' => $subtitle,
            'message' => $msg,
            'highlights' => [],
        ];
    }

    /**
     * Build chart data arrays for the frontend.
     */
    private function buildChartData(Collection $records): array
    {
        return [
            'labels' => $records->map(fn($r) => Carbon::parse($r->log_timestamp)->format('M d H:i')),
            'bp_systolic' => $records->pluck('bp_systolic'),
            'bp_diastolic' => $records->pluck('bp_diastolic'),
            'heart_rate' => $records->pluck('pulse_rate'),
            'oxygen' => $records->pluck('oxygen_saturation'),
            'temperature' => $records->pluck('body_temperature'),
            'blood_sugar' => $records->pluck('blood_sugar_value'),
            'respiratory_rate' => $records->pluck('respiratory_rate'),
            'pain_level' => $records->pluck('pain_level'),
            'sleep_hours' => $records->pluck('sleep_hours'),
            'nutrition_calories' => $records->pluck('nutrition_calories'),
        ];
    }
}

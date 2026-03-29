<?php

namespace App\Services;

use App\Models\PatientProfile;
use Carbon\Carbon;

class HealthAnalyticsService
{
    public function getPatientStats(PatientProfile $patientProfile)
    {
        // Fetch records
        $records = $patientProfile->healthRecords()
            ->orderBy('log_timestamp', 'desc')
            ->paginate(20);

        // Prepare data for charts (last 30 records, chronological)
        $chartRecords = $patientProfile->healthRecords()
            ->orderBy('log_timestamp', 'asc')
            ->take(30)
            ->get();

        $chartData = [
            'labels' => $chartRecords->map(fn($r) => Carbon::parse($r->log_timestamp)->format('M d H:i')),
            'bp_systolic' => $chartRecords->pluck('bp_systolic'),
            'bp_diastolic' => $chartRecords->pluck('bp_diastolic'),
            'heart_rate' => $chartRecords->pluck('pulse_rate'),
            'blood_sugar' => $chartRecords->pluck('blood_sugar_value'),
            'temperature' => $chartRecords->pluck('body_temperature'),
            'oxygen' => $chartRecords->pluck('oxygen_saturation'),
            // New data series
            'respiratory_rate' => $chartRecords->pluck('respiratory_rate'),
            'pain_level' => $chartRecords->pluck('pain_level'),
            'sleep_hours' => $chartRecords->pluck('sleep_hours'),
            'nutrition_calories' => $chartRecords->pluck('nutrition_calories'),
        ];

        // Status Logic
        $latest = $records->first();
        $vitalStatuses = [];
        $alerts = [];

        if ($latest) {
            // Heart Rate
            if ($latest->pulse_rate) {
                $vitalStatuses['heart_rate'] = $this->getVitalStatus('heart_rate', $latest->pulse_rate);
                if ($vitalStatuses['heart_rate']['level'] === 'critical') {
                    $alerts[] = "Abnormal Heart Rate ({$latest->pulse_rate} bpm)";
                }
            }

            // Blood Pressure
            if ($latest->bp_systolic && $latest->bp_diastolic) {
                $vitalStatuses['bp'] = $this->getVitalStatus('bp', $latest->bp_systolic, $latest->bp_diastolic);
                if ($vitalStatuses['bp']['level'] === 'critical') {
                    $alerts[] = "High Blood Pressure ({$latest->bp_systolic}/{$latest->bp_diastolic})";
                }
            }

            // Oxygen
            if ($latest->oxygen_saturation) {
                $vitalStatuses['oxygen'] = $this->getVitalStatus('oxygen', $latest->oxygen_saturation);
                if ($vitalStatuses['oxygen']['level'] === 'critical') {
                    $alerts[] = "Low Oxygen Level ({$latest->oxygen_saturation}%)";
                }
            }

            // Temperature
            if ($latest->body_temperature) {
                $vitalStatuses['temperature'] = $this->getVitalStatus('temperature', $latest->body_temperature);
                if ($vitalStatuses['temperature']['level'] === 'critical') {
                    $alerts[] = "High Temperature ({$latest->body_temperature}°C)";
                }
            }

            // Blood Sugar
            if ($latest->blood_sugar_value) {
                $vitalStatuses['blood_sugar'] = $this->getVitalStatus('blood_sugar', $latest->blood_sugar_value);
                if ($vitalStatuses['blood_sugar']['level'] === 'critical') {
                    $alerts[] = "Critical Blood Sugar ({$latest->blood_sugar_value} mg/dL)";
                }
            }

            // Respiratory Rate
            if ($latest->respiratory_rate) {
                $vitalStatuses['respiratory_rate'] = $this->getVitalStatus('respiratory_rate', $latest->respiratory_rate);
                if ($vitalStatuses['respiratory_rate']['level'] === 'critical') {
                    $alerts[] = "Abnormal Respiratory Rate ({$latest->respiratory_rate} br/min)";
                }
            }

            // Pain Assessment
            if ($latest->pain_level !== null) {
                $vitalStatuses['pain'] = $this->getVitalStatus('pain', $latest->pain_level);
                if ($vitalStatuses['pain']['level'] === 'critical') {
                    $alerts[] = "Severe Pain ({$latest->pain_level}/10)";
                }
            }

            // Mobility
            if ($latest->mobility_status) {
                $vitalStatuses['mobility'] = $this->getVitalStatus('mobility', $latest->mobility_status);
            }

            // Sleep
            if ($latest->sleep_hours) {
                $vitalStatuses['sleep'] = $this->getVitalStatus('sleep', $latest->sleep_hours, $latest->sleep_quality);
            }

            // Nutrition
            if ($latest->nutrition_calories) {
                $vitalStatuses['nutrition'] = $this->getVitalStatus('nutrition', $latest->nutrition_calories, $latest->nutrition_hydration);
            }
        }

        // Determine AI Summary
        $aiSummary = [
            'status' => empty($alerts) ? 'stable' : 'critical',
            'message' => empty($alerts)
                ? "All vitals are stable. No action required."
                : "Critical Alert: " . implode(', ', $alerts) . ". Recommended: Consult a doctor immediately.",
            'color' => empty($alerts) ? 'green' : 'red'
        ];

        return [
            'records' => $records,
            'chartData' => $chartData,
            'vitalStatuses' => $vitalStatuses,
            'aiSummary' => $aiSummary,
            'latest' => $latest
        ];
    }

    /**
     * Helper to determine vital status
     */
    private function getVitalStatus($type, $value, $secondaryValue = null)
    {
        $status = [
            'label' => 'Normal',
            'color' => 'text-green-500',
            'bg_color' => 'bg-green-500/10',
            'border_color' => 'border-green-500/20',
            'icon' => 'check-circle',
            'level' => 'normal',
            'message' => 'Within healthy range',
            'pct' => 0,
            'animation' => ''
        ];

        switch ($type) {
            case 'heart_rate':
                $status['pct'] = min(($value / 200) * 100, 100);

                if ($value > 150) {
                    return [
                        'label' => 'Critical High',
                        'color' => 'text-red-500',
                        'bg_color' => 'bg-red-500/10',
                        'border_color' => 'border-red-500/20',
                        'icon' => 'heart-crack',
                        'level' => 'critical',
                        'message' => 'Critical Heart Rate (>150 bpm)',
                        'pct' => $status['pct'],
                        'animation' => 'animate-pulse'
                    ];
                } elseif ($value > 100) {
                    return [
                        'label' => 'Tachycardia',
                        'color' => 'text-orange-500',
                        'bg_color' => 'bg-orange-500/10',
                        'border_color' => 'border-orange-500/20',
                        'icon' => 'arrow-up',
                        'level' => 'warning',
                        'message' => 'Tachycardia (High)',
                        'pct' => $status['pct'],
                        'animation' => 'animate-pulse'
                    ];
                } elseif ($value < 60) {
                    return [
                        'label' => 'Bradycardia',
                        'color' => 'text-blue-500',
                        'bg_color' => 'bg-blue-500/10',
                        'border_color' => 'border-blue-500/20',
                        'icon' => 'arrow-down',
                        'level' => 'warning',
                        'message' => 'Bradycardia (Low)',
                        'pct' => $status['pct'],
                        'animation' => 'animate-pulse'
                    ];
                }
                break;

            case 'oxygen':
                $status['pct'] = min($value, 100);

                if ($value <= 85) {
                    return [
                        'label' => 'Severe Hypoxia',
                        'color' => 'text-red-600',
                        'bg_color' => 'bg-red-600/10',
                        'border_color' => 'border-red-600/20',
                        'icon' => 'triangle-exclamation',
                        'level' => 'critical',
                        'message' => 'Severe Hypoxia (<85%)',
                        'pct' => $status['pct'],
                        'animation' => 'animate-ping'
                    ];
                } elseif ($value <= 90) {
                    return [
                        'label' => 'Moderate Hypoxia',
                        'color' => 'text-orange-500',
                        'bg_color' => 'bg-orange-500/10',
                        'border_color' => 'border-orange-500/20',
                        'icon' => 'arrow-down',
                        'level' => 'critical',
                        'message' => 'Moderate Hypoxia (86-90%)',
                        'pct' => $status['pct'],
                        'animation' => ''
                    ];
                } elseif ($value <= 94) {
                    return [
                        'label' => 'Mild Hypoxia',
                        'color' => 'text-yellow-500',
                        'bg_color' => 'bg-yellow-500/10',
                        'border_color' => 'border-yellow-500/20',
                        'icon' => 'circle-exclamation',
                        'level' => 'warning',
                        'message' => 'Mild Hypoxia (91-94%)',
                        'pct' => $status['pct'],
                        'animation' => ''
                    ];
                }
                break;

            case 'temperature':
                $status['pct'] = min(($value / 45) * 100, 100);

                if ($value > 39.4) {
                    return ['label' => 'Hyperpyrexia', 'color' => 'text-red-600', 'bg_color' => 'bg-red-600/10', 'border_color' => 'border-red-600/20', 'icon' => 'temperature-full', 'level' => 'critical', 'message' => 'Hyperpyrexia (>39.4°C)', 'pct' => $status['pct'], 'animation' => 'animate-ping'];
                } elseif ($value > 38.0) {
                    return ['label' => 'High Fever', 'color' => 'text-red-500', 'bg_color' => 'bg-red-500/10', 'border_color' => 'border-red-500/20', 'icon' => 'temperature-three-quarters', 'level' => 'critical', 'message' => 'High Fever (38.1-39.4°C)', 'pct' => $status['pct'], 'animation' => ''];
                } elseif ($value >= 37.3) {
                    return ['label' => 'Low Fever', 'color' => 'text-yellow-500', 'bg_color' => 'bg-yellow-500/10', 'border_color' => 'border-yellow-500/20', 'icon' => 'temperature-half', 'level' => 'warning', 'message' => 'Low Fever (37.3-38.0°C)', 'pct' => $status['pct'], 'animation' => ''];
                } elseif ($value < 35.0) {
                    return ['label' => 'Hypothermia', 'color' => 'text-blue-500', 'bg_color' => 'bg-blue-500/10', 'border_color' => 'border-blue-500/20', 'icon' => 'snowflake', 'level' => 'critical', 'message' => 'Hypothermia (<35.0°C)', 'pct' => $status['pct'], 'animation' => ''];
                }
                break;

            case 'blood_sugar':
                $status['pct'] = min(($value / 250) * 100, 100);

                if ($value >= 126) {
                    return ['label' => 'High (Diabetes)', 'color' => 'text-red-500', 'bg_color' => 'bg-red-500/10', 'border_color' => 'border-red-500/20', 'icon' => 'circle-exclamation', 'level' => 'critical', 'message' => 'High Blood Sugar (>=126)', 'pct' => $status['pct'], 'animation' => 'animate-pulse'];
                } elseif ($value >= 100) {
                    return ['label' => 'Pre-diabetic', 'color' => 'text-yellow-500', 'bg_color' => 'bg-yellow-500/10', 'border_color' => 'border-yellow-500/20', 'icon' => 'triangle-exclamation', 'level' => 'warning', 'message' => 'Pre-diabetic (100-125)', 'pct' => $status['pct'], 'animation' => ''];
                } elseif ($value < 70) {
                    return ['label' => 'Hypoglycemia', 'color' => 'text-blue-500', 'bg_color' => 'bg-blue-500/10', 'border_color' => 'border-blue-500/20', 'icon' => 'arrow-down', 'level' => 'critical', 'message' => 'Hypoglycemia (<70)', 'pct' => $status['pct'], 'animation' => ''];
                }
                break;

            case 'bp':
                $status['pct'] = min(($value / 200) * 100, 100);
                if ($value > 140 || $secondaryValue > 90) {
                    return ['label' => 'High BP', 'color' => 'text-red-500', 'bg_color' => 'bg-red-500/10', 'border_color' => 'border-red-500/20', 'icon' => 'exclamation-triangle', 'level' => 'critical', 'message' => 'Hypertension', 'pct' => $status['pct'], 'animation' => ''];
                }
                break;

            // ── NEW VITAL TYPES ──────────────────

            case 'respiratory_rate':
                $status['pct'] = min(($value / 40) * 100, 100);

                if ($value > 30) {
                    return ['label' => 'Tachypnea', 'color' => 'text-red-500', 'bg_color' => 'bg-red-500/10', 'border_color' => 'border-red-500/20', 'icon' => 'arrow-up', 'level' => 'critical', 'message' => 'Tachypnea (>30 br/min)', 'pct' => $status['pct'], 'animation' => 'animate-pulse'];
                } elseif ($value > 20) {
                    return ['label' => 'Elevated', 'color' => 'text-yellow-500', 'bg_color' => 'bg-yellow-500/10', 'border_color' => 'border-yellow-500/20', 'icon' => 'arrow-up', 'level' => 'warning', 'message' => 'Elevated (21-30 br/min)', 'pct' => $status['pct'], 'animation' => ''];
                } elseif ($value < 12) {
                    return ['label' => 'Bradypnea', 'color' => 'text-blue-500', 'bg_color' => 'bg-blue-500/10', 'border_color' => 'border-blue-500/20', 'icon' => 'arrow-down', 'level' => 'critical', 'message' => 'Bradypnea (<12 br/min)', 'pct' => $status['pct'], 'animation' => 'animate-pulse'];
                }
                break;

            case 'pain':
                $status['pct'] = min(($value / 10) * 100, 100);

                if ($value >= 8) {
                    return ['label' => 'Severe', 'color' => 'text-red-500', 'bg_color' => 'bg-red-500/10', 'border_color' => 'border-red-500/20', 'icon' => 'circle-exclamation', 'level' => 'critical', 'message' => 'Severe Pain (8-10)', 'pct' => $status['pct'], 'animation' => 'animate-pulse'];
                } elseif ($value >= 5) {
                    return ['label' => 'Moderate', 'color' => 'text-orange-500', 'bg_color' => 'bg-orange-500/10', 'border_color' => 'border-orange-500/20', 'icon' => 'triangle-exclamation', 'level' => 'warning', 'message' => 'Moderate Pain (5-7)', 'pct' => $status['pct'], 'animation' => ''];
                } elseif ($value >= 1) {
                    return ['label' => 'Mild', 'color' => 'text-yellow-500', 'bg_color' => 'bg-yellow-500/10', 'border_color' => 'border-yellow-500/20', 'icon' => 'circle-exclamation', 'level' => 'normal', 'message' => 'Mild Pain (1-4)', 'pct' => $status['pct'], 'animation' => ''];
                } else {
                    $status['message'] = 'No Pain';
                }
                break;

            case 'mobility':
                // $value is a string enum here
                $mobilityMap = [
                    'independent' => ['label' => 'Independent', 'color' => 'text-green-500', 'bg_color' => 'bg-green-500/10', 'border_color' => 'border-green-500/20', 'level' => 'normal', 'message' => 'Fully independent movement', 'pct' => 100],
                    'assisted' => ['label' => 'Assisted', 'color' => 'text-yellow-500', 'bg_color' => 'bg-yellow-500/10', 'border_color' => 'border-yellow-500/20', 'level' => 'warning', 'message' => 'Requires assistance for movement', 'pct' => 66],
                    'limited' => ['label' => 'Limited', 'color' => 'text-orange-500', 'bg_color' => 'bg-orange-500/10', 'border_color' => 'border-orange-500/20', 'level' => 'warning', 'message' => 'Limited mobility, restricted movement', 'pct' => 33],
                    'immobile' => ['label' => 'Immobile', 'color' => 'text-red-500', 'bg_color' => 'bg-red-500/10', 'border_color' => 'border-red-500/20', 'level' => 'critical', 'message' => 'Immobile, bed-ridden', 'pct' => 10],
                ];
                if (isset($mobilityMap[$value])) {
                    $m = $mobilityMap[$value];
                    return array_merge($status, $m, ['icon' => 'check-circle', 'animation' => '']);
                }
                break;

            case 'sleep':
                $status['pct'] = min(($value / 10) * 100, 100);
                $qualityLabel = $secondaryValue ? ucfirst($secondaryValue) : '';

                if ($value < 4) {
                    return ['label' => 'Poor Sleep', 'color' => 'text-red-500', 'bg_color' => 'bg-red-500/10', 'border_color' => 'border-red-500/20', 'icon' => 'circle-exclamation', 'level' => 'warning', 'message' => "Insufficient sleep ({$value}h)" . ($qualityLabel ? " — {$qualityLabel}" : ''), 'pct' => $status['pct'], 'animation' => ''];
                } elseif ($value < 6) {
                    return ['label' => 'Below Avg', 'color' => 'text-yellow-500', 'bg_color' => 'bg-yellow-500/10', 'border_color' => 'border-yellow-500/20', 'icon' => 'circle-exclamation', 'level' => 'warning', 'message' => "Below average ({$value}h)" . ($qualityLabel ? " — {$qualityLabel}" : ''), 'pct' => $status['pct'], 'animation' => ''];
                } else {
                    $status['message'] = "Good sleep ({$value}h)" . ($qualityLabel ? " — {$qualityLabel}" : '');
                }
                break;

            case 'nutrition':
                $status['pct'] = min(($value / 2500) * 100, 100);
                $hydration = $secondaryValue ? "{$secondaryValue}L water" : '';

                if ($value < 1200) {
                    return ['label' => 'Low Intake', 'color' => 'text-orange-500', 'bg_color' => 'bg-orange-500/10', 'border_color' => 'border-orange-500/20', 'icon' => 'arrow-down', 'level' => 'warning', 'message' => "Low caloric intake ({$value} kcal)" . ($hydration ? ", {$hydration}" : ''), 'pct' => $status['pct'], 'animation' => ''];
                } elseif ($value > 3000) {
                    return ['label' => 'High Intake', 'color' => 'text-yellow-500', 'bg_color' => 'bg-yellow-500/10', 'border_color' => 'border-yellow-500/20', 'icon' => 'arrow-up', 'level' => 'warning', 'message' => "High caloric intake ({$value} kcal)" . ($hydration ? ", {$hydration}" : ''), 'pct' => $status['pct'], 'animation' => ''];
                } else {
                    $status['message'] = "Balanced intake ({$value} kcal)" . ($hydration ? ", {$hydration}" : '');
                }
                break;
        }

        return $status;
    }
}

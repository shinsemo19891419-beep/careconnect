<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $fillable = [
        'assignment_id',
        'agreement_uid',
        'status',
        'special_terms',
        'scope_of_work',
        'negotiated_rate',
        'rate_period',
        'shift_schedule',
        'standard_clauses',
        'custom_clauses',
        'nurse_signature_date',
        'patient_signature_date',
        'nurse_ip',
        'patient_ip',
        'edit_request_by',
        'edit_request_at',
        'edit_request_status',
    ];

    protected $casts = [
        'nurse_signature_date' => 'datetime',
        'patient_signature_date' => 'datetime',
        'scope_of_work' => 'array',
        'shift_schedule' => 'array',
        'standard_clauses' => 'array',
        'negotiated_rate' => 'decimal:2',
        'edit_request_at' => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    // ── Status Helpers ─────────────────────────────────

    public function isFullySigned(): bool
    {
        return $this->status === 'fully_signed';
    }

    public function isNurseSigned(): bool
    {
        return in_array($this->status, ['nurse_signed', 'fully_signed']);
    }

    public function isLocked(): bool
    {
        return $this->status === 'fully_signed';
    }

    public function isEditable(): bool
    {
        return in_array($this->status, ['draft', 'nurse_signed']);
    }

    public function isEditRequested(): bool
    {
        return $this->edit_request_status === 'pending';
    }

    public function canRequestEdit($user): bool
    {
        // Only if locked and no pending request
        return $this->isLocked() && !$this->isEditRequested();
    }

    public function canApproveEdit($user): bool
    {
        // Only if pending request and user is NOT the one who requested it
        return $this->isEditRequested() && $this->edit_request_by !== $user->id;
    }

    // ── Agreement UID Generator ────────────────────────

    public static function generateAgreementUid(): string
    {
        $year = now()->format('Y');
        $latest = static::whereYear('created_at', $year)->count() + 1;
        return 'DSA-' . $year . '-' . str_pad($latest, 4, '0', STR_PAD_LEFT);
    }

    // ── Default Standard Clauses ───────────────────────

    public static function getDefaultStandardClauses(): array
    {
        return [
            [
                'id' => 'liability',
                'title' => 'Liability & Indemnity',
                'text' => 'The Service Provider shall exercise reasonable care and diligence in performing caregiving duties. Neither party shall be liable for indirect, incidental, or consequential damages arising from this agreement. Both parties agree to hold harmless CareConnect as the facilitating platform.',
            ],
            [
                'id' => 'emergency',
                'title' => 'Emergency Protocols',
                'text' => 'In the event of a medical emergency, the Service Provider shall immediately contact emergency services (911/108) and notify the Client\'s emergency contacts listed in their profile. The Service Provider is authorized to make critical care decisions until emergency responders arrive.',
            ],
            [
                'id' => 'confidentiality',
                'title' => 'Confidentiality & Data Protection',
                'text' => 'Both parties agree to maintain strict confidentiality of all medical records, personal information, and care-related data. Health information shared through the CareConnect platform shall be used solely for the purpose of providing care under this agreement.',
            ],
            [
                'id' => 'conflict_resolution',
                'title' => 'Conflict Resolution',
                'text' => 'In the event of a dispute regarding duties, payments, or quality of care, both parties agree to first attempt resolution through the CareConnect Administrator, who will act as mediator using chat logs, health records, and this agreement as evidence. If mediation fails, the matter may be escalated to appropriate legal channels.',
            ],
            [
                'id' => 'termination',
                'title' => 'Termination Policy',
                'text' => 'Either party may terminate this agreement with 48 hours written notice through the CareConnect platform. Immediate termination is permitted in cases of safety concerns, breach of contract terms, or mutual consent. Upon termination, final payment shall be calculated pro-rata up to the last day of service.',
            ],
        ];
    }

    // ── Default Scope of Work Items ────────────────────

    public static function getDefaultScopeItems(): array
    {
        return [
            'vital_monitoring' => 'Vital Signs Monitoring (BP, Heart Rate, SpO2, Temperature)',
            'medication_management' => 'Medication Management & Administration',
            'wound_care' => 'Wound Care & Dressing Changes',
            'mobility_assistance' => 'Mobility Assistance & Transfer Support',
            'bathing_hygiene' => 'Bathing & Personal Hygiene Assistance',
            'meal_preparation' => 'Meal Preparation & Feeding Assistance',
            'companionship' => 'Companionship & Emotional Support',
            'light_housekeeping' => 'Light Housekeeping & Laundry',
            'transportation' => 'Transportation & Errands',
            'overnight_care' => 'Overnight Care & Night Monitoring',
            'physical_therapy' => 'Physical Therapy Exercises',
            'cognitive_stimulation' => 'Cognitive Stimulation Activities',
        ];
    }
}

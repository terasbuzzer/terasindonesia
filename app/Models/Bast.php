<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bast extends Model
{
    public const STATUSES = [
        'draft' => 'Draft',
        'submitted' => 'Diajukan',
        'signed' => 'Ditandatangani',
        'archived' => 'Diarsipkan',
    ];

    public const CONDITIONS = [
        'baik' => 'Baik & Sesuai Kesepakatan',
        'lengkap_catatan' => 'Lengkap dengan Catatan',
        'perlu_revisi' => 'Perlu Tindak Lanjut / Revisi',
    ];

    protected $fillable = [
        'bast_number',
        'client_id',
        'project_id',
        'invoice_id',
        'handover_date',
        'first_party_name',
        'first_party_position',
        'first_party_company',
        'second_party_name',
        'second_party_position',
        'second_party_company',
        'summary',
        'condition_status',
        'notes',
        'status',
        'first_party_signature',
        'second_party_signature',
        'signed_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'handover_date' => 'date',
            'signed_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(BastItem::class)->orderBy('sort_order')->orderBy('id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(DocumentAttachment::class, 'document_id')
            ->where('document_type', 'bast')
            ->orderByDesc('id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(DocumentRevision::class, 'document_id')
            ->where('document_type', 'bast')
            ->orderByDesc('id');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function conditionLabel(): string
    {
        return self::CONDITIONS[$this->condition_status] ?? ucfirst($this->condition_status);
    }
}

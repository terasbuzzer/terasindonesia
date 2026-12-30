<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\DocumentRevision;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public static function log(string $action, string $module, string $description, array $metadata = []): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => request()?->ip(),
            'metadata' => $metadata ?: null,
            'created_at' => now(),
        ]);
    }

    public static function revision(string $type, int $documentId, string $action, string $summary, array $changes = []): void
    {
        DocumentRevision::create([
            'document_type' => $type,
            'document_id' => $documentId,
            'action' => $action,
            'summary' => $summary,
            'changes' => $changes ?: null,
            'user_id' => Auth::id(),
            'created_at' => now(),
        ]);
    }
}

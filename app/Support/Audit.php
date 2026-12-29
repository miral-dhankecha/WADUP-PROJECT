<?php
namespace App\Support;

use App\Models\AuditLog;

class Audit
{
    public static function log(string $action, string $subject, ?int $subjectId, string $summary, ?array $old = null, ?array $new = null): void
    {
        AuditLog::create([
            'emp_id' => session('emp'),
            'action' => $action,
            'subject' => $subject,
            'subject_id' => $subjectId,
            'summary' => $summary,
            'old_values' => $old,
            'new_values' => $new,
            'created_at' => now(),
        ]);
    }
}

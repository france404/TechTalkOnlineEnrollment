<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ActivityLogger
{
    public function __construct(private ?Request $request = null)
    {
        $this->request = $request ?? request();
    }

    /**
     * Record an activity log entry.
     *
     * @param  array<string, mixed>|null  $properties
     */
    public function log(
        ?User $user,
        string $action,
        ?string $description = null,
        ?array $properties = null,
        ?Model $subject = null
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => $user?->id,
            'action' => $action,
            'description' => $description,
            'properties' => $properties,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'ip_address' => $this->request?->ip(),
            'user_agent' => substr((string) $this->request?->userAgent(), 0, 250) ?: null,
        ]);
    }
}

<?php

namespace App\Observers;

use App\Models\Project;
use App\Models\ActivityLog;

class ProjectObserver
{
    public function created(Project $project)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'project',
            'action' => 'created',
            'reference_id' => $project->id,
            'new_data' => $project->toArray(),
            'description' => 'Project created: '.$project->name,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function updated(Project $project)
    {
        $changes = $project->getChanges();
        $original = $project->getOriginal();

        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $oldData = array_intersect_key($original, $changes);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'project',
            'action' => 'updated',
            'reference_id' => $project->id,
            'old_data' => $oldData,
            'new_data' => $changes,
            'description' => 'Project updated: '.$project->name,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function deleted(Project $project)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'project',
            'action' => 'deleted',
            'reference_id' => $project->id,
            'description' => 'Project deleted: '.$project->name,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}

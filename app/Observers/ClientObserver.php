<?php

namespace App\Observers;

use App\Models\Client;
use App\Models\ActivityLog;

class ClientObserver
{
    public function created(Client $client)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'client',
            'action' => 'created',
            'reference_id' => $client->id,
            'new_data' => $client->toArray(),
            'description' => 'Client created: '.$client->name,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function updated(Client $client)
    {
        $changes = $client->getChanges();
        $original = $client->getOriginal();

        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $oldData = array_intersect_key($original, $changes);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'client',
            'action' => 'updated',
            'reference_id' => $client->id,
            'old_data' => $oldData,
            'new_data' => $changes,
            'description' => 'Client updated: '.$client->name,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function deleted(Client $client)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'client',
            'action' => 'deleted',
            'reference_id' => $client->id,
            'description' => 'Client deleted: '.$client->name,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}

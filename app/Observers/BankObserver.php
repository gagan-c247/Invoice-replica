<?php

namespace App\Observers;

use App\Models\Bank;
use App\Models\ActivityLog;

class BankObserver
{
    public function created(Bank $bank)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'bank',
            'action' => 'created',
            'reference_id' => $bank->id,
            'new_data' => $bank->toArray(),
            'description' => 'Bank account created',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function updated(Bank $bank)
    {
        $changes = $bank->getChanges();
        $original = $bank->getOriginal();

        unset($changes['updated_at']);

        if (empty($changes)) {
            return;
        }

        $oldData = array_intersect_key($original, $changes);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'bank',
            'action' => 'updated',
            'reference_id' => $bank->id,
            'old_data' => $oldData,
            'new_data' => $changes,
            'description' => 'Bank details updated',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function deleted(Bank $bank)
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'module' => 'bank',
            'action' => 'deleted',
            'reference_id' => $bank->id,
            'description' => 'Bank account deleted',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}

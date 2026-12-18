<?php

namespace App\Observers;

use App\Support\AdminAlerts;
use Illuminate\Database\Eloquent\Model;

/**
 * Watches the submission models (registered in AppServiceProvider), so every
 * form that creates one is covered without touching each form.
 */
class AdminAlertObserver
{
    // A cart order's items are written in the same transaction; wait for it.
    public bool $afterCommit = true;

    public function created(Model $record): void
    {
        app(AdminAlerts::class)->notifyAfterResponse($record);
    }
}

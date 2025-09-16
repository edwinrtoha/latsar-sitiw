<?php

namespace App\Models;

use Edwinrtoha\Laravelboilerplate\Models\WorkflowHistory as ModelsWorkflowHistory;
use Illuminate\Support\Facades\Auth;

class WorkflowHistory extends ModelsWorkflowHistory
{
    protected static function booted()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->created_by = Auth::id();
            }
        });
    }

    public function creator()
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }
}

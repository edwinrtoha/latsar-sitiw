<?php
namespace App\Observers;

use Illuminate\Support\Facades\Auth;

class CreatedByObserver
{
    public function creating($model)
    {
        if (Auth::check() && $model->isFillable('created_by')) {
            $model->created_by = Auth::id();
        }
    }
}

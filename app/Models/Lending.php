<?php

namespace App\Models;

use Edwinrtoha\Laravelboilerplate\Models\ModelStd;
use Edwinrtoha\Laravelboilerplate\Traits\ModelHasWorkflow;
use Illuminate\Support\Facades\Auth;

class Lending extends ModelStd
{
    use ModelHasWorkflow;
    var $appends = ['next_states', 'last_state'];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->created_by = Auth::id();
            }
        });
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id', 'user_id');
    }

    public function division()
    {
        return $this->hasOne(Division::class, 'id', 'division_id');
    }

    public function creator()
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }
}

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

            $workflow_state = WorkflowState::find($model->state_id);
            
            if ($workflow_state) {
                if ($workflow_state->signatory_id) {
                    $model->signatory_id = $workflow_state->signatory_id;
                }
            }
        });

        static::created(function ($model) {
            $workflow_state = WorkflowState::find($model->state_id);
            if ($workflow_state) {
                switch ($workflow_state->state_name) {
                    case 'approved_by_panitera':
                        // also approve by ketua pengadilan
                        $ketua_state = WorkflowState::where('state_name', 'approved_by_ketua_pengadilan')->first();
                        if ($ketua_state) {
                            WorkflowHistory::create([
                                'model_type' => $model->model_type,
                                'model_id' => $model->model_id,
                                'workflow_id' => $model->workflow_id,
                                'state_id' => $ketua_state->id,
                            ]);
                        }
                        break;
                }
            }
        });
    }

    public function creator()
    {
        return $this->hasOne(User::class, 'id', 'created_by');
    }

    public function signatory()
    {
        return $this->hasOne(Employee::class, 'id', 'signatory_id');
    }
}

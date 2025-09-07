<?php

namespace App\Models;

use Edwinrtoha\Laravelboilerplate\Models\Workflow as ModelsWorkflow;

class Workflow extends ModelsWorkflow
{
    protected $appends = ['states'];

    public function transitions()
    {
        return $this->hasMany(WorkflowTransition::class, 'workflow_id', 'id');
    }

    public function getStatesAttribute()
    {
        $states = [];
        // Order the transitions by idx
        $this->transitions = $this->transitions->sortBy('idx');
        $this->transitions->each(function ($transition) use (&$states) {
            $states[] = $transition->fromState;
            $states[] = $transition->toState;
        })->unique('id')->values();

        $states = collect($states)->unique('id')->values()->all();

        // remove null states
        $states = array_filter($states, function ($state) {
            return !is_null($state);
        });

        $states = array_values($states);

        return $states;
    }
}

<?php

namespace App\Models;

use Edwinrtoha\Laravelboilerplate\Models\WorkflowState as ModelsWorkflowState;

class WorkflowState extends ModelsWorkflowState
{
    public function signatory()
    {
        return $this->hasOne(Employee::class, 'id', 'signatory_id');
    }
}

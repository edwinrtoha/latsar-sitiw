<?php

namespace App\Models;

use Edwinrtoha\Laravelboilerplate\Models\ModelStd;

class WorkflowTransitionPermission extends ModelStd
{
    public function permission()
    {
        return $this->hasOne(Permission::class, 'uuid', 'permission_id');
    }

    public function workflow_transition()
    {
        return $this->hasOne(WorkflowTransition::class, 'id', 'workflow_transition_id');
    }
}

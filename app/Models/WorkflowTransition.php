<?php

namespace App\Models;

use Edwinrtoha\Laravelboilerplate\Models\WorkflowTransition as ModelsWorkflowTransition;
use Spatie\Permission\Models\Permission;

class WorkflowTransition extends ModelsWorkflowTransition
{
    public function permissions()
    {
        // // many-to-many via workflow_transition_permissions
        // return $this->belongsToMany(
        //     Permission::class,
        //     'workflow_transition_permissions',
        //     'workflow_transition_id', // FK on pivot to this model
        //     'permission_id'           // FK on pivot to Permission
        // )->withTimestamps()          // since your pivot has timestamps
        // // ->withPivot('uuid')         // optional if you need the pivot UUID
        // ->as('link');              // optional alias for the pivot relation

        return $this->hasManyThrough(
            Permission::class,
            WorkflowTransitionPermission::class,
            'workflow_transition_id', // Foreign key on WorkflowTransitionPermission table...
            'uuid',                  // Foreign key on Permission table...
            'id',                    // Local key on WorkflowTransition table...
            'permission_id'          // Local key on WorkflowTransitionPermission table...
        );
    }
}

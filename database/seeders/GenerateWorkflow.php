<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenerateWorkflow extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // discover all workflow from json files in app/Workflows
        $files = collect(glob(app_path('Workflows') . '/*.json'));
        // convert each json file to array
        $files->each(function ($file) {
            $json = file_get_contents($file);
            $data = collect(json_decode($json, true));

            // create workflow states
            $states = collect($data->get('states'));
            $states->each(function ($state) use ($data) {
                \App\Models\WorkflowState::firstOrCreate(
                    [
                        'state_name' => $state['state_name'],
                    ],
                    $state
                );
            });

            // create workflow
            $workflow = \App\Models\Workflow::firstOrCreate(
                [
                    'workflow_name' => $data->get('workflow_name'),
                ],
                $data->only(['workflow_name', 'model_type'])->toArray()
            );

            // create workflow transitions
            $transitions = collect($data->get('transitions'));
            $transitions->each(function ($transition) use ($workflow, $states) {
                $transition['from_state_id'] = \App\Models\WorkflowState::firstWhere('state_name', $transition['from_state'])?->id;
                $transition['to_state_id'] = \App\Models\WorkflowState::firstWhere('state_name', $transition['to_state'])?->id;

                $transition = collect($transition);


                $transition_ = $workflow->transitions()->firstOrCreate(
                    [
                        'workflow_id' => $workflow->id,
                        'from_state_id' => $states->where('state_name', $transition['from_state'])->first()['id'] ?? null,
                        'to_state_id' => $states->where('state_name', $transition['to_state'])->first()['id'] ?? null,
                    ],
                    $transition->except(['from_state', 'to_state', 'permissions'])->toArray()
                );

                $permissions = collect($transition->get('permissions', []));

                
                $permissions->each(function ($permission) use ($transition_, $workflow) {
                    \App\Models\WorkflowTransitionPermission::firstOrCreate(
                        [
                            'workflow_transition_id' => $transition_->id,
                            'permission_id' => \App\Models\Permission::firstWhere('name', $permission)->uuid,
                        ]
                    );
                });

            });
        });
    }
}

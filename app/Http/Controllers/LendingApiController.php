<?php
namespace App\Http\Controllers;

class LendingApiController extends ApiController
{
    var $model = \App\Models\Lending::class;

    public function print($id = null)
    {
        $data = $this->model::with(['user', 'user.person', 'user.person', 'division', 'creator', 'workflow_histories', 'workflow_histories.state', 'workflow_histories.creator'])->find($id);
        return view('lending.lending_print', ['data' => $data]);
    }
}
<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class LendingApiController extends ApiController
{
    var $model = \App\Models\Lending::class;

    public function print($id = null)
    {
        $data = $this->model::with(['user', 'user.person', 'user.person', 'division', 'creator', 'workflow_histories', 'workflow_histories.state', 'workflow_histories.creator'])->find($id);
        // check auth
        if (Auth::check()) {
            $user = Auth::user();
            if (in_array($user->id, [$data->user_id, $data->created_by])) {
                return view('lending.lending_print', ['data' => $data]);
            }
        }
        abort(403, 'You do not have permission to access this resource.');
    }
}
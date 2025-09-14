<?php
namespace App\Http\Controllers;

class LendingApiController extends ApiController
{
    var $model = \App\Models\Lending::class;

    public function print($id = null)
    {
        $data = $this->model::with(['user', 'division', 'creator'])->find($id);
        return view('lending.lending_print', ['data' => $data->toArray()]);
    }
}
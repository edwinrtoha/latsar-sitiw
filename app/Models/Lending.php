<?php

namespace App\Models;

use App\Traits\ModelHasWorkflow;
use Edwinrtoha\Laravelboilerplate\Models\ModelStd;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Lending extends ModelStd
{
    use ModelHasWorkflow;
    use SoftDeletes;
    var $appends = ['next_states', 'last_state'];

    public function workflow_histories()
    {
        return $this->morphMany(WorkflowHistory::class, 'model', 'model_type', 'model_id');
    }

    protected static function booted()
    {
        static::creating(function ($model) {
            if (Auth::check()) {
                $model->created_by = Auth::id();

                if ($model->user_id == null) {
                    $model->user_id = Auth::id();
                }

                if ($model->division_id == null) {
                    if (!Auth::user()->person?->employee) {
                        throw new \Exception("Peminjaman berkas hanya bisa dilakukan oleh pegawai");
                    }
                    $model->division_id = Auth::user()->person->employee->division_id;
                }
            }

            /*
                cek peminjaman berjalan dengan nomor perkara yang sama
            */
            if (self::where('nomor_perkara', $model->nomor_perkara)
                ->whereNull('tanggal_pengembalian')
                ->exists()) {
                throw new \Exception("Berkas perkara masih dalam proses peminjaman");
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

<?php

namespace App\Models;

use Edwinrtoha\Laravelboilerplate\Models\ModelStd;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Person extends ModelStd implements HasMedia
{
    use InteractsWithMedia;

    public function employee()
    {
        return $this->hasOne(Employee::class, 'person_id', 'id');
    }
}

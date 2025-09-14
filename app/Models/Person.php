<?php

namespace App\Models;

use Edwinrtoha\Laravelboilerplate\Models\ModelStd;

class Person extends ModelStd
{
    public function employee()
    {
        return $this->hasOne(Employee::class, 'person_id', 'id');
    }
}

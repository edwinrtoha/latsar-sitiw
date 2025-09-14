<?php

namespace App\Models;

use Edwinrtoha\Laravelboilerplate\Models\ModelStd;

class Employee extends ModelStd
{
    public function person()
    {
        return $this->hasOne(Person::class, 'id', 'person_id');
    }

    public function division()
    {
        return $this->hasOne(Division::class, 'id', 'division_id');
    }
}
